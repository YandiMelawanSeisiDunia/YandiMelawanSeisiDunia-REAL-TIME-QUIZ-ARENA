<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

require __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/db.php";

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

class QuizServer implements MessageComponentInterface
{
    protected $clients;
    protected $players = [];
    protected $adminId = null;
    protected $pdo;

    protected $adminPassword = "pocongsalto";

    protected $currentQuestionIndex = 0;
    protected $totalQuestions = 0;
    protected $gameStarted = false;
    protected $currentGameId = null;
    protected $currentQuestions = [];

    public function __construct(PDO $pdo)
    {
        $this->clients = new SplObjectStorage();
        $this->pdo = $pdo;

        echo "WebSocket server berjalan di port 8080...\n";
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);

        echo "Koneksi baru: {$conn->resourceId}\n";
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        $data = json_decode($msg, true);

        if (!$data || !isset($data["type"])) {
            return;
        }

        if ($data["type"] === "join") {
            $this->handleRoomJoin($from, $data);
        }

        if ($data["type"] === "chat_message") {
            $this->handleChatMessage($from, $data);
        }

        if ($data["type"] === "start_game") {
            $this->handleStartGame($from);
        }

        if ($data["type"] === "reset_room") {
            $this->handleResetRoom($from);
        }

        if ($data["type"] === "game_join") {
            $this->handleGameJoin($from, $data);
        }

        if ($data["type"] === "answer") {
            $this->handleAnswer($from, $data);
        }

        if ($data["type"] === "next_question") {
            $this->handleNextQuestion($from);
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);

        if (isset($this->players[$conn->resourceId])) {
            unset($this->players[$conn->resourceId]);
        }

        if ($this->adminId === $conn->resourceId) {
            $this->adminId = null;

            $this->broadcast([
                "type" => "system_message",
                "message" => "Host/Admin keluar dari room."
            ]);
        }

        $this->broadcastPlayers();
        $this->broadcastGameState();

        echo "Koneksi terputus: {$conn->resourceId}\n";
    }

    public function onError(ConnectionInterface $conn, Exception $e)
    {
        echo "Error: {$e->getMessage()}\n";

        $conn->close();
    }

    private function handleRoomJoin(ConnectionInterface $conn, $data)
    {
        $name = trim($data["name"] ?? "Pemain");
        $role = $data["role"] ?? "player";
        $password = $data["admin_password"] ?? "";

        if ($name === "") {
            $name = "Pemain";
        }

        $isAdmin = false;

        if ($role === "host") {
            if ($password !== $this->adminPassword) {
                $conn->send(json_encode([
                    "type" => "join_error",
                    "message" => "Password admin salah. Kamu tidak bisa masuk sebagai host."
                ]));

                return;
            }

            if (
                $this->adminId !== null &&
                $this->adminId !== $conn->resourceId
            ) {
                $conn->send(json_encode([
                    "type" => "join_error",
                    "message" => "Host/Admin sudah ada di room."
                ]));

                return;
            }

            $this->adminId = $conn->resourceId;
            $isAdmin = true;
        }

        $this->players[$conn->resourceId] = [
            "id" => $conn->resourceId,
            "name" => $name,
            "score" => 0,
            "answered" => false,
            "is_admin" => $isAdmin,
            "in_game" => false,
            "question_started_at" => null
        ];

        $conn->send(json_encode([
            "type" => "your_id",
            "id" => $conn->resourceId,
            "is_admin" => $isAdmin
        ]));

        $this->broadcastPlayers();
        $this->broadcastGameState();

        $this->broadcast([
            "type" => "system_message",
            "message" => $isAdmin
                ? $name . " masuk sebagai Host/Admin."
                : $name . " masuk ke room."
        ]);
    }

    private function handleChatMessage(ConnectionInterface $conn, $data)
    {
        if (!isset($this->players[$conn->resourceId])) {
            return;
        }

        $message = trim($data["message"] ?? "");

        if ($message === "") {
            return;
        }

        $player = $this->players[$conn->resourceId];

        $this->broadcast([
            "type" => "chat_message",
            "name" => $player["name"],
            "message" => $message,
            "is_admin" => $player["is_admin"],
            "time" => date("H:i")
        ]);
    }

    private function handleStartGame(ConnectionInterface $conn)
    {
        if ($conn->resourceId !== $this->adminId) {
            $conn->send(json_encode([
                "type" => "start_error",
                "message" => "Hanya host/admin yang bisa memulai game."
            ]));

            return;
        }

        if ($this->countRegularPlayers() < 2) {
            $conn->send(json_encode([
                "type" => "start_error",
                "message" => "Minimal 2 pemain diperlukan untuk memulai game."
            ]));

            return;
        }

        $this->currentGameId = time() . random_int(100, 999);

        if (!$this->loadQuestionsForGame()) {
            $conn->send(json_encode([
                "type" => "start_error",
                "message" => "Soal permainan gagal dimuat dari database."
            ]));

            return;
        }

        $this->gameStarted = true;
        $this->currentQuestionIndex = 0;

        foreach ($this->players as $id => $player) {
            $this->players[$id]["score"] = 0;
            $this->players[$id]["answered"] = false;
            $this->players[$id]["question_started_at"] = null;

            if ($this->players[$id]["is_admin"]) {
                $this->players[$id]["in_game"] = false;
            }
        }

        $this->broadcast([
            "type" => "start_game",
            "game_id" => $this->currentGameId,
            "admin_id" => $this->adminId,
            "game_started" => true,
            "total_questions" => $this->totalQuestions
        ]);

        $this->broadcast([
            "type" => "system_message",
            "message" => "Host/Admin memulai game. Pemain masuk ke halaman permainan."
        ]);

        $this->broadcastGameState();
    }

    private function loadQuestionsForGame()
    {
        try {
            $query = $this->pdo->prepare("
                SELECT correct_answer
                FROM questions
                ORDER BY
                    MD5(CONCAT(question_text, :seed)),
                    question_text ASC
                LIMIT 5
            ");

            $query->execute([
                "seed" => (string) $this->currentGameId
            ]);

            $this->currentQuestions = $query->fetchAll(PDO::FETCH_ASSOC);
            $this->totalQuestions = count($this->currentQuestions);

            return $this->totalQuestions > 0;

        } catch (Throwable $error) {
            echo "Gagal memuat soal: {$error->getMessage()}\n";

            $this->currentQuestions = [];
            $this->totalQuestions = 0;

            return false;
        }
    }

    private function handleResetRoom(ConnectionInterface $conn)
    {
        if ($conn->resourceId !== $this->adminId) {
            $conn->send(json_encode([
                "type" => "start_error",
                "message" => "Hanya host/admin yang bisa reset room."
            ]));

            return;
        }

        $this->currentQuestionIndex = 0;
        $this->totalQuestions = 0;
        $this->gameStarted = false;
        $this->currentGameId = null;
        $this->currentQuestions = [];

        foreach ($this->players as $id => $player) {
            $this->players[$id]["score"] = 0;
            $this->players[$id]["answered"] = false;
            $this->players[$id]["in_game"] = false;
            $this->players[$id]["question_started_at"] = null;
        }

        $this->broadcast([
            "type" => "room_reset",
            "message" => "Room berhasil di-reset oleh host/admin.",
            "game_started" => false
        ]);

        $this->broadcast([
            "type" => "system_message",
            "message" => "Host/Admin melakukan reset room."
        ]);

        $this->broadcastPlayers();
        $this->broadcastGameState();
    }

    private function handleGameJoin(ConnectionInterface $conn, $data)
    {
        if (!$this->gameStarted || $this->currentGameId === null) {
            $conn->send(json_encode([
                "type" => "game_error",
                "message" => "Game belum dimulai atau sudah selesai."
            ]));

            return;
        }

        $name = trim($data["name"] ?? "Pemain");

        if ($name === "") {
            $name = "Pemain";
        }

        $this->players[$conn->resourceId] = [
            "id" => $conn->resourceId,
            "name" => $name,
            "score" => 0,
            "answered" => false,
            "is_admin" => false,
            "in_game" => true,
            "question_started_at" => microtime(true)
        ];

        $conn->send(json_encode([
            "type" => "game_ready",
            "game_id" => $this->currentGameId,
            "total_questions" => $this->totalQuestions,
            "current_question_index" => $this->currentQuestionIndex
        ]));

        $this->broadcastPlayers();
        $this->broadcastGameState();
    }

    private function handleAnswer(ConnectionInterface $conn, $data)
    {
        $id = $conn->resourceId;

        if (!$this->gameStarted) {
            return;
        }

        if (!isset($this->players[$id])) {
            return;
        }

        if (
            !isset($this->players[$id]["in_game"]) ||
            $this->players[$id]["in_game"] !== true
        ) {
            return;
        }

        if ($this->players[$id]["answered"] === true) {
            return;
        }

        if (!isset($this->currentQuestions[$this->currentQuestionIndex])) {
            return;
        }

        $selectedAnswer = strtoupper(
            trim((string) ($data["selected_answer"] ?? ""))
        );

        $validAnswer = in_array(
            $selectedAnswer,
            ["A", "B", "C", "D"],
            true
        );

        $startedAt = $this->players[$id]["question_started_at"];

        if (!is_numeric($startedAt)) {
            $startedAt = microtime(true);
        }

        $elapsedTime = max(
            0,
            microtime(true) - (float) $startedAt
        );

        $isTimeout = !$validAnswer || $elapsedTime > 10.5;
        $responseTime = min($elapsedTime, 10.0);

        $correctAnswer = strtoupper(
            trim(
                (string) $this->currentQuestions[
                    $this->currentQuestionIndex
                ]["correct_answer"]
            )
        );

        $isCorrect = (
            !$isTimeout &&
            $selectedAnswer === $correctAnswer
        );

        $points = 0;

        if ($isCorrect) {
            if ($responseTime <= 3) {
                $points = 100;
            } elseif ($responseTime <= 6) {
                $points = 70;
            } else {
                $points = 50;
            }
        }

        $this->players[$id]["score"] += $points;
        $this->players[$id]["answered"] = true;

        $conn->send(json_encode([
            "type" => "answer_result",
            "selected_answer" => $validAnswer ? $selectedAnswer : null,
            "correct_answer" => $correctAnswer,
            "is_correct" => $isCorrect,
            "is_timeout" => $isTimeout,
            "points" => $points,
            "total_score" => $this->players[$id]["score"],
            "response_time" => round($responseTime, 2)
        ]));

        $this->broadcastGameState();

        if ($this->allGamePlayersAnswered()) {
            $this->broadcast([
                "type" => "round_finished",
                "players" => array_values($this->getGamePlayers()),
                "current_question_index" => $this->currentQuestionIndex,
                "game_started" => $this->gameStarted
            ]);
        }
    }

    private function handleNextQuestion(ConnectionInterface $conn)
    {
        if ($conn->resourceId !== $this->adminId) {
            $conn->send(json_encode([
                "type" => "start_error",
                "message" => "Hanya host/admin yang bisa melanjutkan soal."
            ]));

            return;
        }

        if (!$this->gameStarted) {
            $conn->send(json_encode([
                "type" => "start_error",
                "message" => "Game belum dimulai."
            ]));

            return;
        }

        if ($this->currentQuestionIndex + 1 < $this->totalQuestions) {
            $this->currentQuestionIndex++;
            $roundStartTime = microtime(true);

            foreach ($this->players as $id => $player) {
                if (
                    isset($this->players[$id]["in_game"]) &&
                    $this->players[$id]["in_game"] === true
                ) {
                    $this->players[$id]["answered"] = false;
                    $this->players[$id]["question_started_at"] = $roundStartTime;
                }
            }

            $this->broadcast([
                "type" => "new_question",
                "current_question_index" => $this->currentQuestionIndex,
                "players" => array_values($this->getGamePlayers()),
                "game_started" => true
            ]);

            $this->broadcastGameState();

        } else {
            $this->gameStarted = false;

            $this->broadcast([
                "type" => "game_over",
                "players" => array_values($this->getGamePlayers()),
                "game_started" => false
            ]);

            $this->broadcastGameState();
        }
    }

    private function countRegularPlayers()
    {
        $totalPlayers = 0;

        foreach ($this->players as $player) {
            if (
                isset($player["is_admin"]) &&
                $player["is_admin"] === false
            ) {
                $totalPlayers++;
            }
        }

        return $totalPlayers;
    }

    private function getGamePlayers()
    {
        $gamePlayers = [];

        foreach ($this->players as $id => $player) {
            if (
                isset($player["in_game"]) &&
                $player["in_game"] === true
            ) {
                $gamePlayers[$id] = [
                    "id" => $player["id"],
                    "name" => $player["name"],
                    "score" => $player["score"],
                    "answered" => $player["answered"],
                    "is_admin" => $player["is_admin"],
                    "in_game" => $player["in_game"]
                ];
            }
        }

        return $gamePlayers;
    }

    private function allGamePlayersAnswered()
    {
        $gamePlayers = $this->getGamePlayers();

        if (count($gamePlayers) === 0) {
            return false;
        }

        foreach ($gamePlayers as $player) {
            if ($player["answered"] === false) {
                return false;
            }
        }

        return true;
    }

    private function broadcastPlayers()
    {
        $publicPlayers = [];

        foreach ($this->players as $player) {
            $publicPlayers[] = [
                "id" => $player["id"],
                "name" => $player["name"],
                "score" => $player["score"],
                "answered" => $player["answered"],
                "is_admin" => $player["is_admin"],
                "in_game" => $player["in_game"]
            ];
        }

        $this->broadcast([
            "type" => "players",
            "players" => $publicPlayers,
            "total_players" => count($publicPlayers),
            "regular_players" => $this->countRegularPlayers(),
            "admin_id" => $this->adminId
        ]);
    }

    private function broadcastGameState()
    {
        $this->broadcast([
            "type" => "game_state",
            "players" => array_values($this->getGamePlayers()),
            "current_question_index" => $this->currentQuestionIndex,
            "total_questions" => $this->totalQuestions,
            "game_started" => $this->gameStarted,
            "game_id" => $this->currentGameId
        ]);
    }

    private function broadcast($data)
    {
        $message = json_encode($data);

        foreach ($this->clients as $client) {
            $client->send($message);
        }
    }
}

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new QuizServer($pdo)
        )
    ),
    8080
);

$server->run();
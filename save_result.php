<?php
require_once "db.php";

header("Content-Type: application/json; charset=utf-8");

function sendResponse($success, $message, $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode(
        [
            "success" => $success,
            "message" => $message
        ],
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

// Hanya menerima request POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(
        false,
        "Metode request tidak diperbolehkan.",
        405
    );
}

// Membaca data JSON dari game.php
$rawInput = file_get_contents("php://input");

if ($rawInput === false || trim($rawInput) === "") {
    sendResponse(
        false,
        "Data permainan kosong.",
        400
    );
}

$data = json_decode($rawInput, true);

if (
    json_last_error() !== JSON_ERROR_NONE ||
    !is_array($data)
) {
    sendResponse(
        false,
        "Format data JSON tidak valid.",
        400
    );
}

// Mengambil data hasil permainan
$playerName = trim(
    (string) ($data["player_name"] ?? "")
);

$score = isset($data["score"])
    ? (int) $data["score"]
    : 0;

$totalCorrect = isset($data["total_correct"])
    ? (int) $data["total_correct"]
    : 0;

$totalQuestions = isset($data["total_questions"])
    ? (int) $data["total_questions"]
    : 0;

$averageResponseTime = isset($data["average_response_time"])
    ? (float) $data["average_response_time"]
    : 0;

// Validasi nama pemain
if ($playerName === "") {
    sendResponse(
        false,
        "Nama pemain tidak boleh kosong.",
        422
    );
}

if (strlen($playerName) > 100) {
    sendResponse(
        false,
        "Nama pemain terlalu panjang.",
        422
    );
}

// Validasi hasil permainan
if ($score < 0) {
    sendResponse(
        false,
        "Nilai skor tidak valid.",
        422
    );
}

if ($totalCorrect < 0) {
    sendResponse(
        false,
        "Jumlah jawaban benar tidak valid.",
        422
    );
}

if ($totalQuestions <= 0) {
    sendResponse(
        false,
        "Jumlah soal tidak valid.",
        422
    );
}

if ($totalCorrect > $totalQuestions) {
    sendResponse(
        false,
        "Jumlah jawaban benar melebihi jumlah soal.",
        422
    );
}

if ($averageResponseTime < 0) {
    sendResponse(
        false,
        "Rata-rata waktu respons tidak valid.",
        422
    );
}

try {
    // Memulai transaksi database
    $pdo->beginTransaction();

    // Menyimpan data pemain
    $playerStatement = $pdo->prepare("
        INSERT INTO players (
            player_name
        )
        VALUES (
            :player_name
        )
    ");

    $playerStatement->execute([
        "player_name" => $playerName
    ]);

    $playerId = (int) $pdo->lastInsertId();

    if ($playerId <= 0) {
        throw new Exception(
            "ID pemain gagal dibuat."
        );
    }

    // Menyimpan hasil permainan
    $resultStatement = $pdo->prepare("
        INSERT INTO game_results (
            player_id,
            score,
            total_correct,
            total_questions,
            average_response_time
        )
        VALUES (
            :player_id,
            :score,
            :total_correct,
            :total_questions,
            :average_response_time
        )
    ");

    $resultStatement->execute([
        "player_id" => $playerId,
        "score" => $score,
        "total_correct" => $totalCorrect,
        "total_questions" => $totalQuestions,
        "average_response_time" => $averageResponseTime
    ]);

    // Menyimpan seluruh transaksi
    $pdo->commit();

    sendResponse(
        true,
        "Hasil permainan berhasil disimpan."
    );

} catch (Exception $error) {
    // Membatalkan transaksi jika terjadi error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        "Gagal menyimpan hasil permainan: " .
        $error->getMessage()
    );

    sendResponse(
        false,
        "Hasil permainan gagal disimpan ke database.",
        500
    );
}
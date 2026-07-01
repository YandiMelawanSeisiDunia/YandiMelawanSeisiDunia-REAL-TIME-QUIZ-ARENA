<?php
require_once "db.php";

$playerName = $_GET["player_name"] ?? "Pemain";
$gameId = isset($_GET["game_id"])
    ? (int) $_GET["game_id"]
    : time();

$query = $pdo->prepare("
    SELECT
        question_text,
        option_a,
        option_b,
        option_c,
        option_d
    FROM questions
    ORDER BY
        MD5(CONCAT(question_text, :seed)),
        question_text ASC
    LIMIT 5
");

$query->execute([
    "seed" => (string) $gameId
]);

$questions = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Game - Real-Time Quiz Arena</title>

<style>
*{box-sizing:border-box}

body{
    margin:0;
    min-height:100vh;
    font-family:Arial,sans-serif;
    background:
        radial-gradient(circle at top left,rgba(34,211,238,.18),transparent 32%),
        radial-gradient(circle at bottom right,rgba(37,99,235,.22),transparent 35%),
        #0f172a;
    color:#f8fafc;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px
}

.game-container{
    width:1050px;
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px
}

.game-box,
.score-box{
    background:rgba(30,41,59,.92);
    border:1px solid rgba(148,163,184,.20);
    border-radius:22px;
    padding:28px;
    box-shadow:
        0 18px 45px rgba(0,0,0,.38),
        0 0 25px rgba(34,211,238,.08);
    backdrop-filter:blur(10px)
}

.badge{
    display:inline-block;
    padding:7px 14px;
    border-radius:999px;
    background:rgba(34,211,238,.12);
    color:#22d3ee;
    border:1px solid rgba(34,211,238,.35);
    font-size:12px;
    font-weight:bold;
    letter-spacing:1px;
    margin-bottom:14px
}

.status{
    padding:12px;
    border-radius:12px;
    background:rgba(250,204,21,.12);
    color:#facc15;
    border:1px solid rgba(250,204,21,.25);
    text-align:center;
    font-weight:bold;
    margin-bottom:18px;
    font-size:14px
}

.top-info{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:12px;
    margin-bottom:22px
}

.info-card{
    background:rgba(15,23,42,.78);
    border:1px solid rgba(148,163,184,.18);
    padding:13px;
    border-radius:14px;
    text-align:center;
    font-weight:bold
}

.info-card span{
    display:block;
    margin-top:5px;
    color:#22d3ee;
    font-size:18px
}

.info-card.score span{
    color:#facc15
}

.info-card.timer span{
    color:#22c55e
}

.question-number{
    color:#94a3b8;
    margin-bottom:10px;
    font-weight:bold
}

.question{
    background:rgba(15,23,42,.78);
    border:1px solid rgba(34,211,238,.18);
    border-left:6px solid #22d3ee;
    padding:20px;
    border-radius:18px;
    font-size:23px;
    font-weight:bold;
    line-height:1.4;
    margin-bottom:20px
}

.options-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px
}

.option{
    width:100%;
    min-height:74px;
    padding:15px;
    border:1px solid rgba(148,163,184,.22);
    background:rgba(15,23,42,.72);
    color:#f8fafc;
    border-radius:16px;
    text-align:left;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
    line-height:1.35
}

.option:hover{
    border-color:#22d3ee;
    background:rgba(34,211,238,.10)
}

.option:disabled{
    cursor:not-allowed;
    opacity:.72
}

.result{
    margin-top:20px;
    padding:15px;
    border-radius:14px;
    background:rgba(15,23,42,.78);
    border:1px solid rgba(148,163,184,.18);
    font-weight:bold;
    font-size:16px;
    min-height:52px;
    line-height:1.45
}

.score-box h2{
    color:#22d3ee;
    text-align:center;
    margin-top:0;
    margin-bottom:18px
}

.player-rank{
    background:rgba(15,23,42,.72);
    border:1px solid rgba(148,163,184,.16);
    border-left:6px solid #22d3ee;
    padding:14px;
    border-radius:14px;
    margin-bottom:11px;
    font-weight:bold
}

.player-rank .name{
    color:#f8fafc;
    margin-bottom:6px
}

.player-rank .score{
    color:#facc15;
    margin-bottom:4px
}

.answered{
    color:#22c55e;
    font-size:13px
}

.waiting{
    color:#94a3b8;
    font-size:13px
}

.final-score{
    text-align:center
}

.final-score h2{
    color:#22d3ee;
    font-size:30px
}

.final-card{
    background:rgba(15,23,42,.78);
    border:1px solid rgba(148,163,184,.18);
    border-radius:18px;
    padding:18px;
    margin:14px 0
}

.final-card p{
    font-weight:bold;
    color:#e2e8f0
}

.final-card strong{
    color:#facc15
}

.restart-btn{
    display:inline-block;
    margin-top:18px;
    padding:13px 22px;
    background:linear-gradient(135deg,#2563eb,#22d3ee);
    color:white;
    text-decoration:none;
    border-radius:12px;
    font-weight:bold
}

.empty{
    color:#94a3b8;
    text-align:center;
    padding:18px
}

@media(max-width:900px){
    .game-container{
        grid-template-columns:1fr;
        width:100%
    }

    .top-info{
        grid-template-columns:1fr
    }

    .options-grid{
        grid-template-columns:1fr
    }

    body{
        align-items:flex-start
    }
}
</style>
</head>

<body>

<div class="game-container">

    <div class="game-box" id="gameBox">

        <div class="badge">PLAYER QUIZ MODE</div>

        <div class="status" id="statusBox">
            Menghubungkan ke WebSocket server...
        </div>

        <div class="top-info">

            <div class="info-card">
                Pemain
                <span><?= htmlspecialchars($playerName); ?></span>
            </div>

            <div class="info-card score">
                Skor Kamu
                <span id="scoreText">0</span>
            </div>

            <div class="info-card timer">
                Waktu
                <span id="timerText">10</span>
            </div>

        </div>

        <div class="question-number" id="questionNumber"></div>

        <div class="question" id="questionText">
            Menunggu soal dimulai...
        </div>

        <div class="options-grid">
            <button class="option" id="optionA" onclick="checkAnswer('A')"></button>
            <button class="option" id="optionB" onclick="checkAnswer('B')"></button>
            <button class="option" id="optionC" onclick="checkAnswer('C')"></button>
            <button class="option" id="optionD" onclick="checkAnswer('D')"></button>
        </div>

        <div class="result" id="resultBox">
            Tunggu hingga soal muncul, lalu pilih jawaban secepat mungkin.
        </div>

    </div>

    <div class="score-box">

        <h2>Skor Real-Time</h2>

        <div id="playersScore">
            <div class="empty">Menunggu pemain...</div>
        </div>

    </div>

</div>

<script>
const questions = <?= json_encode($questions); ?>;
const playerName = <?= json_encode($playerName); ?>;
const gameId = <?= json_encode($gameId); ?>;

let currentQuestionIndex = 0;
let displayedQuestionIndex = -1;

let score = 0;
let correctCount = 0;
let totalResponseTime = 0;

let timeLeft = 10;
let timer;
let answered = false;
let gameEnded = false;

const statusBox = document.getElementById("statusBox");
const questionNumber = document.getElementById("questionNumber");
const questionText = document.getElementById("questionText");
const optionA = document.getElementById("optionA");
const optionB = document.getElementById("optionB");
const optionC = document.getElementById("optionC");
const optionD = document.getElementById("optionD");
const resultBox = document.getElementById("resultBox");
const scoreText = document.getElementById("scoreText");
const timerText = document.getElementById("timerText");
const playersScore = document.getElementById("playersScore");
const gameBox = document.getElementById("gameBox");

const socket = new WebSocket(
    "ws://" + window.location.hostname + ":8080"
);

socket.onopen = function () {
    statusBox.style.background = "rgba(34,197,94,.12)";
    statusBox.style.color = "#22c55e";
    statusBox.style.borderColor = "rgba(34,197,94,.25)";
    statusBox.innerHTML = "Terhubung. Game ID: " + gameId;

    socket.send(JSON.stringify({
        type: "game_join",
        name: playerName
    }));
};

socket.onmessage = function (event) {
    const data = JSON.parse(event.data);

    if (data.type === "game_error") {
        gameEnded = true;
        clearInterval(timer);
        alert(data.message);

        window.location.href =
            "room.php?player_name=" +
            encodeURIComponent(playerName) +
            "&role=player";

        return;
    }

    if (data.type === "room_reset") {
        gameEnded = true;
        clearInterval(timer);

        window.location.href =
            "room.php?player_name=" +
            encodeURIComponent(playerName) +
            "&role=player";

        return;
    }

    if (data.type === "game_ready") {
        currentQuestionIndex =
            Number(data.current_question_index || 0);

        if (
            !gameEnded &&
            displayedQuestionIndex !== currentQuestionIndex
        ) {
            showQuestion(currentQuestionIndex);
        }
    }

    if (data.type === "answer_result") {
        handleAnswerResult(data);
    }

    if (data.type === "game_state") {
        updateScoreboard(data.players);

        if (
            !gameEnded &&
            data.game_started !== false &&
            data.current_question_index !== displayedQuestionIndex
        ) {
            currentQuestionIndex =
                data.current_question_index;

            showQuestion(currentQuestionIndex);
        }
    }

    if (data.type === "round_finished") {
        clearInterval(timer);
        disableOptions();

        if (resultBox.dataset.answerShown === "true") {
            resultBox.innerHTML +=
                "<br>Ronde selesai. Menunggu host menekan tombol Lanjut Soal.";
        } else {
            resultBox.style.color = "#22d3ee";
            resultBox.innerHTML =
                "Ronde selesai. Menunggu host menekan tombol Lanjut Soal.";
        }

        updateScoreboard(data.players);
    }

    if (data.type === "new_question") {
        updateScoreboard(data.players);

        currentQuestionIndex =
            data.current_question_index;

        showQuestion(currentQuestionIndex);
    }

    if (data.type === "game_over") {
        gameEnded = true;
        clearInterval(timer);
        updateScoreboard(data.players);
        showFinalResult(data.players);
    }
};

socket.onclose = function () {
    if (!gameEnded) {
        statusBox.style.background = "rgba(239,68,68,.12)";
        statusBox.style.color = "#f87171";
        statusBox.style.borderColor = "rgba(239,68,68,.25)";
        statusBox.innerHTML = "Koneksi WebSocket terputus.";
    }
};

socket.onerror = function () {
    statusBox.style.background = "rgba(239,68,68,.12)";
    statusBox.style.color = "#f87171";
    statusBox.style.borderColor = "rgba(239,68,68,.25)";
    statusBox.innerHTML = "Gagal terhubung ke WebSocket server.";
};

function showQuestion(index) {
    if (!questions[index]) {
        return;
    }

    displayedQuestionIndex = index;
    answered = false;
    timeLeft = 10;

    clearInterval(timer);

    timerText.innerHTML = timeLeft;
    timerText.style.color = "#22c55e";

    resultBox.dataset.answerShown = "false";
    resultBox.style.color = "#e2e8f0";
    resultBox.innerHTML = "Pilih jawaban sebelum waktu habis.";

    enableOptions();

    const currentQuestion = questions[index];

    questionNumber.innerHTML =
        "Soal " + (index + 1) + " dari " + questions.length;

    questionText.innerHTML =
        escapeHtml(currentQuestion.question_text);

    optionA.innerHTML =
        "A. " + escapeHtml(currentQuestion.option_a);

    optionB.innerHTML =
        "B. " + escapeHtml(currentQuestion.option_b);

    optionC.innerHTML =
        "C. " + escapeHtml(currentQuestion.option_c);

    optionD.innerHTML =
        "D. " + escapeHtml(currentQuestion.option_d);

    timer = setInterval(function () {
        timeLeft--;
        timerText.innerHTML = timeLeft;

        if (timeLeft <= 3) {
            timerText.style.color = "#ef4444";
        } else {
            timerText.style.color = "#22c55e";
        }

        if (timeLeft <= 0) {
            clearInterval(timer);

            if (!answered) {
                submitAnswer(null);
            }
        }
    }, 1000);
}

function checkAnswer(selectedAnswer) {
    if (answered || gameEnded) {
        return;
    }

    submitAnswer(selectedAnswer);
}

function submitAnswer(selectedAnswer) {
    if (answered || gameEnded) {
        return;
    }

    answered = true;

    clearInterval(timer);
    disableOptions();

    resultBox.dataset.answerShown = "false";
    resultBox.style.color = "#22d3ee";
    resultBox.innerHTML =
        "Jawaban dikirim. Server sedang menghitung skor...";

    if (socket.readyState !== WebSocket.OPEN) {
        resultBox.style.color = "#f87171";
        resultBox.innerHTML =
            "Jawaban gagal dikirim karena koneksi terputus.";

        return;
    }

    socket.send(JSON.stringify({
        type: "answer",
        selected_answer: selectedAnswer
    }));
}

function handleAnswerResult(data) {
    const responseTime =
        Number(data.response_time || 0);

    score =
        Number(data.total_score || 0);

    scoreText.innerHTML = score;
    totalResponseTime += responseTime;

    resultBox.dataset.answerShown = "true";

    if (data.is_correct) {
        correctCount++;

        resultBox.style.color = "#22c55e";
        resultBox.innerHTML =
            "Jawaban benar! Waktu: " +
            responseTime.toFixed(2) +
            " detik. +" +
            Number(data.points || 0) +
            " poin. Menunggu pemain lain...";

        return;
    }

    if (data.is_timeout) {
        resultBox.style.color = "#f87171";
        resultBox.innerHTML =
            "Waktu habis! Kamu tidak mendapatkan poin. " +
            "Jawaban benar adalah " +
            escapeHtml(data.correct_answer) +
            ". Menunggu pemain lain...";

        return;
    }

    resultBox.style.color = "#f87171";
    resultBox.innerHTML =
        "Jawaban salah! Jawaban benar adalah " +
        escapeHtml(data.correct_answer) +
        ". Menunggu pemain lain...";
}

function updateScoreboard(players) {
    if (!players || players.length === 0) {
        playersScore.innerHTML =
            '<div class="empty">Belum ada pemain.</div>';

        return;
    }

    players.sort(function (a, b) {
        return b.score - a.score;
    });

    playersScore.innerHTML = "";

    players.forEach(function (player, index) {
        const status = player.answered
            ? '<div class="answered">Sudah menjawab</div>'
            : '<div class="waiting">Belum menjawab</div>';

        playersScore.innerHTML += `
            <div class="player-rank">
                <div class="name">
                    ${index + 1}. ${escapeHtml(player.name)}
                </div>

                <div class="score">
                    Skor: ${player.score}
                </div>

                ${status}
            </div>
        `;
    });
}

function showFinalResult(players) {
    const totalQuestions = questions.length;

    const averageResponseTime =
        totalQuestions > 0
            ? totalResponseTime / totalQuestions
            : 0;

    const accuracy =
        totalQuestions > 0
            ? (correctCount / totalQuestions) * 100
            : 0;

    let finalRanking = "";

    if (players && players.length > 0) {
        players.sort(function (a, b) {
            return b.score - a.score;
        });

        players.forEach(function (player, index) {
            finalRanking += `
                <p>
                    <strong>
                        ${index + 1}. ${escapeHtml(player.name)}
                    </strong>
                    - ${player.score} poin
                </p>
            `;
        });
    }

    gameBox.innerHTML = `
        <div class="final-score">

            <div class="badge">GAME OVER</div>

            <h2>Permainan Selesai!</h2>

            <div class="final-card">
                <h3>Ranking Akhir</h3>
                ${finalRanking}
            </div>

            <div class="final-card">
                <p>
                    Pemain Kamu:
                    <strong>${escapeHtml(playerName)}</strong>
                </p>

                <p>
                    Skor Kamu:
                    <strong>${score}</strong>
                </p>

                <p>
                    Jawaban Benar:
                    <strong>${correctCount}</strong>
                    dari ${totalQuestions}
                </p>

                <p>
                    Akurasi:
                    <strong>${accuracy.toFixed(2)}%</strong>
                </p>

                <p>
                    Rata-rata Waktu Respon:
                    <strong>
                        ${averageResponseTime.toFixed(2)} detik
                    </strong>
                </p>
            </div>

            <p id="saveStatus">
                Menyimpan hasil permainan...
            </p>

            <a
                class="restart-btn"
                href="room.php?player_name=${encodeURIComponent(playerName)}&role=player"
            >
                Kembali ke Room
            </a>

        </div>
    `;

    saveResult(averageResponseTime);
}

function saveResult(averageResponseTime) {
    fetch("save_result.php", {
        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({
            player_name: playerName,
            score: score,
            total_correct: correctCount,
            total_questions: questions.length,
            average_response_time: averageResponseTime
        })
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        const saveStatus =
            document.getElementById("saveStatus");

        if (!saveStatus) {
            return;
        }

        if (data.success) {
            saveStatus.style.color = "#22c55e";
            saveStatus.innerHTML =
                "Hasil permainan berhasil disimpan ke database.";
        } else {
            saveStatus.style.color = "#f87171";
            saveStatus.innerHTML =
                "Gagal menyimpan hasil: " +
                escapeHtml(data.message);
        }
    })
    .catch(function (error) {
        const saveStatus =
            document.getElementById("saveStatus");

        if (saveStatus) {
            saveStatus.style.color = "#f87171";
            saveStatus.innerHTML =
                "Terjadi error saat menyimpan hasil.";
        }

        console.error(error);
    });
}

function disableOptions() {
    optionA.disabled = true;
    optionB.disabled = true;
    optionC.disabled = true;
    optionD.disabled = true;
}

function enableOptions() {
    optionA.disabled = false;
    optionB.disabled = false;
    optionC.disabled = false;
    optionD.disabled = false;
}

function escapeHtml(text) {
    const div = document.createElement("div");

    div.textContent = String(text ?? "");

    return div.innerHTML;
}

if (questions.length === 0) {
    gameBox.innerHTML =
        "<p>Belum ada soal di database.</p>";
}
</script>

</body>
</html>
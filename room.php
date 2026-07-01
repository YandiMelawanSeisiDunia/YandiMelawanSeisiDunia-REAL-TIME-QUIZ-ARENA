<?php
$playerName = $_GET["player_name"] ?? "Pemain";
$playerRole = $_GET["role"] ?? "player";
$adminPassword = $_GET["admin_password"] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Room Real-Time - Quiz Arena</title>

<style>
*{box-sizing:border-box}

body{
    margin:0;
    height:100vh;
    overflow:hidden;
    font-family:Arial,sans-serif;
    background:
        radial-gradient(circle at top left,rgba(34,211,238,.18),transparent 32%),
        radial-gradient(circle at bottom right,rgba(37,99,235,.22),transparent 35%),
        #0f172a;
    color:#f8fafc;
    padding:12px
}

.app-layout{
    height:calc(100vh - 24px);
    display:grid;
    grid-template-columns:300px 1fr 340px;
    gap:12px
}

.panel{
    background:rgba(30,41,59,.92);
    border:1px solid rgba(148,163,184,.2);
    border-radius:18px;
    padding:16px;
    box-shadow:
        0 18px 45px rgba(0,0,0,.38),
        0 0 25px rgba(34,211,238,.08);
    backdrop-filter:blur(10px);
    overflow:hidden
}

h1,h2,h3{
    margin-top:0;
    text-align:center
}

h1{
    font-size:22px;
    margin-bottom:4px
}

h2{
    font-size:22px;
    color:#22d3ee;
    margin-bottom:10px
}

h3{
    color:#e2e8f0;
    margin:6px 0 8px;
    font-size:16px
}

.accent{
    color:#22d3ee
}

.subtitle{
    text-align:center;
    color:#cbd5e1;
    font-size:12px;
    line-height:1.4;
    margin-bottom:8px
}

.status,
.room-info,
.player-name,
.warning{
    padding:8px;
    border-radius:10px;
    margin-bottom:8px;
    text-align:center;
    font-weight:bold;
    font-size:12px;
    line-height:1.35
}

.status{
    background:rgba(250,204,21,.12);
    color:#facc15;
    border:1px solid rgba(250,204,21,.25)
}

.room-info{
    background:rgba(34,211,238,.1);
    color:#22d3ee;
    border:1px solid rgba(34,211,238,.25)
}

.player-name{
    background:rgba(15,23,42,.78);
    color:#f8fafc;
    border:1px solid rgba(148,163,184,.18)
}

.warning{
    background:rgba(34,211,238,.1);
    color:#22d3ee;
    border:1px solid rgba(34,211,238,.22)
}

.left-panel{
    display:flex;
    flex-direction:column
}

.players-list{
    flex:1;
    min-height:85px;
    max-height:190px;
    overflow-y:auto;
    margin:0 0 6px;
    padding-right:4px
}

.player-item{
    padding:8px;
    background:rgba(15,23,42,.7);
    border:1px solid rgba(148,163,184,.16);
    border-left:5px solid #22d3ee;
    border-radius:10px;
    margin-bottom:6px;
    font-weight:bold;
    font-size:13px;
    color:#e2e8f0
}

.host-badge{
    display:inline-block;
    margin-left:6px;
    padding:2px 7px;
    border-radius:999px;
    background:linear-gradient(135deg,#2563eb,#22d3ee);
    color:white;
    font-size:10px
}

.btn{
    width:100%;
    margin-top:7px;
    padding:10px;
    border:none;
    border-radius:10px;
    color:white;
    font-size:13px;
    font-weight:bold;
    cursor:pointer
}

.start-btn{
    background:linear-gradient(135deg,#2563eb,#22d3ee)
}

.next-btn{
    background:linear-gradient(135deg,#16a34a,#22c55e);
    display:none
}

.reset-btn{
    background:linear-gradient(135deg,#dc2626,#ef4444)
}

.btn:disabled{
    background:#64748b;
    cursor:not-allowed
}

.menu-links{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:6px;
    margin-top:7px
}

.small-link{
    display:block;
    padding:8px;
    background:rgba(15,23,42,.75);
    color:#e2e8f0;
    border:1px solid rgba(148,163,184,.22);
    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
    font-size:12px;
    text-align:center
}

.small-link:hover{
    color:#22d3ee;
    border-color:#22d3ee
}

.danger-link{
    color:#fca5a5;
    border-color:rgba(239,68,68,.3)
}

.back-btn{
    display:block;
    margin-top:7px;
    padding:9px;
    background:rgba(250,204,21,.95);
    color:#111827;
    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
    font-size:13px;
    text-align:center
}

.empty{
    text-align:center;
    color:#94a3b8;
    padding:14px;
    font-size:13px
}

.monitor-main{
    display:flex;
    flex-direction:column;
    min-height:0
}

.monitor-header{
    text-align:center;
    margin-bottom:10px
}

.monitor-header .label{
    display:inline-block;
    padding:5px 11px;
    border-radius:999px;
    background:rgba(34,211,238,.11);
    border:1px solid rgba(34,211,238,.3);
    color:#22d3ee;
    font-weight:bold;
    font-size:11px;
    letter-spacing:1px;
    margin-bottom:7px
}

.monitor-status{
    padding:12px;
    border-radius:14px;
    background:linear-gradient(
        135deg,
        rgba(37,99,235,.95),
        rgba(34,211,238,.8)
    );
    color:white;
    font-weight:bold;
    text-align:center;
    margin-bottom:10px;
    font-size:15px
}

.monitor-question{
    padding:12px;
    border-radius:14px;
    background:rgba(15,23,42,.8);
    color:#facc15;
    border:1px solid rgba(250,204,21,.22);
    font-weight:bold;
    text-align:center;
    margin-bottom:10px;
    font-size:15px
}

.monitor-scores{
    flex:1;
    overflow-y:auto;
    padding-right:4px
}

.monitor-score-item{
    background:rgba(15,23,42,.72);
    border:1px solid rgba(148,163,184,.16);
    border-left:6px solid #22d3ee;
    padding:11px;
    border-radius:13px;
    margin-bottom:8px;
    font-weight:bold
}

.monitor-score-name{
    font-size:15px;
    color:#f8fafc;
    margin-bottom:5px
}

.monitor-score-value{
    color:#facc15;
    margin-bottom:4px
}

.monitor-answered{
    color:#22c55e;
    font-size:12px
}

.monitor-waiting{
    color:#94a3b8;
    font-size:12px
}

.chat-panel{
    display:flex;
    flex-direction:column;
    min-height:0
}

.chat-messages{
    flex:1;
    overflow-y:auto;
    background:rgba(15,23,42,.7);
    border:1px solid rgba(148,163,184,.15);
    border-radius:16px;
    padding:12px;
    margin-bottom:10px
}

.chat-message{
    background:rgba(30,41,59,.95);
    border:1px solid rgba(148,163,184,.16);
    padding:8px 10px;
    border-radius:12px;
    margin-bottom:8px;
    font-size:13px
}

.chat-message.me{
    background:rgba(34,211,238,.1);
    border-color:rgba(34,211,238,.22)
}

.chat-name{
    font-weight:bold;
    color:#22d3ee;
    margin-bottom:4px;
    font-size:13px
}

.chat-text{
    color:#e2e8f0;
    line-height:1.35;
    word-wrap:break-word;
    font-size:13px
}

.chat-time{
    font-size:10px;
    color:#94a3b8;
    margin-top:5px;
    text-align:right
}

.system-chat{
    text-align:center;
    color:#fde68a;
    font-size:13px;
    margin-bottom:8px;
    background:rgba(250,204,21,.1);
    border:1px solid rgba(250,204,21,.16);
    padding:8px 10px;
    border-radius:12px
}

.chat-form{
    display:flex;
    gap:8px
}

.chat-form input{
    flex:1;
    padding:10px;
    border:1px solid rgba(148,163,184,.22);
    border-radius:12px;
    font-size:13px;
    background:#0f172a;
    color:#f8fafc;
    outline:none
}

.chat-form button{
    padding:10px 14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#2563eb,#22d3ee);
    color:white;
    font-weight:bold;
    cursor:pointer
}

@media(max-width:1100px){
    body{
        height:auto;
        overflow:auto
    }

    .app-layout{
        height:auto;
        grid-template-columns:1fr
    }

    .panel{
        overflow-y:visible
    }

    .chat-messages{
        height:320px
    }
}
</style>
</head>

<body>

<div class="app-layout">

    <div class="panel left-panel">

        <h1>
            Real-Time <span class="accent">Room</span>
        </h1>

        <div class="status" id="statusBox">
            Menghubungkan ke WebSocket server...
        </div>

        <div class="room-info" id="roomInfo">
            Jumlah orang di room: 0
        </div>

        <div class="player-name" id="myInfo">
            Kamu masuk sebagai:
            <?= htmlspecialchars($playerName); ?>
        </div>

        <h3>Daftar Room</h3>

        <div class="players-list" id="playersList">
            <div class="empty">Belum ada pemain.</div>
        </div>

        <button
            class="btn start-btn"
            id="startBtn"
            onclick="startGame()"
            disabled
        >
            Menunggu Host...
        </button>

        <button
            class="btn next-btn"
            id="nextBtn"
            onclick="nextQuestion()"
        >
            Lanjut Soal
        </button>

        <button
            class="btn reset-btn"
            id="resetBtn"
            onclick="resetRoom()"
            disabled
        >
            Reset Room
        </button>

        <div class="menu-links">

            <a
                class="small-link"
                href="leaderboard.php"
                onclick="rememberCurrentPage()"
            >
                Leaderboard
            </a>

            <a
                class="small-link"
                href="statistics.php"
                onclick="rememberCurrentPage()"
            >
                Statistik
            </a>

            <a
                class="small-link danger-link"
                href="clear_data.php"
                onclick="rememberCurrentPage()"
            >
                Hapus Data
            </a>

            <a
                class="small-link"
                href="index.php"
            >
                Menu
            </a>

        </div>

    </div>

    <div class="panel monitor-main">

        <div class="monitor-header">
            <div class="label">
                LIVE HOST MONITOR
            </div>

            <h2>Monitor Game</h2>
        </div>

        <div class="monitor-status" id="monitorStatus">
            Game belum dimulai.
        </div>

        <div class="monitor-question" id="monitorQuestion">
            Soal aktif: -
        </div>

        <div class="monitor-scores" id="monitorScores">
            <div class="empty">
                Belum ada pemain yang masuk game.
            </div>
        </div>

    </div>

    <div class="panel chat-panel">

        <h2>Chat Room</h2>

        <div class="chat-messages" id="chatMessages">
            <div class="system-chat"></div>
        </div>

        <form
            class="chat-form"
            onsubmit="sendChat(event)"
        >
            <input
                type="text"
                id="chatInput"
                placeholder="Ketik pesan..."
                maxlength="200"
                autocomplete="off"
            >

            <button type="submit">
                Kirim
            </button>
        </form>

    </div>

</div>

<script>
const playerName =
    <?= json_encode($playerName); ?>;

const playerRole =
    <?= json_encode($playerRole); ?>;

const adminPassword =
    <?= json_encode($adminPassword); ?>;

let myId = null;
let isAdmin = false;
let gameStarted = false;
let regularPlayers = 0;

const statusBox =
    document.getElementById("statusBox");

const roomInfo =
    document.getElementById("roomInfo");

const myInfo =
    document.getElementById("myInfo");

const playersList =
    document.getElementById("playersList");

const startBtn =
    document.getElementById("startBtn");

const nextBtn =
    document.getElementById("nextBtn");

const resetBtn =
    document.getElementById("resetBtn");

const chatMessages =
    document.getElementById("chatMessages");

const chatInput =
    document.getElementById("chatInput");

const monitorStatus =
    document.getElementById("monitorStatus");

const monitorQuestion =
    document.getElementById("monitorQuestion");

const monitorScores =
    document.getElementById("monitorScores");

const socket = new WebSocket(
    "ws://" + window.location.hostname + ":8080"
);

socket.onopen = function () {
    statusBox.innerHTML =
        "Terhubung ke WebSocket server.";

    statusBox.style.background =
        "rgba(34,197,94,.12)";

    statusBox.style.color =
        "#22c55e";

    statusBox.style.borderColor =
        "rgba(34,197,94,.25)";

    socket.send(JSON.stringify({
        type: "join",
        name: playerName,
        role: playerRole,
        admin_password: adminPassword
    }));
};

socket.onmessage = function (event) {
    const data = JSON.parse(event.data);

    console.log(data);

    if (data.type === "join_error") {
        alert(data.message);

        statusBox.innerHTML =
            data.message;

        statusBox.style.background =
            "rgba(239,68,68,.12)";

        statusBox.style.color =
            "#f87171";

        statusBox.style.borderColor =
            "rgba(239,68,68,.25)";

        return;
    }

    if (data.type === "start_error") {
        alert(data.message);

        monitorStatus.innerHTML =
            data.message;

        return;
    }

    if (data.type === "your_id") {
        myId = data.id;
        isAdmin = data.is_admin;

        if (isAdmin) {
            myInfo.innerHTML =
                "Kamu masuk sebagai: " +
                escapeHtml(playerName) +
                " (HOST)";

            startBtn.disabled = false;
            startBtn.innerHTML = "Mulai Game";

            resetBtn.disabled = false;
        } else {
            myInfo.innerHTML =
                "Kamu masuk sebagai: " +
                escapeHtml(playerName) +
                " (Pemain)";

            startBtn.disabled = true;
            startBtn.innerHTML =
                "Menunggu Host...";

            resetBtn.disabled = true;
        }
    }

    if (data.type === "players") {
        regularPlayers =
            Number(data.regular_players ?? 0);

        roomInfo.innerHTML =
            "Jumlah orang di room: " +
            data.total_players;

        playersList.innerHTML = "";

        if (
            !data.players ||
            data.players.length === 0
        ) {
            playersList.innerHTML =
                '<div class="empty">' +
                'Belum ada pemain.' +
                '</div>';
        } else {
            data.players.forEach(
                function (player) {
                    playersList.innerHTML += `
                        <div class="player-item">
                            ${escapeHtml(player.name)}
                            ${
                                player.is_admin
                                    ? '<span class="host-badge">HOST</span>'
                                    : ''
                            }
                        </div>
                    `;
                }
            );
        }

        if (isAdmin && !gameStarted) {
            if (regularPlayers >= 2) {
                startBtn.disabled = false;
                startBtn.innerHTML = "Mulai Game";
            } else {
                startBtn.disabled = false;
                startBtn.innerHTML =
                    "Mulai Game (" +
                    regularPlayers +
                    "/2 Pemain)";
            }
        }
    }

    if (data.type === "system_message") {
        chatMessages.innerHTML += `
            <div class="system-chat">
                ${escapeHtml(data.message)}
            </div>
        `;

        chatMessages.scrollTop =
            chatMessages.scrollHeight;
    }

    if (data.type === "chat_message") {
        chatMessages.innerHTML += `
            <div class="chat-message ${
                data.name === playerName
                    ? "me"
                    : ""
            }">
                <div class="chat-name">
                    ${escapeHtml(data.name)}
                    ${
                        data.is_admin
                            ? "(HOST)"
                            : ""
                    }
                </div>

                <div class="chat-text">
                    ${escapeHtml(data.message)}
                </div>

                <div class="chat-time">
                    ${escapeHtml(data.time)}
                </div>
            </div>
        `;

        chatMessages.scrollTop =
            chatMessages.scrollHeight;
    }

    if (data.type === "start_game") {
        gameStarted = true;

        monitorStatus.innerHTML =
            "Game sedang berjalan.";

        monitorQuestion.innerHTML =
            "Game ID: " + data.game_id;

        if (isAdmin) {
            nextBtn.style.display =
                "block";

            startBtn.disabled = true;

            startBtn.innerHTML =
                "Game Berjalan";
        } else {
            window.location.href =
                "game.php?player_name=" +
                encodeURIComponent(playerName) +
                "&game_id=" +
                encodeURIComponent(data.game_id);
        }
    }

    if (data.type === "game_state") {
        if (
            typeof data.game_started ===
            "boolean"
        ) {
            gameStarted =
                data.game_started;
        }

        if (gameStarted) {
            monitorStatus.innerHTML =
                "Game sedang berjalan.";

            monitorQuestion.innerHTML =
                "Soal aktif: " +
                (
                    data.current_question_index +
                    1
                );
        } else {
            monitorStatus.innerHTML =
                "Game belum dimulai.";

            monitorQuestion.innerHTML =
                "Soal aktif: -";
        }

        updateMonitorScores(data.players);
    }

    if (data.type === "round_finished") {
        monitorStatus.innerHTML =
            "Semua pemain sudah menjawab. " +
            "Host dapat lanjut ke soal berikutnya.";

        updateMonitorScores(data.players);
    }

    if (data.type === "new_question") {
        gameStarted = true;

        monitorStatus.innerHTML =
            "Soal berikutnya dimulai.";

        monitorQuestion.innerHTML =
            "Soal aktif: " +
            (
                data.current_question_index +
                1
            );

        updateMonitorScores(data.players);
    }

    if (data.type === "game_over") {
        gameStarted = false;

        monitorStatus.innerHTML =
            "Game selesai.";

        monitorQuestion.innerHTML =
            "Soal aktif: -";

        nextBtn.style.display =
            "none";

        updateMonitorScores(data.players);
    }

    if (data.type === "room_reset") {
        gameStarted = false;

        alert(data.message);

        monitorStatus.innerHTML =
            "Game belum dimulai.";

        monitorQuestion.innerHTML =
            "Soal aktif: -";

        monitorScores.innerHTML =
            '<div class="empty">' +
            'Belum ada pemain yang masuk game.' +
            '</div>';

        nextBtn.style.display =
            "none";

        if (isAdmin) {
            startBtn.disabled = false;

            if (regularPlayers >= 2) {
                startBtn.innerHTML =
                    "Mulai Game";
            } else {
                startBtn.innerHTML =
                    "Mulai Game (" +
                    regularPlayers +
                    "/2 Pemain)";
            }

            resetBtn.disabled = false;
        } else {
            startBtn.disabled = true;
            startBtn.innerHTML =
                "Menunggu Host...";

            resetBtn.disabled = true;
        }
    }
};

socket.onerror = function () {
    statusBox.innerHTML =
        "Gagal terhubung ke WebSocket server.";

    statusBox.style.background =
        "rgba(239,68,68,.12)";

    statusBox.style.color =
        "#f87171";

    statusBox.style.borderColor =
        "rgba(239,68,68,.25)";
};

socket.onclose = function () {
    statusBox.innerHTML =
        "Koneksi WebSocket terputus.";

    statusBox.style.background =
        "rgba(239,68,68,.12)";

    statusBox.style.color =
        "#f87171";

    statusBox.style.borderColor =
        "rgba(239,68,68,.25)";
};

function startGame() {
    if (
        socket.readyState !==
        WebSocket.OPEN
    ) {
        alert(
            "WebSocket belum terhubung."
        );

        return;
    }

    socket.send(JSON.stringify({
        type: "start_game"
    }));
}

function resetRoom() {
    if (
        socket.readyState !==
        WebSocket.OPEN
    ) {
        alert(
            "WebSocket belum terhubung."
        );

        return;
    }

    if (
        confirm(
            "Yakin ingin reset room?"
        )
    ) {
        socket.send(JSON.stringify({
            type: "reset_room"
        }));
    }
}

function nextQuestion() {
    if (
        socket.readyState !==
        WebSocket.OPEN
    ) {
        alert(
            "WebSocket belum terhubung."
        );

        return;
    }

    socket.send(JSON.stringify({
        type: "next_question"
    }));
}

function sendChat(event) {
    event.preventDefault();

    const message =
        chatInput.value.trim();

    if (message === "") {
        return;
    }

    if (
        socket.readyState !==
        WebSocket.OPEN
    ) {
        alert(
            "WebSocket belum terhubung."
        );

        return;
    }

    socket.send(JSON.stringify({
        type: "chat_message",
        message: message
    }));

    chatInput.value = "";
}

function rememberCurrentPage() {
    sessionStorage.setItem(
        "quiz_previous_page",
        window.location.href
    );
}

function updateMonitorScores(players) {
    if (
        !players ||
        players.length === 0
    ) {
        monitorScores.innerHTML =
            '<div class="empty">' +
            'Belum ada pemain yang masuk game.' +
            '</div>';

        return;
    }

    players.sort(function (a, b) {
        return b.score - a.score;
    });

    monitorScores.innerHTML = "";

    players.forEach(function (player) {
        monitorScores.innerHTML += `
            <div class="monitor-score-item">

                <div class="monitor-score-name">
                    ${escapeHtml(player.name)}
                </div>

                <div class="monitor-score-value">
                    Skor: ${player.score}
                </div>

                <div class="${
                    player.answered
                        ? "monitor-answered"
                        : "monitor-waiting"
                }">
                    ${
                        player.answered
                            ? "Sudah menjawab"
                            : "Belum menjawab"
                    }
                </div>

            </div>
        `;
    });
}

function escapeHtml(text) {
    const div =
        document.createElement("div");

    div.textContent =
        String(text ?? "");

    return div.innerHTML;
}
</script>

</body>
</html>
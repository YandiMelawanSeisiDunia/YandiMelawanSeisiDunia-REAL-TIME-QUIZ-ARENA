<?php
require_once "db.php";

$totalGames = $pdo
    ->query("
        SELECT COUNT(*) AS total_games
        FROM game_results
    ")
    ->fetch(PDO::FETCH_ASSOC)["total_games"];

$totalUniquePlayers = $pdo
    ->query("
        SELECT
            COUNT(DISTINCT players.player_name)
            AS total_unique_players
        FROM game_results
        JOIN players
            ON game_results.player_id = players.player_id
    ")
    ->fetch(PDO::FETCH_ASSOC)["total_unique_players"];

$summary = $pdo
    ->query("
        SELECT
            SUM(score) AS total_score_all,

            AVG(score) AS average_score_per_game,

            CASE
                WHEN SUM(total_questions) > 0
                THEN (
                    SUM(total_correct) /
                    SUM(total_questions)
                ) * 100
                ELSE 0
            END AS overall_accuracy,

            CASE
                WHEN SUM(total_questions) > 0
                THEN SUM(
                    average_response_time *
                    total_questions
                ) / SUM(total_questions)
                ELSE 0
            END AS overall_average_response_time

        FROM game_results
    ")
    ->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<title>
    Statistik - Real-Time Quiz Arena
</title>

<style>
*{
    box-sizing:border-box
}

body{
    margin:0;
    min-height:100vh;
    font-family:Arial,sans-serif;
    background:
        radial-gradient(
            circle at top left,
            rgba(34,211,238,.18),
            transparent 32%
        ),
        radial-gradient(
            circle at bottom right,
            rgba(37,99,235,.22),
            transparent 35%
        ),
        #0f172a;
    color:#f8fafc;
    padding:35px
}

.container{
    max-width:1180px;
    margin:auto
}

.header{
    text-align:center;
    margin-bottom:30px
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

h1{
    margin:0;
    font-size:36px
}

h1 span{
    color:#22d3ee
}

.subtitle{
    color:#cbd5e1;
    margin-top:12px;
    line-height:1.5
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
    margin-bottom:28px
}

.stat-card{
    background:rgba(30,41,59,.92);
    border:1px solid rgba(148,163,184,.2);
    border-radius:20px;
    padding:24px;
    text-align:center;
    box-shadow:
        0 18px 45px rgba(0,0,0,.34),
        0 0 25px rgba(34,211,238,.07);
    backdrop-filter:blur(10px)
}

.stat-card .label{
    color:#cbd5e1;
    font-size:14px;
    font-weight:bold;
    margin-bottom:12px
}

.stat-card .value{
    color:#22d3ee;
    font-size:32px;
    font-weight:bold
}

.stat-card.score .value{
    color:#facc15
}

.stat-card.accuracy .value{
    color:#22c55e
}

.stat-card.response .value{
    color:#38bdf8
}

.nav-buttons{
    display:flex;
    justify-content:center;
    gap:14px;
    margin-top:24px;
    flex-wrap:wrap
}

.btn{
    display:inline-block;
    padding:13px 20px;
    border-radius:12px;
    text-decoration:none;
    font-weight:bold;
    transition:.2s;
    border:none;
    cursor:pointer;
    font-size:15px
}

.btn-primary{
    background:
        linear-gradient(
            135deg,
            #2563eb,
            #22d3ee
        );
    color:white;
    box-shadow:
        0 10px 24px rgba(37,99,235,.28)
}

.btn-secondary{
    background:rgba(15,23,42,.75);
    color:#e2e8f0;
    border:1px solid rgba(148,163,184,.22)
}

.btn:hover{
    transform:translateY(-1px)
}

@media(max-width:900px){
    .stats-grid{
        grid-template-columns:repeat(2,1fr)
    }
}

@media(max-width:600px){
    body{
        padding:20px
    }

    .stats-grid{
        grid-template-columns:1fr
    }

    h1{
        font-size:30px
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">

        <div class="badge">
            ACCUMULATED PERFORMANCE DASHBOARD
        </div>

        <h1>
            Dashboard <span>Statistik</span>
        </h1>

        <p class="subtitle">
            Statistik dihitung dari akumulasi
            seluruh permainan.
        </p>

    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="label">
                Total Data Game
            </div>

            <div class="value">
                <?= (int) ($totalGames ?: 0); ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="label">
                Total Pemain Unik
            </div>

            <div class="value">
                <?= (int) ($totalUniquePlayers ?: 0); ?>
            </div>
        </div>

        <div class="stat-card score">
            <div class="label">
                Total Semua Skor
            </div>

            <div class="value">
                <?=
                !empty($summary["total_score_all"])
                    ? number_format(
                        (float) $summary["total_score_all"],
                        0
                    )
                    : "0";
                ?>
            </div>
        </div>

        <div class="stat-card score">
            <div class="label">
                Rata-rata Skor per Game
            </div>

            <div class="value">
                <?=
                !empty($summary["average_score_per_game"])
                    ? number_format(
                        (float) $summary["average_score_per_game"],
                        2
                    )
                    : "0";
                ?>
            </div>
        </div>

        <div class="stat-card accuracy">
            <div class="label">
                Akurasi Keseluruhan
            </div>

            <div class="value">
                <?=
                !empty($summary["overall_accuracy"])
                    ? number_format(
                        (float) $summary["overall_accuracy"],
                        2
                    )
                    : "0";
                ?>%
            </div>
        </div>

        <div class="stat-card response">
            <div class="label">
                Rata-rata Respon Keseluruhan
            </div>

            <div class="value">
                <?=
                !empty(
                    $summary[
                        "overall_average_response_time"
                    ]
                )
                    ? number_format(
                        (float) $summary[
                            "overall_average_response_time"
                        ],
                        2
                    )
                    : "0";
                ?>s
            </div>
        </div>

    </div>

    <div class="nav-buttons">

        <button
            type="button"
            onclick="goBack()"
            class="btn btn-primary"
        >
            Kembali
        </button>

        <a
            href="leaderboard.php"
            class="btn btn-secondary"
            onclick="rememberCurrentPage()"
        >
            Leaderboard
        </a>

    </div>

</div>

<script>
const NAVIGATION_STACK_KEY =
    "quiz_navigation_stack";

const PREVIOUS_PAGE_KEY =
    "quiz_previous_page";


function getNavigationStack() {
    try {
        const savedStack =
            sessionStorage.getItem(
                NAVIGATION_STACK_KEY
            );

        if (!savedStack) {
            return [];
        }

        const parsedStack =
            JSON.parse(savedStack);

        return Array.isArray(parsedStack)
            ? parsedStack
            : [];

    } catch (error) {
        console.error(
            "Gagal membaca riwayat navigasi:",
            error
        );

        return [];
    }
}


function saveNavigationStack(stack) {
    sessionStorage.setItem(
        NAVIGATION_STACK_KEY,
        JSON.stringify(stack)
    );
}


function rememberCurrentPage() {
    const currentPage =
        window.location.href;

    let stack =
        getNavigationStack();

    /*
     * Jika halaman statistik dibuka langsung
     * dari room, ambil alamat room yang sudah
     * disimpan oleh room.php.
     */
    if (stack.length === 0) {
        const previousPage =
            sessionStorage.getItem(
                PREVIOUS_PAGE_KEY
            );

        if (
            previousPage &&
            previousPage !== currentPage
        ) {
            stack.push(previousPage);

            sessionStorage.removeItem(
                PREVIOUS_PAGE_KEY
            );
        }
    }

    /*
     * Menyimpan halaman statistik agar tombol
     * kembali dari leaderboard dapat kembali
     * menuju halaman statistik.
     */
    if (
        stack.length === 0 ||
        stack[stack.length - 1] !== currentPage
    ) {
        stack.push(currentPage);
    }

    saveNavigationStack(stack);
}


function goBack() {
    let stack =
        getNavigationStack();

    /*
     * Prioritas pertama:
     * menggunakan riwayat navigasi internal.
     */
    if (stack.length > 0) {
        const targetPage =
            stack.pop();

        saveNavigationStack(stack);

        if (
            targetPage &&
            targetPage !== window.location.href
        ) {
            window.location.href =
                targetPage;

            return;
        }
    }

    /*
     * Prioritas kedua:
     * menggunakan alamat room yang disimpan
     * ketika tombol Statistik ditekan.
     */
    const previousPage =
        sessionStorage.getItem(
            PREVIOUS_PAGE_KEY
        );

    if (
        previousPage &&
        previousPage !== window.location.href
    ) {
        sessionStorage.removeItem(
            PREVIOUS_PAGE_KEY
        );

        window.location.href =
            previousPage;

        return;
    }

    /*
     * Fallback apabila tidak ditemukan
     * halaman sebelumnya.
     */
    window.location.href =
        "index.php";
}
</script>

</body>
</html>

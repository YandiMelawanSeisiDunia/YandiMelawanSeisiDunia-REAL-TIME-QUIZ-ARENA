<?php
require_once "db.php";

$query = $pdo->query("
    SELECT 
        players.player_name,
        COUNT(game_results.result_id) AS total_games,
        SUM(game_results.score) AS total_score,
        SUM(game_results.total_correct) AS total_correct,
        SUM(game_results.total_questions) AS total_questions,
        CASE 
            WHEN SUM(game_results.total_questions) > 0 
            THEN (
                SUM(game_results.total_correct) /
                SUM(game_results.total_questions)
            ) * 100
            ELSE 0
        END AS accuracy,
        CASE 
            WHEN SUM(game_results.total_questions) > 0 
            THEN SUM(
                game_results.average_response_time *
                game_results.total_questions
            ) / SUM(game_results.total_questions)
            ELSE 0
        END AS average_response_time,
        MAX(game_results.played_at) AS last_played
    FROM game_results
    JOIN players 
        ON game_results.player_id = players.player_id
    GROUP BY players.player_name
    ORDER BY 
        total_score DESC,
        accuracy DESC,
        average_response_time ASC
");

$results = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Leaderboard - Real-Time Quiz Arena</title>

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
    max-width:1150px;
    margin:auto
}

.header{
    text-align:center;
    margin-bottom:28px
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

.table-box{
    background:rgba(30,41,59,.92);
    border:1px solid rgba(148,163,184,.2);
    border-radius:22px;
    padding:26px;
    box-shadow:
        0 18px 45px rgba(0,0,0,.38),
        0 0 25px rgba(34,211,238,.08);
    backdrop-filter:blur(10px);
    overflow-x:auto
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:950px
}

th{
    background:rgba(15,23,42,.95);
    color:#22d3ee;
    padding:15px 12px;
    font-size:14px;
    text-transform:uppercase;
    letter-spacing:.6px;
    border-bottom:1px solid rgba(34,211,238,.25)
}

td{
    padding:15px 12px;
    text-align:center;
    border-bottom:1px solid rgba(148,163,184,.12);
    color:#e2e8f0;
    font-weight:bold
}

tr:hover td{
    background:rgba(34,211,238,.06)
}

.rank{
    font-size:18px;
    color:#22d3ee
}

.rank-one{
    color:#facc15;
    font-size:22px
}

.score{
    color:#facc15
}

.accuracy{
    color:#22c55e
}

.response{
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
    background:linear-gradient(135deg,#2563eb,#22d3ee);
    color:white;
    box-shadow:0 10px 24px rgba(37,99,235,.28)
}

.btn-secondary{
    background:rgba(15,23,42,.75);
    color:#e2e8f0;
    border:1px solid rgba(148,163,184,.22)
}

.btn:hover{
    transform:translateY(-1px)
}

.empty{
    text-align:center;
    color:#94a3b8;
    padding:40px;
    font-size:18px;
    box-shadow:
        0 18px 45px rgba(0,0,0,.38),
        0 0 25px rgba(34,211,238,.08);
    border-radius:22px;
    background:rgba(30,41,59,.92);
    border:1px solid rgba(148,163,184,.2)
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="badge">
            ACCUMULATED RANKING
        </div>

        <h1>
            Leaderboard <span>Arena</span>
        </h1>

        <p class="subtitle">
            Ranking pemain dihitung berdasarkan akumulasi seluruh
            permainan. Jika pemain bermain beberapa kali dengan nama
            yang sama, skor akan dijumlahkan.
        </p>
    </div>

    <?php if (count($results) > 0): ?>

        <div class="table-box">

            <table>
                <tr>
                    <th>Rank</th>
                    <th>Nama Pemain</th>
                    <th>Total Game</th>
                    <th>Total Skor</th>
                    <th>Total Benar</th>
                    <th>Total Soal</th>
                    <th>Akurasi</th>
                    <th>Rata-rata Respon</th>
                    <th>Terakhir Bermain</th>
                </tr>

                <?php
                $rank = 1;

                foreach ($results as $row):
                ?>

                    <tr>
                        <td class="<?= $rank === 1 ? "rank-one" : "rank"; ?>">
                            <?= $rank === 1 ? "🏆" : $rank; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row["player_name"]); ?>
                        </td>

                        <td>
                            <?= (int) $row["total_games"]; ?>
                        </td>

                        <td class="score">
                            <?= (int) $row["total_score"]; ?>
                        </td>

                        <td>
                            <?= (int) $row["total_correct"]; ?>
                        </td>

                        <td>
                            <?= (int) $row["total_questions"]; ?>
                        </td>

                        <td class="accuracy">
                            <?= number_format((float) $row["accuracy"], 2); ?>%
                        </td>

                        <td class="response">
                            <?= number_format(
                                (float) $row["average_response_time"],
                                2
                            ); ?>
                            detik
                        </td>

                        <td>
                            <?= htmlspecialchars($row["last_played"]); ?>
                        </td>
                    </tr>

                <?php
                    $rank++;
                endforeach;
                ?>

            </table>

        </div>

    <?php else: ?>

        <div class="empty">
            Belum ada data permainan yang tersimpan.
        </div>

    <?php endif; ?>

    <div class="nav-buttons">

        <button
            type="button"
            onclick="goBack()"
            class="btn btn-primary"
        >
            Kembali
        </button>

        <a
            href="statistics.php"
            class="btn btn-secondary"
            onclick="rememberCurrentPage()"
        >
            Statistik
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
     * Mengambil halaman room yang sebelumnya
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
     * Menyimpan halaman leaderboard agar
     * tombol kembali dari statistik dapat
     * kembali ke leaderboard.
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
     * Prioritas pertama menggunakan stack
     * navigasi internal aplikasi.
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
     * Prioritas kedua menggunakan halaman room
     * yang disimpan oleh room.php.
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
     * Fallback apabila halaman sebelumnya
     * tidak ditemukan.
     */
    window.location.href =
        "index.php";
}
</script>

</body>
</html>

```php
<?php
require_once "db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["admin_password"] ?? "";

    if ($password === "pocongsalto") {
        try {
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

            $pdo->exec("TRUNCATE TABLE game_results");
            $pdo->exec("TRUNCATE TABLE players");

            $message =
                "Data leaderboard dan statistik berhasil dihapus.";

            $messageType = "success";

        } catch (Exception $e) {
            $message =
                "Gagal menghapus data: " .
                $e->getMessage();

            $messageType = "error";

        } finally {
            try {
                $pdo->exec(
                    "SET FOREIGN_KEY_CHECKS = 1"
                );
            } catch (Exception $e) {
                // Foreign key akan aktif kembali
                // ketika koneksi database ditutup.
            }
        }
    } else {
        $message = "Password admin salah.";
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>
        Hapus Data Uji - Real-Time Quiz Arena
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background:
                radial-gradient(
                    circle at top left,
                    rgba(34, 211, 238, 0.18),
                    transparent 32%
                ),
                radial-gradient(
                    circle at bottom right,
                    rgba(37, 99, 235, 0.22),
                    transparent 35%
                ),
                #0f172a;
            color: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .box {
            width: 450px;
            background: rgba(30, 41, 59, 0.92);
            border: 1px solid rgba(148, 163, 184, 0.20);
            border-radius: 22px;
            padding: 30px;
            text-align: center;
            box-shadow:
                0 18px 45px rgba(0, 0, 0, 0.38),
                0 0 25px rgba(34, 211, 238, 0.08);
        }

        .badge {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 999px;
            background: rgba(239, 68, 68, 0.12);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.35);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 14px;
        }

        h1 {
            color: #22d3ee;
            margin-top: 0;
        }

        p {
            color: #cbd5e1;
            line-height: 1.5;
        }

        .warning {
            background: rgba(239, 68, 68, 0.12);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.25);
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            border: 1px solid rgba(148, 163, 184, 0.3);
            background: #0f172a;
            color: #f8fafc;
            margin-bottom: 12px;
            outline: none;
        }

        input:focus {
            border-color: #22d3ee;
            box-shadow:
                0 0 0 3px rgba(34, 211, 238, 0.12);
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background:
                linear-gradient(
                    135deg,
                    #dc2626,
                    #ef4444
                );
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .message {
            margin-top: 15px;
            padding: 12px;
            border-radius: 12px;
            font-weight: bold;
        }

        .success {
            background: rgba(34, 197, 94, 0.12);
            color: #22c55e;
            border:
                1px solid rgba(34, 197, 94, 0.25);
        }

        .error {
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border:
                1px solid rgba(239, 68, 68, 0.25);
        }

        .links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 16px;
        }

        a {
            display: block;
            padding: 11px;
            border-radius: 12px;
            background: rgba(15, 23, 42, 0.75);
            color: #e2e8f0;
            border:
                1px solid rgba(148, 163, 184, 0.22);
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        a:hover {
            color: #22d3ee;
            border-color: #22d3ee;
        }

        @media (max-width: 520px) {
            .box {
                width: 100%;
            }

            .links {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="box">

        <div class="badge">
            ADMIN ACTION
        </div>

        <h1>
            Hapus Data Uji
        </h1>

        <div class="warning">
            Data leaderboard dan statistik
            akan dihapus permanen.
        </div>

        <p>
            Gunakan fitur ini untuk membersihkan
            data percobaan sebelum presentasi.
            Soal di database tidak akan dihapus.
        </p>

        <form
            method="POST"
            autocomplete="off"
            onsubmit="return confirmDelete()"
        >
            <input
                type="password"
                name="admin_password"
                placeholder="Masukkan password admin"
                autocomplete="new-password"
                required
            >

            <button type="submit">
                Hapus Data Leaderboard & Statistik
            </button>
        </form>

        <?php if ($message !== ""): ?>

            <div
                class="message
                <?= htmlspecialchars($messageType); ?>"
            >
                <?= htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <div class="links">

            <a href="leaderboard.php">
                Leaderboard
            </a>

            <a href="statistics.php">
                Statistik
            </a>

            <a href="index.php">
                Menu Utama
            </a>

            <a href="clear_data.php">
                Refresh
            </a>

        </div>

    </div>

    <script>
        function confirmDelete() {
            return confirm(
                "Yakin ingin menghapus seluruh " +
                "data leaderboard dan statistik?"
            );
        }
    </script>

</body>
</html>
```

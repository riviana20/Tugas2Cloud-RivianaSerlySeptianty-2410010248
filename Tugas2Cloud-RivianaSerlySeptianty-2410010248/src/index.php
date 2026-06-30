<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 2 Cloud Computing - Riviana</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #ffe5ec;
            color: #4a4a4a;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            overflow: hidden;
            position: relative;
        }

        .falling-item {
            position: absolute;
            top: -50px;
            font-size: 1.5rem;
            user-select: none;
            pointer-events: none;
            z-index: 1;
            animation: fall linear infinite;
        }

        @keyframes fall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(105vh) rotate(360deg);
                opacity: 0.3;
            }
        }

        .f1 {
            left: 5%;
            animation-duration: 5s;
            animation-delay: 0s;
        }

        .f2 {
            left: 20%;
            animation-duration: 7s;
            animation-delay: 2s;
        }

        .f3 {
            left: 35%;
            animation-duration: 6s;
            animation-delay: 1s;
        }

        .f4 {
            left: 50%;
            animation-duration: 8s;
            animation-delay: 3s;
        }

        .f5 {
            left: 65%;
            animation-duration: 5s;
            animation-delay: 1.5s;
        }

        .f6 {
            left: 80%;
            animation-duration: 7s;
            animation-delay: 0.5s;
        }

        .f7 {
            left: 95%;
            animation-duration: 6s;
            animation-delay: 2.5s;
        }

        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 0 30px rgba(255, 101, 132, 0.5), 0 10px 25px rgba(255, 182, 193, 0.6);
            text-align: center;
            max-width: 500px;
            width: 100%;
            border: 4px dashed #ffb6c1;

            z-index: 10;
            position: relative;
            animation: cardFloat 4s ease-in-out infinite;
        }

        @keyframes cardFloat {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        h1 {
            font-family: 'Fredoka One', cursive;
            color: #ff6584;
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(255, 182, 193, 0.5);
        }

        .profile-card {
            background-color: #fff0f3;
            padding: 22px;
            border-radius: 20px;
            margin-bottom: 25px;
            border: 2px solid #ffccd5;
            border-left: 6px solid #ff85a1;
            text-align: left;
        }

        .profile-card p {
            margin: 10px 0;
            font-size: 1.15rem;
        }

        .status-badge {
            display: inline-block;
            background-color: #d8f3dc;
            color: #1b4332;
            padding: 14px 28px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            margin-top: 10px;
            border: 2px solid #b7e4c7;
        }

        .heart-icon {
            color: #ff6584;
            animation: pulse 1.2s infinite;
            display: inline-block;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
            }
        }
    </style>
</head>

<body>

    <div class="falling-item f1">🌸</div>
    <div class="falling-item f2">💖</div>
    <div class="falling-item f3">🎀</div>
    <div class="falling-item f4">🌸</div>
    <div class="falling-item f5">💝</div>
    <div class="falling-item f6">🎀</div>
    <div class="falling-item f7">🌸</div>

    <div class="container">
        <h1>Hai, Semua! <span class="heart-icon">💖</span></h1>

        <div class="profile-card">
            <p><strong>Nama:</strong> Riviana Serly Septianty</p>
            <p><strong>NPM:</strong> 2410010248</p>
            <p><strong>Mata Kuliah:</strong> Cloud Computing (TI)</p>
            <p><strong>Tugas:</strong> Tugas 2 - Docker Compose</p>
        </div>

        <?php
        $host = 'db';
        $user = 'root';
        $pass = 'rivianapinksecret';
        $dbname = 'cloud_db';

        $conn = new mysqli($host, $user, $pass, $dbname);

        if ($conn->connect_error) {
            echo "<div class='status-badge' style='background-color: #ffe5ec; color: #ff6584; border: 2px solid #ff85a1;'>
                ❌ Gagal Terhubung ke Database: " . $conn->connect_error . "
            </div>";
        } else {
            echo "<div class='status-badge'>
                ✨ Riviana Sukses Mengerjakan Tugas ✨
            </div>";
        }
        $conn->close();
        ?>
    </div>

</body>

</html>
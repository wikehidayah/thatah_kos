<?php
session_start();
session_destroy(); // Hapus semua session
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #ffb6c1, #add8e6);
            font-family: 'Comic Sans MS', cursive, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .logout-container {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 400px;
            animation: fadeIn 1s ease-in-out;
        }
        h1 {
            font-size: 28px;
            color: #ff69b4;
        }
        p {
            font-size: 18px;
            color: #333;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: linear-gradient(90deg, #ff69b4, #87cefa);
            color: white;
            padding: 10px 20px;
            border-radius: 15px;
            transition: 0.3s;
        }
        a:hover {
            background: linear-gradient(90deg, #ff1493, #4682b4);
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <h1>💖 Terima Kasih 💖</h1>
        <p>Anda telah berhasil keluar dari sistem.<br>Semoga harimu menyenangkan! 🌸</p>
        <a href="login.php">Login Kembali</a>
    </div>
</body>
</html>


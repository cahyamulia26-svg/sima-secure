<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];

$stmt = $conn->prepare(
    "SELECT * FROM users WHERE username=?"
);

$stmt->bind_param(
    "s",
    $username
);

$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

$totalUser = $conn->query(
    "SELECT COUNT(*) as total FROM users"
)->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html>
<head>

<title>SIMA Secure Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="dashboard">

    <div class="header">

        <div>
            <h1>🛡️ SIMA SECURE</h1>

            <p style="color:#00fff2;">
                OWASP ASVS Level 1 Secure Coding Project
            </p>
        </div>

        <div>

            <span style="margin-right:20px;">
                👤 <?php echo htmlspecialchars($_SESSION['user']); ?>
            </span>

            <a href="logout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </div>

    <div class="welcome">

        <h2>
            Welcome Back,
            <span style="color:#00fff2;">
                <?php echo htmlspecialchars($_SESSION['user']); ?>
            </span>
        </h2>

        <p>
            Cyber Security Monitoring Dashboard
        </p>

        <br>

        <p id="clock"></p>

    </div>

    <div style="
        margin:20px auto;
        width:250px;
        padding:20px;
        border:2px solid #00fff2;
        border-radius:20px;
        text-align:center;
        box-shadow:0 0 20px #00fff2;
    ">

        <h3>SECURITY SCORE</h3>

        <h1 style="
            color:#00fff2;
            font-size:50px;
        ">
            95
        </h1>

        <p>/100</p>

    </div>

    <div class="card" style="margin-bottom:25px;">

        <h3>👤 Profil Mahasiswa</h3>

        <br>

        <p>
            Nama :
            <?php echo htmlspecialchars($user['fullname']); ?>
        </p>

        <p>
            Username :
            <?php echo htmlspecialchars($user['username']); ?>
        </p>

        <p>
            Status :
            Aktif
        </p>

        <p>
            Tanggal Registrasi :
            <?php echo $user['created_at']; ?>
        </p>

    </div>

    <div class="card-container">

        <div class="card">
            <h3>👥 Total User</h3>
            <p>
                <?php echo $totalUser; ?>
            </p>
        </div>

        <div class="card">
            <h3>🔐 Authentication</h3>
            <p>
                Login menggunakan autentikasi aman.
            </p>
        </div>

        <div class="card">
            <h3>🔑 Password Hashing</h3>
            <p>
                Password menggunakan bcrypt.
            </p>
        </div>

        <div class="card">
            <h3>🚫 SQL Injection</h3>
            <p>
                Prepared Statement aktif.
            </p>
        </div>

        <div class="card">
            <h3>⚠️ XSS Protection</h3>
            <p>
                htmlspecialchars() diterapkan.
            </p>
        </div>

        <div class="card">
            <h3>🔒 Session Security</h3>
            <p>
                Session aktif setelah login berhasil.
            </p>
        </div>

        <div class="card">
            <h3>🛡️ Access Control</h3>
            <p>
                Dashboard tidak dapat diakses tanpa login.
            </p>
        </div>

        <div class="card">
            <h3>📚 Mata Kuliah</h3>
            <p>Keamanan Sistem Informasi</p>
            <p>Audit Sistem Informasi</p>
            <p>Data Warehouse</p>
        </div>

        <div class="card">
            <h3>🚨 Security Alert</h3>
            <p>
                Tidak ditemukan aktivitas mencurigakan.
            </p>
        </div>

        <div class="card">
            <h3>🖥️ System Status</h3>
            <p>Database : Online</p>
            <p>Server : Online</p>
            <p>Firewall : Active</p>
        </div>

        <div class="card">
            <h3>📋 Aktivitas Terakhir</h3>
            <p>Login Berhasil</p>

            <p>
                <?php
                echo date("d-m-Y H:i:s");
                ?>
            </p>
        </div>

        <div class="card">
            <h3>🔍 Pentest Status</h3>
            <p>
                Ready For Burp Suite Testing
            </p>
        </div>

    </div>

    <div style="
        text-align:center;
        margin-top:30px;
        color:#888;
    ">
        © 2026 SIMA Secure Dashboard
    </div>

</div>

<script>

function updateClock(){

    const now = new Date();

    document.getElementById("clock").innerHTML =
        now.toLocaleString();

}

setInterval(updateClock,1000);

updateClock();

</script>

</body>
</html>
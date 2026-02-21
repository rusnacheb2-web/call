<?php
session_start();
include 'connect.php';

// ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

// ดึงข้อมูลผู้ใช้
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #4e54c8, #8f94fb);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.profile-card {
    background: #fff;
    width: 100%;
    max-width: 400px;
    border-radius: 15px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    overflow: hidden;
}

.profile-header {
    background: #4e54c8;
    color: #fff;
    text-align: center;
    padding: 25px 20px;
}

.profile-img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    border: 4px solid #fff;
    margin-bottom: 10px;
}

.profile-body {
    padding: 20px;
}

.info-row {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.info {
    flex: 1;
}

.info span {
    font-weight: bold;
    color: #555;
    font-size: 14px;
}

.info p {
    margin: 5px 0 0;
    color: #333;
}

.profile-footer {
    display: flex;
    gap: 10px;
    padding: 15px;
}

.profile-footer button {
    flex: 1;
    border: none;
    padding: 10px;
    border-radius: 8px;
    cursor: pointer;
    background: #4e54c8;
    color: #fff;
    font-size: 14px;
}

.profile-footer .logout {
    background: #e74c3c;
}

.profile-footer button:hover {
    opacity: 0.9;
}.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

/* ช่องที่ต้องการให้กินเต็มแถว */
.info.full {
    grid-column: span 2;
}

/* มือถือ */
@media (max-width: 480px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
}

</style>
</head>

<body>

<div class="profile-card">
    <div class="profile-header">
        <img src="./image/icon.png" class="profile-img">
        <h2><?= htmlspecialchars($user['name']) ?></h2>
    </div>

  <div class="profile-body">

    <div class="info-grid">

        <div class="info">
            <span>ชื่อ</span>
            <p><?= htmlspecialchars($user['name']) ?></p>
        </div>

        <div class="info">
            <span>นามสกุล</span>
            <p><?= htmlspecialchars($user['lastname']) ?></p>
        </div>

        <div class="info">
            <span>📧 Email</span>
            <p><?= htmlspecialchars($user['email']) ?></p>
        </div>

        <div class="info">
            <span>📱 โทรศัพท์</span>
            <p><?= htmlspecialchars($user['phone']) ?></p>
        </div>

        <div class="info">
            <span>🪪 บัตรประชาชน</span>
            <p><?= htmlspecialchars($user['id_card']) ?></p>
        </div>

        <div class="info">
            <span>📍 ที่อยู่</span>
            <p><?= htmlspecialchars($user['address']) ?></p>
        </div>

    </div>

</div>

    <div class="profile-footer">
       <a href="./edit.php"><button>แก้ไขโปรไฟล์</button></a> 
<a href="./logout.php"><button>ออกจากระบบ</button></a>     </div>
</div>

</body>
</html>

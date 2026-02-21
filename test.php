<?php
// index.php – หน้าหลักระบบการโทรฉุกเฉิน (ตัวอย่างพื้นฐาน)
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Emergency Call System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #ff4b4b, #b30000);
            color: #fff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: rgba(0,0,0,0.25);
            padding: 30px;
            border-radius: 16px;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 2.2rem;
        }

        .subtitle {
            text-align: center;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .clock {
            text-align: center;
            font-size: 1.2rem;
            margin-bottom: 25px;
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .btn {
            background: #fff;
            color: #b30000;
            border: none;
            border-radius: 14px;
            padding: 22px 15px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 6px 15px rgba(0,0,0,0.25);
        }

        .btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(0,0,0,0.35);
        }

        .btn.police { color: #0b5394; }
        .btn.medical { color: #38761d; }
        .btn.fire { color: #cc0000; }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.85;
        }

        @media (max-width: 600px) {
            h1 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>ระบบการโทรฉุกเฉิน</h1>
    <div class="subtitle">Emergency Call System</div>

    <div class="clock" id="clock">--:--:--</div>

    <div class="buttons">
        <button class="btn police" onclick="makeCall('191')">🚓 ตำรวจ (191)</button>
        <button class="btn medical" onclick="makeCall('1669')">🚑 แพทย์ฉุกเฉิน (1669)</button>
        <button class="btn fire" onclick="makeCall('199')">🔥 ดับเพลิง (199)</button>
        <button class="btn" onclick="showLocation()">📍 ส่งพิกัดที่เกิดเหตุ</button>
    </div>

    <div class="footer">
        © <?php echo date('Y'); ?> Emergency System Demo | ใช้เพื่อการศึกษา
    </div>
</div>

<script>
    // แสดงเวลาปัจจุบัน
    function updateClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('th-TH');
        document.getElementById('clock').innerText = time;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // โทรออก (ในมือถือจะเปิดแอปโทรศัพท์)
    function makeCall(number) {
        if (confirm('ต้องการโทรไปที่หมายเลข ' + number + ' หรือไม่?')) {
            window.location.href = 'tel:' + number;
        }
    }

    // ขอพิกัด GPS
    function showLocation() {
        if (!navigator.geolocation) {
            alert('อุปกรณ์นี้ไม่รองรับ GPS');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude.toFixed(6);
                const lng = position.coords.longitude.toFixed(6);
                alert('พิกัดของคุณ:\nละติจูด: ' + lat + '\nลองจิจูด: ' + lng);
            },
            function () {
                alert('ไม่สามารถดึงพิกัดได้');
            }
        );
    }
</script>

</body>
</html>

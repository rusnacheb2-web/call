<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เหตุฉุกเฉินทั้งหมด</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Prompt', sans-serif;
            color: #333;
        }
        
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding-bottom: 60px;
        }

        .page-header {
            background: linear-gradient(135deg, #dc3545 0%, #ff6b6b 100%);
            color: white;
            padding: 40px 0 30px;
            margin-bottom: 40px;
            border-radius: 0 0 30px 30px;
            box-shadow: 0 10px 30px rgba(220, 53, 69, 0.2);
        }

        .search-container {
            position: relative;
            max-width: 600px;
            margin: -60px auto 40px;
            padding: 0 20px;
            z-index: 10;
        }

        .search-box {
            background: white;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .search-box:focus-within {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .search-input {
            border: none;
            outline: none;
            width: 100%;
            padding: 10px;
            font-size: 1.1rem;
            color: #555;
        }

        .dashboard-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            position: relative;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .card-icon-bg {
            position: absolute;
            top: -20px;
            right: -20px;
            font-size: 8rem;
            opacity: 0.05;
            color: #dc3545;
            transform: rotate(15deg);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .status-pending { background: #fff3cd; color: #856404; }
        .status-dispatched { background: #cce5ff; color: #004085; }
        .status-resolved { background: #d4edda; color: #155724; }

        .emergency-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #dc3545;
            line-height: 1;
            margin-bottom: 5px;
        }

        .emergency-title {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .info-row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            color: #555;
        }

        .info-row i {
            width: 30px;
            color: #dc3545;
            font-size: 1.2rem;
        }

        .btn-call {
            margin-top: auto;
            background: linear-gradient(45deg, #dc3545, #ff6b6b);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            width: 100%;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: opacity 0.3s;
            text-decoration: none;
        }

        .btn-call:hover {
            opacity: 0.9;
            color: white;
        }

        footer {
            background-color: white;
            padding: 30px 0;
            text-align: center;
            color: #6c757d;
            border-top: 1px solid #eee;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<?php include("./master/master.php"); ?>

<div class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold mb-2">รายการแจ้งเหตุฉุกเฉิน</h1>
        <p class="opacity-75">ติดตามสถานะและประสานงานเหตุฉุกเฉินทั้งหมด</p>
    </div>
</div>

<div class="containe main-container">
    <!-- Search Bar -->
    <div class="search-container">
        <div class="search-box">
            <i class="bi bi-search text-secondary fs-5"></i>
            <input type="text" id="searchInput" class="search-input" placeholder="ค้นหาเหตุด่วน, สถานที่, หรือเบอร์โทร..." onkeyup="filterEmergencies()">
        </div>
    </div>

    <div class="row g-4" id="emergencyGrid">
        <?php
        $emergencies = [
            [
                "type" => "191", 
                "title" => "เหตุด่วน - ตำรวจ",
                "location" => "ซอยสุขุมวิท 22, กทม.", 
                "reporter" => "คุณสมชาย ใจดี", 
                "phone" => "081-234-5678",
                "status" => "pending",
                "status_text" => "รอดำเนินการ",
                "time" => "10:30"
            ],
            [
                "type" => "199", 
                "title" => "ไฟไหม้",
                "location" => "อาคาร A, นิคมอุตสาหกรรม", 
                "reporter" => "คุณมาลี มีสุข", 
                "phone" => "089-876-5432",
                "status" => "dispatched",
                "status_text" => "กำลังไปที่เกิดเหตุ",
                "time" => "10:15"
            ],
            [
                "type" => "1669", 
                "title" => "เจ็บป่วยฉุกเฉิน",
                "location" => "หมู่บ้านเสรี, หลังที่ 5", 
                "reporter" => "คุณวิทยา รักไทย", 
                "phone" => "082-345-6789",
                "status" => "resolved",
                "status_text" => "ช่วยเหลือแล้ว",
                "time" => "09:45"
            ],
            [
                "type" => "1784", 
                "title" => "สาธารณภัย",
                "location" => "ถนนสายไหม, เขตสายไหม", 
                "reporter" => "คุณสุดา พาเพลิน", 
                "phone" => "086-123-4567",
                "status" => "pending",
                "status_text" => "รอดำเนินการ",
                "time" => "09:30"
            ],
            [
                "type" => "191", 
                "title" => "อุบัติเหตุรถชน",
                "location" => "แยกราชประสงค์", 
                "reporter" => "พลเมืองดี", 
                "phone" => "090-999-8888",
                "status" => "dispatched",
                "status_text" => "เจ้าหน้าที่ถึงแล้ว",
                "time" => "09:00"
            ]
        ];

        foreach($emergencies as $e) {
            $icon = 'bi-exclamation-triangle-fill';
            if($e['type'] == '191') $icon = 'bi-shield-fill-exclamation';
            if($e['type'] == '199') $icon = 'bi-fire';
            if($e['type'] == '1669') $icon = 'bi-heart-pulse-fill';
            
            echo '<div class="col-md-6 col-lg-4 emergency-item">';
            echo '  <div class="dashboard-card">';
            echo '      <i class="bi '.$icon.' card-icon-bg"></i>';
            echo '      <div class="d-flex justify-content-between align-items-start">';
            echo '          <span class="status-badge status-'.$e['status'].'">'.$e['status_text'].'</span>';
            echo '          <span class="text-muted small"><i class="bi bi-clock"></i> '.$e['time'].'</span>';
            echo '      </div>';
            echo '      <div class="mt-2">';
            echo '          <div class="emergency-number">'.$e['type'].'</div>';
            echo '          <div class="emergency-title">'.$e['title'].'</div>';
            echo '      </div>';
            echo '      <div class="mb-4">';
            echo '          <div class="info-row"><i class="bi bi-geo-alt-fill"></i> <span>'.$e['location'].'</span></div>';
            echo '          <div class="info-row"><i class="bi bi-person-circle"></i> <span>'.$e['reporter'].'</span></div>';
            echo '          <div class="info-row"><i class="bi bi-telephone-fill"></i> <span>'.$e['phone'].'</span></div>';
            echo '      </div>';
            echo '      <a href="tel:'.$e['phone'].'" class="btn-call">';
            echo '          <i class="bi bi-telephone-outbound-fill"></i> โทรประสานงาน';
            echo '      </a>';
            echo '  </div>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<footer>
    <div class="container">
        <p class="mb-0">© 2025 ศูนย์รับแจ้งเหตุฉุกเฉิน - สายด่วน 191 | เพื่อความปลอดภัยของประชาชน</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function filterEmergencies() {
        const input = document.getElementById("searchInput");
        const filter = input.value.toUpperCase();
        const grid = document.getElementById("emergencyGrid");
        const cards = grid.getElementsByClassName("emergency-item");

        for (let i = 0; i < cards.length; i++) {
            const txtValue = cards[i].textContent || cards[i].innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                cards[i].style.display = "";
            } else {
                cards[i].style.display = "none";
            }
        }
    }
</script>

</body>
</html>
<?php
// admin.php – หน้าแอดมินระบบการโทรฉุกเฉิน (ตัวอย่างเพื่อการศึกษา)

// --------- ตัวอย่างข้อมูลผู้ใช้งาน (ปกติจะมาจากฐานข้อมูล) ---------
$users = [
    [
        'id' => 1,
        'name' => 'นายสมชาย ใจดี',
        'phone' => '0812345678',
        'emergency' => 'แพทย์ฉุกเฉิน',
        'status' => 'กำลังช่วยเหลือ',
        'lat' => '13.756331',
        'lng' => '100.501762',
        'time' => '2026-01-25 14:32:10'
    ],
    [
        'id' => 2,
        'name' => 'นางสาวสุดา แสงทอง',
        'phone' => '0898765432',
        'emergency' => 'อัคคีภัย',
        'status' => 'รอเจ้าหน้าที่',
        'lat' => '7.006000',
        'lng' => '100.470000',
        'time' => '2026-01-25 14:40:05'
    ]
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin | Emergency Call System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f4f6f9;
        }

        header {
            background: #b30000;
            color: #fff;
            padding: 18px 25px;
            font-size: 1.4rem;
            font-weight: bold;
        }

        .container {
            padding: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
        }

        th {
            background: #ffe6e6;
            color: #990000;
        }

        tr:nth-child(even) {
            background: #fafafa;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            display: inline-block;
        }

        .waiting { background: #fff2cc; color: #7f6000; }
        .helping { background: #d9ead3; color: #274e13; }

        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 6px;
        }

        .btn-call {
            background: #38761d;
            color: #fff;
        }

        .btn-map {
            background: #0b5394;
            color: #fff;
        }

        .btn-status {
            background: #b30000;
            color: #fff;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            th {
                display: none;
            }

            tr {
                margin-bottom: 15px;
            }

            td {
                position: relative;
                padding-left: 50%;
            }

            td::before {
                position: absolute;
                left: 12px;
                top: 14px;
                font-weight: bold;
                color: #555;
            }

            td:nth-of-type(1)::before { content: 'ชื่อผู้แจ้ง'; }
            td:nth-of-type(2)::before { content: 'เบอร์โทร'; }
            td:nth-of-type(3)::before { content: 'เหตุฉุกเฉิน'; }
            td:nth-of-type(4)::before { content: 'สถานะ'; }
            td:nth-of-type(5)::before { content: 'การกระทำ'; }
        }
    </style>
</head>
<body>

<header>
    🛡️ Admin Panel – ระบบการโทรฉุกเฉิน
</header>

<div class="container">
    <table>
        <thead>
            <tr>
                <th>ชื่อผู้แจ้ง</th>
                <th>เบอร์โทร</th>
                <th>เหตุฉุกเฉิน</th>
                <th>สถานะ</th>
                <th>การกระทำ</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo $u['name']; ?></td>
                <td><?php echo $u['phone']; ?></td>
                <td><?php echo $u['emergency']; ?></td>
                <td>
                    <span class="status <?php echo $u['status'] === 'รอเจ้าหน้าที่' ? 'waiting' : 'helping'; ?>">
                        <?php echo $u['status']; ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-call" onclick="callUser('<?php echo $u['phone']; ?>')">📞 โทร</button>
                    <button class="btn btn-map" onclick="openMap('<?php echo $u['lat']; ?>','<?php echo $u['lng']; ?>')">🗺️ แผนที่</button>
                    <button class="btn btn-status" onclick="updateStatus('<?php echo $u['name']; ?>')">✏️ อัปเดต</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    function callUser(phone) {
        if (confirm('ต้องการโทรไปที่ ' + phone + ' หรือไม่?')) {
            window.location.href = 'tel:' + phone;
        }
    }

    function openMap(lat, lng) {
        const url = `https://www.google.com/maps?q=${lat},${lng}`;
        window.open(url, '_blank');
    }

    function updateStatus(name) {
        const status = prompt('กรอกสถานะใหม่ของ ' + name);
        if (status) {
            alert('อัปเดตสถานะเป็น: ' + status + '\n(ตัวอย่างนี้ยังไม่บันทึกลงฐานข้อมูล)');
        }
    }
</script>

</body>
</html>

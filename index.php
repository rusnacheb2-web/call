<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ศูนย์สั่งการเหตุฉุกเฉิน (Command Center)</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #dc3545;
            --secondary-color: #2c3e50;
            --bg-light: #f4f7f6;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Prompt', sans-serif;
            color: var(--secondary-color);
        }

        /* Sidebar / Navbar styling for dashboard feel */
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .hero-section {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-bottom: 5px solid var(--primary-color);
            position: relative;
            overflow: hidden;
        }

        .hero-bg-icon {
            position: absolute;
            right: 5%;
            top: 50%;
            transform: translateY(-50%);
            font-size: 10rem;
            color: white;
            opacity: 0.05;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            border: none;
            transition: transform 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .stat-icon-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .stat-icon-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
        .stat-icon-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
        .stat-icon-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }

        .stat-value { font-size: 2.5rem; font-weight: 700; line-height: 1; margin-bottom: 5px; }
        .stat-label { color: #6c757d; font-size: 0.95rem; font-weight: 500; }

        .live-feed-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .card-header-custom {
            background: white;
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .live-dot {
            height: 12px;
            width: 12px;
            background-color: #dc3545;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }

        .incident-table th {
            font-weight: 600;
            color: #6c757d;
            border-bottom-width: 1px;
        }

        .incident-table td {
            vertical-align: middle;
            padding: 15px 10px;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-urgent { background: #ffeaea; color: #dc3545; }
        .badge-active { background: #fff3cd; color: #856404; }
        .badge-standby { background: #e2e3e5; color: #383d41; }

        .action-btn {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-view { background: #e7f1ff; color: #0d6efd; }
        .btn-view:hover { background: #0d6efd; color: white; }

        .quick-nav-card {
            background: linear-gradient(45deg, #dc3545, #ff6b6b);
            color: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }
        .quick-nav-card:hover { transform: translateY(-5px); opacity: 0.95; color: white; }
    </style>
</head>

<body>

<?php include("./master/master.php"); ?>

<!-- Hero / Status Section -->
<div class="hero-section">
    <i class="bi bi-activity hero-bg-icon"></i>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="text-uppercase text-white-50 mb-1">Emergency Operation Center</h5>
                <h1 class="display-5 fw-bold mb-0">ศูนย์สั่งการเหตุฉุกเฉิน</h1>
                <p class="mt-2 text-white-50"><span class="live-dot" style="background-color: #0d6efd;"></span>ระบบปฏิบัติการออนไลน์ 24 ชั่วโมง</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="text-white-50"><?php echo date('d M Y'); ?></div>
                <div class="h2 fw-bold mb-0" id="clock"><?php echo date('H:i'); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <!-- Statistics Row -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="icon-box stat-icon-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div class="stat-value">12</div>
                <div class="stat-label">เหตุวิกฤต (Critical)</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="icon-box stat-icon-warning">
                    <i class="bi bi-cone-striped"></i>
                </div>
                <div class="stat-value">45</div>
                <div class="stat-label">กำลังดำเนินการ</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="icon-box stat-icon-info">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-value">84</div>
                <div class="stat-label">จนท. ปฏิบัติงาน</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="icon-box stat-icon-success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-value">320</div>
                <div class="stat-label">เคสเสร็จสิ้นวันนี้</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Live Feed -->
        <div class="col-lg-8">
            <div class="live-feed-card h-100">
                <div class="card-header-custom">
                    <h5 class="mb-0 fw-bold"><span class="live-dot"></span>สถานะเหตุการณ์ล่าสุด (Live Monitor)</h5>
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3">Refresh</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover incident-table mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>เวลา</th>
                                <th>ประเภท</th>
                                <th>สถานที่</th>
                                <th>ความรุนแรง</th>
                                <th>สถานะ</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>10:42</td>
                                <td><span class="badge bg-danger">191</span> อุบัติเหตุรถชน</td>
                                <td>แยกอโศก-มนตรี</td>
                                <td><span class="text-danger fw-bold">Critical</span></td>
                                <td><span class="status-badge badge-active">จนท. ถึงที่หมาย</span></td>
                                <td><a href="bill.php" class="action-btn btn-view"><i class="bi bi-arrow-right-short"></i></a></td>
                            </tr>
                            <tr>
                                <td>10:38</td>
                                <td><span class="badge bg-warning text-dark">199</span> ไฟไหม้หญ้า</td>
                                <td>ซ.ลาดพร้าว 101</td>
                                <td><span class="text-warning fw-bold">Moderate</span></td>
                                <td><span class="status-badge badge-active">กำลังเดินทาง</span></td>
                                <td><a href="bill.php" class="action-btn btn-view"><i class="bi bi-arrow-right-short"></i></a></td>
                            </tr>
                            <tr>
                                <td>10:15</td>
                                <td><span class="badge bg-info">1669</span> ผู้ป่วยหมดสติ</td>
                                <td>BTS สยาม</td>
                                <td><span class="text-danger fw-bold">High</span></td>
                                <td><span class="status-badge badge-urgent">ต้องการรถพยาบาล</span></td>
                                <td><a href="bill.php" class="action-btn btn-view"><i class="bi bi-arrow-right-short"></i></a></td>
                            </tr>
                            <tr>
                                <td>09:50</td>
                                <td><span class="badge bg-secondary">1554</span> ช่วยเหลือแมว</td>
                                <td>หมู่บ้านเสรี</td>
                                <td><span class="text-muted">Low</span></td>
                                <td><span class="status-badge badge-standby">รอคิว</span></td>
                                <td><a href="bill.php" class="action-btn btn-view"><i class="bi bi-arrow-right-short"></i></a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Sidebar -->
        <div class="col-lg-4">
            <div class="d-grid gap-3">
                <a href="user.php" class="quick-nav-card">
                    <i class="bi bi-journal-plus fs-1 mb-2"></i>
                    <h4 class="mb-1">แจ้งเหตุใหม่</h4>
                    <p class="mb-0 opacity-75 small">บันทึกข้อมูลรับแจ้งเหตุทันที</p>
                </a>

                <a href="bill.php" class="quick-nav-card" style="background: linear-gradient(45deg, #2c3e50, #4ca1af);">
                    <i class="bi bi-list-columns-reverse fs-1 mb-2"></i>
                    <h4 class="mb-1">ตรวจสอบเหตุทั้งหมด</h4>
                    <p class="mb-0 opacity-75 small">ดูรายการย้อนหลังและสถานะงาน</p>
                </a>

                <div class="card border-0 shadow-sm rounded-4 p-3 mt-2">
                    <h6 class="fw-bold mb-3">หน่วยงานที่พร้อมปฏิบัติการ</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded p-2 me-3"><i class="bi bi-shield-fill-check text-success fs-5"></i></div>
                        <div>
                            <div class="fw-bold">สน. ทองหล่อ</div>
                            <small class="text-muted">ว่าง 3 สายตรวจ</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded p-2 me-3"><i class="bi bi-hospital-fill text-success fs-5"></i></div>
                        <div>
                            <div class="fw-bold">รพ. ตำรวจ</div>
                            <small class="text-muted">ว่าง 1 รถพยาบาล</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-light rounded p-2 me-3"><i class="bi bi-fire text-warning fs-5"></i></div>
                        <div>
                            <div class="fw-bold">ดับเพลิงคลองเตย</div>
                            <small class="text-muted">กำลังปฏิบัติหน้าที่</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-center py-4 text-muted small mt-auto">
    <div class="container border-top pt-4">
        © 2025 ศูนย์รับแจ้งเหตุฉุกเฉินแห่งชาติ (National Emergency Command Center) <br>
        ระบบบริหารจัดการเหตุวิกฤตอัจฉริยะ v2.0
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Simple Clock Script
    setInterval(() => {
        const now = new Date();
        const timeString = now.toLocaleTimeString('th-TH', { hour: '2-digit', minute: '2-digit' });
        document.getElementById('clock').textContent = timeString;
    }, 1000);
</script>
</body>
</html>

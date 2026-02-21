<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สรุปรายงาน (Analytics)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }

        .analytics-header {
            padding: 40px 0;
            background: white;
            border-bottom: 1px solid #efefef;
            margin-bottom: 40px;
        }

        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.02);
            transition: transform 0.3s;
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .card-title-custom {
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            border-left: 4px solid #dc3545;
            padding-left: 15px;
        }

        .stat-minimal {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #eee;
        }

        .stat-minimal:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .progress-thin {
            height: 6px;
            border-radius: 10px;
            background-color: #f0f0f0;
            margin-top: 8px;
        }

        .trend-up { color: #198754; font-size: 0.9rem; }
        .trend-down { color: #dc3545; font-size: 0.9rem; }

        footer {
            margin-top: 60px;
            padding: 30px 0;
            text-align: center;
            color: #999;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<?php include("./master/master.php"); ?>

<div class="analytics-header text-center">
    <div class="container">
        <h2 class="fw-bold mb-2">สรุปภาพรวมการดำเนินงาน</h2>
        <p class="text-muted mb-0">Daily Operational Analytics & Performance Metrics</p>
    </div>
</div>

<div class="container">
    <div class="row g-4">
        <!-- Summary Stats -->
        <div class="col-lg-4">
            <div class="chart-card">
                <h5 class="card-title-custom">สถิติวันนี้ (Today)</h5>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold text-secondary">เหตุฉุกเฉินทั้งหมด</span>
                        <span class="fw-bold">142</span>
                    </div>
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-danger" style="width: 75%"></div>
                    </div>
                    <small class="trend-up"><i class="bi bi-arrow-up"></i> +12% จากเมื่อวาน</small>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold text-secondary">เข้าช่วยเหลือสำเร็จ</span>
                        <span class="fw-bold">128</span>
                    </div>
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-success" style="width: 90%"></div>
                    </div>
                    <small class="trend-up"><i class="bi bi-arrow-up"></i> +5% ประสิทธิภาพ</small>
                </div>

                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold text-secondary">ระยะเวลาเฉลี่ย (Response)</span>
                        <span class="fw-bold">8.5 นาที</span>
                    </div>
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <small class="trend-down"><i class="bi bi-arrow-down"></i> -2 นาที (เร็วขึ้น)</small>
                </div>
            </div>
        </div>

        <!-- Incident Composition -->
        <div class="col-lg-4">
            <div class="chart-card">
                <h5 class="card-title-custom">ประเภทเหตุการณ์ (Type)</h5>
                
                <div class="stat-minimal">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-danger p-2 me-3 text-white"><i class="bi bi-car-front-fill"></i></div>
                        <div>
                            <h6 class="mb-0 fw-bold">อุบัติเหตุจราจร</h6>
                            <small class="text-muted">High Priority</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold fs-5">45%</div>
                        <small class="text-muted">64 เคส</small>
                    </div>
                </div>

                <div class="stat-minimal">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-warning p-2 me-3 text-white"><i class="bi bi-fire"></i></div>
                        <div>
                            <h6 class="mb-0 fw-bold">อัคคีภัย</h6>
                            <small class="text-muted">Critical</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold fs-5">15%</div>
                        <small class="text-muted">21 เคส</small>
                    </div>
                </div>

                <div class="stat-minimal">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-info p-2 me-3 text-white"><i class="bi bi-heart-pulse-fill"></i></div>
                        <div>
                            <h6 class="mb-0 fw-bold">เจ็บป่วย/การแพทย์</h6>
                            <small class="text-muted">Medical</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold fs-5">30%</div>
                        <small class="text-muted">42 เคส</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Units -->
        <div class="col-lg-4">
            <div class="chart-card">
                <h5 class="card-title-custom">สถานะหน่วยงาน (Units)</h5>
                
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 px-0 py-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-circle-fill text-success fs-6 me-2"></i> ศูนย์วิทยุพระราม</span>
                        <span class="badge bg-light text-dark rounded-pill">Online</span>
                    </li>
                    <li class="list-group-item border-0 px-0 py-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-circle-fill text-success fs-6 me-2"></i> สน. บางนา</span>
                        <span class="badge bg-light text-dark rounded-pill">Active</span>
                    </li>
                    <li class="list-group-item border-0 px-0 py-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-circle-fill text-warning fs-6 me-2"></i> หน่วยกู้ภัยมูลนิธิฯ</span>
                        <span class="badge bg-danger text-white rounded-pill">Busy</span>
                    </li>
                    <li class="list-group-item border-0 px-0 py-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-circle-fill text-success fs-6 me-2"></i> ศูนย์ควบคุมจราจร</span>
                        <span class="badge bg-light text-dark rounded-pill">Online</span>
                    </li>
                </ul>
                
                <div class="mt-3 text-center">
                    <button class="btn btn-outline-secondary btn-sm w-100 rounded-pill">View All Units</button>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <span>© 2025 Analytics Division | National Emergency Command Center</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

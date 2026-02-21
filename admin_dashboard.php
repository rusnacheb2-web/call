<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Command Center</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600&family=Prompt:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --bg-dark: #0f172a;
            --bg-card: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --accent: #3b82f6;
            --danger: #ef4444;
        }

        body {
            background-color: var(--bg-dark);
            font-family: 'Prompt', sans-serif;
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0; left: 0; height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            border-right: 1px solid rgba(255,255,255,0.05);
            padding: 20px;
            z-index: 100;
        }

        .brand-logo {
            font-family: 'Chakra Petch', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            color: var(--text-secondary);
            padding: 12px 15px;
            border-radius: 10px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(59, 130, 246, 0.1);
            color: var(--accent);
        }

        .nav-link.text-danger:hover {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        /* Stats Cards */
        .stat-card {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .stat-title {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .stat-value {
            font-family: 'Chakra Petch', sans-serif;
            font-size: 2.2rem;
            font-weight: 600;
            line-height: 1;
        }

        /* Table */
        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table-custom th {
            color: var(--text-secondary);
            font-weight: 500;
            padding: 0 15px 10px;
            font-size: 0.9rem;
        }

        .table-custom td {
            background: var(--bg-card);
            padding: 20px 15px;
            vertical-align: middle;
        }
        
        .table-custom tr td:first-child { border-radius: 12px 0 0 12px; border-left: 4px solid #334155; }
        .table-custom tr td:last-child { border-radius: 0 12px 12px 0; }
        .table-custom tr.urgent td:first-child { border-left-color: var(--danger); }

        .btn-action {
            background: rgba(255,255,255,0.05);
            border: none;
            color: var(--text-secondary);
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            transition: 0.2s;
        }
        
        .btn-action:hover { background: var(--accent); color: white; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand-logo">
        <i class="bi bi-shield-fill-check text-primary"></i> AdminOS
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item"><a href="#" class="nav-link active"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
        <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-list-task"></i> Incidents</a></li>
        <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-people-fill"></i> Officers</a></li>
        <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-broadcast"></i> Announcements</a></li>
        <li class="nav-item mt-4"><a href="index.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>

    <div class="mt-auto pt-5 border-top border-secondary border-opacity-10 mt-5">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                <span class="text-white fw-bold">A</span>
            </div>
            <div>
                <div class="small fw-bold text-white">Admin Commander</div>
                <div class="text-secondary" style="font-size: 0.75rem;">System Operator</div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="top-bar">
        <div>
            <h3 class="fw-bold mb-1">Risk Overview</h3>
            <p class="text-secondary mb-0">Real-time surveillance & incident management</p>
        </div>
        <div class="d-flex gap-3">
            <button class="btn btn-outline-secondary px-4"><i class="bi bi-bell"></i> Alerts</button>
            <button class="btn btn-primary px-4"><i class="bi bi-plus-lg"></i> New Task</button>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-title">Active Incidents</div>
                <div class="stat-value text-danger">12</div>
                <small class="text-secondary">+2 from last hour</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-title">Officers Online</div>
                <div class="stat-value text-success">34</div>
                <small class="text-secondary">Full coverage</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-title">Pending Review</div>
                <div class="stat-value text-warning">05</div>
                <small class="text-secondary">Requires attention</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-title">Avg Response</div>
                <div class="stat-value text-info">8m</div>
                <small class="text-secondary">-30s improvement</small>
            </div>
        </div>
    </div>

    <!-- Live Incident Table -->
    <h5 class="fw-bold mb-4 d-flex justify-content-between align-items-end">
        Incoming Calls & Reports
        <span class="badge bg-danger rounded-pill fw-normal" style="font-size: 0.8rem;">Live Feed</span>
    </h5>

    <table class="table table-custom">
        <thead>
            <tr>
                <th>ID</th>
                <th>TYPE</th>
                <th>LOCATION</th>
                <th>REPORTER / PHONE</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <tr class="urgent">
                <td class="text-danger fw-bold">#EM-2049</td>
                <td><span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">191 Alert</span></td>
                <td>แยกอโศก-มนตรี<br><small class="text-secondary">Traffic Collision</small></td>
                <td>สมชาย ใจดี<br><small class="text-secondary">081-234-5678</small></td>
                <td>Waiting Dispatch</td>
                <td>
                    <div class="d-flex gap-2">
                        <button class="btn-action"><i class="bi bi-telephone-fill"></i></button>
                        <button class="btn-action"><i class="bi bi-geo-alt-fill"></i></button>
                        <button class="btn btn-sm btn-primary ms-2">Dispatch</button>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="text-secondary fw-bold">#EM-2048</td>
                <td><span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">Fire</span></td>
                <td>ซอยสุขุมวิท 24<br><small class="text-secondary">Residential</small></td>
                <td>พลเมืองดี<br><small class="text-secondary">099-888-7777</small></td>
                <td class="text-success">Unit En Route</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="admin_verify.php" class="btn-action bg-primary bg-opacity-25 text-primary"><i class="bi bi-person-check-fill"></i></a>
                        <a href="admin_response.php" class="btn-action"><i class="bi bi-eye-fill"></i></a>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="text-secondary fw-bold">#EM-2047</td>
                <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">Medical</span></td>
                <td>BTS สยาม<br><small class="text-secondary">Station</small></td>
                <td>จนท.สถานี<br><small class="text-secondary">02-123-4567</small></td>
                <td class="text-secondary">Resolved</td>
                <td>
                    <div class="d-flex gap-2">
                        <button class="btn-action"><i class="bi bi-archive-fill"></i></button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

</div>

</body>
</html>

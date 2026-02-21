<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caller Verification | AdminOS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600&family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --bg-dark: #0f172a;
            --bg-card: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --accent: #6366f1; /* Indigo for Verification */
            --success: #10b981;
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

        .brand-logo { font-family: 'Chakra Petch', sans-serif; font-size: 1.5rem; font-weight: 600; color: white; display: flex; align-items: center; gap: 10px; margin-bottom: 40px; padding-left: 10px; }
        .nav-link { color: var(--text-secondary); padding: 12px 15px; border-radius: 10px; transition: 0.3s; display: flex; align-items: center; gap: 12px; font-weight: 500; text-decoration: none; }
        .nav-link:hover, .nav-link.active { background: rgba(99, 102, 241, 0.1); color: var(--accent); }
        .nav-item { margin-bottom: 5px; list-style: none; }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        .verify-card {
            background: var(--bg-card);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.05);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .user-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--text-secondary);
            margin: 0 auto 20px;
            border: 4px solid var(--bg-dark);
            box-shadow: 0 0 0 4px var(--accent);
        }

        .info-group {
            background: rgba(15, 23, 42, 0.5);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 15px;
            border: 1px solid rgba(255,255,255,0.02);
        }

        .info-label { color: var(--text-secondary); font-size: 0.8rem; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-value { font-size: 1.1rem; font-weight: 500; color: white; }

        .call-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            width: 100%;
            padding: 20px;
            border-radius: 16px;
            font-size: 1.3rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
            transition: all 0.3s;
            margin-bottom: 30px;
            text-decoration: none;
        }

        .call-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3);
            color: white;
        }

        .call-btn.active {
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 20px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .trust-score-bar {
            height: 8px;
            background: #334155;
            border-radius: 10px;
            margin-top: 10px;
            overflow: hidden;
        }
        
        .trust-score-fill {
            height: 100%;
            background: var(--success);
            width: 85%;
        }

        .check-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            cursor: pointer;
        }
        .check-item:last-child { border-bottom: none; }
        .check-input { width: 20px; height: 20px; margin-right: 15px; accent-color: var(--accent); }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand-logo">
        <i class="bi bi-shield-fill-check text-primary"></i> AdminOS
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item"><a href="admin_dashboard.php" class="nav-link"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
        <li class="nav-item"><a href="#" class="nav-link active"><i class="bi bi-person-check-fill"></i> Verification</a></li>
        <li class="nav-item mt-4"><a href="index.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    
    <div class="d-flex align-items-center mb-4">
        <a href="admin_dashboard.php" class="btn btn-outline-secondary me-3"><i class="bi bi-arrow-left"></i> Dashboard</a>
        <h4 class="mb-0 fw-bold">Caller Verification</h4>
        <span class="badge bg-warning text-dark ms-3"><i class="bi bi-exclamation-triangle"></i> Unverified Report</span>
    </div>

    <div class="row g-4">
        <!-- Caller Profile -->
        <div class="col-lg-4">
            <div class="verify-card text-center h-100">
                <div class="user-avatar-large">
                    <i class="bi bi-person-fill"></i>
                </div>
                <h3 class="fw-bold mb-1">สมชาย ใจดี</h3>
                <p class="text-secondary small mb-3">Citizen ID: 1-1004-xxxx-xx-x</p>
                
                <div class="text-start mt-4">
                    <div class="d-flex justify-content-between text-secondary small mb-1">
                        <span>Reliability Score</span>
                        <span class="text-success fw-bold">85% (High)</span>
                    </div>
                    <div class="trust-score-bar mb-4">
                        <div class="trust-score-fill"></div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Phone Number</div>
                        <div class="info-value">081-234-5678</div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Registered Address</div>
                        <div class="info-value">123 Sukhumvit Rd, Bangkok</div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">History</div>
                        <div class="info-value text-success"><i class="bi bi-check-circle"></i> 2 Previous Valid Reports</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Communication & Actions -->
        <div class="col-lg-8">
            <div class="verify-card mb-4">
                <h5 class="section-title mb-4 text-uppercase text-secondary fw-bold small ls-1">Immediate Contact</h5>
                
                <a href="tel:0812345678" class="call-btn" onclick="this.classList.add('active')">
                    <i class="bi bi-telephone-outbound-fill"></i> CALL REPORTER NOW
                </a>
                
                <div class="alert alert-info bg-opacity-10 border-info text-info d-flex align-items-center">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <div>System is recording this verification attempt.</div>
                </div>
            </div>

            <div class="verify-card">
                <h5 class="section-title mb-3 text-uppercase text-secondary fw-bold small ls-1">Verification Checklist</h5>
                
                <div class="bg-dark bg-opacity-50 rounded mb-4">
                    <label class="check-item">
                        <input type="checkbox" class="check-input">
                        <span>Voice contact established with reporter</span>
                    </label>
                    <label class="check-item">
                        <input type="checkbox" class="check-input">
                        <span>Caller is at the scene / Visual confirmation</span>
                    </label>
                    <label class="check-item">
                        <input type="checkbox" class="check-input">
                        <span>Nature of emergency matches reported type</span>
                    </label>
                </div>

                <div class="mb-4">
                    <label class="info-label">Admin Notes</label>
                    <textarea class="form-control bg-dark border-secondary text-light" rows="3" placeholder="Log key details from conversation..."></textarea>
                </div>

                <div class="d-flex gap-3">
                    <button class="btn btn-success flex-grow-1 py-3 fw-bold" onclick="alert('Report Verified! Unit Dispatch Enabled.')">
                        <i class="bi bi-shield-check me-2"></i> VERIFY & APPROVE
                    </button>
                    <button class="btn btn-danger flex-grow-1 py-3 fw-bold" onclick="alert('Report Flagged as False Alarm.')">
                        <i class="bi bi-x-circle me-2"></i> FLAG AS FALSE ALARM
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>

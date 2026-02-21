<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Response | AdminOS</title>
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

        /* Reusing sidebar styles for consistency */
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
        .nav-link:hover, .nav-link.active { background: rgba(59, 130, 246, 0.1); color: var(--accent); }
        .nav-item { margin-bottom: 5px; list-style: none;}

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        /* Incident Header */
        .case-header {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .case-id { font-family: 'Chakra Petch', sans-serif; font-size: 1.8rem; font-weight: 600; color: white; }
        .case-meta { color: var(--text-secondary); font-size: 0.9rem; }

        /* Detail Cards */
        .detail-card {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.05);
            height: 100%;
        }

        .section-title {
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding-bottom: 10px;
        }

        .info-row { margin-bottom: 15px; }
        .info-label { color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 4px; }
        .info-value { color: white; font-weight: 500; font-size: 1.1rem; }

        .map-placeholder {
            background: #334155;
            height: 250px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            flex-direction: column;
            gap: 10px;
        }

        .evidence-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid rgba(255,255,255,0.1);
            cursor: pointer;
            transition: 0.3s;
        }
        .evidence-img:hover { border-color: var(--accent); opacity: 0.9; }

        /* Action Buttons */
        .btn-dispatch {
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.2s;
        }

        .btn-police { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
        .btn-police:hover { background: var(--accent); color: white; }

        .btn-fire { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
        .btn-fire:hover { background: var(--danger); color: white; }

        .btn-ems { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
        .btn-ems:hover { background: #10b981; color: white; }

        .mark-resolved { background: #334155; color: white; }
        .mark-resolved:hover { background: #475569; }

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
        <li class="nav-item"><a href="#" class="nav-link active"><i class="bi bi-list-task"></i> Incidents</a></li>
        <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-people-fill"></i> Officers</a></li>
        <li class="nav-item mt-4"><a href="index.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    
    <!-- Header -->
    <div class="d-flex align-items-center mb-4">
        <a href="admin_dashboard.php" class="btn btn-outline-secondary me-3"><i class="bi bi-arrow-left"></i> Back</a>
        <h4 class="mb-0 fw-bold">Incident Details</h4>
    </div>

    <div class="case-header">
        <div>
            <div class="case-id text-danger">#EM-2049 <span class="badge bg-danger ms-2 fs-6 align-middle">CRITICAL</span></div>
            <div class="case-meta mt-1"><i class="bi bi-clock"></i> Reported: 10:42 AM (15 mins ago)</div>
        </div>
        <div class="text-end">
            <div class="text-secondary mb-1">Assigned Unit</div>
            <div class="fw-bold text-warning"><i class="bi bi-cone-striped"></i> PENDING DISPATCH</div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Details -->
        <div class="col-lg-8">
            <div class="detail-card mb-4">
                <div class="section-title">Incident Information</div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Type</div>
                            <div class="info-value"><i class="bi bi-car-front-fill text-danger me-2"></i>Traffic Accident</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Severity Assessment</div>
                            <div class="info-value text-danger">High Risk - Injuries Reported</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-row">
                            <div class="info-label">Location / GPS</div>
                            <div class="info-value">แยกอโศก-มนตรี (Asoke Intersection)</div>
                            <div class="text-secondary small">13.7370° N, 100.5604° E</div>
                        </div>
                    </div>
                </div>

                <!-- Mock Map -->
                <div class="map-placeholder mt-3">
                    <i class="bi bi-geo-alt-fill fs-1 text-danger"></i>
                    <span>Interactive Map Module</span>
                    <small>Loading satellite imagery...</small>
                </div>
            </div>

            <div class="detail-card">
                <div class="section-title">Reporter Details</div>
                <div class="d-flex align-items-center">
                    <div class="bg-secondary bg-opacity-25 rounded-circle p-3 me-3 text-secondary">
                        <i class="bi bi-person-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="info-label">Name</div>
                        <div class="info-value">คุณสมชาย ใจดี (Somchai Jaidee)</div>
                    </div>
                    <div class="ms-auto text-end">
                        <div class="info-label">Phone Contact</div>
                        <div class="info-value">081-234-5678</div>
                        <a href="tel:0812345678" class="btn btn-sm btn-outline-success mt-1"><i class="bi bi-telephone-fill"></i> Call Now</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Actions -->
        <div class="col-lg-4">
            
            <!-- Evidence -->
            <div class="detail-card mb-4">
                <div class="section-title">Evidence / Media</div>
                <img src="https://images.unsplash.com/photo-1599320739626-d2495748d5d4?q=80&w=1000&auto=format&fit=crop" class="evidence-img mb-2" alt="Scene Photo">
                <small class="text-secondary"><i class="bi bi-paperclip"></i> 1 Photo Attached</small>
            </div>

            <!-- Dispatch Controls -->
            <div class="detail-card">
                <div class="section-title">Command Actions</div>
                <p class="text-secondary small mb-3">Select primary response unit for dispatch.</p>
                
                <button class="btn-dispatch btn-police" onclick="alert('Police Units Dispatched!')">
                    <i class="bi bi-shield-fill-check"></i> Dispatch Police (191)
                </button>
                <button class="btn-dispatch btn-fire" onclick="alert('Fire/Rescue Dispatched!')">
                    <i class="bi bi-fire"></i> Dispatch Fire (199)
                </button>
                <button class="btn-dispatch btn-ems" onclick="alert('Ambulance Dispatched!')">
                    <i class="bi bi-hospital-fill"></i> Dispatch EMS (1669)
                </button>

                <hr class="border-secondary border-opacity-25 my-4">

                <button class="btn-dispatch mark-resolved">
                    <i class="bi bi-check-circle-fill"></i> Mark as Resolved
                </button>
            </div>
        </div>
    </div>

</div>

</body>
</html>

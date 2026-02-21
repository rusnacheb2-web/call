<!-- Master Layout Component -->
<style>
    /* Global Font */
    @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap');

    /* Premium Navbar Styling */
    .navbar-custom {
        background-color: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        padding: 15px 0;
        transition: all 0.3s ease;
    }

    .navbar-brand-text {
        font-family: 'Prompt', sans-serif;
        font-weight: 700;
        color: #dc3545 !important;
        letter-spacing: -0.5px;
        font-size: 1.4rem;
    }

    .nav-link-custom {
        color: #555 !important;
        font-weight: 500;
        margin: 0 8px;
        padding: 8px 16px !important;
        border-radius: 50px;
        transition: all 0.2s;
    }

    .nav-link-custom:hover {
        background-color: #fff0f0;
        color: #dc3545 !important;
        transform: translateY(-1px);
    }

    .nav-link-custom.active {
        background-color: #dc3545;
        color: white !important;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
    }

    .navbar-toggler {
        border: none;
        padding: 0;
    }
    
    .navbar-toggler:focus {
        box-shadow: none;
    }

    /* Logo Animation */
    .logo-img {
        transition: transform 0.3s;
    }
    .navbar-brand:hover .logo-img {
        transform: scale(1.05);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="./index.php">
      <img src="https://cdn-icons-png.flaticon.com/512/1032/1032989.png" alt="Logo" width="40" height="40" class="logo-img">
      <span class="navbar-brand-text">Emergency<span class="text-dark">191</span></span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="./index.php">
                <i class="bi bi-speedometer2 me-1"></i> Command Center
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'user.php' ? 'active' : ''; ?>" href="./user.php">
                <i class="bi bi-exclamation-circle me-1"></i> แจ้งเหตุ
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'bill.php' ? 'active' : ''; ?>" href="./bill.php">
                <i class="bi bi-list-task me-1"></i> ตรวจสอบสถานะ
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'kiki.php' ? 'active' : ''; ?>" href="./kiki.php">
                <i class="bi bi-graph-up me-1"></i> สรุปรายงาน
            </a>
        </li>
<li class="nav-item">
            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'kiki.php' ? 'active' : ''; ?>" href="./profile.php">
                <i class="bi bi-graph-up me-1"></i> โปรไฟล์
            </a>
        </li>
   <li class="nav-item">
            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'kiki.php' ? 'active' : ''; ?>" href="./logout.php">
                <i class="bi bi-graph-up me-1"></i> ออกจากระบบ
            </a>
        </li>





      </ul>
    </div>
  </div>
</nav>

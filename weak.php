<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "call";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว");
}


?>



<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แจ้งเหตุฉุกเฉิน (Citizen Report)</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Prompt', sans-serif;
            color: #333;
        }

        .header-bg {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 40px 0 80px;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            position: relative;
        }

        .report-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }

        .form-label-custom {
            font-weight: 600;
            margin-bottom: 8px;
            color: #495057;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .type-selector-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        @media (min-width: 768px) {
            .type-selector-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .type-option {
            background: #f8f9fa;
            border: 2px solid transparent;
            border-radius: 15px;
            padding: 20px 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .type-option:hover {
            background: #ffeaea;
        }

        .type-option.active {
            border-color: #dc3545;
            background: #fff0f0;
            color: #dc3545;
        }

        .type-icon {
            font-size: 2rem;
            margin-bottom: 8px;
            display: block;
        }

        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: 0.2s;
            background: #fafafa;
        }

        .upload-area:hover {
            border-color: #dc3545;
            background: #fff;
        }

        .btn-submit {
            background: linear-gradient(90deg, #dc3545, #ff4d5a);
            border: none;
            padding: 15px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
            transition: transform 0.2s;
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        .footer-text {
            text-align: center;
            margin-top: 40px;
            color: #888;
            font-size: 0.9rem;
        }

        .location-btn {
            color: #dc3545;
            border-color: #dc3545;
        }
        .location-btn:hover {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

<?php include("./master/master.php"); ?>

<div class="header-bg text-center">
    <div class="container">
        <h2 class="fw-bold mb-2">แจ้งเหตุฉุกเฉิน (SOS)</h2>
        <p class="opacity-75 mb-0">กรุณากรอกข้อมูลให้ครบถ้วนเพื่อให้เจ้าหน้าที่เข้าช่วยเหลือได้ทันท่วงที</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="report-card">
                <form id="emergencyForm" onsubmit="submitForm(event)" method="POST" action="">
                    
                    <!-- Location Section -->
                    <div class="mb-4">
                        <label class="form-label-custom"><i class="bi bi-geo-alt-fill text-danger"></i> สถานที่เกิดเหตุ</label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg" id="location" placeholder="ระบุสถานที่ หรือ จุดสังเกต" name="location" required>
                            <button type="button" class="btn btn-outline-danger location-btn" onclick="getLocation()">
                                <i class="bi bi-crosshair"></i> พิกัดปัจจุบัน
                            </button>
                        </div>
                        <div class="form-text"><i id="gps-status"></i></div>
                    </div>

                    <!-- Type Selector -->
                    <div class="mb-4">
                        <label class="form-label-custom"><i class="bi bi-exclamation-circle-fill text-danger"></i> ประเภทเหตุการณ์</label>
                        <div class="type-selector-grid" id="typeGrid">
                            <div class="type-option" onclick="selectType(this, 'อุบัติเหตุ')">
                                <i class="bi bi-car-front-fill type-icon text-warning"></i>
                                <div>อุบัติเหตุ</div>
                            </div>
                            <div class="type-option" onclick="selectType(this, 'ไฟไหม้')">
                                <i class="bi bi-fire type-icon text-danger"></i>
                                <div>ไฟไหม้</div>
                            </div>
                            <div class="type-option" onclick="selectType(this, 'เจ็บป่วย')">
                                <i class="bi bi-heart-pulse-fill type-icon text-success"></i>
                                <div>เจ็บป่วย</div>
                            </div>
                            <div class="type-option" onclick="selectType(this, 'อาชญากรรม')">
                                <i class="bi bi-shield-fill-exclamation type-icon text-dark"></i>
                                <div>อาชญากรรม</div>
                            </div>
                        </div>
                        <input type="hidden" id="selectedType" name="type" required>
                    </div>

                    <!-- Photo Upload -->
                    <div class="mb-4">
                        <label class="form-label-custom"><i class="bi bi-camera-fill text-danger"></i> รูปภาพประกอบ (ถ้ามี)</label>
                        <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                            <i class="bi bi-cloud-arrow-up-fill fs-1 text-secondary"></i>
                            <p class="mb-0 mt-2 text-muted">แตะเพื่อถ่ายรูป หรือ อัปโหลดจากคลังภาพ</p>
                            <input type="file" id="fileInput" hidden accept="image/*" onchange="previewImage(this)">
                        </div>
                        <div id="imagePreview" class="mt-3 text-center d-none">
                            <img src="" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label-custom">ชื่อผู้แจ้ง</label>
                            <input type="text" class="form-control" placeholder="ชื่อ-นามสกุล">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">เบอร์โทรติดต่อกลับ</label>
                            <input type="tel" class="form-control" placeholder="0xx-xxx-xxxx" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-custom">เลขบัตรประชาชน</label>
                        <input type="text" class="form-control" placeholder="เลขบัตรประชาชน 13 หลัก" maxlength="13" pattern="\d{13}">
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mt-5">
                        <button type="submit" name="submit" class="btn btn-danger btn-submit text-white">
                             แจ้งเหตุทันที <i class="bi bi-send-fill ms-2"></i>
                        </button>
                    </div>

  
                 <?php

if (isset($_POST["submit"])) {

    $id    = $_SESSION['id']; // id ของ user
    $location   = $_POST["location"];
    $type = $_POST["type"];
    $image    = $_POST["image"];
    $name_informant   = $_POST["name_informant"];
    $phone      = $_POST["phone"];
    $id_card_informant = $_POST["id_card_informant"];

    $sql = "UPDATE report SET
                location   = ?,
                type = ?,
                image    = ?,
                name_informant   = ?,
                phone      = ?,
                id_card_informant = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssii",
        $location,
        $type,
        $image,
        $name_informant,
        $phone,
        $id_card_informant,
        $id
    );

    if ($stmt->execute()) {
        echo "<script>
            alert('บันทึกข้อมูลเรียบร้อย');
            location.href='./bill.php';
        </script>";
    } else {
        echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
    }
}
?>


  
          </form>

            </div>
        </div>
    </div>
    
    <div class="footer-text">
        <p>© 2025 ศูนย์รับแจ้งเหตุฉุกเฉิน | ข้อมูลของคุณจะถูกเก็บเป็นความลับ</p>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="modal-body">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h3>รับแจ้งเหตุแล้ว!</h3>
                <p class="text-muted">เจ้าหน้าที่กำลังตรวจสอบข้อมูลและจะดำเนินการทันที</p>
                <div class="alert alert-warning mt-3">
                    <small>กรุณารอรับสายจากเจ้าหน้าที่ (หากจำเป็น)</small>
                </div>
                <button type="button" class="btn btn-outline-secondary w-100 mt-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function selectType(element, typeName) {
        // Remove active class from all
        document.querySelectorAll('.type-option').forEach(el => el.classList.remove('active'));
        // Add to clicked
        element.classList.add('active');
        // Set hidden input
        document.getElementById('selectedType').value = typeName;
    }

    function getLocation() {
        const status = document.getElementById('gps-status');
        if (navigator.geolocation) {
            status.innerHTML = '<span class="text-primary spinner-border spinner-border-sm"></span> กำลังค้นหาพิกัด...';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude.toFixed(6);
                    const long = position.coords.longitude.toFixed(6);
                    document.getElementById('locationInput').value = `พิกัด GPS: ${lat}, ${long}`;
                    status.innerHTML = '<span class="text-success"><i class="bi bi-check-circle"></i> ระบุพิกัดเรียบร้อย</span>';
                },
                () => {
                    status.innerHTML = '<span class="text-danger">ไม่สามารถระบุพิกัดได้</span>';
                }
            );
        } else {
            status.innerHTML = "Browser ไม่รองรับ Geolocation";
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                preview.classList.remove('d-none');
                preview.querySelector('img').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function submitForm(event) {
        event.preventDefault();
        
        // Check type selection
        if(!document.getElementById('selectedType').value) {
            alert('กรุณาเลือกประเภทเหตุการณ์');
            return;
        }

        // Show Success Modal
        var myModal = new bootstrap.Modal(document.getElementById('successModal'));
        myModal.show();
        
        // Reset form
        event.target.reset();
        document.querySelectorAll('.type-option').forEach(el => el.classList.remove('active'));
        document.getElementById('imagePreview').classList.add('d-none');
    }
</script>

</body>
</html>
















หน้า user.php





<?php

session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "call";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว");
}

// เช็ก login ตรงนี้เลย
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}


?>



<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แจ้งเหตุฉุกเฉิน (Citizen Report)</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Prompt', sans-serif;
            color: #333;
        }

        .header-bg {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 40px 0 80px;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            position: relative;
        }

        .report-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }

        .form-label-custom {
            font-weight: 600;
            margin-bottom: 8px;
            color: #495057;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .type-selector-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        @media (min-width: 768px) {
            .type-selector-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .type-option {
            background: #f8f9fa;
            border: 2px solid transparent;
            border-radius: 15px;
            padding: 20px 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .type-option:hover {
            background: #ffeaea;
        }

        .type-option.active {
            border-color: #dc3545;
            background: #fff0f0;
            color: #dc3545;
        }

        .type-icon {
            font-size: 2rem;
            margin-bottom: 8px;
            display: block;
        }

        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: 0.2s;
            background: #fafafa;
        }

        .upload-area:hover {
            border-color: #dc3545;
            background: #fff;
        }

        .btn-submit {
            background: linear-gradient(90deg, #dc3545, #ff4d5a);
            border: none;
            padding: 15px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
            transition: transform 0.2s;
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        .footer-text {
            text-align: center;
            margin-top: 40px;
            color: #888;
            font-size: 0.9rem;
        }

        .location-btn {
            color: #dc3545;
            border-color: #dc3545;
        }
        .location-btn:hover {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

<?php include("./master/master.php"); ?>

<div class="header-bg text-center">
    <div class="container">
        <h2 class="fw-bold mb-2">แจ้งเหตุฉุกเฉิน (SOS)</h2>
        <p class="opacity-75 mb-0">กรุณากรอกข้อมูลให้ครบถ้วนเพื่อให้เจ้าหน้าที่เข้าช่วยเหลือได้ทันท่วงที</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="report-card">
<form method="POST" enctype="multipart/form-data">
                    
                    <!-- Location Section -->
                    <div class="mb-4">
                        <label class="form-label-custom"><i class="bi bi-geo-alt-fill text-danger"></i> สถานที่เกิดเหตุ</label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg"
       id="location"
       name="location"
       placeholder="ระบุสถานที่ หรือ จุดสังเกต"
       required>

                        </div>
                        <div class="form-text"><i id="gps-status"></i></div>
                    </div>

                    <!-- Type Selector -->
                    <div class="mb-4">
                        <label class="form-label-custom"><i class="bi bi-exclamation-circle-fill text-danger"></i> ประเภทเหตุการณ์</label>
                        <div class="type-selector-grid" id="typeGrid">
                            <div class="type-option" onclick="selectType(this, 'อุบัติเหตุ')">
                                <i class="bi bi-car-front-fill type-icon text-warning"></i>
                                <div>อุบัติเหตุ</div>
                            </div>
                            <div class="type-option" onclick="selectType(this, 'ไฟไหม้')">
                                <i class="bi bi-fire type-icon text-danger"></i>
                                <div>ไฟไหม้</div>
                            </div>
                            <div class="type-option" onclick="selectType(this, 'เจ็บป่วย')">
                                <i class="bi bi-heart-pulse-fill type-icon text-success"></i>
                                <div>เจ็บป่วย</div>
                            </div>
                            <div class="type-option" onclick="selectType(this, 'อาชญากรรม')">
                                <i class="bi bi-shield-fill-exclamation type-icon text-dark"></i>
                                <div>อาชญากรรม</div>
                            </div>
                        </div>
                        <input type="hidden" id="selectedType" name="type" required>
                    </div>

                    <!-- Photo Upload -->
                    <div class="mb-4">
                        <label class="form-label-custom"><i class="bi bi-camera-fill text-danger"></i> รูปภาพประกอบ (ถ้ามี)</label>
                        <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                            <i class="bi bi-cloud-arrow-up-fill fs-1 text-secondary"></i>
                            <p class="mb-0 mt-2 text-muted">แตะเพื่อถ่ายรูป หรือ อัปโหลดจากคลังภาพ</p>
                            <input type="file" id="fileInput" hidden accept="image/*" onchange="previewImage(this)" name="image">
                        </div>
                        <div id="imagePreview" class="mt-3 text-center d-none">
                            <img src="" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label-custom">ชื่อผู้แจ้ง</label>
<input type="text" class="form-control" name="name_informant" placeholder="ชื่อ-นามสกุล" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">เบอร์โทรติดต่อกลับ</label>
<input type="tel" class="form-control" name="phone" placeholder="0xx-xxx-xxxx" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-custom">เลขบัตรประชาชน</label>
<input type="text" class="form-control" name="id_card_informant"
       placeholder="เลขบัตรประชาชน 13 หลัก"
       maxlength="13" pattern="\d{13}" required>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mt-5">
                        <button type="submit" name="submit" class="btn btn-danger btn-submit text-white">
                             แจ้งเหตุทันที <i class="bi bi-send-fill ms-2"></i>
                        </button>
                    </div>

 <?php

if (!isset($_SESSION['id'])) {
    die("กรุณาเข้าสู่ระบบก่อน");
}

if (isset($_POST["submit"])) {

    $user_id = $_SESSION['id']; // ✅ ใช้ตัวเดียวกัน
    $location = $_POST['location'];
    $type = $_POST['type'];
    $name_informant = $_POST['name_informant'];
    $phone = $_POST['phone'];
    $id_card_informant = $_POST['id_card_informant'];

    // ===== Upload Image =====
    $image_name = null;
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $upload_path = "uploads/" . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            die("อัปโหลดรูปไม่สำเร็จ");
        }
    }

    // ===== Insert Data =====
    $sql = "INSERT INTO report 
            (user_id, location, type, image, name_informant, phone, id_card_informant)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "isssssi",
        $user_id,
        $location,
        $type,
        $image_name,
        $name_informant,
        $phone,
        $id_card_informant
    );

    if ($stmt->execute()) {
        echo "<script>
            alert('แจ้งเหตุสำเร็จ');
            window.location.href = 'bill.php';
        </script>";
    } else {
        echo "บันทึกข้อมูลไม่สำเร็จ: " . $stmt->error;
    }
}
?>

          </form>

            </div>
        </div>
    </div>
    
    <div class="footer-text">
        <p>© 2025 ศูนย์รับแจ้งเหตุฉุกเฉิน | ข้อมูลของคุณจะถูกเก็บเป็นความลับ</p>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="modal-body">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h3>รับแจ้งเหตุแล้ว!</h3>
                <p class="text-muted">เจ้าหน้าที่กำลังตรวจสอบข้อมูลและจะดำเนินการทันที</p>
                <div class="alert alert-warning mt-3">
                    <small>กรุณารอรับสายจากเจ้าหน้าที่ (หากจำเป็น)</small>
                </div>
                <button type="button" class="btn btn-outline-secondary w-100 mt-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function selectType(element, typeName) {
        // Remove active class from all
        document.querySelectorAll('.type-option').forEach(el => el.classList.remove('active'));
        // Add to clicked
        element.classList.add('active');
        // Set hidden input
        document.getElementById('selectedType').value = typeName;
    }

    function getLocation() {
        const status = document.getElementById('gps-status');
        if (navigator.geolocation) {
            status.innerHTML = '<span class="text-primary spinner-border spinner-border-sm"></span> กำลังค้นหาพิกัด...';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude.toFixed(6);
                    const long = position.coords.longitude.toFixed(6);
                    document.getElementById('location').value = `พิกัด GPS: ${lat}, ${long}`;
                    status.innerHTML = '<span class="text-success"><i class="bi bi-check-circle"></i> ระบุพิกัดเรียบร้อย</span>';
                },
                () => {
                    status.innerHTML = '<span class="text-danger">ไม่สามารถระบุพิกัดได้</span>';
                }
            );
        } else {
            status.innerHTML = "Browser ไม่รองรับ Geolocation";
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                preview.classList.remove('d-none');
                preview.querySelector('img').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function submitForm(event) {
        event.preventDefault();
        
        // Check type selection
        if(!document.getElementById('selectedType').value) {
            alert('กรุณาเลือกประเภทเหตุการณ์');
            return;
        }

        // Show Success Modal
        var myModal = new bootstrap.Modal(document.getElementById('successModal'));
        myModal.show();
        
        // Reset form
        event.target.reset();
        document.querySelectorAll('.type-option').forEach(el => el.classList.remove('active'));
        document.getElementById('imagePreview').classList.add('d-none');
    }
</script>

</body>
</html>






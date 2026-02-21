<?php
session_start();
include("./connect.php");
if(isset($_SESSION["username"])){
  header("location ./");
  exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Login | Emergency Call System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #b30000, #ff4b4b);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: #fff;
            max-width: 420px;
            width: 100%;
            padding: 35px 30px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,.35);
        }
        h2 { text-align:center; color:#b30000; }
        p { text-align:center; color:#555; }
        label { font-weight:bold; }
        input {
            width:100%;
            padding:12px;
            border-radius:10px;
            border:1px solid #ccc;
            margin-bottom:15px;
        }
        button {
            width:100%;
            background:#b30000;
            color:#fff;
            border:none;
            padding:14px;
            border-radius:12px;
            font-weight:bold;
            cursor:pointer;
        }
        button:hover { background:#990000; }
        .error {
            background:#ffe6e6;
            color:#990000;
            padding:10px;
            border-radius:10px;
            margin-bottom:15px;
            text-align:center;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>🔐 เข้าสู่ระบบผู้ใช้</h2>
    <p>Emergency Call System</p>

 
    <form method="post" action="">
        <label>ชื่อผู้ใช้</label>
        <input type="text" name="username" required>

        <label>รหัสผ่าน</label>
        <input type="password" name="password" required>

        <button type="submit" name="submit">เข้าสู่ระบบ</button>
              <?php
            if(isset($_POST["submit"])){
              $username = $_POST["username"];
              $password = $_POST["password"];
              $sql = "SELECT * FROM users WHERE username = '".$username."' AND password = '".$password."'";
              $result = $conn->query($sql);
              if ($result->num_rows == 1){
                $row = $result->fetch_assoc();
                $_SESSION["id"] = $row["id"];
                $_SESSION["username"] = $row["username"];

                echo' <script> 
                        alert("Login Successfully");
                        location.href="./index.php";
                    </script> ';
               
              }else{
                echo' <script> 
                alert("Login Fail T___T ");
                location.href="./login.php";
            </script> ';              }

            }
        ?>
    </form>
</div>

</body>
</html>

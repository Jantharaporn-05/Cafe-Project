<?php
session_start();
require_once 'config/db_connect.php';

$error_msg = '';

// รับค่าหน้าที่จะให้เด้งไปหลังจากล็อกอินสำเร็จ (ถ้าไม่มีให้กลับไปหน้าแรก)
$redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? 'index1.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // ดึงข้อมูลผู้ใช้จากฐานข้อมูล
        $stmt = $conn->prepare("SELECT id, username, password, role FROM userscafe WHERE username = :username LIMIT 1");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // ตรวจสอบว่าพบผู้ใช้และรหัสผ่านถูกต้องหรือไม่
        if ($user && password_verify($password, $user['password'])) {

            // สร้าง Session 
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // เก็บสิทธิ์การใช้งาน (Role) ไว้ใน Session

            // --- ส่วนที่ฉลาดที่สุด: แยกทางเดินอัตโนมัติ ---
            if ($user['role'] === 'admin') {
                // ถ้าเป็นแอดมิน ให้ส่งไปหน้า Dashboard
                header("Location: admin/dashboard.php");
            } else {
                // ถ้าเป็นผู้ใช้ทั่วไป ให้ส่งไปหน้าตะกร้าสินค้า/หน้าแรก ตามที่กดมา
                header("Location: " . $redirect);
            }
            exit; // จบการทำงานทันที

        } else {
            $error_msg = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!";
        }
    } else {
        $error_msg = "กรุณากรอกข้อมูลให้ครบถ้วน";
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ | Moom Marm Cafe</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            font-family: 'Prompt', sans-serif;
        }

        .login-wrapper {
            flex: 1;
            background-color: #f5e6c8;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .login-split-container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            flex-wrap: wrap;
        }

        .login-brand {
            flex: 1;
            min-width: 300px;
            text-align: center;
            color: #8d6e63;
        }

        .login-brand img {
            width: 250px;
            height: 250px;
            object-fit: contain;
            background-color: white;
            border-radius: 50%;
            padding: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .login-brand h1 {
            margin: 0;
            font-size: 36px;
            text-shadow: none;
        }

        .login-brand p {
            font-size: 18px;
            margin-top: 10px;
            opacity: 1;
        }

        .login-box {
            flex: 0 0 400px;
            max-width: 100%;
            background: white;
            padding: 40px 30px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        /* ใช้สีเขียวผสมน้ำตาลเพื่อความเป็นกลาง */
        .login-box h2 {
            color: var(--color-brown-dark);
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 24px;
            text-align: left;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 15px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-green);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background-color: var(--color-brown-dark);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #5d4037;
        }

        .error {
            color: #d9534f;
            margin-bottom: 15px;
            background: #fdf2f2;
            padding: 10px;
            border-radius: 4px;
            font-size: 14px;
            border-left: 4px solid #d9534f;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: #999;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #eee;
        }

        .divider::before {
            margin-right: .5em;
        }

        .divider::after {
            margin-left: .5em;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: var(--color-brown-dark);
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="login-wrapper">
        <div class="login-split-container">
            <div class="login-brand">
                <img src="assets/logo.png" alt="Moom Marm Cafe Logo">
                <h1>Moom Marm Cafe</h1>
                <p>เข้าสู่ระบบเพื่อใช้งาน</p>
            </div>

            <div class="login-box">
                <h2>ลงชื่อเข้าใช้</h2>

                <?php if ($error_msg != ''): ?>
                    <div class="error"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">

                    <input type="text" name="username" class="form-control" placeholder="ชื่อผู้ใช้งาน (Username)"
                        required>
                    <input type="password" name="password" class="form-control" placeholder="รหัสผ่าน (Password)"
                        required>
                    <button type="submit" class="btn-login">เข้าสู่ระบบ</button>
                </form>

                <div class="divider">หรือ</div>

                <a href="register.php"
                    style="display: block; text-align: center; color: var(--color-green); font-weight: bold; text-decoration: none; margin-bottom: 15px; font-size: 16px;">
                    ✨ สร้างบัญชีใหม่ (สมัครสมาชิก)
                </a>

                <a href="index1.php" class="back-link">กลับไปเลือกดูเมนูหน้าร้าน</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>

</html>
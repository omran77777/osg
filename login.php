<?php
session_start();

$conn = new mysqli("localhost", "root", "", "portfolio");

// تحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$error = "";

// تحقق فقط عند الضغط على زر تسجيل الدخول
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // بيانات افتراضية (admin / admin)
    if ($username === "admin" && $password === "admin") {
        $_SESSION['admin'] = $username;
        echo "<script>alert('تم تسجيل الدخول بنجاح ✅'); window.location='dashboard.php';</script>";
        exit;
    } else {
        // تحقق من قاعدة البيانات
        $sql = "SELECT * FROM `admin` WHERE username = ? AND password = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("خطأ في الاستعلام: " . $conn->error);
        }

        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $_SESSION['admin'] = $username;
            echo "<script>alert('تم تسجيل الدخول بنجاح ✅'); window.location='dashboard.php';</script>";
            exit;
        } else {
            $error = "❌ اسم المستخدم أو كلمة المرور غير صحيحة";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل دخول الأدمن</title>
<style>
    :root {
        --main-color: hsl(358,94%,58%);
        --hover-color: hsl(358,87%,64%);
        --bg-color: #f5f6fa;
        --card-bg: #fff;
        --text-color: #333;
        --shadow-color: rgba(0,0,0,0.1);
    }

    body {
        margin: 0;
        font-family: "Tajawal", sans-serif;
        background: var(--bg-color);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-form {
        width: 100%;
        max-width: 380px;
        padding: 2rem;
        background: var(--card-bg);
        border-radius: 1rem;
        box-shadow: 0 10px 25px var(--shadow-color);
        text-align: center;
        animation: fadeIn 0.8s ease-in-out;
    }

    .login-form h2 {
        margin-bottom: 1rem;
        color: var(--main-color);
    }

    .login-form input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        outline: none;
        transition: border 0.3s ease;
    }

    .login-form input:focus {
        border-color: var(--main-color);
        box-shadow: 0 0 5px var(--hover-color);
    }

    .login-form button {
        width: 100%;
        padding: 12px;
        background: var(--main-color);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s;
    }

    .login-form button:hover {
        background: var(--hover-color);
        transform: translateY(-3px);
    }

    .error {
        background: #ffe5e5;
        color: #d93025;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body style="background: #f5f6fa; display:flex; justify-content:center; align-items:center; height:100vh; overflow:hidden;">

    <div class="login-form-container" style="position: relative; width: 400px; height: 500px; border-radius: 1rem; overflow: hidden; transition: all 0.6s ease; cursor:pointer; box-shadow:0 15px 30px rgba(0,0,0,0.2);">

        <!-- الصورة الكبيرة -->
        <div class="login-image" style="width:100%; height:100%; position:absolute; top:0; left:0; background: url('Photos/main.jpg') center/cover no-repeat; filter: brightness(0.7); transition: all 0.6s ease;">
            <div class="name-text" style="position:absolute; bottom:30px; width:100%; text-align:center; color:#fff; font-size:2.2rem; font-weight:bold; text-shadow: 0 2px 10px rgba(0,0,0,0.7); transition: all 0.6s ease;">Wellcome</div>
        </div>

        <!-- الفورم المخفي -->
        <div class="login-form" style="position:absolute; top:0; left:0; width:100%; height:100%; padding:2rem; background: rgba(255,255,255,0.95); opacity:0; transform: translateY(20px); display:flex; flex-direction:column; justify-content:center; align-items:center; transition: all 0.6s ease; border-radius:1rem;">
            <?php if(!empty($error)) echo '<div class="error">'.$error.'</div>'; ?>
            <form method="POST" style="width:100%;">
                <input type="text" name="username" placeholder="👤 اسم المستخدم" required style="margin-bottom:10px; padding:12px; width:100%; border-radius:8px; border:1px solid #ddd;">
                <input type="password" name="password" placeholder="🔒 كلمة المرور" required style="margin-bottom:15px; padding:12px; width:100%; border-radius:8px; border:1px solid #ddd;">
                <button type="submit" name="login" style="width:100%; padding:12px; border:none; border-radius:8px; background:#ff3b5c; color:#fff; font-size:1rem; cursor:pointer; transition:0.3s;">دخول</button>
            </form>
        </div>

    </div>

    <script>
        const container = document.querySelector('.login-form-container');
        const form = document.querySelector('.login-form');
        const image = document.querySelector('.login-image');
        const nameText = document.querySelector('.name-text');

        container.addEventListener('mouseenter', () => {
            form.style.opacity = 1;
            form.style.transform = "translateY(0)";
            image.style.filter = "brightness(0.5) blur(2px)";
            image.style.transform = "scale(1.05)";
            nameText.style.bottom = "20px";
            nameText.style.fontSize = "1.8rem";
        });

        container.addEventListener('mouseleave', () => {
            form.style.opacity = 0;
            form.style.transform = "translateY(20px)";
            image.style.filter = "brightness(0.7) blur(0px)";
            image.style.transform = "scale(1)";
            nameText.style.bottom = "30px";
            nameText.style.fontSize = "2.2rem";
        });
    </script>
</body>

</body>

</body>
</html>

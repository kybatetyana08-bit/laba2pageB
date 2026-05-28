<?php
require_once 'auth.php';

if (isAuthorized()) {
    header('Location: admin.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = isset($_POST['login']) ? trim($_POST['login']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (checkLogin($login, $password)) {
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Невірний логін або пароль!';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід в адмін-панель</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: var(--dark-blue);
        }
        .login-card {
            background: var(--white);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        .login-card h2 {
            margin-bottom: 20px;
            color: var(--dark-blue);
            text-align: center;
        }
        .login-card input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .login-card button {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            border: none;
            color: var(--dark-blue);
            font-weight: bold;
            cursor: pointer;
            border-radius: 4px;
        }
        .server-error {
            color: #ff5252;
            text-align: center;
            margin-bottom: 15px;
            font-weight: 500;
        }
    </style>
</head>
<body class="login-body">
    <div class="login-card">
        <h2>Вхід для Адміна</h2>
        <?php if (!empty($error)): ?>
            <div class="server-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <input type="text" name="login" placeholder="Логін (admin)" required autocomplete="off">
            <input type="password" name="password" placeholder="Пароль (admin)" required>
            <button type="submit" class="btn">Увійти</button>
        </form>
    </div>
</body>
</html>
<?php
require_once 'auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout();
    header('Location: login.php');
    exit;
}

if (!isAuthorized()) {
    header('Location: login.php');
    exit;
}

$file = 'storage/subscriptions.json';
$subscribers = [];
if (file_exists($file)) {
    $subscribers = json_decode(file_get_contents($file), true) ?? [];
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель керування підписками</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-page { padding: 40px 0; background: #f4f6f9; min-height: 100vh; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #ddd; padding-bottom: 15px; }
        .admin-header h1 { color: var(--dark-blue); }
        .logout-link { background: #ff5252; color: white !important; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: 600; }
        .logout-link:hover { background: #d32f2f; }
        .admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .admin-table th, .admin-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .admin-table th { background-color: var(--dark-blue); color: var(--white); font-weight: 600; }
        .admin-table tr:hover { background-color: #fcfcfc; }
        .no-data { text-align: center; padding: 30px; color: var(--text-light); font-style: italic; }
    </style>
</head>
<body class="admin-page">
    <div class="container">
        <div class="admin-header">
            <h1>Панель керування: База підписок Buzz</h1>
            <a href="admin.php?action=logout" class="logout-link">Вийти з системи</a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ім'я підписника</th>
                    <th>Email адреса</th>
                    <th>Дата та час підписки</th>
                    <th>IP-адреса</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($subscribers)): ?>
                    <tr>
                        <td colspan="5" class="no-data">База підписок наразі порожня.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($subscribers as $index => $sub): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($sub['name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($sub['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($sub['date'] ?? ''); ?></td>
                            <td><small style="color: #888;"><?php echo htmlspecialchars($sub['user_ip'] ?? ''); ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
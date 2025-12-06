<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/functions.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login_user($conn, $email, $password)) {
        redirect('dashboard.php');
        exit;
    } else {
        $err = "invalid login";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/...tailwind.min.css" rel="stylesheet">
</head>
<body class="p-6">
<div class="max-w-sm mx-auto">

    <h1 class="text-2xl font-bold mb-4">Login</h1>

    <?php if (!empty($err)): ?>
        <div class="text-red-600"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="post">
        <input name="email" placeholder="Email" class="w-full border p-2 mb-2">
        <input name="password" type="password" placeholder="Password" class="w-full border p-2 mb-2">
        <button class="w-full bg-blue-600 text-white p-2">Login</button>
        <p class="mt-3 text-sm">No account? 
            <a href="register.php" class="text-blue-600">Register</a>
        </p>
    </form>

</div>
</body>
</html>

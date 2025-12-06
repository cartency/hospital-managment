<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="p-6">
<div class="max-w-xl mx-auto">

  <h1 class="text-2xl font-bold">
    Welcome, <?= e($_SESSION['user_name']) ?>
  </h1>

  <nav class="mt-4 space-x-3">
    <a href="medicines/list.php" class="text-blue-600">Medicines</a>
    <a href="requests/create.php" class="text-blue-600">Request</a>
    <a href="requests/my_requests.php" class="text-blue-600">My Requests</a>
    <a href="logout.php" class="text-red-600">Logout</a>
  </nav>

</div>
</body>
</html>

<?php
require __DIR__ . '/../../includes/config.php';
require __DIR__ . '/../../includes/auth.php';
$id = (int)($_GET['id'] ?? 0);
$res = mysqli_query($conn,"SELECT * FROM medicines WHERE id={$id} LIMIT 1");
$row = mysqli_fetch_assoc($res);
if (!$row) die('Not found');
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>View</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head><body class="p-6">
<div class="max-w-lg mx-auto">
  <h1 class="text-2xl font-bold"><?=e($row['name'])?></h1>
  <p class="mt-2">Stock: <?=e($row['stock'])?></p>
  <p class="mt-2">Desc: <?=e($row['description'])?></p>
  <a class="mt-4 inline-block" href="list.php">Back</a>
</div>
</body></html>
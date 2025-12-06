<?php
require __DIR__ . '/../../includes/config.php';
require __DIR__ . '/../../includes/auth.php';
$res = mysqli_query($conn,"SELECT*FORM medicines ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicines</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"> 
</head
><body class="p-6"> <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Medicines</h1>
  <a href="add.php" class="bg-green-600 text-white px-3 py-1">Add</a>
  <table class="w-full mt-4 border-collapse">
    <tr><th class="border px-2">#</th><th class="border px-2">Name</th><th class="border px-2">Stock</th><th class="border px-2">Action</th></tr>
    <?php while($r = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td class="border px-2"><?=e($r['id'])?></td>
        <td class="border px-2"><?=e($r['name'])?></td>
        <td class="border px-2"><?=e($r['stock'])?></td>
        <td class="border px-2"><a href="view.php?id=<?=$r['id']?>">View</a></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body></html>
</head>
<body>
    
</body>
</html>
<?php
require __DIR__ . '/../../includes/config.php';
require __DIR__ . '/../../includes/auth.php';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? '');
  $stock = (int)($_POST['stock'] ?? 0);
  $sql = "INSERT INTO medicines (name,stock) VALUES (?,?)";
  $stmt = mysqli_prepare($conn,$sql);
  mysqli_stmt_bind_param($stmt,'si',$name,$stock);
  if (mysqli_stmt_execute($stmt)) header('Location: list.php');
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Medicine</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head><body class="p-6">
<div class="max-w-sm mx-auto">
  <h1 class="text-2xl font-bold mb-4">Add Medicine</h1>
  <form method="post">
    <input name="name" placeholder="Name" class="w-full border p-2 mb-2">
    <input name="stock" type="number" value="0" class="w-full border p-2 mb-2">
    <button class="w-full bg-blue-600 text-white p-2">Save</button>
  </form>
</div>
</body></html>
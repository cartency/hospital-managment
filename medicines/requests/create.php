<?php
require __DIR__ . '/../../includes/config.php';
require __DIR__ . '/../../includes/auth.php';
$meds = mysqli_query($conn,'SELECT id,name,stock FROM medicines');
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $medicine_id = (int)($_POST['medicine_id'] ?? 0);
  $quantity = (int)($_POST['quantity'] ?? 1);
  $user_id = $_SESSION['user_id'];
  $sql = 'INSERT INTO requests (user_id,medicine_id,quantity) VALUES (?,?,?)';
  $stmt = mysqli_prepare($conn,$sql);
  mysqli_stmt_bind_param($stmt,'iii',$user_id,$medicine_id,$quantity);
  if (mysqli_stmt_execute($stmt)) header('Location: ../dashboard.php');
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Request</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head><body class="p-6">
<div class="max-w-sm mx-auto">
  <h1 class="text-2xl font-bold mb-4">Request Medicine</h1>
  <form method="post">
    <select name="medicine_id" class="w-full border p-2 mb-2">
      <?php while($m = mysqli_fetch_assoc($meds)): ?>
        <option value="<?=$m['id']?>"><?=e($m['name'])?> (stock: <?=$m['stock']?>)</option>
      <?php endwhile; ?>
    </select>
    <input name="quantity" type="number" value="1" class="w-full border p-2 mb-2">
    <button class="w-full bg-blue-600 text-white p-2">Send</button>
  </form>
</div>
</body></html>
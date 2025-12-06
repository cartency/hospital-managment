<?php require __DIR__ . '/../includes/config.php';
 require __DIR__ . '/../includes/functions.php';
  if ($_SERVER['REQUEST_METHOD']==='POST'){
     $name = trim($_POST['name'] ?? '');
      $email = trim($_POST['email'] ?? '');
       $password = $_POST['password'] ?? '';
        if ($name && $email && $password){
             if (register_user($conn,$name,$email,$password)) redirect('index.php');
              $err = 'Could not register'; }
               else $err = 'Fill all fields'; }
                ?> 
                <!doctype html>
                <html>
                    <head> 
                        <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
                         <title>Register</title> 
                         <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"> 
                        </head>
                        <body class="p-6">
                             <div class="max-w-sm mx-auto">
                                 <h1 class="text-2xl font-bold mb-4">Register</h1>
                                  <?php if(!empty($err)):?>
                                    <div class="text-red-600"><?=e($err)?></div>
                                    <?php endif;?>
                                     <form method="post">
                                         <input name="name" placeholder="Name" class="w-full border p-2 mb-2"> 
                                         <input name="email" placeholder="Email" class="w-full border p-2 mb-2">
                                          <input name="password" type="password" placeholder="Password" class="w-full border p-2 mb-2"> 
                                          <button class="w-full bg-green-600 text-white p-2">Register</button>
                                         </form>
                                          <p class="mt-3 text-sm">Have account? <a href="index.php" class="text-blue-600">Login</a></p> 
                                        </div> 
                                    </body>
                                    </html>
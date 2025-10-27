<?php

include 'config.php';
session_start();
if(isset($_POST['login'])){
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $query    = "SELECT * FROM users WHERE email = '$email'";
    $result   = mysqli_query($conn,$query);
    $user     = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
    }else{
        echo "Invalid email or password";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
  <div class="container mt-5">
    <div class="row justify-content-center text-center">
      <div class="col-md-6  bg-secondary">
        <form method="post">
         <h2 class="mt-2">Log In</h2>
         <div class="mb-3">
         <label for="" class="form-label"></label>
         <input type="email" class="form-control" name="email" placeholder="Enter Your email" required>
         </div>
        <div class="mb-3">
         <label for="" class="form-label"></label>
         <input type="password" class="form-control" name="password" placeholder="Enter Your Password"  required>
        </div>
        <!-- button -->
        <button type="submit" name="login" class="btn btn-primary w-50">Log In</button>
       </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
  </script>
</body>
</html>

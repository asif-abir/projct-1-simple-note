<?php
include 'config.php';

if(isset($_POST['register'])){
  $username   = $_POST['username'];
  $email      = $_POST['email'];
  $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $query = "INSERT INTO users (username,email,password) VALUES
  ('$username','$email', '$password')";

  if(mysqli_query($conn,$query)){
    echo "Registration successful";
  }else{
    echo "Error". mysqli_error($conn);
  }
}

?>

<!-- form -->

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
         <h2 class="mt-2">Register</h2>
         <div class="mb-3">
         <label for="" class="form-label"></label>
         <input type="text" class="form-control" name="username" placeholder="Enter Your Name"  required>
         </div>
         <div class="mb-3">
         <label for="" class="form-label"></label>
         <input type="email" class="form-control" name="email" placeholder="Enter Your email" required>
         </div>
        <div class="mb-3">
         <label for="" class="form-label"></label>
         <input type="password" class="form-control" name="password" placeholder="Enter Your Password"  required>
        </div>
        <!-- button -->
        <button type="submit" name="register" class="btn btn-primary w-50">Register</button>
       </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
  </script>
</body>
</html>

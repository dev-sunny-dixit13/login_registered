<?php
    session_start();
    if(isset($_SESSION["user"])) {
        header("location:index.php");
        die();
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration-form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php
        if(isset($_POST["submit"])){
            $FullName = $_POST["fullname"];
             $email = $_POST["email"];
              $password = $_POST["password"];
               $passwordRepeat = $_POST["repeat_password"];
            $passwordHash = password_hash($password,PASSWORD_DEFAULT);

               $errors = array();
               if(empty($FullName) OR empty($email) OR empty ($password) OR empty ( $passwordRepeat) ){
               array_push($errors,"All fields are required!");
               }
               if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
              array_push($errors, "Email is not valid!");
                }if(strlen($password)<8){
                array_push($errors,"Password must be at least 8 characters!");
                }
                if($password!==$passwordRepeat){
                    array_push($errors,"Password does not Match!");

                }

                  require_once"database.php";
              $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
               $rowCount =  mysqli_num_rows($result);
               if($rowCount>0){
                array_push($errors,"Email already exists!");
               }
                if(count($errors) > 0){
    foreach($errors as $error){
        echo "<div class='alert alert-danger'>$error</div>";
    }
}
else{
           require_once"database.php";
           $sql = "INSERT INTO users (Full_Name, email, password) VALUES (?, ?, ?)";
           $stmt=mysqli_stmt_init($conn);
          $prepareStmt= mysqli_stmt_prepare($stmt,$sql);
          if($prepareStmt){
            mysqli_stmt_bind_param($stmt,"sss",$FullName,$email,$passwordHash);
            mysqli_stmt_execute($stmt);
            echo "<div class= 'alert alert-success'> You are registered successfully.</div>";
          }
          else{
            die("Something went wrong!");
          }
        }
        }
?>
    <form action="registration.php" method="post">


    
     <div class="form-group">
        <input type="text" name="fullname"
        class="form-control" placeholder="Full Name">
    </div>

     <div class="form-group">
        <input type="email" 
         class="form-control" name="email" placeholder="email">
    </div>

     <div class="form-group">
        <input type="password"  class="form-control" name="password" placeholder="password">
    </div>

     <div class="form-group">
        <input type="text"  class="form-control" name="repeat_password" placeholder="repeat_password">
    </div>

   <div class="form-group">
    <input type="submit" 
    value="Register"   class="btn btn-primary"name="submit">
   </div>




    </form>
    <div>
        <p>already registered <a href="login.php">Login here</a></p>
    </div>
    </div>
    
</body>
</html>
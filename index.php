<?php
    session_start();
    if(!isset($_SESSION["user"])) {
        header("location:login.php");
        die();
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
     <title>User Dashboard</title>
</head>
<body>
    <div class="container">
        <h1>Welcome to the User Dashboard</h1>
        <p>This is a protected area that only logged-in users can access.</p>
        <a href="logout.php" class="btn btn-warning">Logout</a>
    </div>
</body>
</html>
<?php 
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'myi_database');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$error = "";

if (isset($_POST['sb'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

      $query = "INSERT INTO login ( email_id, password)
              VALUES ('$email', '$password')";
   $execute = mysqli_query($conn, $query);

     if (!$execute) {
            die("Query failed: " . mysqli_error($conn));
        } else {
            echo "<script>
                    alert('login Successfully!');
                    window.location.href = 'index.php';
                  </script>";
        
         // show only if not matched
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/style.css">
        
    <title>Login</title>

<style>
    input{
        
        background-color: rgb(253, 178, 134);
        text-align: center;
       
        font-weight: bold;
        border: 4px solid;
        border-radius: 1px;
        text-size-adjust: 10px bold;
        box-shadow: purple ;
       background-color: rgb(255,255,255,0.0001);
opacity: 0.0001px;
        border-top: hidden;
        border-left: hidden;
        border-right: hidden;
        font-size: 18px;
        
       
        


        
        
    
        
    }
   
    
    .Submit{
        background-color: rgb(8, 191, 8);
        text-align: center;
        font-weight: bold;
        border: 4px solid;
        border-radius: 10px;
        border-spacing: 10px;
        line-height: 30px;
        line-break: auto;
        cursor: pointer;
          text-size-adjust: 10px bold;
    

}
    
    body{
         
       background-image: url("images/img1.jpg");
       background-repeat: no-repeat;
       background-repeat: repeat-x;
       background-position: cover;
       background-size: cover;
        display: flex;
    }
</style>


</head>
<body>
    <form method="POST">
        
<div class="Login">

<h1>Login Form</h1>

    <tr> <td><label>
    Email id:</td></tr></label>
        <tr>
    <td>
<input type="email" name="email" placeholder=""></td></tr><br>
<tr><td><label>
Password:
</label></td></tr>
<tr><td><input type="password" name="password" placeholder=""></td></tr><br>
<tr><td>
<button type="Submit" name="sb" class="Submit">Login</button><br></td></tr>

 <p>Not Registered?<a href="register.php" alt="Create Account">Register</a></p>




</body>
</html>
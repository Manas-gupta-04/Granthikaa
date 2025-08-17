<?php 

$conn = mysqli_connect('localhost', 'root', '', 'myi_database');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}



if (isset($_POST['sb'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    $query = "INSERT INTO user (name, email_id, password, confirm_password)
              VALUES ('$name', '$email', '$password', '$confirm')";
              

    $execute = mysqli_query($conn, $query);

     if (!$execute) {
            die("Query failed: " . mysqli_error($conn));
        } else {
            echo "<script>
                    alert('Registered Successfully!');
                    .window.location.href = 'index.php';
                  </script>";
                  
        }
}
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/acct.css">
    <title>Create Account</title>
<style>
    input{
        text-align: center;
        box-sizing: 5px;
        width: 100%;
        line-height: 20%;
        font-family: Arial, Helvetica, sans-serif;
        font-weight: bold;
        text-size-adjust: 10px bold;
        font-style: bold;
         background-color: rgb(255,255,255,0.0001);
opacity: 0.0001px;
border: 5px solid;
border-left: hidden;
border-top: hidden;
border-right: hidden;
line-height: 30px;


        
        
    }
    .submit{
        background-color: rgb(30, 178, 30);
        text-align: center;
        font-weight: bold;
        border: 2px solid;
        border-radius: 5px;
        border-spacing: 10px;
        line-height: 20px;
        line-break: auto;
        cursor: pointer;
          text-size-adjust: 10px bold;
   width: 80px;
   height: 40px;
   margin-left: 130px;
   margin-top: 12px;
   font-size: 20px;
        }
        body{
            background-image: url("images/img1.jpg");
       background-repeat: no-repeat;
       background-repeat: repeat-x;
       background-position: cover;
       background-size: cover;
        display: flex;
        font-size: bold;
        color: black;
        
        }
        ::placeholder{
            color: black;
        }
        
</style>



</head>
<body>
    <form method="POST">
        
        <div class="account">
            <h1>Registration</h1>
<tr><td>Name:</td></tr><br>
<tr><td>
<input type="text" name="name" placeholder=""></td></tr><br>
<tr><td>Email id:</td></tr><br>
<tr><td><input type="email" name="email" placeholder=""> </td></tr><br>
<tr><td>
    Password:
</td></tr><br>
<tr><td><input type="password" name="password" placeholder=""> </td></tr><br>
<tr><td>Confirm Password:</td></tr><br>
<tr><td><input type="password" name="confirm" placeholder=""> </td></tr><br>


<tr><td><button type="submit" name="sb" class="submit">Create</button></td></tr><br>
Already have an account?<a href="login.php" alt="Login">Login</a>
        </div>
    </form>
    
</body>
</html>
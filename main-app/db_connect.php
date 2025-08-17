<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myi_database";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if(isset($_POST['sb'])){
$name= $_POST['name'];
$email=$_POST['email'];
$password= $_POST['password'];
$confirm=$_POST['confirm'];

$query="INSERT INTO user(name,email,password,confirm)values ('$name','$email','$password','$confirm')";
$execute=mysqli_query($conn, $query);

}

?>
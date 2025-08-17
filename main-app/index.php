
?>
<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "myi_database"; // change this to your DB

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Get search query
if(isset($_GET['query'])){
    $query = $conn->real_escape_string($_GET['query']);

    // Search in books table
    $sql = "SELECT * FROM books WHERE title LIKE '%$query%' OR author LIKE '%$query%'";
    $result = $conn->query($sql);

    echo "<h2>'$query':</h2>";

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div style='border:1px solid #ccc; padding:10px; margin:10px; display:inline-block; width:200px; text-align:center;'>";
            
            echo "<h3>".$row['title']."</h3>";
            echo "<p>Author: ".$row['author']."</p>";
            echo "<p>Price: ₹".$row['price']."</p>";
            echo "<form action='cart.php' method='post'>";
            echo "<input type='hidden' name='id' value='".$row['id']."'>";
            echo "<input type='hidden' name='title' value='".$row['title']."'>";
            echo "<input type='hidden' name='price' value='".$row['price']."'>";
            echo "<input type='number' name='quantity' value='1' min='1' style='width:50px;'><br><br>";
            echo "<button type='submit' name='add_to_cart'>Add to Cart</button>";
            echo "</form>";
            echo "</div>";
        }
    } else {
        echo "<p>No books found matching your search.</p>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css" >
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glider-js@1/glider.min.css ">
 

    <title>Granthika</title>
<style>

body{
 background: linear-gradient(90deg, #fbfbfbff, #e8e4d4ff);
 
}
   header{
   
    margin-top: 0%;
   

   
    font-size: 300%;
    font-weight: 200%;
    font-display: flex;
font-style: italic;

margin-bottom: 0px;
margin-top: 0px;

   }
   
   
  
@media (max-width: 600px) {
  header {
    font-size: 1.8rem;
  }
}

nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 30px;
     background: linear-gradient(90deg, #fbfbfbff, #e8e4d4ff); /* orange to yellow */
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    font-family: Arial, sans-serif;
    color: #333; /* text color */
    transition: all 0.3s ease;
   margin-left: 70px;
   margin-right:70px;
   
}


nav p {
    font-size: 28px;
    font-weight: bold;
    margin: 0;
    color: #333;
    text-align:center;
    padding:15px;
    margin-left:40px;
    margin-right:40px;
   /* remove it from flex flow */
    
    
   
    
    
    
}

.nav-links a {
    text-decoration: none;
    color: black;
    margin: 0 15px;
    font-size: 20px;
    padding: 5px 10px;
    border-radius: 8px;
    transition: all 0.3s ease;
   

  }

.nav-links a:hover {
    background-color: rgba(208, 147, 72, 1);
    color: #000;
    transform: scale(1.1);
}


/* 📱 Small mobiles */
@media (max-width: 480px) {
  nav p {
    font-size: 18px;
  }

  .nav-links {
    flex-direction: column; /* stack links vertically */
  }

  .nav-links a {
    display: block;
    width: 100%;
    text-align: center;
    font-size: 16px;
    padding: 8px;
  }
}
.search-form {
    display: flex;
    align-items: center;
    gap: 2px; /* space between input and button */
}

.search {
    padding: 8px 12px;
    border-radius: 20px;
    border: 1px solid #ccc;
    font-size: 16px;
    width: 220px;
    outline: none;
    transition: all 0.3s ease;
   

    
    
}

.search:focus {
    border-color: rgba(208, 88, 48, 1);
    box-shadow: 0 0 5px rgba(208, 88, 48, 0.5);

}
.search-btn {
    padding: 8px;
    border-radius: 50%; /* circular button */
    border: none;
    background-color:white;
    color: black;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    width:30px;
    text-align:center;
    height: 28px;
    font-size:10px;
  
}



.search-btn:hover {
    background-color: rgba(220, 180, 166, 1);
}

   
   button{
   width:200px;
   height:33px;
   background-color:rgba(222, 125, 93, 1);
   margin-top:10px;
   font-size: 18px;
  
   
      }
    button:hover{
      background-color:rgba(208, 88, 48, 1);
    }
  @media (max-width: 600px) {
  .search-form {
    max-width: 90%; /* take most of screen */
  }
  .search {
    font-size: 14px;
  }
  .search-btn {
    width: 30px;
    height: 30px;
    font-size: 10px;
  }
 
}
    .glider-contain {
    margin-top: 40px;
    
    width: 90%;
    height: 400px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.glider {
    width: 100%;
    height: 100%;
    border-radius:20px;
   
}

.glider img {
    width: 50%;
    height: 100%;
    object-fit: cover; /* or contain depending on how you want it to scale */
}



 .cat{

  height: 200px;
  margin-top: 20px;
  text-align: center;
padding-top: 20px;
padding-bottom: 50px;


h2{
  font-size:35px;
  margin-top:0px;
  
 font-family: Arial, Helvetica, sans-serif;
}

}
.cat1{
  width:130px;
  height: 150px;
  display: inline-block;
  border: 2px solid black;
  margin-left: 50px;
  margin-top: 20px;
  margin-right:50px;
  border-radius:10%;


 
}
.img1{
    width:130px;
    height:150px;
    border-radius:10%;
   }
h3{
  margin-top: 10px;
  font-size:20px;

} 
h4{
  margin-bottom:10px;
} 
.extra{
  border:2px solid black;
  height: 300px;
  display: inline-block;
  width:580px;
  width:580px;
  margin-left:100px;
  margin-right:20px;
   content:center;
   border-radius:20px;
   background-color:rgba(244, 240, 236, 1);

} 
.extra:hover{
   background-color:rgba(236, 221, 207, 1);
}
 
footer{
  width: 100%;
padding: 10px;

text-align: center;
background-color:rgba(147, 146, 145, 1);
margin-top:20px;
   box-sizing: border-box;
       

   }
  footer {
    
  background-color: #f8f8f8;
  padding-top: 40px;
  font-family: Arial, sans-serif;
    background-color:lightgrey; 
}

.footer-container {
  
  display: flex;
  justify-content: center;
  gap: 80px;
  flex-wrap: wrap;
  padding-bottom: 30px;
  
}

.footer1 {
  width: 200px;

}

.footer1 h2 {
  font-size: 20px;
  margin-bottom: 15px;
  color: #333;
}

.footer1 a {
  display: block;
  color: #0073e6;
  text-decoration: none;
  margin-bottom: 8px;
  font-size: 16px;
  transition: color 0.3s;
}

.footer1 a:hover {
  color: #005bb5;
  text-decoration: underline;
}

.footer-bottom {
  background-color: #e6e6e6;
  text-align: center;
  padding: 10px 0;
  font-size: 14px;
  color: #555;

}
@media (max-width: 900px) {
 
  .glider-contain {
    height: 250px;
    
 
  }
  .glider img {
    object-fit: contain;
  }
  .extra {
    width: 90%;
    margin: 20px auto;
    display: block;
  }
}

@media (max-width: 600px) {
  .cat1 {
    width: 80px;
    height: 100px;
  }
}
@media (max-width: 600px) {
  .footer-container {
    gap: 20px;
    flex-direction: column;
    align-items: center;
  }
}
  
 
</style>


    
</head>


<body>
<header>

</header>

<nav>
    <p>Granthika</p>

    <form class="search-form" action="" method="GET">
        <input class="search" type="text" name="query" placeholder="Search books..." required>
        <button type="submit" class="search-btn">GO</button>
    </form>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="login.php">Login</a>
        <a href="cart.php">View Cart</a>
    </div>
</nav>



 

 <div class="glider-contain">
        <div class="glider">
<img src="images/display11.jpg">            
             <img src="images/display02.jpg">
           
            
       </div>
</div>



 <script src="https://cdn.jsdelivr.net/npm/glider-js@1/glider.min.js"></script>
<script>
  const glider = new Glider(document.querySelector('.glider'), {
    slidesToShow: 1,
    draggable: true,
    arrows: false
  });

  setInterval(() => {
    glider.scrollItem((glider.slide + 1) % glider.slides.length);
  }, 2000); // Change every 2 seconds
</script>






<div class="cat">
<h2 style="
  text-align: center;
  margin-top: 20px;
  margin-bottom: 40px;
  font-size: 70px;
  font-family: 'Georgia', serif;
  letter-spacing: 3px;
 background: linear-gradient(90deg, #f7971e, #ffd200); /* orange to yellow gradient */
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  border-bottom: 4px  #e67e22;
  padding-bottom: 12px;
  text-shadow: 3px 3px 8px rgba(100, 60, 0, 0.7), 
               0px 0px 15px rgba(250, 200, 50, 0.5), 
               0px 0px 25px rgba(180, 120, 20, 0.4);
">
  Categories:
</h2>



<div class="cat1">
  <a href="xfiction.php">
  <img class="img1" src="images/img3.jpg">
  </a>
</div>
<div class="cat1">
  <a href="non.php">
  <img class="img1" src="images/img4.jpg"></a>
</div>
<div class="cat1">
  <a href="xedu.php">
  <img class="img1" src="images/img5.jpg"></a>
</div>
<div class="cat1">
  <a href="xfamily.php">
  <img class="img1" src="images/img6.jpg"></a>
</div>
<div class="cat1">
  <a href="xlifestyle.php">
  <img class="img1" src="images/img7.jpg"></a>
</div>
<div class="cat1">
  <a href="spiritual.php">
  <img class="img1" src="images/img8.jpg"></a>
</div>

</div>


<div class="books"id="books"  style="height:500px;"><h2 style="
  text-align: center;
  margin-top: 130px;
  margin-bottom: 40px;
  font-size: 60px;
  font-family: 'Georgia', serif;
  letter-spacing: 3px;
 background: linear-gradient(90deg, #f7971e, #ffd200); /* orange to yellow gradient */
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  border-bottom: 4px  #e67e22;
  padding-bottom: 12px;
  text-shadow: 3px 3px 8px rgba(100, 60, 0, 0.7), 
               0px 0px 15px rgba(250, 200, 50, 0.5), 
               0px 0px 25px rgba(180, 120, 20, 0.4);
">
  Books:
</h2>

</h2>


 <div class="book-slider-container">
    <button class="book-prev">«</button>

    <div class="book-slider">
      <div class="book-track">

        <div class="book  " style="border:1px solid #ccc; padding:10px; margin-left:60px; margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">

    <img src="images/img12.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Physics</h3>
    <h4>Price: ₹1200</h4>
    <form action="cart.php" method="POST">
     
        <input type="hidden" name="id" value="1">
        <input type="hidden" name="title" value="Physics">
        <input type="hidden" name="price" value="1200">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
  </div>

<div class="book"style="border:1px solid #ccc; padding:10px; margin-left:60px; margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
    <img src="images/img9.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Atomic Habits</h3>
    <h4>Price: ₹400</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="2">
        <input type="hidden" name="title" value="Atomic Habits">
        <input type="hidden" name="price" value="400">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>


<div class="book" style="border:1px solid #ccc;padding:10px; margin-left:60px; margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
  
    <img src="images/img10.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Biography</h3>
    <h4>Price: ₹500</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="3">
        <input type="hidden" name="title" value="biography">
        <input type="hidden" name="price" value="500">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book" style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">

  
    <img src="images/img11.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>The Women</h3>
    <h4>Price: ₹1000</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="4">
        <input type="hidden" name="title" value="The Women">
        <input type="hidden" name="price" value="1000">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book" style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
   <img src="images/img13.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Kid Learning</h3>
    <h4>Price: ₹237</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="5">
        <input type="hidden" name="title" value="Kid Learning">
        <input type="hidden" name="price" value="237">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book"  style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
  <img src="images/img14.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>BhagwatGita</h3>
    <h4>Price: ₹450</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="6">
        <input type="hidden" name="title" value="BhagwatGita">
        <input type="hidden" name="price" value="450">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book"  style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
    <img src="images/img15.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Bible</h3>
    <h4>Price: ₹600</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="7">
        <input type="hidden" name="title" value="Bible">
        <input type="hidden" name="price" value="600">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>




<div class="book"  style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);" >
    <img src="images/img16.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Politics</h3>
    <h4>Price: ₹900</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="8">
        <input type="hidden" name="title" value="Politics">
        <input type="hidden" name="price" value="900">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book"  style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
    <img src="images/img17.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Picture Book</h3>
    <h4>Price: ₹970</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="9">
        <input type="hidden" name="title" value="Picture Book">
        <input type="hidden" name="price" value="970">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book"  style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
    <img src="images/img18.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Horror</h3>
    <h4>Price: ₹550</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="10">
        <input type="hidden" name="title" value="Horror">
        <input type="hidden" name="price" value="550">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book" style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
    <img src="images/img19.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Quran</h3>
    <h4>Price: ₹1000</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="11">
        <input type="hidden" name="title" value="Quran">
        <input type="hidden" name="price" value="1000">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book" style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
    <img src="images/img20.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Horror</h3>
    <h4>Price: ₹1000</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="11">
        <input type="hidden" name="title" value="Quran">
        <input type="hidden" name="price" value="1000">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
  <div class="book" style="border:1px solid #ccc; padding:10px; margin-left:60px; margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">

    <img src="images/img21.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Graphics</h3>
    <h4>Price: ₹1300</h4>
    <form action="cart.php" method="POST">
     
        <input type="hidden" name="id" value="1">
        <input type="hidden" name="title" value="Physics">
        <input type="hidden" name="price" value="1200">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
  </div>



</div>
 
</div>



    <button class="book-next">»</button>
  </div>
</div>
<script>
const track = document.querySelector('.book-track');
const prevBtn = document.querySelector('.book-prev');
const nextBtn = document.querySelector('.book-next');


let position = 0;
const bookWidth = 220; // 200px + 20px margin
const visibleBooks = 4; // number of books visible
const totalBooks = document.querySelectorAll('.book').length;

nextBtn.addEventListener('click', () => {
  if (position > -(bookWidth * (totalBooks - visibleBooks))) {
    position -= bookWidth;
    track.style.transform = `translateX(${position}px)`;
  }
});

prevBtn.addEventListener('click', () => {
  if (position < 0) {
    position += bookWidth;
    track.style.transform = `translateX(${position}px)`;
  }
});
</script>




<div class="limited" style=" height:550px;margin-left:0px;">
<h2 style="
  text-align: center;
  margin-top: 60px;
  margin-bottom: 0px;
  font-size: 60px;
  font-family: 'Georgia', serif;
  letter-spacing: 3px;
  background: linear-gradient(90deg, #ff6a00, #ff0000); /* orange to red gradient */
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  border-bottom: 4px #c0392b; /* dark red border */
  padding-bottom: 12px;
  text-shadow: 3px 3px 8px rgba(120, 20, 20, 0.7), 
               0px 0px 15px rgba(255, 100, 50, 0.5), 
               0px 0px 25px rgba(180, 20, 20, 0.4);
">
  Limited Time Offer
</h2>

<h2 style="
  text-align: center;
  margin-top: 30px;
  margin-bottom: 50px;
  font-size: 30px;
  font-family: 'Georgia', serif;
  letter-spacing: 3px;
  background: linear-gradient(90deg, #ff6a00, #ff0000); /* orange to red gradient */
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  border-bottom: 4px  #c0392b;
  padding-bottom: 12px;
  text-shadow: 3px 3px 8px rgba(120, 20, 20, 0.7), 
               0px 0px 15px rgba(255, 100, 50, 0.5), 
               0px 0px 25px rgba(180, 20, 20, 0.4);
">
  


            Offer ends in: <span class="timer" data-time="2025-08-29T23:59:59"></span>
     </h2>

<div class="book" style="border:1px solid #ccc;padding:10px; margin-left:120px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
 
<img src="images/img22.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Chemistry</h3>
    <h4>Price: ₹237</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="16">
        <input type="hidden" name="title" value="Chemistry">
        <input type="hidden" name="price" value="237">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>


</div>

        <div class="book" style="border:1px solid #ccc; padding:10px; margin-left:60px; margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">

    <img src="images/img23.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Horror</h3>
    <h4>Price: ₹500</h4>
    <form action="cart.php" method="POST">
     
        <input type="hidden" name="id" value="12">
        <input type="hidden" name="title" value="Horror">
        <input type="hidden" name="price" value="500">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
  </div>



<div class="book" style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">

  
    <img src="images/img24.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Historic</h3>
    <h4>Price: ₹150</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="15">
        <input type="hidden" name="title" value="Historic">
        <input type="hidden" name="price" value="150">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<div class="book" style="border:1px solid #ccc;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
   <img src="images/img25.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Mathematics</h3>
    <h4>Price: ₹237</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="16">
        <input type="hidden" name="title" value="Chemistry">
        <input type="hidden" name="price" value="237">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>



</div>
<div class="book" style="border:1px solid #ccc;margin-top:60px;padding:10px; margin-left:120px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
   <img src="images/img26.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Philosophy </h3>
    <h4>Price: ₹170</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="17">
        <input type="hidden" name="title" value="philosophy">
        <input type="hidden" name="price" value="170">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>



</div>
<div class="book" style="border:1px solid #ccc;margin-top:60px;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
   <img src="images/img27.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>The Pianist</h3>
    <h4>Price: ₹280</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="18">
        <input type="hidden" name="title" value="The Pianist">
        <input type="hidden" name="price" value="280">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>



</div>
<div class="book" style="border:1px solid #ccc;margin-top:60px;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
   <img src="images/img28.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Beautiful Mind</h3>
    <h4>Price: ₹320</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="19">
        <input type="hidden" name="title" value="Beautiful Mind">
        <input type="hidden" name="price" value="320">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>



</div>
<div class="book" style="border:1px solid #ccc;margin-top:60px;padding:10px; margin-left:60px;margin-right:60px; width:200px; height:345px; background-color:rgba(243, 228, 217, 1);">
   <img src="images/img29.jpg" style="width:100%; height:200px; object-fit:cover;">
    <h3>Henry</h3>
    <h4>Price: ₹190</h4>
    <form action="cart.php" method="post">
     
        <input type="hidden" name="id" value="20">
        <input type="hidden" name="title" value="philosophy ">
        <input type="hidden" name="price" value="190">
        <input  class="num" type="number" name="quantity" value="1" min="1" style="width:50px;">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>



</div>





<!-- Countdown Script -->
<script>
function updateTimers() {
    const timers = document.querySelectorAll('.timer');
    timers.forEach(timer => {
        let endTime = new Date(timer.getAttribute('data-time')).getTime();
        let now = new Date().getTime();
        let distance = endTime - now;

        if (distance > 0) {
            let days = Math.floor(distance / (1000 * 60 * 60 * 24));
            let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);
            timer.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
        } else {
            timer.innerHTML = "Expired";
            timer.style.color = "gray";
        }
    });
}

setInterval(updateTimers, 1000);
updateTimers();
</script>


<div style="height:350px;width:100%;margin-top:50px;margin-left:0px;">
<div class="extra"><h1 style="text-align:center;" >Free Delivery:</h1>
        <p style="font-size:18px; text-align:center; margin-top:20px;">
          Enjoy <b>Free Delivery</b> on all orders above ₹500!  
            Your books will arrive safely at your doorstep within <b>3–5 working days</b>.
        </p>
        <p style="font-size:16px; text-align:center; margin-top:10px;">
            No hidden charges. Fast and reliable shipping!
</div>
  <div class="extra" style=""><h1 style="text-align:center;">Rating:</h1>
    <p style="font-size:18px; text-align:center; margin-top:20px;">
            ⭐⭐⭐⭐⭐ <br>
            <b>Average Rating:</b> 5.0 / 5
        </p>
        <p style="font-size:16px; text-align:center; margin-top:10px;">
            Based on customer feedback and satisfaction.
        </p>
</div>


<footer>
 <footer>
  <div class="footer-container">
    
    <!-- Brand Story -->
    <div class="footer1">
      <h2>Brand Story</h2>
      <a href="about.php">About</a>
      <a href="review.php">review</a>
      <a href="blogs.php">Blogs</a>
      <a href="conditions.php">Conditions</a>
    </div>

    <!-- Shop Now -->
    <div class="footer1">
      <h2>Shop Now</h2>
      <a href="xfiction.php">Fiction</a>
      <a href="non.php">Non-Fiction</a>
      <a href="xedu.php">Education</a>
      <a href="xfamily.php">Children's Books</a>
    </div>

    <!-- Customer Service -->
    <div class="footer1">
      <h2>Customer Service</h2>
      <a href="help.php">Help & Support</a>
      <a href="return.php">Returns</a>
      <a href="shipping.php">Shipping Info</a>
      <a href="faq.php">FAQs</a>
    </div>

    <!-- Follow Us -->
    <div class="footer1">
     <h2>Follow Us</h2>
      <a href="https://www.facebook.com/">Facebook</a>
    <a href="https://www.instagram.com/">Instagram</a>
      <a href="https://www.twitter.com/">Twitter</a>
    <a href="https://www.youtube.com/">YouTube</a>
    </div>
  </div>

  






 &copy;2025 Online Bookstore website</footer>
</body>
</html>
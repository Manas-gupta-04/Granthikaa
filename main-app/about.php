<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - Online Bookstore</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #fafafa;
        color: #333;
    }
    .about {
        max-width: 900px;
        margin: 50px auto;
        padding: 20px;
        background: #fff;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #444;
    }
    h3 {
        margin-top: 20px;
        color: #555;
    }
    p {
        line-height: 1.6;
        text-align: justify;
    }
    .books {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    .book {
        background: #fdfdfd;
        padding: 10px;
        border-radius: 5px;
        text-align: center;
        box-shadow: 0 0 5px rgba(0,0,0,0.05);
    }
    .book img {
        max-width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 5px;
    }
    .book-title {
        font-weight: bold;
        margin: 8px 0 5px;
    }
    .book-desc {
        font-size: 14px;
        color: #666;
    }
</style>
</head>
<body>

<div class="about">
    <h2>About Us</h2>
    <p>We are an online bookstore offering a wide range of books at affordable prices, delivered right to your doorstep. Our goal is to make reading easy, accessible, and enjoyable for everyone.</p>

    <h3>Popular Book Summaries</h3>
    <div class="books">
        <div class="book">
            <img src="https://m.media-amazon.com/images/I/71aFt4+OTOL._AC_UF1000,1000_QL80_.jpg" alt="The Alchemist">
            <div class="book-title">The Alchemist</div>
            <div class="book-desc">A timeless tale about following your dreams and listening to your heart.</div>
        </div>
        <div class="book">
            <img src="https://m.media-amazon.com/images/I/81bGKUa1e0L._AC_UF1000,1000_QL80_.jpg" alt="Atomic Habits">
            <div class="book-title">Atomic Habits</div>
            <div class="book-desc">A practical guide to building good habits and breaking bad ones.</div>
        </div>
        <div class="book">
            <img src="images/img14.jpg" alt="Wings of Fire">
            <div class="book-title">Bhagwat Gita</div>
            <div class="book-desc">Related to the our spirituality.</div>
        </div>
        <div class="book">
            <img src="images/img18.jpg" alt="To Kill a Mockingbird">
            <div class="book-title">The scared movie</div>
            <div class="book-desc">A powerful story about justice, empathy, and humanity.</div>
        </div>
    </div>
</div>

</body>
</html>

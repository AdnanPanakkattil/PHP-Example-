<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fully Responsive Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f4f4f4;
        }
        .header {
            background-color: #483d8b;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            flex-wrap: wrap;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        .header a {
            text-decoration: none;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .header nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }
        .header nav ul li a {
            font-size: 1rem;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }
        .header nav ul li a:hover {
            background-color: white;
            color: #483d8b;
        }
        .main {
            flex: 1;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        .product {
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 450px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .product-image-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 250px;
            padding: 15px;
        }
        .product img {
            max-width: 100%;
            max-height: 100%;
            height: auto;
            width: auto;
            object-fit: contain;
        }
        .product-content {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .product h2 {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        .product p {
            color: #555;
            margin-bottom: 10px;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        .product .price {
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }

        .product a.buy-button {
            text-decoration: none;
            color: white;
            background-color: #6a5acd; 
            padding: 12px 15px;
            border-radius: 5px;
            margin-top: auto; 
            transition: background-color 0.3s;
        }
        .product a.buy-button:hover {
            background-color: #483d8b;
        }
        .footer {
            background-color: #483d8b;
            color: white;
            text-align: center;
            padding: 20px;
            width: 100%;
        }
    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            gap: 15px;
        }

        .header nav ul {
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .main {
            padding: 15px;
        }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="#">MyStore</a>
        <nav role="navigation">
            <ul>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Signup</a></li>
                <li><a href="admin/dashboard.php">Dashboard</a></li>
            </ul>
        </nav>
    </header>

    <main class="main">
        <article class="product">
            <div class="product-image-container">
                <img src="image/shoe1.webp" alt="OnePlus Buds 3 TWS Earbuds">
            </div>
            <div class="product-content">
                <h2>OnePlus Buds 3 TWS</h2>
                <p>High-quality wireless earbuds with active noise cancellation.</p>
                <p class="price">₹3,999</p>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </article>
        <article class="product">
            <div class="product-image-container">
                <img src="image/shoe2.webp" alt="OnePlus Nord Buds 3 Pro Earbuds">
            </div>
             <div class="product-content">
                <h2>OnePlus Nord Buds 3 Pro</h2>
                <p>Wireless earbuds featuring enhanced bass and a long-lasting battery.</p>
                <p class="price">₹2,399</p>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </article>
        <article class="product">
            <div class="product-image-container">
                <img src="image/shoe3.webp" alt="realme Buds T200 Earbuds">
            </div>
             <div class="product-content">
                <h2>realme Buds T200</h2>
                <p>Affordable wireless earbuds with an impressive battery life for all-day use.</p>
                <p class="price">₹999</p>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </article>
        <article class="product">
            <div class="product-image-container">
                <img src="image/shoe4.webp" alt="MarQ Earbuds">
            </div>
             <div class="product-content">
                <h2>MarQ Wireless Earbuds</h2>
                <p>Compact and lightweight design, perfect for workouts and travel.</p>
                <p class="price">₹549</p>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </article>
        <article class="product">
            <div class="product-image-container">
                <img src="image/shoe5.webp" alt="boAt Airdopes Alpha Earbuds">
            </div>
            <div class="product-content">
                <h2>boAt Airdopes Alpha</h2>
                <p>Water-resistant (IPX5) earbuds designed for an active lifestyle.</p>
                <p class="price">₹699</p>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </article>
        <article class="product">
            <div class="product-image-container">
                <img src="image/shoe6.webp" alt="Noise Buds VS102 Neo Earbuds">
            </div>
            <div class="product-content">
                <h2>Noise Buds VS102 Neo</h2>
                <p>Experience deep bass and crystal-clear audio with these stylish earbuds.</p>
                <p class="price">₹799</p>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </article>
        <article class="product">
            <div class="product-image-container">
                <img src="image/shoe7.webp" alt="Noise Buds VS102 Neo Earbuds">
            </div>
            <div class="product-content">
                <h2>Noise Buds VS102 Neo</h2>
                <p>Experience deep bass and crystal-clear audio with these stylish earbuds.</p>
                <p class="price">₹799</p>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </article>
        <article class="product">
            <div class="product-image-container">
                <img src="image/shoe8.webp" alt="Noise Buds VS102 Neo Earbuds">
            </div>
            <div class="product-content">
                <h2>Noise Buds VS102 Neo</h2>
                <p>Experience deep bass and crystal-clear audio with these stylish earbuds.</p>
                <p class="price">₹799</p>
                <a href="#" class="buy-button">Buy Now</a>
            </div>
        </article>
    </main>

    <footer class="footer">
        <p>Copyright &copy; 2025 MyStore. All Rights Reserved.</p>
    </footer>
</body>
</html>
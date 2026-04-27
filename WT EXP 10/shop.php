<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple E-Shop</title>
</head>

<body>

<h1>My E-Shop</h1>

<nav>
    <a href="#home">Home</a> |
    <a href="#products">Products</a> |
    <a href="#contact">Contact</a>
</nav>

<hr>

<!-- HOME -->
<section id="home">
    <h2>Welcome</h2>
    <p>Welcome to my online store!</p>

    <!-- SESSION + COOKIE DISPLAY -->
    <?php
    if (isset($_SESSION["user"])) {
        echo "<p><b>Session User:</b> " . $_SESSION["user"] . "</p>";
    }

    if (isset($_COOKIE["user"])) {
        echo "<p><b>Cookie User:</b> " . $_COOKIE["user"] . "</p>";
    }
    ?>
</section>

<hr>

<!-- PRODUCTS -->
<section id="products">
    <h2>Products</h2>

    <article>
        <h3>Watch</h3>
        <p>Price: ₹1000</p>
        <details>
            <summary>Details</summary>
            <p>Smart watch with many features.</p>
        </details>
        <button>Add to Cart</button>
    </article>

    <br>

    <article>
        <h3>Headphones</h3>
        <p>Price: ₹800</p>
        <details>
            <summary>Details</summary>
            <p>Good sound quality.</p>
        </details>
        <button>Add to Cart</button>
    </article>

    <br>

    <article>
        <h3>Shoes</h3>
        <p>Price: ₹1500</p>
        <details>
            <summary>Details</summary>
            <p>Comfortable running shoes.</p>
        </details>
        <button>Add to Cart</button>
    </article>

    <br>

    <article>
        <h3>Backpack</h3>
        <p>Price: ₹1200</p>
        <details>
            <summary>Details</summary>
            <p>Spacious and durable bag.</p>
        </details>
        <button>Add to Cart</button>
    </article>

    <br>

    <article>
        <h3>Mobile Phone</h3>
        <p>Price: ₹15000</p>
        <details>
            <summary>Details</summary>
            <p>Latest smartphone with great features.</p>
        </details>
        <button>Add to Cart</button>
    </article>

    <br>

    <article>
        <h3>Laptop</h3>
        <p>Price: ₹55000</p>
        <details>
            <summary>Details</summary>
            <p>High performance laptop for coding and gaming.</p>
        </details>
        <button>Add to Cart</button>
    </article>

</section>

<hr>

<!-- CONTACT -->
<section id="contact">
    <h2>Contact (Save User)</h2>

    <form method="post">
        <label>Name:</label><br>
        <input type="text" name="user"><br><br>

        <label>Email:</label><br>
        <input type="email"><br><br>

        <input type="submit" value="Submit">
    </form>

    <br>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user = $_POST['user'];

        // Store in SESSION
        $_SESSION["user"] = $user;

        // Store in COOKIE
        setcookie("user", $user, time() + 3600);

        echo "<p><b>Saved Successfully!</b></p>";
    }
    ?>
</section>

<hr>

</body>
</html>
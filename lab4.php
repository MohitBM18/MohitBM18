<?php
// ================= MySQL Connection =================
$servername = "localhost";
$username = "root";   // default XAMPP username
$password = "tiger.";       // default XAMPP password is empty
$dbname = "streefoo_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
$conn->query($sql);

// Select the database
$conn->select_db($dbname);

// Create table if not exists
$table = "CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(100) NOT NULL
)";
$conn->query($table);

// Insert data when POST form is submitted
$insertMessage = "";
if (isset($_POST['submit_post'])) {
  $name = $_POST['name2'];
  $email = $_POST['email2'];
  $pass = $_POST['password2'];

  $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $pass);

  if ($stmt->execute()) {
    $insertMessage = "✅ User '$name' inserted successfully into database!";
  } else {
    $insertMessage = "⚠️ Error: " . $stmt->error;
  }

  $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>StreeFoo</title>
  <style>
    body { background-color: #fff8f0; font-family: Arial, sans-serif; color: #333; padding: 20px; }
    html { scroll-behavior: smooth; }
    h1, h2 { color: #d62828; text-align: center; text-shadow: 1px 1px #ffc8c8; }
    p { font-size: 20px; line-height: 1.6; color: #4a4a4a; }
    .highlight { background-color: #ffdab9; padding: 10px; border-radius: 20px; }
    img { width: 100%; max-width: 300px; border-radius: 10px; margin: 10px; transition: transform 0.3s ease-in-out; }
    img:hover { transform: scale(1.1); }
    .img1 { width: 200px; }
    .gallery { display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; background-color: darkred; padding: 15px; }
    table { width: 100%; border-collapse: collapse; margin-top: 30px; }
    th, td { border: 1px solid black; padding: 12px; text-align: center; }
    th { background-color: #f08080; color: white; }
    tr:nth-child(odd) { background-color: #fff0f5; }
    tr:hover { background-color: yellow; }
    .add-btn { background-color: #ff6600; color: white; border: none; padding: 6px 12px; font-size: 14px; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease, transform 0.2s ease; }
    .add-btn:hover { background-color: #e65c00; transform: scale(1.05); }
    .login-btn { padding: 8px 16px; background-color: black; color: yellow; border: none; cursor: pointer; font-size: 16px; margin-left: 90%; margin-bottom: 100px; }
    .login-btn:hover { background-color: #d62828; color: white; }
    .order-controls { margin-top: 15px; text-align: center; }
    .order-btn { background-color: green; color: white; padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; margin-right: 10px; }
    .reset-btn { background-color: red; color: white; padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; }
    .login-form { max-width: 350px; margin: 30px auto; background-color: lightyellow; padding: 20px; border-radius: 10px; }
    .login-form h2 { text-align: center; }
    .login-form label { display: block; margin-top: 10px; }
    .login-form input[type="text"], .login-form input[type="password"] { width: 90%; padding: 8px; margin-top: 5px; margin-left: 8px; }
  </style>
</head>
<body>

  <div style="display: flex; align-items: center; justify-content: center; gap: 20px;">
    <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" class="img1" alt="logo">
    <h1 style="font-size: 60px; font-weight: bold; margin: 0;">StreeFoo</h1>
  </div>
  <a href="#loginSection"><button class="login-btn">Login</button></a>
  <hr>

  <h1>Welcome!!</h1>
  <p class="highlight">Your one-stop destination for delicious food and dine-in experience.</p>
  <p>StreeFoo helps you <strong>explore, order and enjoy</strong> the best food from nearby restaurants.</p>

  <h2>Our Top Dishes</h2>
  <div class="gallery">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTDybkLKiozCTWd5lmWrd8cdHHfyWcTZiV1iw&s" alt="Paneer Biryani" title="Paneer Biryani">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSkXSoWnX_nMfi66zhmUQuYSSGr_BU1cRzdg&s" title="Shawarma">
    <img src="https://recipesblob.oetker.in/assets/c8f69e58cfc5442e856f28d1f197de4f/1272x764/maharaja-burger.webp" alt="Veg Burger" title="Veg Burger">
  </div>

  <h2>Popular Menu</h2>
  <table id="menuTable">
    <tr>
      <th>Dish</th>
      <th>Category</th>
      <th>Price</th>
      <th>Action</th>
    </tr>
    <?php
      $menuList = ["Idli", "Vada", "Poori"];
      $priceEach = 80;
      for ($i = 0; $i < count($menuList); $i++) {
          $price = $priceEach + ($i * 10);
          echo "<tr>
                  <td>{$menuList[$i]}</td>
                  <td>South Indian</td>
                  <td>₹{$price}</td>
                  <td><button class='add-btn' onclick='addToCart({$price})'>Add+</button></td>
                </tr>";
      }
    ?>
  </table>

  <h3>Total Amount: ₹<span id="total">0</span></h3>
  <div class="order-controls">
    <button class="order-btn" onclick="placeOrder()">Order Now</button>
    <button class="reset-btn" onclick="resetOrder()">Reset</button>
  </div>

  <div class="login-form" id="loginSection">
    <h2 style="color:blue">Login to StreeFoo</h2>
    <!-- GET FORM -->
    <form method="get" action="">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" placeholder="Enter your name" required>
      <label for="email">Email:</label>
      <input type="text" id="email" name="email" placeholder="Enter your email" required>
      <label for="password">Password:</label>
      <input type="password" id="passwordField" name="password" placeholder="Enter your password" required>
      <div style="text-align:center; margin-top:15px;">
        <button type="submit" name="submit_get" class="add-btn">Login with GET</button>
      </div>
    </form>
    <!-- POST FORM -->
    <form method="post" action="" style="margin-top:15px;">
      <label for="name2">Name:</label>
      <input type="text" id="name2" name="name2" placeholder="Enter your name" required>
      <label for="email2">Email:</label>
      <input type="text" id="email2" name="email2" placeholder="Enter your email" required>
      <label for="password2">Password:</label>
      <input type="password" id="password2" name="password2" placeholder="Enter your password" required>
      <div style="text-align:center; margin-top:15px;">
        <button type="submit" name="submit_post" class="add-btn" style="background-color:green;">Login with POST</button>
      </div>
    </form>
    <div style="margin-top:15px; text-align:center; color:red;">
      <?php
        if(isset($_GET['submit_get'])) {
          echo "GET Output: Hello " . htmlspecialchars($_GET['name']) . ", your email is " . htmlspecialchars($_GET['email']);
        }
        if(isset($_POST['submit_post'])) {
          echo "POST Output: Hello " . htmlspecialchars($_POST['name2']) . ", your email is " . htmlspecialchars($_POST['email2']);
          echo "<br><b style='color:green;'>$insertMessage</b>";
        }
      ?>
    </div>
  </div>

  <script>
    let totalAmount = 0;
    function addToCart(price) {
      totalAmount += price;
      document.getElementById("total").innerText = totalAmount;
    }
    function placeOrder() {
      if (totalAmount === 0) {
        alert("Your cart is empty!");
      } else {
        alert("✅ Order placed successfully! Total Bill: ₹" + totalAmount);
      }
    }
    function resetOrder() {
      totalAmount = 0;
      document.getElementById("total").innerText = 0;
    }
    let jsMenuItems = [
      { dish: "Masala Dosa", category: "South Indian", price: 60 },
      { dish: "Paneer Biryani", category: "North Indian", price: 120 },
      { dish: "Choco Lava Cake", category: "Dessert", price: 90 },
      { dish: "Shawarma", category: "Snacks", price: 70 }
    ];
    let menuTable = document.getElementById("menuTable");
    for (let i = 0; i < jsMenuItems.length; i++) {
      menuTable.innerHTML += `
        <tr>
          <td>${jsMenuItems[i].dish}</td>
          <td>${jsMenuItems[i].category}</td>
          <td>₹${jsMenuItems[i].price}</td>
          <td><button class='add-btn' onclick='addToCart(${jsMenuItems[i].price})'>Add+</button></td>
        </tr>
      `;
    }
  </script>

</body>
</html>

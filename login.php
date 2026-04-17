<?php
session_start(); 

$servername = "localhost";
$dbUsername = "username";
$dbPassword = "";
$dbname = "webdat_db";

$conn = new mysqli($servername, $dbUsername, $dbPassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST['username'] ?? "");
  $password = $_POST['password'] ?? "";

  $stmt = $conn->prepare("SELECT username, password FROM register WHERE username = ? LIMIT 1");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $storedPassword = $row['password'];

    $isValidLogin = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);

    if ($isValidLogin) {
      // Upgrade old plain-text records to a secure hash after first successful login.
      if (!password_get_info($storedPassword)['algo']) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $updateStmt = $conn->prepare("UPDATE register SET password = ? WHERE username = ?");
        $updateStmt->bind_param("ss", $newHash, $username);
        $updateStmt->execute();
        $updateStmt->close();
      }

      $_SESSION['username'] = $username;

      if (isset($_POST['remember'])) {
        $expiry = time() + (30 * 24 * 60 * 60);
        setcookie('username', $username, $expiry);
      }

      header("Location: index.php");
      exit();
    }
    echo "Invalid username or password!";
    } else {
        echo "Invalid username or password!";
    }

  $stmt->close();
} elseif (isset($_COOKIE['username'])) {
    $_SESSION['username'] = $_COOKIE['username'];
    header("Location: index.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Login - Aira</title>
    <meta property="og:title" content="Login - Aira" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8" />
    <meta property="twitter:card" content="summary_large_image" />

    <style data-tag="reset-style-sheet">
      html {  line-height: 1.15;}body {  margin: 0;}* {  box-sizing: border-box;  border-width: 0;  border-style: solid;}p,li,ul,pre,div,h1,h2,h3,h4,h5,h6,figure,blockquote,figcaption {  margin: 0;  padding: 0;}button {  background-color: transparent;}button,input,optgroup,select,textarea {  font-family: inherit;  font-size: 100%;  line-height: 1.15;  margin: 0;}button,select {  text-transform: none;}button,[type="button"],[type="reset"],[type="submit"] {  -webkit-appearance: button;}button::-moz-focus-inner,[type="button"]::-moz-focus-inner,[type="reset"]::-moz-focus-inner,[type="submit"]::-moz-focus-inner {  border-style: none;  padding: 0;}button:-moz-focus,[type="button"]:-moz-focus,[type="reset"]:-moz-focus,[type="submit"]:-moz-focus {  outline: 1px dotted ButtonText;}a {  color: inherit;  text-decoration: inherit;}input {  padding: 2px 4px;}img {  display: block;}html { scroll-behavior: smooth  }
    </style>
    <style data-tag="default-style-sheet">
      html {
        font-family: Inter;
        font-size: 16px;
      }

      body {
        font-weight: 400;
        font-style:normal;
        text-decoration: none;
        text-transform: none;
        letter-spacing: normal;
        line-height: 1.15;
        color: var(--dl-color-gray-black);
        background-color: var(--dl-color-gray-white);

      }
    </style>
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
      data-tag="font"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
      data-tag="font"
    />
    <style data-section-id="dropdown">
      [data-thq="thq-dropdown"]:hover > [data-thq="thq-dropdown-list"] {
          display: flex;
        }

        [data-thq="thq-dropdown"]:hover > div [data-thq="thq-dropdown-arrow"] {
          transform: rotate(90deg);
        }
    </style>
    <link rel="stylesheet" href="./style.css" />
  </head>
  <body>
    <div>
      <link href="./login.css" rel="stylesheet" />

      <div class="login-container">
        <div class="login-container1">
          <span class="login-text">LOGIN</span>
          <a href="register.php" class="login-navlink">Create an Account</a>
          <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="User Name" class="login-textinput input" />
            <input type="password" name="password" placeholder="Password" class="login-textinput1 input" />
            <button type="submit" class="login-navlink1 button">Submit</button>
          </form>
        </div>
      </div>
    </div>
    <script></script>
  </body>
</html>

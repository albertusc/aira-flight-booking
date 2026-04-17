<?php
session_start();

if (isset($_SESSION['username'])) {
  $currentUsername = $_SESSION['username'];
} else {
  header("Location: login.php");
  exit();
}

$conn = mysqli_connect("localhost", "username", "", "webdat_db");

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$isLoggedIn = isset($_SESSION['username']);

$profileStmt = mysqli_prepare($conn, "SELECT fullname, email, username FROM register WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($profileStmt, "s", $currentUsername);
mysqli_stmt_execute($profileStmt);
$result = mysqli_stmt_get_result($profileStmt);

if ($result && mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  $full_name = $row['fullname'];
  $email = $row['email'];
  $username = $row['username'];
} else {
  $full_name = "";
  $email = "";
  $username = "";
}

if (isset($_POST['save'])) {
  $full_name = trim($_POST['fullname'] ?? "");
  $email = trim($_POST['email'] ?? "");
  $new_username = trim($_POST['username'] ?? "");
  $new_password = $_POST['new_password'] ?? "";

  $existsStmt = mysqli_prepare($conn, "SELECT username FROM register WHERE username = ? AND username <> ? LIMIT 1");
  mysqli_stmt_bind_param($existsStmt, "ss", $new_username, $currentUsername);
  mysqli_stmt_execute($existsStmt);
  $existsResult = mysqli_stmt_get_result($existsStmt);

  if ($existsResult && mysqli_num_rows($existsResult) > 0) {
    echo '<div class="alert alert-danger">Username already taken. Please choose a different username.</div>';
    exit();
  }

  $updateStmt = mysqli_prepare($conn, "UPDATE register SET fullname = ?, email = ?, username = ? WHERE username = ?");
  mysqli_stmt_bind_param($updateStmt, "ssss", $full_name, $email, $new_username, $currentUsername);

  if (mysqli_stmt_execute($updateStmt)) {
    if (!empty($new_password)) {
      $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
      $passwordStmt = mysqli_prepare($conn, "UPDATE register SET password = ? WHERE username = ?");
      mysqli_stmt_bind_param($passwordStmt, "ss", $new_password_hash, $new_username);
      mysqli_stmt_execute($passwordStmt);
      mysqli_stmt_close($passwordStmt);
    }

    unset($_SESSION['username']);
    header("Location: login.php");
    exit();
  } else {
    echo '<div class="alert alert-danger">Error updating data: ' . mysqli_error($conn) . '</div>';
  }

  mysqli_stmt_close($updateStmt);
  mysqli_stmt_close($existsStmt);
}

mysqli_stmt_close($profileStmt);


?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <title>MyAcc - Aira</title>
    <meta property="og:title" content="MyAcc - Aira" />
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
      <link href="./my-acc.css" rel="stylesheet" />

      <div class="my-acc-container">
  <header data-role="Header" class="my-acc-header">
    <a href="index.php" class="my-acc-navlink">
      <img alt="logo" src="public/playground_assets/aira-200h.png" class="my-acc-image" />
    </a>
    <img alt="image" src="public/playground_assets/pngitem_5040528-200h.png" class="my-acc-image1" />
    <div data-thq="thq-dropdown" class="my-acc-thq-dropdown list-item">
      <div data-thq="thq-dropdown-toggle" class="my-acc-dropdown-toggle">
        <?php if ($isLoggedIn) : ?>
          <span class="my-acc-text" id="account-name"><?php echo $_SESSION['username']; ?></span>
        <?php else : ?>
          <span class="my-acc-text" id="account-name">ACCOUNT</span>
        <?php endif; ?>
        <div data-thq="thq-dropdown-arrow" class="my-acc-dropdown-arrow"></div>
      </div>
      <ul data-thq="thq-dropdown-list" class="my-acc-dropdown-list">
        <li data-thq="thq-dropdown" class="my-acc-dropdown list-item">
          <a href="my-tick.php">
            <div data-thq="thq-dropdown-toggle" class="my-acc-dropdown-toggle1">
              <span class="my-acc-text01">My Ticket</span>
            </div>
          </a>
        </li>
        <?php if (!$isLoggedIn) : ?>
          <li data-thq="thq-dropdown" class="my-acc-dropdown2 list-item">
            <a href="login.php">
              <div data-thq="thq-dropdown-toggle" class="my-acc-dropdown-toggle2">
                <span class="my-ac-text02">Login</span>
              </div>
            </a>
          </li>
        <?php else : ?>
          <li data-thq="thq-dropdown" class="my-acc-dropdown2 list-item">
            <form method="post" action="">
              <input type="hidden" name="logout" value="1">
              <div data-thq="thq-dropdown-toggle" class="my-acc-dropdown-toggle2">
                <button type="button" onclick="confirmLogout()" class="logout-button">Logout</button>
              </div>
            </form>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </header>
  <span class="my-acc-text3">My Account</span>
<div class="my-acc-container1">
  
   <?php if ($isLoggedIn) : ?>
    <div class="user-info">
      <h2>User Information</h2>
      <p>Email: <?php echo $email; ?></p>
      <p>Username: <?php echo $username; ?></p>
      <p>Full Name: <?php echo $full_name; ?></p>
    </div>
  <?php endif; ?>
  <form action="" method="POST">
    <img
      alt="image"
      src="public/playground_assets/pngitem_5040528-300h.png"
      class="my-acc-image2"
    />
    <input
  type="text"
  name="fullname"
  placeholder="Full Name"
  class="my-acc-textinput input"
  value="<?php echo isset($full_name) ? $full_name : ''; ?>"
/>

    <input
      type="text"
      name="email"
      placeholder="Email"
      class="my-acc-textinput2 input"
      value="<?php echo isset($email) ? $email : ''; ?>"
    />
    <input
      type="text"
      name="username"
      placeholder="User Name"
      class="my-acc-textinput4 input"
      value="<?php echo isset($username) ? $username : ''; ?>"
    />
    <br>
    <br>
    <input
      type="password"
      name="new_password"
      placeholder="New Password"
      class="my-acc-textinput5 input"
      value=""
    />
    <button type="submit" name="save" class="my-acc-navlink3 button">Save</button>
  </form>
  
        </div>
      </div>
    </div>

      </body>
      
</html>


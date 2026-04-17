<?php
$servername = "localhost";
$dbUsername = "username";
$dbPassword = "";
$dbname = "webdat_db";

$conn = new mysqli($servername, $dbUsername, $dbPassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST['email'] ?? "");
  $fullname = trim($_POST['fullname'] ?? "");
  $username = trim($_POST['username'] ?? "");
  $password = $_POST['password'] ?? "";

  $checkStmt = $conn->prepare("SELECT 1 FROM register WHERE username = ? OR email = ? LIMIT 1");
  $checkStmt->bind_param("ss", $username, $email);
  $checkStmt->execute();
  $checkResult = $checkStmt->get_result();

  if ($checkResult && $checkResult->num_rows > 0) {
    echo "Error: Username or email already exists.";
  } else {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insertStmt = $conn->prepare("INSERT INTO register (email, fullname, username, password) VALUES (?, ?, ?, ?)");
    $insertStmt->bind_param("ssss", $email, $fullname, $username, $passwordHash);

    if ($insertStmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Error creating account. Please try again.";
    }

    $insertStmt->close();
  }

  $checkStmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <title>CreateAccount - Aira</title>
    <meta property="og:title" content="CreateAccount - Aira" />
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
      <link href="./create-account.css" rel="stylesheet" />
      <a href="login.php" class="create-account-navlink button" style="margin-left;">Return to Login</a>
      <div class="create-account-container">
            <div class="create-account-container1">
                <span class="create-account-text">Create an Account</span>
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <input type="text" name="email" placeholder="Email" class="create-account-textinput input" />
                <input type="text" name="username" placeholder="User Name" class="create-account-textinput1 input" />
                <input type="text" name="fullname" placeholder="Full Name" class="create-account-textinput2 input" />
                <input type="password" name="password" placeholder="Password" class="create-account-textinput3 input" />
                <button type="submit" class="create-account-navlink button">Submit</button>
            </div>
            </form>
            </div>
      </div>
    </div>
    <script></script>
  </body>
</html>

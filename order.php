<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$flightId = $_GET['flight_id'];

$servername = "localhost";
$username = "username";
$password = "";
$dbname = "webdat_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$stmtFlight = mysqli_prepare($conn, "SELECT * FROM available WHERE flight_code = ?");
mysqli_stmt_bind_param($stmtFlight, "s", $flightId);
mysqli_stmt_execute($stmtFlight);
$result = mysqli_stmt_get_result($stmtFlight);

if (mysqli_num_rows($result) == 0) {
    // Flight does not exist, redirect to the home page or appropriate error page
    header("Location: index.php");
    exit;
}

$row = mysqli_fetch_assoc($result);
$flightCode = $row['flight_code'];
$flightName = $row['flight_name'];
$flightModel = $row['flight_model'];
$date = $row['date'];
$time = $row['time'];
$fromLocation = $row['from_location'];
$toLocation = $row['to_location'];
$price = $row['price'];
mysqli_stmt_close($stmtFlight);

if (isset($_POST['order'])) {
    $stmt = $conn->prepare("INSERT INTO unpaid (flight_code, flight_name, flight_model, date, time, from_location, to_location, price, passenger_name, passenger_email, passenger_phone, status, username) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'unpaid', ?)");

    $flight_code = $_POST['flight_code'];
    $flight_name = $_POST['flight_name'];
    $flight_model = $_POST['flight_model'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $from_location = $_POST['from_location'];
    $to_location = $_POST['to_location'];
    $price = $_POST['price'];

    $stmt->bind_param("ssssssssssss", $flight_code, $flight_name, $flight_model, $date, $time, $from_location, $to_location, $price, $passenger_name, $passenger_email, $passenger_phone, $_SESSION['username']);

    // Set the values for the prepared statement and execute it in a loop for each passenger
    if (isset($_POST['amount'])) {
        $amount = $_POST['amount'];

        for ($i = 1; $i <= $amount; $i++) {
            $passenger_name = isset($_POST['passenger_name_' . $i]) ? $_POST['passenger_name_' . $i] : "";
            $passenger_email = isset($_POST['passenger_email_' . $i]) ? $_POST['passenger_email_' . $i] : "";
            $passenger_phone = isset($_POST['passenger_phone_' . $i]) ? $_POST['passenger_phone_' . $i] : "";

            $stmt->execute();
        }

        $stmt->close();
        $conn->close();

        // Redirect to a success page or do further processing
        header("Location: my-tick.php");
        exit;
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <title>Aira - Flight Order</title>
    <meta property="og:title" content="Aira" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8" />
    <meta property="twitter:card" content="summary_large_image" />

    <style data-tag="reset-style-sheet">
      html {  line-height: 1.15;}body {  margin: 0;}* {  box-sizing: border-box;  border-width: 0;  border-style: solid;}p,li,ul,pre,div,h1,h2,h3,h4,h5,h6,figure,blockquote,figcaption {  margin: 0;  padding: 0;}button {  background-color: transparent;}button,input,optgroup,select,textarea {  font-family: inherit;  font-size: 100%;  line-height: 1.15;  margin: 0;}button,select {  text-transform: none;}button::-moz-focus-inner,[type="button"]::-moz-focus-inner,[type="reset"]::-moz-focus-inner,[type="submit"]::-moz-focus-inner {  border-style: none;  padding: 0;}button:-moz-focus,[type="button"]:-moz-focus,[type="reset"]:-moz-focus,[type="submit"]:-moz-focus {  outline: 1px dotted ButtonText;}a {  color: inherit;  text-decoration: inherit;}input {  padding: 2px 4px;}img {  display: block;}html { scroll-behavior: smooth  }
    </style>
    <meta name="description" content="AIRA is a website that provides airline ticket booking services, with affordable prices that can be compared with other tickets." />
    <meta name="keywords" content="plane ticket, plane, ticket" />

    <style data-tag="reset-style-sheet">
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
    <script>
      function confirmLogout() {
        if (confirm("Are you sure you want to log out?")) {
            document.getElementById('logout-form').submit();
        }
      }
      function confirmOrder() {
            if (confirm('Are you sure you want to place this order?')) {
                document.getElementById('order-form').submit();
            } else {
                window.history.back();
            }
        }
    </script>
</head>
<body style="background-color: white;">
    <div>
      <link href="./order.css" rel="stylesheet" />

      <div class="home-container">
        <header data-role="Header" class="home-header">
          <a href="index.php" class="home-navlink">
            <img
              alt="logo"
              src="public/playground_assets/aira-200h.png"
              class="home-image"
            />
          </a>
          <img
            alt="image"
            src="public/playground_assets/pngitem_5040528-200h.png"
            class="home-image1"
          />
                    
          <div data-thq="thq-dropdown" class="home-thq-dropdown list-item">
            <div data-thq="thq-dropdown-toggle" class="home-dropdown-toggle">
              <?php if (isset($_SESSION['username'])) : ?>
                <span class="home-text" id="account-name"><?php echo $_SESSION['username']; ?></span>
              <?php else : ?>
                <span class="home-text" id="account-name">ACCOUNT</span>
              <?php endif; ?>
              <div data-thq="thq-dropdown-arrow" class="home-dropdown-arrow"></div>
            </div>
            <ul data-thq="thq-dropdown-list" class="home-dropdown-list">
              <li data-thq="thq-dropdown" class="home-dropdown list-item">
                <a href="my-acc.php">
                  <div data-thq="thq-dropdown-toggle" class="home-dropdown-toggle1">
                    <span class="home-text1">My Account</span>
                  </div>
                </a>
              </li>
              <li data-thq="thq-dropdown" class="home-dropdown1 list-item">
                <a href="my-tick.php">
                  <div data-thq="thq-dropdown-toggle" class="home-dropdown-toggle2">
                    <span class="home-text2">My Ticket</span>
                  </div>
                </a>
              </li>
              <li data-thq="thq-dropdown" class="home-dropdown list-item">
                <?php if (!isset($_SESSION['username'])) : ?>
                  <a href="login.php">
                    <div data-thq="thq-dropdown-toggle" class="home-dropdown-toggle1">
                      <span class="home-text1">Login</span>
                    </div>
                  </a>
                <?php else : ?>
                  <form method="post" action="" id="logout-form" class="logout-form">
                    <input type="hidden" name="logout" value="1">
                    <div data-thq="thq-dropdown-toggle" class="home-dropdown-toggle1">
                      <button type="button" onclick="confirmLogout()" class="logout-button">Logout</button>
                    </div>
                  </form>
                <?php endif; ?>
              </li>
            </ul>
          </div>
        </header>
        <br>
        <div class="table">
        <title>Flight Order</title>
</head>
<body>
    <h1>Flight Order</h1>
    <p>Flight details:</p>
    <p>Flight Code: <?php echo $flightCode; ?></p>
    <p>Flight Name: <?php echo $flightName; ?></p>
    <p>Flight Model: <?php echo $flightModel; ?></p>
    <p>Date: <?php echo $date; ?></p>
    <p>Time: <?php echo $time; ?></p>
    <p>From: <?php echo $fromLocation; ?></p>
    <p>To: <?php echo $toLocation; ?></p>
    <p>Price: <?php echo $price; ?></p>

    <form method="post" action="">
        <input type="hidden" name="flight_code" value="<?php echo $flightCode; ?>">
        <input type="hidden" name="flight_name" value="<?php echo $flightName; ?>">
        <input type="hidden" name="flight_model" value="<?php echo $flightModel; ?>">
        <input type="hidden" name="date" value="<?php echo $date; ?>">
        <input type="hidden" name="time" value="<?php echo $time; ?>">
        <input type="hidden" name="from_location" value="<?php echo $fromLocation; ?>">
        <input type="hidden" name="to_location" value="<?php echo $toLocation; ?>">
        <input type="hidden" name="price" value="<?php echo $price; ?>">

        <label>Passenger Information:</label>
        <br>
        <label>Amount:</label>
        <input type="number" name="amount" min="1" required>
        <br>
        <br>

        <div id="passenger-info"></div>

        <script>
            document.querySelector("input[name='amount']").addEventListener("input", function (e) {
                var amount = e.target.value;
                var passengerInfoDiv = document.querySelector("#passenger-info");
                passengerInfoDiv.innerHTML = "";

                for (var i = 1; i <= amount; i++) {
                    var passengerNameInput = document.createElement("input");
                    passengerNameInput.setAttribute("type", "text");
                    passengerNameInput.setAttribute("name", "passenger_name_" + i);
                    passengerNameInput.setAttribute("placeholder", "Passenger Name " + i);
                    passengerNameInput.setAttribute("required", true);

                    var passengerEmailInput = document.createElement("input");
                    passengerEmailInput.setAttribute("type", "email");
                    passengerEmailInput.setAttribute("name", "passenger_email_" + i);
                    passengerEmailInput.setAttribute("placeholder", "Passenger Email " + i);
                    passengerEmailInput.setAttribute("required", true);

                    var passengerPhoneInput = document.createElement("input");
                    passengerPhoneInput.setAttribute("type", "text");
                    passengerPhoneInput.setAttribute("name", "passenger_phone_" + i);
                    passengerPhoneInput.setAttribute("placeholder", "Passenger Phone " + i);
                    passengerPhoneInput.setAttribute("required", true);

                    passengerInfoDiv.appendChild(passengerNameInput);
                    passengerInfoDiv.appendChild(passengerEmailInput);
                    passengerInfoDiv.appendChild(passengerPhoneInput);
                    passengerInfoDiv.appendChild(document.createElement("br"));
                    passengerInfoDiv.appendChild(document.createElement("br"));
                }
            });
        </script>

        <button type="submit" name="order">Place Order</button>
    </form>
</body>
</html>

      </div>
    </div>
</body>
</html>


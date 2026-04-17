<?php

session_start();

$isLoggedIn = isset($_SESSION['username']);

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php"); // Redirect to the homepage after logout
    exit;
}

$servername = "localhost";
$username = "username";
$password = "";
$dbname = "webdat_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Retrieve the ticket data from $_POST
$ticketId = $_POST['id'];
$flightCode = $_POST['flight_code'];
$flightName = $_POST['flight_name'];
$flightModel = $_POST['flight_model'];
$date = $_POST['date'];
$time = $_POST['time'];
$fromLocation = $_POST['from_location'];
$toLocation = $_POST['to_location'];
$price = $_POST['price'];
$passenger_name = $_POST['passenger_name'];
$passenger_email = $_POST['passenger_email'];
$passenger_phone = $_POST['passenger_phone'];
$username = $_SESSION['username']; // Assuming 'username' is stored in the session

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Insert ticket into the paid table
    $insertSql = "INSERT INTO paid (flight_code, flight_name, flight_model, date, time, from_location, to_location, passenger_name, passenger_email, passenger_phone, price, username, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'paid')";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("ssssssssssss", $flightCode, $flightName, $flightModel, $date, $time, $fromLocation, $toLocation, $passenger_name, $passenger_email, $passenger_phone, $price, $username);
    $insertStmt->execute();

    // Delete the ticket from the unpaid table
    $deleteSql = "DELETE FROM unpaid WHERE id = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $ticketId);
    $deleteStmt->execute();

    // Check if the delete operation was successful
    if ($deleteStmt->affected_rows > 0) {
        // Deletion successful
    } else {
        // Deletion failed
    }

}
?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Aira</title>
    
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

      .container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-color: white;
      }
      
      .payment {
        padding: 20px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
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
      
      function validateSelection() {
        var from = document.getElementById("from").value;
        var to = document.getElementById("to").value;

        if (from === to) {
          alert('Please select different "From" and "To" locations.');
          return false;
        }

        return true;
      }
      function displayPaymentInfo() {
            var paymentMethod = document.getElementById("payment_method").value;
            var paymentInfo = <?php echo json_encode($paymentMethods); ?>;
            var titleElement = document.getElementById("payment_title");
            var descriptionElement = document.getElementById("payment_description");

            if (paymentInfo.hasOwnProperty(paymentMethod)) {
                var selectedMethod = paymentInfo[paymentMethod];
                titleElement.textContent = selectedMethod.title;
                descriptionElement.textContent = selectedMethod.description;
            } else {
                titleElement.textContent = "";
                descriptionElement.textContent = "";
            }
        }
    </script>
  </head>
  <body>
    <div>
      <link href="./home.css" rel="stylesheet" />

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
              <?php if (isset($isLoggedIn) && $isLoggedIn) : ?>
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
                <?php if (!isset($isLoggedIn) || !$isLoggedIn) : ?>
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
        <br>
        <?php if (isset($ticketId)) : ?>
    <style>
        table {
            background-color: #fff;
            font-family: Arial, sans-serif;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th:first-child, td:first-child {
            border-left: 1px solid #ddd;
        }

        th:last-child, td:last-child {
            border-right: 1px solid #ddd;
        }

        tr:last-child td {
            border-bottom: none;
        }
    </style>

    <!-- Display the ticket details -->
    <h2>Ticket Details</h2>
    <table>
        <tr>
            <th>Ticket ID</th>
            <th>Flight Code</th>
            <th>Flight Name</th>
            <th>Flight Model</th>
            <th>Date</th>
            <th>Time</th>
            <th>From Location</th>
            <th>To Location</th>
            <th>Passenger Name</th>
            <th>Passenger Email</th>
            <th>Passenger Phone</th>
            <th>Price</th>
        </tr>
        <tr>
            <td><?php echo $ticketId; ?></td>
            <td><?php echo $flightCode; ?></td>
            <td><?php echo $flightName; ?></td>
            <td><?php echo $flightModel; ?></td>
            <td><?php echo $date; ?></td>
            <td><?php echo $time; ?></td>
            <td><?php echo $fromLocation; ?></td>
            <td><?php echo $toLocation; ?></td>
            <td><?php echo $passenger_name; ?></td>
            <td><?php echo $passenger_email; ?></td>
            <td><?php echo $passenger_phone; ?></td>
            <td><?php echo $price; ?></td>
        </tr>
    </table>
<?php else : ?>
    <p>No ticket details found.</p>
<?php endif; ?>
<br>

<style>
    .form-container {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
    }
</style>

<div class="form-container">
    <form method="POST" action="my-tick.php">
        <div class="form-group">
            <label for="city">City:</label>
            <input type="text" class="form-control" name="city" required>
        </div>

        <div class="form-group">
            <label for="state">State:</label>
            <input type="text" class="form-control" name="state" required>
        </div>

        <div class="form-group">
            <label for="zip">Zip Code:</label>
            <input type="text" class="form-control" name="zip" required>
        </div>

        <div class="form-group">
            <label for="credit_card">Credit Card:</label>
            <input type="text" class="form-control" name="credit_card" required>
        </div>

        <div class="form-group">
            <label for="exp_month">Expiration Month:</label>
            <input type="number" class="form-control" name="exp_month" min="1" max="12" required>
        </div>

        <div class="form-group">
            <label for="exp_year">Expiration Year:</label>
            <input type="number" class="form-control" name="exp_year" min="2022" max="2099" required>
        </div>
<br>
        <button type="submit" class="btn btn-primary" name="insert">Insert</button>
    </form>
</div>


    </div>
</body>
</html>

        </div>
                </div>

            </div>
          </div>
        </footer>
      </div>
    </div>
  </body>
</html>



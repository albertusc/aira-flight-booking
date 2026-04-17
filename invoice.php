<?php

session_start();

$isLoggedIn = isset($_SESSION['username']);

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php"); // Redirect to the homepage after logout
    exit;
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
      
      .invoice {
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
        <div class="invoice-container">
            <br>
            <br>
            <?php

$servername = "localhost";
$username = "username";
$password = "";
$dbname = "webdat_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['ticket_id'])) {
    $ticketID = $_POST['ticket_id'];

    $sql = "SELECT * FROM paid WHERE id = '$ticketID'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $ticket = mysqli_fetch_assoc($result);

        echo '
        <html lang="en">
          <head>
            <title>Invoice</title>
            <link
              rel="stylesheet"
              href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
              integrity="sha384-pzjw8KZJnKlN5t+yZhP3Xn5s8K4ifhuH+HY5LBbVRUC5HG9tIpQy8W+SxkPqxtIm"
              crossorigin="anonymous"
            >
            <style>
              body {
                background-color: white;
              }
              .invoice-wrapper {
                padding: 20px;
                background-color: white;
                border-radius: 10px;
                box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
              }
            </style>
          </head>
          <body>
            <div class="invoice-wrapper">
              <h1>Invoice</h1>
              <table class="table">
                <tbody>
                  <tr>
                    <th>Username</th>
                    <td>' . $ticket['username'] . '</td>
                  </tr>
                  <tr>
                    <th>Flight Code</th>
                    <td>' . $ticket['flight_code'] . '</td>
                  </tr>
                  <tr>
                    <th>Flight Name</th>
                    <td>' . $ticket['flight_name'] . '</td>
                  </tr>
                  <tr>
                    <th>Flight Model</th>
                    <td>' . $ticket['flight_model'] . '</td>
                  </tr>
                  <tr>
                    <th>Date</th>
                    <td>' . $ticket['date'] . '</td>
                  </tr>
                  <tr>
                    <th>Time</th>
                    <td>' . $ticket['time'] . '</td>
                  </tr>
                  <tr>
                    <th>From Location</th>
                    <td>' . $ticket['from_location'] . '</td>
                  </tr>
                  <tr>
                    <th>To Location</th>
                    <td>' . $ticket['to_location'] . '</td>
                  </tr>
                  <tr>
                    <th>Passenger Name</th>
                    <td>' . $ticket['passenger_name'] . '</td>
                  </tr>
                  <tr>
                    <th>Passenger Email</th>
                    <td>' . $ticket['passenger_email'] . '</td>
                  </tr>
                  <tr>
                    <th>Passenger Phone</th>
                    <td>' . $ticket['passenger_phone'] . '</td>
                  </tr>
                  <tr>
                    <th>Price</th>
                    <td>$' . $ticket['price'] . '</td>
                  </tr>
                  <tr>
                    <th>Status</th>
                    <td>' . $ticket['status'] . '</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </body>
        </html>';
    } else {
        echo '<div class="invoice-wrapper"><p>Ticket not found.</p></div>';
    }
} else {
    echo '<div class="invoice-wrapper"><p>Invalid request.</p></div>';
}

mysqli_close($conn);
?>


    </div>
        </div>
        
            </div>
          </div>
        </footer>
      </div>
    </div>
  </body>
</html>

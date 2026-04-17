<?php
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    $_SESSION = array();

    header("Location: login.php?".session_name()."=".session_id());
    exit;
}

if (isset($_POST['login'])) {
  $_SESSION['username'] = $_POST['username'];
}

$isLoggedIn = isset($_SESSION['username']);

if (isset($_POST['logout'])) {
    unset($_SESSION['user_id']);
    session_destroy();
}

$servername = "localhost";
$username = "username";
$password = "";
$dbname = "webdat_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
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
      html {  line-height: 1.15;}body {  margin: 0;}* {  box-sizing: border-box;  border-width: 0;  border-style: solid;}p,li,ul,pre,div,h1,h2,h3,h4,h5,h6,figure,blockquote,figcaption {  margin: 0;  padding: 0;}button {  background-color: transparent;}button,input,optgroup,select,textarea {  font-family: inherit;  font-size: 100%;  line-height: 1.15;  margin: 0;}button,select {  text-transform: none;}button,[type="button"],[type="reset"],[type="submit"] {  -webkit-appearance: button;}button::-moz-focus-inner,[type="button"]::-moz-focus-inner,[type="reset"]::-moz-focus-inner,[type="submit"]::-moz-focus-inner {  border-style: none;  padding: 0;}button:-moz-focus,[type="button"]:-moz-focus,[type="reset"]:-moz-focus,[type="submit"]:-moz-focus {  outline: 1px dotted ButtonText;}a {  color: inherit;  text-decoration: inherit;}input {  padding: 2px 4px;}img {  display: block;}html { scroll-behavior: smooth  }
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
        <?php if ($isLoggedIn) : ?>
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
          <?php if (!$isLoggedIn) : ?>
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
        <div class="home-container1">
  <span class="home-text4">Flights</span>
  <span class="home-text5">From</span>
  <span class="home-text6">Departure Date</span>
  <span class="home-text7">To</span>
  <form method="POST" onsubmit="return validateSelection();">
    <select class="home-select" name="from" id="from">
      <option value="Jakarta (JKTA)">Jakarta (JKTA)</option>
      <option value="Tokyo (TYOA)">Tokyo (TYOA)</option>
      <option value="Denpasar (DPS)">Denpasar (DPS)</option>
      <option value="Medan (KNO)">Medan (KNO)</option>
    </select>
    <select class="home-select1" name="departure_date">
      <option value="2023-06-01" selected="">2023-06-01</option>
      <option value="2023-06-02">2023-06-02</option>
      <option value="2023-06-03">2023-06-03</option>
      <option value="2023-06-04">2023-06-04</option>
      <option value="2023-06-05">2023-06-05</option>
      <option value="2023-06-06">2023-06-06</option>
    </select>
    <select class="home-select2" name="to" id="to">
      <option value="Jakarta (JKTA)">Jakarta (JKTA)</option>
      <option value="Tokyo (TYOA)">Tokyo (TYOA)</option>
      <option value="Denpasar (DPS)">Denpasar (DPS)</option>
      <option value="Medan (KNO)">Medan (KNO)</option>
    </select>
    <button type="submit">Search</button>
  </form>
</div>
<div class="home-container">
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <?php
if (isset($_POST['from']) && isset($_POST['departure_date']) && isset($_POST['to'])) {
  $from = $_POST['from'];
  $departure_date = $_POST['departure_date'];
  $to = $_POST['to'];

  if ($from === $to) {
    echo '<div class="alert alert-danger">Please select different "From" and "To" locations.</div>';
  } else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM available WHERE from_location = ? AND date = ? AND to_location = ?");
    mysqli_stmt_bind_param($stmt, "sss", $from, $departure_date, $to);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
      echo '<div style="margin-bottom: 10px;">
              <input type="text" id="search" placeholder="Search Flight Name" style="padding: 5px; margin-right: 10px;">
              <select id="sort">
                <option value="asc">Price: Low to High</option>
                <option value="desc">Price: High to Low</option>
              </select>
            </div>';

      echo '<div style="background-color: #ffffff; padding: 10px; border-radius: 5px; box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);">'; // Inline CSS styles for the white square background
      echo '<table id="flight-table" style="width: 100%; border-collapse: collapse;">
              <thead>
                <tr>
                  <th style="border: 1px solid #dddddd; padding: 8px;">Flight Code</th>
                  <th style="border: 1px solid #dddddd; padding: 8px;">Flight Name</th>
                  <th style="border: 1px solid #dddddd; padding: 8px;">Flight Model</th>
                  <th style="border: 1px solid #dddddd; padding: 8px;">Date</th>
                  <th style="border: 1px solid #dddddd; padding: 8px;">Time</th>
                  <th style="border: 1px solid #dddddd; padding: 8px;">From Location</th>
                  <th style="border: 1px solid #dddddd; padding: 8px;">To Location</th>
                  <th style="border: 1px solid #dddddd; padding: 8px;">Price</th>
                  <th style="border: 1px solid #dddddd; padding: 8px;">Action</th>
                </tr>
              </thead>
              <tbody>';

              while ($row = mysqli_fetch_assoc($result)) {
                echo '<tr class="flight-row">';
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">' . $row['flight_code'] . '</td>';
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">' . $row['flight_name'] . '</td>';
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">' . $row['flight_model'] . '</td>';
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">' . $row['date'] . '</td>';
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">' . $row['time'] . '</td>';
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">' . $row['from_location'] . '</td>';
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">' . $row['to_location'] . '</td>';
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">$' . $row['price'] . '</td>'; // Added dollar sign to the price
                echo '<td style="border: 1px solid #dddddd; padding: 8px;">
                        <a href="order.php?flight_id=' . $row['flight_code'] . '">Order</a>
                      </td>';
                echo '</tr>';
              }
              

      echo '</tbody></table>';
      echo '</div>';
    } else {
      echo '<div class="alert alert-info">No flights available for the selected criteria.</div>';
    }
  }
}
if (isset($stmt)) {
  mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>

<script>
document.addEventListener("DOMContentLoaded", function() {
  var table = document.getElementById("flight-table");
  var searchInput = document.getElementById("search");
  var sortSelect = document.getElementById("sort");

  searchInput.addEventListener("input", function() {
    filterTable();
  });

  sortSelect.addEventListener("change", function() {
    sortTable();
  });

  function filterTable() {
    var searchValue = searchInput.value.toLowerCase();
    var rows = table.getElementsByTagName("tr");

    for (var i = 0; i < rows.length; i++) {
      var flightName = rows[i].getElementsByTagName("td")[1];

      if (flightName) {
        var nameValue = flightName.textContent || flightName.innerText;

        if (nameValue.toLowerCase().indexOf(searchValue) > -1) {
          rows[i].style.display = "";
        } else {
          rows[i].style.display = "none";
        }
      }
    }
  }

  function sortTable() {
    var sortValue = sortSelect.value;
    var rows = Array.from(table.getElementsByTagName("tr"));

    rows.shift();

    rows.sort(function(a, b) {
      var priceA = parseFloat(a.getElementsByTagName("td")[7].textContent.slice(1));
      var priceB = parseFloat(b.getElementsByTagName("td")[7].textContent.slice(1));

      if (sortValue === "asc") {
        return priceA - priceB;
      } else if (sortValue === "desc") {
        return priceB - priceA;
      }
    });

    rows.forEach(function(row) {
      table.appendChild(row);
    });
  }
});
</script>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('search');
    var sortSelect = document.getElementById('sort');
    var table = document.getElementById('flight-table');
    var rows = table.getElementsByClassName('flight-row');

    searchInput.addEventListener('keyup', function(event) {
      var searchText = event.target.value.toLowerCase();

      Array.from(rows).forEach(function(row) {
        var flightName = row.getElementsByTagName('td')[1].innerText.toLowerCase();

        if (flightName.includes(searchText)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });

    sortSelect.addEventListener('change', function(event) {
      var sortOrder = event.target.value;
      var priceIndex = 8; // Index of the price column

      var sortedRows = Array.from(rows).sort(function(a, b) {
        var priceA = parseInt(a.getElementsByTagName('td')[priceIndex].innerText.slice(1));
        var priceB = parseInt(b.getElementsByTagName('td')[priceIndex].innerText.slice(1));

        if (sortOrder === 'asc') {
          return priceA - priceB;
        } else {
          return priceB - priceA;
        }
      });

      table.tBodies[0].append(...sortedRows);
    });
  });
</script>

  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
</div>
  </body>
  </html>



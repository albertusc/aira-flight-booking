<?php
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    $_SESSION = array();

    header("Location: login.php?" . session_name() . "=" . session_id());
    exit;
}

if (isset($_POST['logout'])) {
    unset($_SESSION['username']);
    session_destroy();
    header("Location: login.php?" . session_name() . "=" . session_id());
    exit;
}

$isLoggedIn = isset($_SESSION['username']);

$servername = "localhost";
$username = "username";
$password = "";
$dbname = "webdat_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($isLoggedIn) {
    $username = $_SESSION['username'];

    // Fetch paid tickets
    $paidSql = "SELECT * FROM paid WHERE username = '$username'";
    $paidResult = mysqli_query($conn, $paidSql);

    if (mysqli_num_rows($paidResult) > 0) {
        while ($row = mysqli_fetch_assoc($paidResult)) {
            $paidTickets[] = $row;
        }
    }

    // Fetch unpaid tickets
    $unpaidSql = "SELECT * FROM unpaid WHERE username = '$username'";
    $unpaidResult = mysqli_query($conn, $unpaidSql);

    if (mysqli_num_rows($unpaidResult) > 0) {
        while ($row = mysqli_fetch_assoc($unpaidResult)) {
            $unpaidTickets[] = $row;
        }
    }

    // Handle ticket cancellation
    if (isset($_POST['cancel_ticket'])) {
        $ticketId = $_POST['cancel_ticket'];

        // Delete the ticket from the database
        $deleteSql = "DELETE FROM unpaid WHERE id = $ticketId AND username = '$username'";
        $deleteResult = mysqli_query($conn, $deleteSql);

        if ($deleteResult) {
            // Ticket deleted successfully
            header("Location: my-tick.php");
            exit;
        } else {
            // Error deleting the ticket
            echo "Failed to cancel the ticket. Please try again.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title>My Ticket - Aira</title>
    <meta property="og:title" content="MyTick - Aira" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8" />
    <meta property="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style data-tag="reset-style-sheet">
        html {
            line-height: 1.15;
        }

        body {
            margin: 0;
        }

        * {
            box-sizing: border-box;
            border-width: 0;
            border-style: solid;
        }

        p,
        li,
        ul,
        pre,
        div,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        figure,
        blockquote,
        figcaption {
            margin: 0;
            padding: 0;
        }

        button {
            background-color: transparent;
        }

        button,
        input,
        optgroup,
        select,
        textarea {
            font-family: inherit;
            font-size: 100%;
            line-height: 1.15;
            margin: 0;
        }

        button,
        select {
            text-transform: none;
        }

        button,
        [type="button"],
        [type="reset"],
        [type="submit"] {
            -webkit-appearance: button;
        }

        button::-moz-focus-inner,
        [type="button"]::-moz-focus-inner,
        [type="reset"]::-moz-focus-inner,
        [type="submit"]::-moz-focus-inner {
            border-style: none;
            padding: 0;
        }

        button:-moz-focus,
        [type="button"]:-moz-focus,
        [type="reset"]:-moz-focus,
        [type="submit"]:-moz-focus {
            outline: 1px dotted ButtonText;
        }

        a {
            color: inherit;
            text-decoration: inherit;
        }

        input {
            padding: 2px 4px;
        }

        img {
            display: block;
        }

        html {
            scroll-behavior: smooth
        }
        
    </style>
    <style data-tag="default-style-sheet">
        html {
            font-family: Inter;
            font-size: 16px;
        }

        body {
            font-weight: 400;
            font-style: normal;
            text-decoration: none;
            text-transform: none;
            letter-spacing: normal;
            line-height: 1.15;
            color: var(--dl-color-gray-black);
            background-color: var(--dl-color-gray-white);

        }
    </style>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" data-tag="font" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" data-tag="font" />

    <style data-section-id="dropdown">
        [data-thq="thq-dropdown"]:hover>[data-thq="thq-dropdown-list"] {
            display: flex;
        }

        [data-thq="thq-dropdown"]:hover>div [data-thq="thq-dropdown-arrow"] {
            transform: rotate(90deg);
        }
    </style>
    <link rel="stylesheet" href="./style.css" />
    <script>
        function confirmLogout() {
            if (confirm("Are you sure you want to logout?")) {
                document.getElementById('logout-form').submit();
            }
        }
    </script>
</head>

<body>
    <div>
        <link href="./my-tick.css" rel="stylesheet" />


        <div class="my-tick-container">
            <header data-role="Header" class="my-tick-header">
                <a href="index.php" class="my-tick-navlink">
                    <img alt="logo" src="public/playground_assets/aira-200h.png" class="my-tick-image" />
                </a>
                <img alt="image" src="public/playground_assets/pngitem_5040528-200h.png" class="my-tick-image1" />
                <div data-thq="thq-dropdown" class="my-tick-thq-dropdown list-item">
                    <div data-thq="thq-dropdown-toggle" class="my-tick-dropdown-toggle">
                        <?php if ($isLoggedIn) : ?>
                            <span class="my-tick-text" id="account-name"><?php echo $_SESSION['username']; ?></span>
                        <?php else : ?>
                            <span class="my-tick-text" id="account-name">ACCOUNT</span>
                        <?php endif; ?>
                        <div data-thq="thq-dropdown-arrow" class="my-tick-dropdown-arrow"></div>
                    </div>
                    <ul data-thq="thq-dropdown-list" class="my-tick-dropdown-list">
                        <li data-thq="thq-dropdown" class="my-tick-dropdown list-item">
                            <a href="my-acc.php">
                                <div data-thq="thq-dropdown-toggle" class="my-tick-dropdown-toggle1">
                                    <span class="my-tick-text01">My Account</span>
                                </div>
                            </a>
                        </li>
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
                    </ul>
                </div>
                
            </header>
<br>
<br>
<br>
<br>
<div class="my-tick-container2" style="background-color: white; margin: 0 auto; border; border-radius: 10px">
<br>
<br>
<div>
<h2 class="my-tick-heading">My Tickets</h2>
<br>
<div>
<span class="my-tick-text-unpaid">Unpaid Tickets</span>
<?php if (isset($unpaidTickets) && count($unpaidTickets) > 0) : ?>
    <table class="my-tick-table table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Flight Code</th>
                <th>Flight Name</th>
                <th>Flight Model</th>
                <th>Date</th>
                <th>Time</th>
                <th>From Location</th>
                <th>To Location</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
                <th>Cancel</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($unpaidTickets as $ticket) : ?>
                <tr>
                    <td><?php echo $ticket['flight_code']; ?></td>
                    <td><?php echo $ticket['flight_name']; ?></td>
                    <td><?php echo $ticket['flight_model']; ?></td>
                    <td><?php echo $ticket['date']; ?></td>
                    <td><?php echo $ticket['time']; ?></td>
                    <td><?php echo $ticket['from_location']; ?></td>
                    <td><?php echo $ticket['to_location']; ?></td>
                    <td><?php echo $ticket['price']; ?></td>
                    <td>Unpaid</td>
                    <td>
            <form method="post" action="payment.php">
                <!-- Pass the ticket data as hidden input fields -->
                <input type="hidden" name="id" value="<?php echo $ticket['id']; ?>">
                <input type="hidden" name="flight_code" value="<?php echo $ticket['flight_code']; ?>">
                <input type="hidden" name="flight_name" value="<?php echo $ticket['flight_name']; ?>">
                <input type="hidden" name="flight_model" value="<?php echo $ticket['flight_model']; ?>">
                <input type="hidden" name="date" value="<?php echo $ticket['date']; ?>">
                <input type="hidden" name="time" value="<?php echo $ticket['time']; ?>">
                <input type="hidden" name="from_location" value="<?php echo $ticket['from_location']; ?>">
                <input type="hidden" name="to_location" value="<?php echo $ticket['to_location']; ?>">
                <input type="hidden" name="price" value="<?php echo $ticket['price']; ?>">
                <input type="hidden" name="passenger_name" value="<?php echo $ticket['passenger_name']; ?>">
                <input type="hidden" name="passenger_email" value="<?php echo $ticket['passenger_email']; ?>">
                <input type="hidden" name="passenger_phone" value="<?php echo $ticket['passenger_phone']; ?>">

                <button type="submit" class="btn btn-primary">Pay</button>
            </form>
        </td>
                    <td>
                        <form method="post" action="">
                            <input type="hidden" name="cancel_ticket" value="<?php echo $ticket['id']; ?>">
                            <button type="submit" class="btn btn-danger">Cancel</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else : ?>
    <p>No unpaid tickets found.</p>
<?php endif; ?>

</div>


        <br>

        <span class="my-tick-text-paid">Paid Tickets</span>
        <?php if ($isLoggedIn) : ?>
            <?php if (isset($paidTickets) && count($paidTickets) > 0) : ?>
                <table class="my-tick-table table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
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
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($paidTickets as $ticket) : ?>
    <tr>
        <td><?php echo $ticket['id']; ?></td>
        <td><?php echo $ticket['flight_code']; ?></td>
        <td><?php echo $ticket['flight_name']; ?></td>
        <td><?php echo $ticket['flight_model']; ?></td>
        <td><?php echo $ticket['date']; ?></td>
        <td><?php echo $ticket['time']; ?></td>
        <td><?php echo $ticket['from_location']; ?></td>
        <td><?php echo $ticket['to_location']; ?></td>
        <td><?php echo $ticket['passenger_name']; ?></td>
        <td><?php echo $ticket['passenger_email']; ?></td>
        <td><?php echo $ticket['passenger_phone']; ?></td>
        <td><?php echo $ticket['price']; ?></td>
        <td>Paid</td>
        <td>
            <form method="post" action="invoice.php">
                <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                <button type="submit" class="btn btn-primary">Invoice</button>
            </form>
        </td>
    </tr>
<?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p>No paid tickets found.</p>
            <?php endif; ?>
        <?php else : ?>
            <p>Please login to view your tickets.</p>
        <?php endif; ?>
    </div>
</div>
<script>
    function deleteTicket(ticketId) {
        // Assuming you have an AJAX request to delete the ticket from the database
        // You can replace the below code with your actual implementation

        if (confirm("Are you sure you want to cancel this ticket?")) {
            // Send an AJAX request to delete the ticket
            // Replace the URL and other parameters as needed
            $.ajax({
                url: "delete_ticket.php",
                method: "POST",
                data: {
                    ticket_id: ticketId
                },
                success: function(response) {
                    // Handle the response from the server
                    // For example, you can reload the page to update the ticket list
                    location.reload();
                },
                error: function() {
                    // Handle the error case
                    alert("Failed to cancel the ticket.");
                }
            });
        }
    }
</script>
    </div>
</body>
</html>

<?php
include('connection.php');
session_start(); // Start the session

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: login_sign.php'); // Redirect to login if not logged in
    exit();
}

$user_email = $_SESSION['email']; // Get the logged-in user's email

// Fetch orders for the logged-in user, limited to 5 results
$sql = "SELECT tracking_no, created_on, delivery_date, service, status, sender_address, reciever_address 
        FROM orders 
        WHERE user_email = '$user_email'
        ORDER BY created_on DESC
        LIMIT 10";
$result = mysqli_query($connection, $sql);

if (!$result) {
    echo "Error: " . mysqli_error($connection);
    exit();
}

// Fetch all the orders
$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

// Check if there are any orders
$has_orders = !empty($orders);

// Count the total orders for the logged-in user
$count_sql = "SELECT COUNT(*) AS total_orders FROM orders WHERE user_email = '$user_email'";
$count_result = mysqli_query($connection, $count_sql);
if (!$count_result) {
    echo "Error: " . mysqli_error($connection);
    exit();
}
$total_orders = mysqli_fetch_assoc($count_result)['total_orders'];

//count for in-transit orders
$in_transit_sql = "SELECT COUNT(*) AS transit FROM orders WHERE user_email = '$user_email' AND status = 'transit'";
$in_transit_result = mysqli_query($connection, $in_transit_sql);
if (!$in_transit_result) {
    echo "Error: " . mysqli_error($connection);
    exit();
}
$in_transit_count = mysqli_fetch_assoc($in_transit_result)['transit'];

// Count the number of delivered orders
$delivered_sql = "SELECT COUNT(*) AS delivered FROM orders WHERE user_email = '$user_email' AND status = 'delivered'";
$delivered_result = mysqli_query($connection, $delivered_sql);
if (!$delivered_result) {
   echo "Error: " . mysqli_error($connection);
    exit();
}
$delivered_count = mysqli_fetch_assoc($delivered_result)['delivered'];

$query = "SELECT name, services_offered, pricing FROM shipping_company";
$result = $connection->query($query);


if (!$result) {
    echo "Error fetching data: " . $connection->error;
    exit();
}


$shippingCompanies = $result->fetch_all(MYSQLI_ASSOC);

$tracking_info = null;
if (isset($_POST['tracking_number'])) {
    $tracking_number = mysqli_real_escape_string($connection, $_POST['tracking_number']);
    
    // Fetch tracking info
    $tracking_sql = "SELECT * FROM orders WHERE tracking_no = '$tracking_number'";
    $tracking_result = mysqli_query($connection, $tracking_sql);
    
    if ($tracking_result && mysqli_num_rows($tracking_result) > 0) {
        $tracking_info = mysqli_fetch_assoc($tracking_result);
    } else {
        $tracking_info = ['error' => 'No tracking information found for the given number.'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>GLOBELINK</title>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  <main>
    <div class="container">
      <aside>
        <div class="top">
          <div class="logo">
            <h2><span class="danger">GLOBELINK</span></h2>
          </div>
          <div class="close" id="close_btn">
            <span class="material-symbols-outlined">close</span>
          </div>
        </div>
        <div class="sidebar">
          <a href="#" class="active" id="dashboard_link">
            <span class="material-symbols-outlined">dashboard</span>
            <h3> Dashboard</h3>
          </a>
          <a href="#" id="order_link">
            <span class="material-symbols-outlined">receipt_long</span>
            <h3>Orders</h3>
          </a>
          <a href="#" id="c_order">
            <span class="material-symbols-outlined">add</span>
            <h3>Create Order</h3>
          </a>
          <a href="#" id="track">
            <span class="material-symbols-outlined">location_searching</span>
            <h3>Tracking<h3>
          </a>
          
          <a href="login_sign.php">
            <span class="material-symbols-outlined">logout</span>
            <h3>Logout</h3>
          </a>
        </div>
      </aside>
      <main id="main">
        <div id="dashboard_content">
          <h1>Dashboard</h1>
          <div class="date">
            <input type="date">
          </div>
          <div class="insights">
            <div class="orders">
              <span class="material-symbols-outlined">inventory_2</span>
              <div class="middle">
                <div class="lef">
                  <h3>Total Orders</h3>
                  <h1><?php echo htmlspecialchars($total_orders); ?></h1>
                </div>
              </div>
              <small class="text_muted">Last 24 Hours</small>
            </div>
            <div class="in_transit">
              <span class="material-symbols-outlined">local_shipping</span>
              <div class="middle">
                <div class="lef">
                  <h3>In Transit</h3>
                  <h1><?php echo htmlspecialchars($in_transit_count); ?></h1>
                </div>
              </div>
              <small class="text_muted">Last 24 Hours</small>
            </div>
            <div class="delivered">
              <span class="material-symbols-outlined">local_post_office</span>
              <div class="middle">
                <div class="lef">
                  <h3>Delivered</h3>
                  <h1><?php echo htmlspecialchars($delivered_count); ?></h1>
                </div>
              </div>
              <small class="text_muted">Last 24 Hours</small>
            </div>
          </div>
          <?php if ($has_orders): ?>
          <div class="recent_order">
            <h2>Recent Orders</h2>
            <table>
              <thead>
                <tr>
                  <th>Ref</th>
                  <th>Tracking Number</th>
                  <th>Created On</th>
                  <th>Delivery Time</th>
                  <th>Service</th>
                  <th>Status</th>
                  <th>Sender Address</th>
                  <th>Receiver Address</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($orders as $index => $order): ?>
                <tr>
                  <td><?php echo $index + 1; ?></td>
                  <td><?php echo htmlspecialchars($order['tracking_no']); ?></td>
                  <td><?php echo htmlspecialchars($order['created_on']); ?></td>
                  <td><?php echo htmlspecialchars($order['delivery_date']); ?></td>
                  <td><?php echo htmlspecialchars($order['service']); ?></td>
                  <td><?php echo htmlspecialchars($order['status']); ?></td>
                  <td><?php echo htmlspecialchars($order['sender_address']); ?></td>
                  <td><?php echo htmlspecialchars($order['reciever_address']); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php else: ?>
            <center>
              <h1 style="margin-top:2.5%;">No order records.</h1>
              <h2 style="color:darkblue; margin-top:2%;">Click on create order to start</a></h2>
            </center>
          <?php endif; ?>

        </div>


        <div class="order_content" id="order_content">
          <h1>Orders</h1>
          <table>
            <thead>
              <tr>
                <th>Ref</th>
                <th>Tracking Number</th>
                <th>Created On</th>
                <th>Delivery Time</th>
                <th>Service</th>
                <th>Status</th>
                <th>Sender Address</th>
                <th>Receiver Address</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($has_orders): ?>
                <?php foreach ($orders as $index => $order): ?>
                <tr>
                  <td><?php echo $index + 1; ?></td>
                  <td><?php echo htmlspecialchars($order['tracking_no']); ?></td>
                  <td><?php echo htmlspecialchars($order['created_on']); ?></td>
                  <td><?php echo htmlspecialchars($order['delivery_date']); ?></td>
                  <td><?php echo htmlspecialchars($order['service']); ?></td>
                  <td><?php echo htmlspecialchars($order['status']); ?></td>
                  <td><?php echo htmlspecialchars($order['sender_address']); ?></td>
                  <td><?php echo htmlspecialchars($order['reciever_address']); ?></td>
      
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="9" class="no_records">No order records found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>


        <!-- Create Order Section -->
        <div class="create_order_content">
    <h1>Request Shipment</h1>
    <?php if (!empty($shippingCompanies)): ?>
    <?php foreach ($shippingCompanies as $company): ?>
    <div id="create_order">
        <div class="cardboard">
            <h2><?php echo htmlspecialchars($company['name']); ?></h2>
        <div class="cardboard">
            <h2 style="color: darkblue;">Service Offered</h2><br>
            <p style="color:darkblue;"><?php echo htmlspecialchars($company['services_offered']); ?></p>
        </div>
        <div class="cardboard">
            <h2 style="color: darkblue;">Pricing per miles</h2>
            <p style="color:darkblue;"><?php echo htmlspecialchars($company['pricing']); ?></p>
        </div>
    </div>
    
    <?php endforeach; ?>
    <?php else: ?>
    <p>No shipping companies available.</p>
    <?php endif; ?>

    <button id="useServiceBtn" class="btn">Click here to choose your service</button> <!-- Button to trigger popup -->
         
        </div>
        <div id="serviceModal" class="modal">
        <div class="modal-content">
        <span class="close-button" id="closeModal">&times;</span>
        <iframe src="" id="serviceIframe" class="modal-iframe"></iframe>
    </div>
</div>
        
    </div>
          
</div>

<section class="tracking-section" id="tracking-section">
        <div class="tracking-card">
          <h3>Track Your Order</h3>
          <form action="" method="post" id="trackForm">
            <input type="text" id="trackingNumber" name="tracking_number" placeholder="Enter Tracking Number" required />
            <button type="submit" class="track-button">Track</button>
          </form>
        </div>
        <div id="tracking-info" class="tracking-info">
          <?php
          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
              // Handle the tracking number submitted via POST
              include('connection.php');
                  $user_email = $_SESSION['email']; 
                  $tracking_number = mysqli_real_escape_string($connection, $_POST['tracking_number']);

                  // Fetch tracking info
                  $tracking_sql = "SELECT * FROM orders WHERE tracking_no = '$tracking_number' AND user_email = '$user_email'";
                  $tracking_result = mysqli_query($connection, $tracking_sql);

                  if ($tracking_result && mysqli_num_rows($tracking_result) > 0) {
                      $tracking_info = mysqli_fetch_assoc($tracking_result);
                      ?>
                      <div class="card">
                          <h3>Parcel Location</h3>
                          <p><?php echo htmlspecialchars($tracking_info['status']); ?></p>
                      </div>
                      <div class="card">
                          <h3>Sender Info</h3>
                          <p><?php echo htmlspecialchars($tracking_info['sender_address']); ?></p>
                      </div>
                      <div class="card">
                          <h3>Receiver Info</h3>
                          <p><?php echo htmlspecialchars($tracking_info['reciever_address']); ?></p>
                      </div>
                      <div class="card">
                          <h3>Shipping Company</h3>
                          <p><?php echo htmlspecialchars($tracking_info['service']); ?></p>
                      </div>
                      <?php
                  } else {
                      echo '<p class="error-message">No tracking information found for the given number.</p>';
                  }
              }

          ?>
        </div>
      </section>



      </main>
    </div>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Get the sections and links
    const dashboardContent = document.getElementById('dashboard_content');
    const ordersLink = document.getElementById('order_link');
    const ordersSection = document.querySelector('.order_content');
    const trackingSection = document.getElementById('tracking-section');
    const createOrderSection = document.querySelector('.create_order_content');
    const userContent = document.getElementById('user_content');

    const dashboardLink = document.getElementById('dashboard_link');
    const trackingLink = document.getElementById('track');
    const createOrderLink = document.getElementById('c_order');
    const usersLink = document.getElementById('customers_link'); // This id does not exist in your HTML, make sure to add it if needed

    // Modal elements
    const serviceModal = document.getElementById('serviceModal');
    const serviceIframe = document.getElementById('serviceIframe');
    const closeModal = document.getElementById('closeModal');
    const useServiceBtn = document.getElementById('useServiceBtn');

    // Function to hide all sections
    function hideAllSections() {
        dashboardContent.style.display = 'none';
        ordersSection.style.display = 'none';
        trackingSection.style.display = 'none';
        createOrderSection.style.display = 'none';
        if (userContent) { // Check if userContent exists before hiding
            userContent.style.display = 'none';
        }
    }

    // Show orders section
    ordersLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        ordersSection.style.display = 'block';
        ordersLink.classList.add('active');
        dashboardLink.classList.remove('active');
        trackingLink.classList.remove('active');
        createOrderLink.classList.remove('active');
        if (usersLink) { // Check if usersLink exists before removing 'active'
            usersLink.classList.remove('active');
        }
    });

    // Show dashboard content
    dashboardLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        dashboardContent.style.display = 'block';
        dashboardLink.classList.add('active');
        ordersLink.classList.remove('active');
        trackingLink.classList.remove('active');
        createOrderLink.classList.remove('active');
        if (usersLink) {
            usersLink.classList.remove('active');
        }
    });

    // Show tracking section
    trackingLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        trackingSection.style.display = 'block';
        trackingLink.classList.add('active');
        dashboardLink.classList.remove('active');
        ordersLink.classList.remove('active');
        createOrderLink.classList.remove('active');
        if (usersLink) {
            usersLink.classList.remove('active');
        }
    });

    // Show create order section
    createOrderLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        createOrderSection.style.display = 'block';
        createOrderLink.classList.add('active');
        dashboardLink.classList.remove('active');
        ordersLink.classList.remove('active');
        trackingLink.classList.remove('active');
        if (usersLink) {
            usersLink.classList.remove('active');
        }
    });

    // Show users section (only if usersLink exists)
    if (usersLink) {
        usersLink.addEventListener('click', function (e) {
            e.preventDefault();
            hideAllSections();
            userContent.style.display = 'block';
            usersLink.classList.add('active');
            dashboardLink.classList.remove('active');
            ordersLink.classList.remove('active');
            trackingLink.classList.remove('active');
            createOrderLink.classList.remove('active');
        });
    }

    // Open modal
    useServiceBtn.addEventListener('click', function () {
        serviceModal.style.display = 'block';
        serviceIframe.src = 'makeorder.php'; // Set the source of the iframe
    });

    // Close the modal
    closeModal.addEventListener('click', function () {
        serviceModal.style.display = 'none';
        serviceIframe.src = ''; // Clear the iframe source
    });

    // Close the modal if clicked outside of the modal content
    window.addEventListener('click', function (e) {
        if (e.target === serviceModal) {
            serviceModal.style.display = 'none';
            serviceIframe.src = ''; // Clear the iframe source
        }
    });

    // Set default section to be visible on page load
    hideAllSections();
    dashboardContent.style.display = 'block';
    dashboardLink.classList.add('active');
});

</script>

   
</body>
</html>

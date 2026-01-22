<?php
session_start();
if(!isset($_SESSION['email'])){
  header("location:login_sign.php");
}
else if($_SESSION['usertype'] != 'admin'){
  header("location:login_sign.php");
}
include('connection.php');

// Query for total orders
$sql = "SELECT COUNT(*) as total_orders FROM orders";
$result = $connection->query($sql);
$total_orders = $result->fetch_assoc()['total_orders'];

// Query for in-transit orders
$sql = "SELECT COUNT(*) as transit FROM orders WHERE status='transit'";
$result = $connection->query($sql);
$in_transit = $result->fetch_assoc()['transit'];

// Query for delivered orders
$sql = "SELECT COUNT(*) as delivered FROM orders WHERE status='delivered'";
$result = $connection->query($sql);
$delivered = $result->fetch_assoc()['delivered'];

// Query for total users
$sql = "SELECT COUNT(*) as total_users FROM userlog";
$result = $connection->query($sql);
$total_users = $result->fetch_assoc()['total_users'];

//see all orders
$query = "SELECT * FROM orders";
$result = mysqli_query($connection, $query);
if (!$result) {
    die("Database query failed: " . mysqli_error($connection));
}
//get users and their information
$sql = "SELECT name, email,usertype FROM userlog";
$result_users = mysqli_query($connection, $sql);
if (!$result_users) {
    die("Database query failed: " . mysqli_error($connection));
}




$connection->close();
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
            <h3>Dashboard</h3>
          </a>
          <a href="#" id="order_link">
            <span class="material-symbols-outlined">receipt_long</span>
            <h3>Orders</h3>
          </a>
          <a href="#" id="c_order link">
            <span class="material-symbols-outlined">add</span>
            <h3>Create Shipping Company</h3>
          </a>
          <a href="#" id="customers_link">
            <span class="material-symbols-outlined">group_add</span>
            <h3>Users</h3>
          </a>
          <a href="login_sign.php">
            <span class="material-symbols-outlined">logout</span>
            <h3>Logout</h3>
          </a>
        </div>
      </aside>

      <main id="main">
        <!-- Dashboard Section -->
<div id="dashboard_content">
  <h1>Dashboard</h1>
  <div class="date">
    <input type="date" id="date_input">
  </div>
  <div class="insights">
    <div class="box orders">
      <span class="material-symbols-outlined">inventory_2</span>
      <div class="middle">
        <div class="lef">
          <h3>Total Orders</h3>
          <h1><?php echo $total_orders; ?></h1>
        </div>
      </div>
      <small class="text_muted">Last 24 Hours</small>
    </div>
    <div class="box in_transit">
      <span class="material-symbols-outlined">local_shipping</span>
      <div class="middle">
        <div class="lef">
          <h3>In Transit</h3>
          <h1><?php echo $in_transit; ?></h1>
        </div>
      </div>
      <small class="text_muted">Last 24 Hours</small>
    </div>
    <div class="box delivered">
      <span class="material-symbols-outlined">local_post_office</span>
      <div class="middle">
        <div class="lef">
          <h3>Delivered</h3>
          <h1><?php echo $delivered; ?></h1>
        </div>
      </div>
      <small class="text_muted">Last 24 Hours</small>
    </div>
  </div>
  <div class="insights2">
    <div class="box orders">
      <span class="material-symbols-outlined">inventory_2</span>
      <div class="middle">
        <div class="lef">
          <h3>Users</h3>
          <h1><?php echo $total_users; ?></h1>
        </div>
      </div>
      <small class="text_muted">Last 24 Hours</small>
    </div>
  </div>
</div>

<div class="order_content" id="order_content">
    <h1>Orders</h1>
    <div class="toggle_bar">
        <div class="toggle_buttons">
            <button class="toggle_btn" id="all_btn">All</button>
            <button class="toggle_btn " id="delivered_btn">Delivered</button>
            <button class="toggle_btn" id="pending_btn">Pending</button>
            <button class="toggle_btn" id="in_transit_btn">Transit</button>
        </div>
        <div class="search_bar">
            <input type="text" id="search_input" placeholder=" Search anything">
        </div>
    </div>
    <table >
        <thead>
            <tr>
                <th>User</th>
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
            <?php
            // Output orders from the database
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['user_email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tracking_no']) . "</td>";
                echo "<td>" . htmlspecialchars($row['created_on']) . "</td>";
                echo "<td>" . htmlspecialchars($row['delivery_date']) . "</td>";
                echo "<td>" . htmlspecialchars($row['service']) . "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>" . htmlspecialchars($row['sender_address']) . "</td>";
                echo "<td>" . htmlspecialchars($row['reciever_address']) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

        <!-- Create Shipping Company Section -->
<div class="create_order_content">
  <h1>Add Shipping Company</h1>
  <form id="add-company-form" method="POST" action="addcompany.php" enctype="multipart/form-data">
        <label for="company-name">Company Name:</label>
        <input type="text" id="company-name" name="company-name" required>
        <div id="name-error" class="error"></div>
        
        <label for="company-image">Company Image:</label>
        <input type="file" id="company-image" name="company-image" accept="image/*" required>
        <div id="image-error" class="error"></div>
        
        <label for="company-services">Services:</label>
        <textarea id="company-services" name="company-services" rows="4" required></textarea>
        <div id="services-error" class="error"></div>
        
        <label for="company-price">Price per Mile:</label>
        <input type="number" id="company-price" name="company-price" step="0.01" required>
        <div id="price-error" class="error"></div>
        
        <button type="submit">Add Company</button>
    </form>
</div>





<section class="tracking-section" id="tracking-section">
    <div class="tracking-card">
        <h3>Tracking Number</h3>
        <input type="text" placeholder="Enter Tracking Number" />
        <button type="button" class="track-button">Track</button>
    </div>
    <div class="tracking-info">
        <div class="card">
            <h3>Parcel Location</h3>
            <p>Parcel is currently in transit.</p>
        </div>
        <div class="card">
            <h3>Sender Info</h3>
            <p>John Doe<br>123 Main St, City, Country</p>
        </div>
        <div class="card">
            <h3>Receiver Info</h3>
            <p>Jane Smith<br>456 Elm St, City, Country</p>
        </div>
        <div class="card">
            <h3>Shipping Company</h3>
            <p>FastShip Logistics</p>
        </div>
    </div>
</section>



 <!-- Users Section -->
<div class="user_content" id="user_content">
  <h1>Users</h1>
  <table>
    <thead>
      <tr>
        <th>User Name</th>
        <th>Email</th>
        <th>Role</th>

        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      // Output users from the database
      while ($user = mysqli_fetch_assoc($result_users)) {
          echo "<tr>";
          echo "<td>" . htmlspecialchars($user['name']) . "</td>";
          echo "<td>" . htmlspecialchars($user['email']) . "</td>";
          echo "<td>" . htmlspecialchars($user['usertype']) . "</td>";
          echo "</tr>";
      }
      ?>
    </tbody>
  </table>
</div>




      </main>
    </div>
<script>
  //for the sidebar
    document.addEventListener('DOMContentLoaded', function () {
    // Get the sections and links
    const dashboardContent = document.getElementById('dashboard_content');
    const ordersLink = document.getElementById('order_link');
    const ordersSection = document.querySelector('.order_content');
    const trackingSection = document.getElementById('tracking-section');
    const createOrderSection = document.querySelector('.create_order_content');
    const userContent = document.getElementById('user_content');

    const dashboardLink = document.getElementById('dashboard_link');
    const trackingLink = document.getElementById('tracking_link');
    const createOrderLink = document.getElementById('c_order link');
    const usersLink = document.getElementById('customers_link');

    

    // Function to hide all sections
    function hideAllSections() {
        dashboardContent.style.display = 'none';
        ordersSection.style.display = 'none';
        trackingSection.style.display = 'none';
        createOrderSection.style.display = 'none';
        userContent.style.display = 'none';
    }

    // Show orders section
    ordersLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        ordersSection.style.display = 'block';
        ordersLink.classList.add('active');
        dashboardLink.classList.remove('active');
        createOrderLink.classList.remove('active');
        usersLink.classList.remove('active');
    });

    // Show dashboard content
    dashboardLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        dashboardContent.style.display = 'block';
        dashboardLink.classList.add('active');
        ordersLink.classList.remove('active');
        createOrderLink.classList.remove('active');
        usersLink.classList.remove('active');
    });

  

    // Show create order section
    createOrderLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        createOrderSection.style.display = 'block';
        createOrderLink.classList.add('active');
        dashboardLink.classList.remove('active');
        ordersLink.classList.remove('active');
        usersLink.classList.remove('active');
    });

    // Show users section
    usersLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        userContent.style.display = 'block';
        usersLink.classList.add('active');
        dashboardLink.classList.remove('active');
        ordersLink.classList.remove('active');
        createOrderLink.classList.remove('active');
    });

    // Set default section to be visible on page load
    hideAllSections();
    dashboardContent.style.display = 'block';
    dashboardLink.classList.add('active');
});

//for the search items and filters
const ordersTable = document.querySelector('.order_content table tbody');
const toggleButtons = document.querySelectorAll('.toggle_btn');
const searchInput = document.getElementById('search_input');
const toggleBtnDelivered = document.getElementById('delivered_btn');
const toggleBtnPending = document.getElementById('pending_btn');
const toggleBtnInTransit = document.getElementById('in_transit_btn');
const toggleall = document.getElementById('all_btn');

function filterByStatus(status) {
    const rows = ordersTable.querySelectorAll('tr');
    rows.forEach(row => {
        const statusCell = row.querySelector('td:nth-child(6)');
        if (statusCell) {
            const rowStatus = statusCell.textContent.toLowerCase();
            row.style.display = (status === 'all' || rowStatus === status) ? '' : 'none';
        }
    });
}

function searchRows(query) {
    const rows = ordersTable.querySelectorAll('tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        let match = false;
        cells.forEach(cell => {
            if (cell.textContent.toLowerCase().includes(query.toLowerCase())) {
                match = true;
            }
        });
        row.style.display = match ? '' : 'none';
    });
}

toggleBtnDelivered.addEventListener('click', () => {
    filterByStatus('delivered');
    setActiveButton(toggleBtnDelivered);
});

toggleBtnPending.addEventListener('click', () => {
    filterByStatus('pending');
    setActiveButton(toggleBtnPending);
});

toggleBtnInTransit.addEventListener('click', () => {
    filterByStatus('transit');
    setActiveButton(toggleBtnInTransit);
});

toggleall.addEventListener('click', () => {
  const rows = ordersTable.querySelectorAll('tr');
    rows.forEach(row => row.style.display = '');
    setActiveButton(toggleall);
});

searchInput.addEventListener('input', (e) => {
    searchRows(e.target.value);
});

function setActiveButton(activeBtn) {
    toggleButtons.forEach(btn => btn.classList.remove('active'));
    activeBtn.classList.add('active');
}

document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('date_input');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.value = today;
    }
  });
</script>
   
</body>
</html>

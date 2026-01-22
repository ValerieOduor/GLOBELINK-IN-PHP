<?php
// Start session
session_start();
if (!isset($_SESSION['email']) || $_SESSION['usertype'] != 'admin') {
    header("location:login_sign.php");
    exit();
}

// Include database connection
include('connection.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $companyName = $_POST['company-name'];
    $companyServices = $_POST['company-services'];
    $companyPrice = $_POST['company-price'];

    // Validate inputs
    if (empty($companyName) || empty($companyServices) || empty($companyPrice)) {
        header("Location: admin.php?status=error&message=All fields are required.");
        exit();
    }

    // Handle image upload
    $imagePath = '';
    if (isset($_FILES['company-image']) && $_FILES['company-image']['error'] == UPLOAD_ERR_OK) {
        $imageTmpName = $_FILES['company-image']['tmp_name'];
        $imageName = basename($_FILES['company-image']['name']);
        $uploadDir = 'C:/xampp/htdocs/FINAL YEAR PROJECT GLOBELINK/GLOBELINK/';
        $imagePath = $uploadDir . $imageName;

        // Move uploaded image to the desired directory
        if (!move_uploaded_file($imageTmpName, $imagePath)) {
            header("Location: admin.php?status=error&message=Failed to upload image.");
            exit();
        }
    } else {
        echo("Location: Addition failed. Click back and try again");
        exit();
    }

    // Prepare SQL statement
    $stmt = $connection->prepare("INSERT INTO shipping_company (name, image, services_offered, pricing) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('sssd', $companyName, $imagePath, $companyServices, $companyPrice);

    // Execute statement and check for errors
    if ($stmt->execute()) {
        header("Location: admin.php?status=success&message=Shipping company added successfully.");
    } else {
        header("Location: admin.php?status=error&message=" . urlencode($stmt->error));
    }

    // Close statement and connection
    $stmt->close();
    $connection->close();
} else {
    // Redirect to the form page if not a POST request
    header("Location: admin_dashboard.php");
    exit();
}
?>

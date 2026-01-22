<?php
session_start();

include('connection.php');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function generateTrackingNumber($pdo) {
    do {
        $tracking_number = str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE tracking_no = :tracking_number");
        $stmt->execute([':tracking_number' => $tracking_number]);
        $exists = $stmt->fetchColumn();
    } while ($exists > 0);

    return $tracking_number;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_address = htmlspecialchars($_POST['sender_address']);
    $receiver_address = htmlspecialchars($_POST['receiver_address']);
    $delivery_date = htmlspecialchars($_POST['delivery_date']);
    $user_email = htmlspecialchars($_POST['user_email']);
    $service_name = htmlspecialchars($_POST['service_id']); 
    $created_on = date('Y-m-d H:i:s');
    $status = 'pending';

    $tracking_number = generateTrackingNumber($pdo);

    $sql = "INSERT INTO orders (sender_address, reciever_address, delivery_date, user_email, created_on, status, tracking_no, service)
            VALUES (:sender_address, :receiver_address, :delivery_date, :user_email, :created_on, :status, :tracking_number, :service_name)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':sender_address' => $sender_address,
            ':receiver_address' => $receiver_address,
            ':delivery_date' => $delivery_date,
            ':user_email' => $user_email,
            ':created_on' => $created_on,
            ':status' => $status,
            ':tracking_number' => $tracking_number,
            ':service_name' => $service_name
        ]);

        $message = "Request has been successfully submitted! Your tracking number is . Payment details will be sent via email." . htmlspecialchars($tracking_number);
    } catch (PDOException $e) {
        $message = "Failed to submit request: " . $e->getMessage();
    }
} else {
    $message = '';
}

$user_email = isset($_SESSION["email"]) ? $_SESSION["email"] : '';

// Fetch shipping companies
$services_sql = "SELECT name FROM shipping_company";
$services_stmt = $pdo->query($services_sql);
$services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Shipping Request</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f0f8ff;
            margin: 0;
            padding: 20px;
            overflow: hidden;
            overflow-x: hidden;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .card {
            background-color: darkblue;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
            margin-bottom: 20px;
            color: #fff;
            transform: translateY(10px);
            opacity: 0;
            transition: transform 0.6s ease-out, opacity 0.6s ease-out;
        }
        .card.show {
            transform: translateY(0);
            opacity: 1;
        }
        .card h2 {
            margin-top: 0;
            color: #fff;
            transition: color 0.3s ease;
        }
        .card:hover h2 {
            color: #add8e6;
        }
        .form-group {
            margin-bottom: 15px;
            transition: background-color 0.3s ease;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            box-sizing: border-box;
            transition: background-color 0.3s ease, border 0.3s ease;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            background-color: #fff;
            border: 1px solid #004080;
            outline: none;
        }
        .form-group button {
            background-color: #004080;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .form-group button:hover {
            background-color: #003366;
            transform: scale(1.05);
        }
        .footer {
            text-align: center;
            font-size: 0.875em;
            color: #666;
            margin-top: 20px;
            transition: color 0.3s ease;
        }
        .footer:hover {
            color: #004080;
        }
        @keyframes slideIn {
            from {
                transform: translateX(-30px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .form-group {
            animation: slideIn 0.6s ease-out;
        }
    </style>
    <script>
        window.addEventListener('DOMContentLoaded', (event) => {
            <?php if ($message): ?>
                alert("<?php echo addslashes($message); ?>");
            <?php endif; ?>
        });
    </script>
</head>
<body>
    <div class="container">
        <div class="card show">
            <h2>Create Shipping Request</h2>
            <form id="shipping-form" method="POST" action="">
                <div class="form-group">
                    <label for="sender-address">Sender's Address</label>
                    <input type="text" id="sender-address" name="sender_address" required>
                </div>
                <div class="form-group">
                    <label for="receiver-address">Receiver's Address</label>
                    <input type="text" id="receiver-address" name="receiver_address" required>
                </div>
                <div class="form-group">
                    <label for="delivery-date">Delivery Date</label>
                    <input type="date" id="delivery-date" name="delivery_date" required>
                </div>
                <div class="form-group">
                    <label for="user-email">Your Email</label>
                    <input type="email" id="user-email" name="user_email" value="<?php echo htmlspecialchars($user_email); ?>" required>
                </div>
                <div class="form-group">
                    <label for="service-name">Shipping Company</label>
                    <select name="service_id" required>
                        <?php foreach ($services as $service): ?>
                            <option value="<?php echo htmlspecialchars($service['name']); ?>">
                                <?php echo htmlspecialchars($service['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
    <div class="footer">
        &copy; 2024 GLOBELINK
    </div>
</body>
</html>

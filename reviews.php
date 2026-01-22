<?php
session_start();
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            outline: 0;
            appearance: none;
            border: 0;
            text-decoration: none;
            list-style: none;
            box-sizing: border-box;
        }

        html {
            font-size: 14px;
        }

        body {
            width: 100vw;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            font-size: 0.88rem;
            background-color: aliceblue;
            user-select: none;
            overflow: auto;
        }

        .reviews-container {
            display: block;
            padding: 20px;
            width: 50%;
            background-color: aliceblue;
        }

        .review-card {
            background-color: #f8f8f8;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 2%;
            width: 100%;
          
            box-sizing: border-box;
            transition: box-shadow 0.3s ease;
        }

        .review-card:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .review-user {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        .review-email {
            font-size: 1em;
            margin-bottom: 10px;
            color: #777; /* Slightly lighter color for email */
        }

        .review-comment {
            font-size: 1em;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="reviews-container">
        <?php
        // Fetch reviews from the database
        $sql = "SELECT username, email, remark FROM reviews";
        $result = $connection->query($sql);

        if ($result->num_rows > 0) {
            // Output data for each row
            while($row = $result->fetch_assoc()) {
                echo '<div class="review-card">';
                echo '<div class="review-user">' . htmlspecialchars($row['username']) . '</div>';
                echo '<div class="review-email">' . htmlspecialchars($row['email']) . '</div>';
                echo '<div class="review-comment">' . htmlspecialchars($row['remark']) . '</div>';
                echo '</div>';
            }
        } else {
            echo "No reviews found.";
        }

        $connection->close();
        ?>
    </div>
</body>
</html>

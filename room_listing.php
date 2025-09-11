<?php
require_once('nestmate.php');

if (isset($_POST['action']) && $_POST['action'] == 'add_to_shortlist') {
    $user_id = $_POST['user_id'];
    $listing_id = $_POST['listing_id'];
    $shortlist_date = date('Y-m-d');
    

    $check_sql = "SELECT * FROM shortlist WHERE user_id = '$user_id' AND listing_id = '$listing_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) == 0) {
    
        $insert_sql = "INSERT INTO shortlist (user_id, listing_id, shortlist_date) VALUES ('$user_id', '$listing_id', '$shortlist_date')";
        mysqli_query($conn, $insert_sql);
        $message = "Room added to shortlist successfully!";
        $message_type = "success";
    } else {
        $message = "Room is already in your shortlist!";
        $message_type = "warning";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet" />
    <title>Room Listings - NestMate</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Fredoka', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        header {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav_logo h1 {
            font-weight: 700;
            color: #4361ee;
            font-size: 1.8rem;
        }

        .nav_link {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav_link li a {
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        .nav_link li a:hover {
            color: #4361ee;
            background-color: #f0f0f0;
        }

        .nav_link li a.active {
            color: #4361ee;
            background-color: #e8f0fe;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            color: #333;
            font-size: 2.2rem;
            font-weight: 600;
        }

        .shortlist-link {
            background-color: #28a745;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .shortlist-link:hover {
            background-color: #218838;
        }

        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .message.success {
            background-color: #d4edda;
            color: #3c2b8aff;
            border: 1px solid #c3e6cb;
        }

        .message.warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .room-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .room-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .room-id {
            background-color: #4361ee;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .room-address {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
        }

        .room-details {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
        }

        .room-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .room-detail:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 500;
            color: #666;
        }

        .detail-value {
            font-weight: 600;
            color: #333;
        }

        .rent-amount {
            color: #4361ee;
            font-size: 1.2rem;
        }

        .status {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .status.available {
            background-color: #d4edda;
            color: #155724;
        }

        .shortlist-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .user-select {
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-size: 1rem;
        }

        .shortlist-btn {
            background-color: #28a745;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .shortlist-btn:hover {
            background-color: #218838;
        }

        .no-rooms {
            text-align: center;
            color: #666;
            font-size: 1.2rem;
            margin-top: 3rem;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .room-container {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .room-card {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <div class="nav_logo">
                <h1><a href="home.php">NestMate</a></h1>
            </div>
            <ul class="nav_link">
                <li><a href="home.php">Home</a></li>
                <li><a href="room_listing.php" class="active">All Rooms</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="index.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="page-header">
            <h1 class="page-title">Available Room Listings</h1>
            <a href="shortlist.php" class="shortlist-link">View My Shortlist</a>
        </div>

        <?php if (isset($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="room-container">
            <?php
            $sql = "SELECT * FROM room_listing WHERE status = 'Available' ORDER BY listing_id";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='room-card'>";
                    echo "<div class='room-id'>Room #" . $row['listing_id'] . "</div>";
                    echo "<div class='room-address'>" . $row['address'] . "</div>";
                    echo "<div class='room-details'>";
                    
                    echo "<div class='room-detail'>";
                    echo "<span class='detail-label'>Rent Amount:</span>";
                    echo "<span class='detail-value rent-amount'>৳" . number_format($row['rent_amount']) . "/month</span>";
                    echo "</div>";
                    
                    echo "<div class='room-detail'>";
                    echo "<span class='detail-label'>Room Type:</span>";
                    echo "<span class='detail-value'>" . $row['room_type'] . "</span>";
                    echo "</div>";
                    
                    echo "<div class='room-detail'>";
                    echo "<span class='detail-label'>Status:</span>";
                    echo "<span class='detail-value status available'>" . $row['status'] . "</span>";
                    echo "</div>"; 
                    
                    echo "<div class='room-detail'>";
                    echo "<span class='detail-label'>Owner ID:</span>";
                    echo "<span class='detail-value'>" . $row['user_id'] . "</span>";
                    echo "</div>";
                    
                    echo "</div>"; 
                    
      
                    echo "<form method='POST' class='shortlist-form'>";
                    echo "<select name='user_id' class='user-select' required>";
                    echo "<option value=''>Select User ID</option>";
                    echo "<option value='1'>User 1</option>";
                    echo "<option value='2'>User 2</option>";
                    echo "<option value='3'>User 3</option>";
                    echo "<option value='4'>User 4</option>";
                    echo "<option value='5'>User 5</option>";
                    echo "</select>";
                    echo "<input type='hidden' name='listing_id' value='" . $row['listing_id'] . "'>";
                    echo "<input type='hidden' name='action' value='add_to_shortlist'>";
                    echo "<button type='submit' class='shortlist-btn'>Add to Shortlist</button>";
                    echo "</form>";
                    
                    echo "</div>"; 
                }
            } else {
                echo "<div class='no-rooms'>No rooms available at the moment.</div>";
            }

            mysqli_close($conn);
            ?>
        </div>
    </main>
</body>
</html>
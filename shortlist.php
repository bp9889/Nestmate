<?php
require_once('nestmate.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet" />
    <title>My Shortlist - NestMate</title>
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
        .page-title {
            text-align: center;
            margin-bottom: 2rem;
            color: #333;
            font-size: 2.2rem;
            font-weight: 600;
        }
        .shortlist-stats {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        .stats-info {
            color: #4361ee;
            font-size: 1.2rem;
            font-weight: 600;
        }
        .shortlist-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        .shortlist-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }
        .shortlist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        .shortlist-date {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background-color: #4361ee;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .room-id {
            background-color: #28a745;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
        }
        .room-address {
            font-size: 1.4rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1.5rem;
            padding-right: 100px;
        }
        .room-details {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .room-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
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
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .status.available {
            background-color: #d4edda;
            color: #155724;
        }
        .user-info {
            background-color: #f8f9fa;
            padding: 0.8rem;
            border-radius: 8px;
            margin-top: 1rem;
        }
        .user-info h4 {
            color: #4361ee;
            margin-bottom: 0.5rem;
        }
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-primary {
            background-color: #4361ee;
            color: white;
        }
        .btn-primary:hover {
            background-color: #3a56d4;
        }
        .no-shortlist {
            text-align: center;
            color: #666;
            font-size: 1.2rem;
            margin-top: 3rem;
            background-color: #fff;
            padding: 3rem;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        .no-shortlist h3 {
            color: #4361ee;
            margin-bottom: 1rem;
        }
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
            }
            .shortlist-container {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .shortlist-card {
                padding: 1.5rem;
            }
            .room-address {
                padding-right: 80px;
                font-size: 1.2rem;
            }
            .shortlist-date {
                font-size: 0.7rem;
                padding: 0.3rem 0.6rem;
            }
            .action-buttons {
                flex-direction: column;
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
                <li><a href="room_listing.php">All Rooms</a></li>
                <li><a href="shortlist.php" class="active">My Shortlist</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="index.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1 class="page-title">My Shortlisted Rooms</h1>

        <?php
        $count_sql = "SELECT COUNT(*) as total FROM shortlist s 
                      INNER JOIN room_listing r ON s.listing_id = r.listing_id";
        $count_result = mysqli_query($conn, $count_sql);
        $count_row = mysqli_fetch_assoc($count_result);
        $total_shortlisted = $count_row['total'];
        ?>

        <div class="shortlist-stats">
            <div class="stats-info">
                Total Shortlisted Rooms: <?php echo $total_shortlisted; ?>
            </div>
        </div>

        <div class="shortlist-container">
            <?php
            $sql = "SELECT s.user_id, s.listing_id, s.shortlist_date,
                           r.address, r.rent_amount, r.room_type, r.status
                    FROM shortlist s
                    INNER JOIN room_listing r ON s.listing_id = r.listing_id
                    ORDER BY s.shortlist_date DESC";
            
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='shortlist-card'>";
                    echo "<div class='shortlist-date'>Added: " . date('M d, Y', strtotime($row['shortlist_date'])) . "</div>";
                    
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
                    echo "<span class='detail-label'>Shortlisted Date:</span>";
                    echo "<span class='detail-value'>" . date('d M Y', strtotime($row['shortlist_date'])) . "</span>";
                    echo "</div>";
                    
                    echo "</div>"; 

                    echo "<div class='user-info'>";
                    echo "<h4>Shortlisted by User ID: " . $row['user_id'] . "</h4>";
                    echo "<p>Added to shortlist " . date('d F Y', strtotime($row['shortlist_date'])) . "</p>";
                    echo "</div>";

                    echo "<div class='action-buttons'>";
                    echo "<a href='room_listing.php' class='btn btn-primary'>View All Rooms</a>";
                    echo "</div>";
                    
                    echo "</div>"; 
                }
            } else {
                echo "<div class='no-shortlist'>";
                echo "<h3>No Rooms in Shortlist</h3>";
                echo "<p>You haven't shortlisted any rooms yet.</p>";
                echo "<br>";
                echo "<a href='room_listing.php' class='btn btn-primary'>Browse Available Rooms</a>";
                echo "</div>";
            }

            mysqli_close($conn);
            ?>
        </div>
    </main>
</body>
</html>

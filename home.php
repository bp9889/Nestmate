<?php
require_once('nestmate.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet" />
    <title>NestMate</title>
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

        .welcome-section {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .welcome-section h1 {
            color: #4361ee;
            margin-bottom: 1rem;
            font-weight: 600;
            font-size: 2.2rem;
        }

        .welcome-section p {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .action-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            text-align: center;
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .action-card:hover {
            transform: translateY(-5px);
        }

        .action-card h3 {
            color: #4361ee;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .action-card p {
            color: #666;
            margin-bottom: 1.5rem;
        }

        .btn {
            background-color: #4361ee;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: inline-block;
        }

        .btn:hover {
            background-color: #3a56d4;
        }

        .btn.secondary {
            background-color: #3a56d4;
        }

        .btn.secondary:hover {
            background-color: #3a56d4;
        }

        .btn.tertiary {
            background-color: #3a56d4;
        }

        .btn.tertiary:hover {
            background-color: #3a56d4;
        }

        .featured-section h2 {
            color: #333;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            text-align: center;
        }

        .room-preview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .room-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            transition: transform 0.3s ease;
        }

        .room-card:hover {
            transform: translateY(-3px);
        }

        .room-id {
            background-color: #4361ee;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 0.8rem;
        }

        .room-address {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.8rem;
        }

        .room-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .rent-amount {
            color: #4361ee;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .room-type {
            background-color: #f8f9fa;
            padding: 0.2rem 0.6rem;
            border-radius: 10px;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
            }

            .welcome-section {
                padding: 2rem 1.5rem;
            }

            .quick-actions {
                grid-template-columns: 1fr;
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
                <li><a href="home.php" class="active">Home</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="index.php">Logout</a></li>
                <li><a href="post.php">Community</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="welcome-section">
            <h1>Welcome to NestMate</h1>
            <p>Find your perfect room and connect with great roommates!</p>
        </section>

        <section class="quick-actions">
            <div class="action-card" onclick="window.location.href='room_listing.php'">
                <h3>Browse Rooms</h3>
                <p>Explore available rooms in your area and add them to your shortlist</p>
                <a href="room_listing.php" class="btn">View All Rooms</a>
            </div>

            <div class="action-card" onclick="window.location.href='student_profile.php'">
                <h3>Student Profiles</h3>
                <p>View student profiles and find compatible roommates based on university and major</p>
                <a href="student_profile.php" class="btn secondary">View Profiles</a>
            </div>

            <div class="action-card" onclick="window.location.href='roommate_preference.php'">
                <h3>Roommate Preferences</h3>
                <p>Set your preferences and find compatible roommates based on lifestyle choices</p>
                <a href="roommate_preference.php" class="btn">Set Preferences</a>
            </div>
        </section>
    </main>
</body>

</html>
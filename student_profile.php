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
    <title>Student Profiles - NestMate</title>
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
            color: #333;
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 2rem;
            text-align: center;
        }

        .profiles-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .profile-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .student-id {
            background-color: #4361ee;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .profile-details {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .profile-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .profile-detail:last-child {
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

        .university-name {
            color: #4361ee;
            font-size: 1.1rem;
        }

        .major {
            background-color: #f8f9fa;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .action-buttons {
            margin-top: 1.5rem;
            display: flex;
            gap: 1rem;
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
            flex: 1;
        }

        .btn-primary {
            background-color: #4361ee;
            color: white;
        }

        .btn-primary:hover {
            background-color: #3a56d4;
        }

        .btn-secondary {
            background-color: #2835a7ff;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #218838;
        }

        .no-profiles {
            text-align: center;
            color: #666;
            font-size: 1.2rem;
            margin-top: 3rem;
            background-color: #fff;
            padding: 3rem;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
            }

            .profiles-container {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .profile-card {
                padding: 1.5rem;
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
                <li><a href="student_profile.php" class="active">Student Profiles</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="index.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1 class="page-title">Student Profiles</h1>

        <div class="profiles-container">
            <?php
            $sql = "SELECT sp.*, rp.sleep_schedule, rp.cleanliness_level, rp.noise_tolerance, rp.smoking, rp.pets 
                    FROM student_profile sp 
                    LEFT JOIN roommate_preference rp ON sp.profile_id = rp.profile_id 
                    ORDER BY sp.profile_id";
            
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='profile-card'>";
                    echo "<div class='student-id'>Student ID: " . $row['student_id'] . "</div>";
                    
                    echo "<div class='profile-details'>";
                    
                    echo "<div class='profile-detail'>";
                    echo "<span class='detail-label'>University:</span>";
                    echo "<span class='detail-value university-name'>" . $row['university_name'] . "</span>";
                    echo "</div>";
                    
                    echo "<div class='profile-detail'>";
                    echo "<span class='detail-label'>Major:</span>";
                    echo "<span class='detail-value major'>" . $row['major'] . "</span>";
                    echo "</div>";
                    
                    echo "<div class='profile-detail'>";
                    echo "<span class='detail-label'>User ID:</span>";
                    echo "<span class='detail-value'>" . $row['user_id'] . "</span>";
                    echo "</div>";
                    
                    if ($row['sleep_schedule']) {
                        echo "<div style='margin-top: 1.5rem; padding-top: 1rem; border-top: 2px solid #f0f0f0;'>";
                        echo "<h4 style='color: #4361ee; margin-bottom: 0.8rem;'>Roommate Preferences</h4>";
                        
                        echo "<div class='profile-detail'>";
                        echo "<span class='detail-label'>Sleep Schedule:</span>";
                        echo "<span class='detail-value'>" . $row['sleep_schedule'] . "</span>";
                        echo "</div>";
                        
                        echo "<div class='profile-detail'>";
                        echo "<span class='detail-label'>Cleanliness:</span>";
                        echo "<span class='detail-value'>" . $row['cleanliness_level'] . "</span>";
                        echo "</div>";
                        
                        echo "<div class='profile-detail'>";
                        echo "<span class='detail-label'>Noise Tolerance:</span>";
                        echo "<span class='detail-value'>" . $row['noise_tolerance'] . "</span>";
                        echo "</div>";
                        
                        echo "<div class='profile-detail'>";
                        echo "<span class='detail-label'>Smoking:</span>";
                        echo "<span class='detail-value'>" . $row['smoking'] . "</span>";
                        echo "</div>";
                        
                        echo "<div class='profile-detail'>";
                        echo "<span class='detail-label'>Pets:</span>";
                        echo "<span class='detail-value'>" . $row['pets'] . "</span>";
                        echo "</div>";
                        
                        echo "</div>";
                    }
                    
                    echo "</div>"; 
                    
                    echo "<div class='action-buttons'>";
                    echo "<a href='messages.php?receiver_id=" . $row['user_id'] . "' class='btn btn-primary'>Send Message</a>";
                    echo "<a href='roommate_preference.php?profile_id=" . $row['profile_id'] . "' class='btn btn-secondary'>View Preferences</a>";
                    echo "</div>";
                    
                    echo "</div>"; 
                }
            } else {
                echo "<div class='no-profiles'>";
                echo "<h3>No Student Profiles Found</h3>";
                echo "<p>No student profiles are available at the moment.</p>";
                echo "</div>";
            }

            mysqli_close($conn);
            ?>
        </div>
    </main>
</body>
</html>
<?php
require_once('nestmate.php');

if (isset($_POST['action']) && $_POST['action'] == 'update_preference') {
    $profile_id = $_POST['profile_id'];
    $sleep_schedule = $_POST['sleep_schedule'];
    $cleanliness_level = $_POST['cleanliness_level'];
    $noise_tolerance = $_POST['noise_tolerance'];
    $smoking = $_POST['smoking'];
    $pets = $_POST['pets'];

    $check_sql = "SELECT * FROM roommate_preference WHERE profile_id = '$profile_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {

        $update_sql = "UPDATE roommate_preference SET 
                       sleep_schedule = '$sleep_schedule',
                       cleanliness_level = '$cleanliness_level',
                       noise_tolerance = '$noise_tolerance',
                       smoking = '$smoking',
                       pets = '$pets'
                       WHERE profile_id = '$profile_id'";
        
        if (mysqli_query($conn, $update_sql)) {
            $message = "Preferences updated successfully!";
            $message_type = "success";
        } else {
            $message = "Error updating preferences!";
            $message_type = "error";
        }
    } else {
        $insert_sql = "INSERT INTO roommate_preference (sleep_schedule, cleanliness_level, noise_tolerance, smoking, pets, profile_id) 
                       VALUES ('$sleep_schedule', '$cleanliness_level', '$noise_tolerance', '$smoking', '$pets', '$profile_id')";
        
        if (mysqli_query($conn, $insert_sql)) {
            $message = "Preferences added successfully!";
            $message_type = "success";
        } else {
            $message = "Error adding preferences!";
            $message_type = "error";
        }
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
    <title>Roommate Preferences - NestMate</title>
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

        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
        }

        .preferences-list {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }

        .preference-card {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .preference-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .student-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .student-info h3 {
            color: #4361ee;
            font-size: 1.3rem;
            margin-bottom: 0.3rem;
        }

        .student-info p {
            color: #666;
            font-size: 0.9rem;
        }

        .profile-badge {
            background-color: #28a745;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .preferences-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .preference-item {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
        }

        .preference-label {
            font-weight: 500;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .preference-value {
            font-weight: 600;
            color: #333;
            font-size: 1rem;
        }

        .compatibility-score {
            background-color: #4361ee;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            margin-top: 1rem;
            text-align: center;
        }

        .add-preference-form {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            height: fit-content;
        }

        .form-title {
            color: #4361ee;
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            background-color: white;
        }

        .form-group select:focus {
            outline: none;
            border-color: #4361ee;
        }

        .submit-btn {
            background-color: #4361ee;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        .submit-btn:hover {
            background-color: #3a56d4;
        }

        .no-preferences {
            text-align: center;
            color: #666;
            font-size: 1.2rem;
            padding: 3rem;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
            }

            .content-wrapper {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .preferences-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }

            .student-header {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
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
                <li><a href="roommate_preference.php" class="active">Preferences</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="index.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1 class="page-title">Roommate Preferences</h1>

        <?php if (isset($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="content-wrapper">
            <div class="preferences-list">
                <h2 style="color: #4361ee; margin-bottom: 1.5rem;">All Student Preferences</h2>
                
                <?php
                $sql = "SELECT sp.profile_id, sp.student_id, sp.university_name, sp.major, sp.user_id,
                               rp.preference_id, rp.sleep_schedule, rp.cleanliness_level, 
                               rp.noise_tolerance, rp.smoking, rp.pets
                        FROM student_profile sp
                        LEFT JOIN roommate_preference rp ON sp.profile_id = rp.profile_id
                        ORDER BY sp.profile_id";
                
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<div class='preference-card'>";
                        
                        echo "<div class='student-header'>";
                        echo "<div class='student-info'>";
                        echo "<h3>" . $row['student_id'] . " - " . $row['major'] . "</h3>";
                        echo "<p>" . $row['university_name'] . " | User ID: " . $row['user_id'] . "</p>";
                        echo "</div>";
                        echo "<div class='profile-badge'>Profile #" . $row['profile_id'] . "</div>";
                        echo "</div>";

                        if ($row['preference_id']) {
                            echo "<div class='preferences-grid'>";
                            
                            echo "<div class='preference-item'>";
                            echo "<div class='preference-label'>Sleep Schedule</div>";
                            echo "<div class='preference-value'>" . $row['sleep_schedule'] . "</div>";
                            echo "</div>";
                            
                            echo "<div class='preference-item'>";
                            echo "<div class='preference-label'>Cleanliness</div>";
                            echo "<div class='preference-value'>" . $row['cleanliness_level'] . "</div>";
                            echo "</div>";
                            
                            echo "<div class='preference-item'>";
                            echo "<div class='preference-label'>Noise Tolerance</div>";
                            echo "<div class='preference-value'>" . $row['noise_tolerance'] . "</div>";
                            echo "</div>";
                            
                            echo "<div class='preference-item'>";
                            echo "<div class='preference-label'>Smoking</div>";
                            echo "<div class='preference-value'>" . $row['smoking'] . "</div>";
                            echo "</div>";
                            
                            echo "<div class='preference-item'>";
                            echo "<div class='preference-label'>Pets</div>";
                            echo "<div class='preference-value'>" . $row['pets'] . "</div>";
                            echo "</div>";
                            
                            echo "</div>";
                            

                            echo "<div class='compatibility-score'>Preference ID: " . $row['preference_id'] . "</div>";
                        } else {
                            echo "<div style='text-align: center; color: #666; padding: 1rem;'>";
                            echo "<p>No preferences set for this student</p>";
                            echo "</div>";
                        }
                        
                        echo "</div>";
                    }
                } else {
                    echo "<div class='no-preferences'>";
                    echo "<h3>No Student Profiles Found</h3>";
                    echo "<p>No student profiles are available to show preferences.</p>";
                    echo "</div>";
                }
                ?>
            </div>

            <div class="add-preference-form">
                <h3 class="form-title">Add/Update Preferences</h3>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="profile_id">Select Student Profile:</label>
                        <select name="profile_id" id="profile_id" required>
                            <option value="">Choose a profile</option>
                            <?php
                            $profile_sql = "SELECT profile_id, student_id, major FROM student_profile ORDER BY profile_id";
                            $profile_result = mysqli_query($conn, $profile_sql);
                            while($profile_row = mysqli_fetch_assoc($profile_result)) {
                                echo "<option value='" . $profile_row['profile_id'] . "'>";
                                echo $profile_row['student_id'] . " - " . $profile_row['major'];
                                echo "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="sleep_schedule">Sleep Schedule:</label>
                        <select name="sleep_schedule" id="sleep_schedule" required>
                            <option value="">Select schedule</option>
                            <option value="Early Bird">Early Bird</option>
                            <option value="Night Owl">Night Owl</option>
                            <option value="Flexible">Flexible</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="cleanliness_level">Cleanliness Level:</label>
                        <select name="cleanliness_level" id="cleanliness_level" required>
                            <option value="">Select level</option>
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="noise_tolerance">Noise Tolerance:</label>
                        <select name="noise_tolerance" id="noise_tolerance" required>
                            <option value="">Select tolerance</option>
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="smoking">Smoking:</label>
                        <select name="smoking" id="smoking" required>
                            <option value="">Select preference</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="pets">Pets:</label>
                        <select name="pets" id="pets" required>
                            <option value="">Select preference</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    <input type="hidden" name="action" value="update_preference">
                    <button type="submit" class="submit-btn">Save Preferences</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
<?php
require_once('nestmate.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found - NestMate</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Fredoka', sans-serif; background-color: #f8f9fa; color: #333; margin: 0; padding: 0;}
        header { background-color: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 1rem 2rem; position: sticky; top: 0; z-index: 100; }
        nav { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; }
        nav a { text-decoration: none; color: #333; margin-left: 1rem; font-weight: 500; }
        main { max-width: 1200px; margin: 2rem auto; padding: 1rem; }
        .section-title { text-align: center; color: #4361ee; font-size: 2rem; margin-bottom: 2rem; }
        .post-card { background-color: #fff; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 5px 20px rgba(0,0,0,0.08); transition: transform 0.3s ease;}
        .post-card:hover { transform: translateY(-3px); }
        a.btn { display: inline-block; margin-top: 1rem; padding: 0.8rem 1.5rem; background-color: #4361ee; color: #fff; border-radius: 8px; text-decoration: none; transition: 0.3s; }
        a.btn:hover { background-color: #3a56d4; }
    </style>
</head>
<body>
<header>
    <nav>
        <div class="nav_logo"><h1><a href="home.php">NestMate</a></h1></div>
        <div>
            <a href="home.php">Home</a>
            <a href="index.php">Logout</a>
        </div>
    </nav>
</header>

<main>
    <h1 class="section-title">Lost & Found Posts</h1>
    <?php
    // Fetch lost & found posts
    $sql = "SELECT * FROM lost_found_post ORDER BY post_id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="post-card">';
            echo '<p>' . htmlspecialchars($row['item_category']) . '</p>';
            echo '</div>';
        }
    } else {
        echo '<div class="post-card"><p>No lost & found posts available.</p></div>';
    }
    ?>
    <a href="home.php" class="btn">⬅ Back to Home</a>
</main>
</body>
</html>

<?php
require_once('nestmate.php');

if (isset($_POST['action']) && $_POST['action'] == 'send_message') {
    $sender_id = $_POST['sender_id'];
    $receiver_id = $_POST['receiver_id'];
    $content = $_POST['content'];
    $time = date('Y-m-d H:i:s');
    
    $insert_sql = "INSERT INTO message (content, time, message_read, sender_id, receiver_id) 
                   VALUES ('$content', '$time', 'No', '$sender_id', '$receiver_id')";
    
    if (mysqli_query($conn, $insert_sql)) {
        $message = "Message sent successfully!";
        $message_type = "success";
    } else {
        $message = "Error sending message!";
        $message_type = "error";
    }
}


if (isset($_POST['action']) && $_POST['action'] == 'mark_read') {
    $message_id = $_POST['message_id'];
    $update_sql = "UPDATE message SET message_read = 'Yes' WHERE message_id = '$message_id'";
    mysqli_query($conn, $update_sql);
}

$selected_user_id = isset($_GET['user_id']) ? $_GET['user_id'] : 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet" />
    <title>Messages - NestMate</title>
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

        .user-filter {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-filter label {
            font-weight: 500;
            color: #666;
        }

        .user-filter select {
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-size: 1rem;
            background-color: white;
        }

        .filter-btn {
            background-color: #4361ee;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .filter-btn:hover {
            background-color: #3a56d4;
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

        .messages-section {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
            margin-top: 2rem;
        }

        .messages-list {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            max-height: 600px;
            overflow-y: auto;
        }

        .message-card {
            border-left: 4px solid #4361ee;
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.2s ease;
        }

        .message-card:hover {
            transform: translateX(5px);
        }

        .message-card.unread {
            border-left-color: #28a745;
            background-color: #e8f5e8;
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .message-info {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .sender-tag {
            background-color: #4361ee;
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .receiver-tag {
            background-color: #28a745;
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .message-time {
            color: #666;
            font-size: 0.9rem;
        }

        .read-status {
            padding: 0.2rem 0.6rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .read-status.read {
            background-color: #d4edda;
            color: #155724;
        }

        .read-status.unread {
            background-color: #fff3cd;
            color: #856404;
        }

        .message-content {
            color: #333;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .mark-read-btn {
            background-color: #6c757d;
            color: white;
            padding: 0.4rem 0.8rem;
            border: none;
            border-radius: 5px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .mark-read-btn:hover {
            background-color: #545b62;
        }

        .send-message-form {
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

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4361ee;
        }

        .send-btn {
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

        .send-btn:hover {
            background-color: #3a56d4;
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

            .messages-section {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .user-filter {
                flex-direction: column;
                gap: 0.5rem;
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
                <li><a href="shortlist.php">My Shortlist</a></li>
                <li><a href="student_profile.php">Student Profiles</a></li>
                <li><a href="messages.php" class="active">Messages</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="index.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="page-header">
            <h1 class="page-title">Messages</h1>
            <form method="GET" class="user-filter">
                <label for="user_id">View messages for:</label>
                <select name="user_id" id="user_id">
                    <option value="1" <?php echo ($selected_user_id == 1) ? 'selected' : ''; ?>>User 1</option>
                    <option value="2" <?php echo ($selected_user_id == 2) ? 'selected' : ''; ?>>User 2</option>
                    <option value="3" <?php echo ($selected_user_id == 3) ? 'selected' : ''; ?>>User 3</option>
                    <option value="4" <?php echo ($selected_user_id == 4) ? 'selected' : ''; ?>>User 4</option>
                    <option value="5" <?php echo ($selected_user_id == 5) ? 'selected' : ''; ?>>User 5</option>
                </select>
                <button type="submit" class="filter-btn">View</button>
            </form>
        </div>

        <?php if (isset($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="messages-section">
            <div class="messages-list">
                <h2 style="color: #4361ee; margin-bottom: 1.5rem;">Messages for User <?php echo $selected_user_id; ?></h2>
                
                <?php
                $sql = "SELECT * FROM message 
                        WHERE sender_id = '$selected_user_id' OR receiver_id = '$selected_user_id' 
                        ORDER BY time DESC";
                
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $is_unread = $row['message_read'] == 'No';
                        $is_sent = $row['sender_id'] == $selected_user_id;
                        
                        echo "<div class='message-card " . ($is_unread && !$is_sent ? 'unread' : '') . "'>";
                        
                        echo "<div class='message-header'>";
                        echo "<div class='message-info'>";
                        if ($is_sent) {
                            echo "<span class='sender-tag'>You → User " . $row['receiver_id'] . "</span>";
                        } else {
                            echo "<span class='receiver-tag'>User " . $row['sender_id'] . " → You</span>";
                        }
                        echo "<span class='message-time'>" . date('M j, Y - g:i A', strtotime($row['time'])) . "</span>";
                        echo "</div>";
                        
                        echo "<div style='display: flex; align-items: center; gap: 0.5rem;'>";
                        echo "<span class='read-status " . ($row['message_read'] == 'Yes' ? 'read' : 'unread') . "'>" . $row['message_read'] . "</span>";
                        
                        if ($row['message_read'] == 'No' && !$is_sent) {
                            echo "<form method='POST' style='display: inline;'>";
                            echo "<input type='hidden' name='message_id' value='" . $row['message_id'] . "'>";
                            echo "<input type='hidden' name='action' value='mark_read'>";
                            echo "<button type='submit' class='mark-read-btn'>Mark Read</button>";
                            echo "</form>";
                        }
                        echo "</div>";
                        echo "</div>";
                        
                        echo "<div class='message-content'>" . htmlspecialchars($row['content']) . "</div>";
                        
                        echo "</div>";
                    }
                } else {
                    echo "<div style='text-align: center; color: #666; padding: 2rem;'>";
                    echo "<h3>No messages found</h3>";
                    echo "<p>Start a conversation by sending a message!</p>";
                    echo "</div>";
                }
                ?>
            </div>

            <div class="send-message-form">
                <h3 class="form-title">Send New Message</h3>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="sender_id">From (Your User ID):</label>
                        <select name="sender_id" id="sender_id" required>
                            <option value="<?php echo $selected_user_id; ?>" selected>User <?php echo $selected_user_id; ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="receiver_id">To (Receiver User ID):</label>
                        <select name="receiver_id" id="receiver_id" required>
                            <option value="">Select recipient</option>
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i != $selected_user_id): ?>
                                    <option value="<?php echo $i; ?>">User <?php echo $i; ?></option>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="content">Message:</label>
                        <textarea name="content" id="content" placeholder="Type your message here..." required></textarea>
                    </div>

                    <input type="hidden" name="action" value="send_message">
                    <button type="submit" class="send-btn">Send Message</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
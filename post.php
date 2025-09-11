<?php
require_once('nestmate.php');

if (isset($_POST['action']) && $_POST['action'] == 'add_post') {
    $title = $_POST['title'];
    $is_anonymous = $_POST['is_anonymous'];
    $content = $_POST['content'];
    $user_id = $_POST['user_id'];
    
    $insert_sql = "INSERT INTO post (title, is_anonymous, content, user_id) 
                   VALUES ('$title', '$is_anonymous', '$content', '$user_id')";
    
    if (mysqli_query($conn, $insert_sql)) {
        $message = "Post added successfully!";
        $message_type = "success";
    } else {
        $message = "Error adding post!";
        $message_type = "error";
    }
}


if (isset($_POST['action']) && $_POST['action'] == 'add_comment') {
    $content = $_POST['content'];
    $post_id = $_POST['post_id'];
    $user_id = $_POST['user_id'];
    
    $insert_sql = "INSERT INTO comment (content, post_id, user_id) 
                   VALUES ('$content', '$post_id', '$user_id')";
    
    if (mysqli_query($conn, $insert_sql)) {
        $message = "Comment added successfully!";
        $message_type = "success";
    } else {
        $message = "Error adding comment!";
        $message_type = "error";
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
    <title>Community Posts - NestMate</title>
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
            margin-top: 2rem;
        }

        .posts-container {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .post-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            transition: transform 0.3s ease;
        }

        .post-card:hover {
            transform: translateY(-3px);
        }

        .post-header {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 1rem;
        }

        .anonymous-badge {
            background-color: #6c757d;
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 10px;
            font-size: 0.8rem;
        }

        .post-title {
            color: #333;
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .post-content {
            color: #555;
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }

        .post-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .comments-section {
            border-top: 2px solid #f0f0f0;
            padding-top: 1.5rem;
        }

        .comments-title {
            color: #4361ee;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .comment-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 3px solid #4361ee;
        }

        .comment-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.8rem;
            color: #666;
        }

        .comment-content {
            color: #333;
            font-size: 0.95rem;
        }

        .comment-form {
            margin-top: 1rem;
            display: flex;
            gap: 1rem;
            align-items: flex-end;
        }

        .comment-input {
            flex: 1;
            padding: 0.6rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            resize: vertical;
            min-height: 60px;
        }

        .comment-btn {
            background-color: #28a745;
            color: white;
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
            height: fit-content;
        }

        .comment-btn:hover {
            background-color: #218838;
        }

        .add-post-form {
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

        .form-group input,
        .form-group textarea,
        .form-group select {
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
            min-height: 100px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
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

        .no-posts {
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

            .page-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .content-wrapper {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .comment-form {
                flex-direction: column;
                align-items: stretch;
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
                <li><a href="messages.php">Messages</a></li>
                <li><a href="posts.php" class="active">Community</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="index.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="page-header">
            <h1 class="page-title">Community Posts</h1>
        </div>

        <?php if (isset($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="content-wrapper">
            <div class="posts-container">
                <?php
                $posts_sql = "SELECT * FROM post ORDER BY post_id DESC";
                $posts_result = mysqli_query($conn, $posts_sql);

                if (mysqli_num_rows($posts_result) > 0) {
                    while($post_row = mysqli_fetch_assoc($posts_result)) {
                        echo "<div class='post-card'>";
                        
                        echo "<div class='post-header'>";
                        if ($post_row['is_anonymous'] == 'Yes') {
                            echo "<span class='anonymous-badge'>Anonymous</span>";
                        }
                        echo "</div>";
                        
    
                        echo "<h2 class='post-title'>" . htmlspecialchars($post_row['title']) . "</h2>";
                        echo "<p class='post-content'>" . htmlspecialchars($post_row['content']) . "</p>";
                        
                     
                        echo "<div class='post-meta'>";
                        if ($post_row['is_anonymous'] == 'No') {
                            echo "<span>Posted by User " . $post_row['user_id'] . "</span>";
                        } else {
                            echo "<span>Posted anonymously</span>";
                        }
                        echo "<span>Post #" . $post_row['post_id'] . "</span>";
                        echo "</div>";
                        
                        
                        echo "<div class='comments-section'>";
                        echo "<h3 class='comments-title'>Comments</h3>";
                        
                        
                        $comments_sql = "SELECT * FROM comment WHERE post_id = '" . $post_row['post_id'] . "' ORDER BY comment_id ASC";
                        $comments_result = mysqli_query($conn, $comments_sql);
                        
                        if (mysqli_num_rows($comments_result) > 0) {
                            while($comment_row = mysqli_fetch_assoc($comments_result)) {
                                echo "<div class='comment-card'>";
                                echo "<div class='comment-meta'>";
                                echo "<span>User " . $comment_row['user_id'] . "</span>";
                                echo "<span>Comment #" . $comment_row['comment_id'] . "</span>";
                                echo "</div>";
                                echo "<div class='comment-content'>" . htmlspecialchars($comment_row['content']) . "</div>";
                                echo "</div>";
                            }
                        } else {
                            echo "<p style='color: #666; font-style: italic;'>No comments yet. Be the first to comment!</p>";
                        }
                        
                        
                        echo "<form method='POST' class='comment-form'>";
                        echo "<textarea name='content' class='comment-input' placeholder='Write a comment...' required></textarea>";
                        echo "<select name='user_id' required style='width: 100px; padding: 0.6rem; border: 1px solid #ddd; border-radius: 8px; font-family: \"Fredoka\", sans-serif;'>";
                        echo "<option value=''>User</option>";
                        for($i = 1; $i <= 5; $i++) {
                            echo "<option value='$i'>$i</option>";
                        }
                        echo "</select>";
                        echo "<input type='hidden' name='post_id' value='" . $post_row['post_id'] . "'>";
                        echo "<input type='hidden' name='action' value='add_comment'>";
                        echo "<button type='submit' class='comment-btn'>Comment</button>";
                        echo "</form>";
                        
                        echo "</div>"; 
                        echo "</div>"; 
                    }
                } else {
                    echo "<div class='no-posts'>";
                    echo "<h3>No Posts Found</h3>";
                    echo "<p>No posts available at the moment.</p>";
                    echo "</div>";
                }
                ?>
            </div>

            <div class="add-post-form">
                <h3 class="form-title">Create New Post</h3>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="user_id">Your User ID:</label>
                        <select name="user_id" id="user_id" required>
                            <option value="">Select User</option>
                            <option value="1">User 1</option>
                            <option value="2">User 2</option>
                            <option value="3">User 3</option>
                            <option value="4">User 4</option>
                            <option value="5">User 5</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="title">Post Title:</label>
                        <input type="text" name="title" id="title" placeholder="Enter post title..." required>
                    </div>

                    <div class="form-group">
                        <label for="is_anonymous">Post Anonymously:</label>
                        <select name="is_anonymous" id="is_anonymous" required>
                            <option value="">Select option</option>
                            <option value="No">No - Show my User ID</option>
                            <option value="Yes">Yes - Post anonymously</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="content">Content:</label>
                        <textarea name="content" id="content" placeholder="Write your post content..." required></textarea>
                    </div>

                    <input type="hidden" name="action" value="add_post">
                    <button type="submit" class="submit-btn">Create Post</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>

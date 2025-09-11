<?php
require_once('nestmate.php');

// Handle new Q&A post submission
if (isset($_POST['submit_post'])) {
    $content = $_POST['post_content'];
    $user_id = 1; // Replace with actual logged-in user ID

    if (!empty($content)) {
        $stmt = $conn->prepare("INSERT INTO qa_posts (parent_id, content, user_id) VALUES (NULL, ?, ?)");
        $stmt->bind_param("si", $content, $user_id);
        $stmt->execute();
        $stmt->close();

        header("Location: qa.php");
        exit();
    }
}

// Handle new comment submission
if (isset($_POST['submit_comment'])) {
    $post_id = $_POST['post_id']; // parent post ID
    $content = $_POST['comment_content'];
    $user_id = 1; // Replace with logged-in user ID

    if (!empty($content)) {
        $stmt = $conn->prepare("INSERT INTO qa_posts (parent_id, content, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $post_id, $content, $user_id);
        $stmt->execute();
        $stmt->close();

        header("Location: qa.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Q&A Forum - NestMate</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Fredoka', sans-serif; background-color: #f8f9fa; color: #333; margin:0; padding:0; }
header { background-color: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding:1rem 2rem; position: sticky; top:0; z-index:100;}
nav { display:flex; justify-content: space-between; align-items:center; max-width:1200px; margin:0 auto; }
nav a { text-decoration:none; color:#333; margin-left:1rem; font-weight:500; }
main { max-width: 1200px; margin:2rem auto; padding:1rem; }
.section-title { text-align:center; color:#4361ee; font-size:2rem; margin-bottom:2rem; }
.post-card { background-color:#fff; border-radius:12px; padding:1.5rem; margin-bottom:1rem; box-shadow:0 5px 20px rgba(0,0,0,0.08); transition: transform 0.3s ease; }
.post-card:hover { transform: translateY(-3px); }
.post-title { font-weight:600; color:#4361ee; margin-bottom:0.5rem; font-size:1.2rem; }
.post-content { margin-bottom:1rem; }
.comment { background-color:#f1f3f6; padding:0.8rem 1rem; border-radius:10px; margin-bottom:0.5rem; }
.comment p { margin:0; font-size:0.95rem; color:#333; }
.comment-form { margin-top:1rem; display:flex; flex-direction:column; gap:0.5rem; }
.comment-form textarea { padding:0.8rem; border-radius:8px; border:1px solid #ddd; resize:none; font-family:'Fredoka', sans-serif; font-size:0.95rem; }
.comment-form button { padding:0.6rem 1rem; background-color:#4361ee; color:#fff; border:none; border-radius:8px; cursor:pointer; transition:0.3s; }
.comment-form button:hover { background-color:#3a56d4; }
a.btn { display:inline-block; margin-top:1rem; padding:0.8rem 1.5rem; background-color:#4361ee; color:#fff; border-radius:8px; text-decoration:none; transition:0.3s; }
a.btn:hover { background-color:#3a56d4; }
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
<h1 class="section-title">Q&A Forum</h1>

<!-- New Post Form -->
<div class="post-card">
    <h3>Ask a Question</h3>
    <form class="comment-form" method="POST" action="">
        <textarea name="post_content" rows="3" placeholder="Write your question here..." required></textarea>
        <button type="submit" name="submit_post">Post Question</button>
    </form>
</div>

<?php
// Fetch main posts
$sql_posts = "SELECT * FROM qa_posts WHERE parent_id IS NULL ORDER BY id DESC";
$result_posts = $conn->query($sql_posts);

if ($result_posts->num_rows > 0) {
    while ($post = $result_posts->fetch_assoc()) {
        echo '<div class="post-card">';
        echo '<div class="post-title">Question:</div>';
        echo '<div class="post-content">' . htmlspecialchars($post['content']) . '</div>';

        // Fetch comments
        $post_id = $post['id'];
        $sql_comments = "SELECT * FROM qa_posts WHERE parent_id=$post_id ORDER BY id ASC";
        $result_comments = $conn->query($sql_comments);

        if ($result_comments->num_rows > 0) {
            while ($comment = $result_comments->fetch_assoc()) {
                echo '<div class="comment"><p>' . htmlspecialchars($comment['content']) . '</p></div>';
            }
        } else {
            echo '<div class="comment"><p>No comments yet.</p></div>';
        }

        // Comment form
        echo '<form class="comment-form" method="POST" action="">';
        echo '<textarea name="comment_content" rows="2" placeholder="Add a comment..." required></textarea>';
        echo '<input type="hidden" name="post_id" value="' . $post_id . '">';
        echo '<button type="submit" name="submit_comment">Post Comment</button>';
        echo '</form>';

        echo '</div>'; // end post-card
    }
} else {
    echo '<div class="post-card"><p>No Q&A posts available.</p></div>';
}
?>

<a href="home.php" class="btn">⬅ Back to Home</a>
</main>
</body>
</html>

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
        }

        .nav_link li a:hover {
            color: #4361ee;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            min-height: calc(100vh - 80px);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login_box {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        .login_box h1 {
            color: #333;
            margin-bottom: 1.8rem;
            font-weight: 600;
            font-size: 1.8rem;
        }

        .login_form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .login_form input {
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Fredoka', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .login_form input:focus {
            outline: none;
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .login_form input[type="submit"] {
            background-color: #4361ee;
            color: white;
            border: none;
            font-weight: 500;
            cursor: pointer;
            padding: 1rem;
            transition: background-color 0.3s ease;
        }

        .login_form input[type="submit"]:hover {
            background-color: #3a56d4;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
            }

            .login_box {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 480px) {
            header {
                padding: 1rem;
            }

            .nav_link {
                gap: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <div class="nav_logo">
                <h1><a href="index.php">NestMate</a></h1>
            </div>
            <ul class="nav_link">
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="login_box">
            <h1>Login to NestMate</h1>
            <form class="login_form" action="signing.php" method="POST">
                <input type="text" name="username" placeholder="Enter Username" required />
                <input type="password" name="password" placeholder="Enter Password" required />
                <input type="submit" value="Login" />
            </form>
        </section>
    </main>
</body>

</html>
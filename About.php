<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet" />
    <title>About NestMate</title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .about-container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 3rem;
        }

        .page-title {
            text-align: center;
            margin-bottom: 2rem;
            color: #4361ee;
            font-size: 2.5rem;
            font-weight: 600;
        }

        .about-section {
            margin-bottom: 2.5rem;
        }

        .about-section h2 {
            color: #333;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .about-section p {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 1rem;
            text-align: justify;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .feature-card {
            background-color: #f8f9fa;
            border-left: 4px solid #4361ee;
            padding: 1.5rem;
            border-radius: 8px;
        }

        .feature-card h3 {
            color: #4361ee;
            margin-bottom: 0.8rem;
            font-size: 1.2rem;
        }

        .feature-card p {
            font-size: 1rem;
            color: #666;
        }

        .team-section {
            background-color: #f8f9fa;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            margin-top: 2rem;
        }

        .team-section h2 {
            color: #4361ee;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
            }

            .about-container {
                padding: 2rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .features-grid {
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
                <li><a href="home.php">Home</a></li>
                <li><a href="room_listing.php">All Rooms</a></li>
                <li><a href="shortlist.php">My Shortlist</a></li>
                <li><a href="About.php" class="active">About</a></li>
                <li><a href="index.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="about-container">
            <h1 class="page-title">About NestMate</h1>

            <div class="about-section">
                <h2>Our Project</h2>
                <p>
                    NestMate is a comprehensive room and roommate finding platform developed as a group project for our course. 
                    This web application was created to address the common challenges faced by students and working professionals 
                    when searching for suitable accommodation and compatible roommates.
                </p>
                <p>
                    Our team collaborated to design and develop this user-friendly platform that streamlines the process of 
                    finding the perfect living arrangement. Through careful planning and implementation, we've created a 
                    solution that makes room hunting easier and more efficient.
                </p>
            </div>

            <div class="about-section">
                <h2>What is NestMate?</h2>
                <p>
                    NestMate is your trusted companion in finding the ideal room and roommate match. Whether you're a student 
                    looking for affordable shared accommodation or a professional seeking a comfortable single room, NestMate 
                    connects you with the perfect living solutions.
                </p>
                <p>
                    Our platform focuses on helping users find not just a room, but a home where they can build meaningful 
                    relationships with their roommates and create a comfortable living environment.
                </p>
            </div>

            <div class="about-section">
                <h2>How NestMate Helps You</h2>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <h3>Easy Room Discovery</h3>
                        <p>Browse through a comprehensive list of available rooms with detailed information including rent, location, and room type.</p>
                    </div>
                    
                    <div class="feature-card">
                        <h3>Smart Shortlisting</h3>
                        <p>Save your favorite rooms to a personal shortlist for easy comparison and future reference.</p>
                    </div>
                    
                    <div class="feature-card">
                        <h3>Roommate Matching</h3>
                        <p>Find compatible roommates based on preferences, lifestyle, and shared interests for a harmonious living experience.</p>
                    </div>
                    
                    <div class="feature-card">
                        <h3>Detailed Listings</h3>
                        <p>Access comprehensive room information including photos, amenities, location details, and contact information.</p>
                    </div>
                    
                    <div class="feature-card">
                        <h3>User-Friendly Interface</h3>
                        <p>Navigate through our intuitive platform designed to make your room hunting experience smooth and enjoyable.</p>
                    </div>
                    
                    <div class="feature-card">
                        <h3>Secure Platform</h3>
                        <p>Enjoy a safe and secure environment for connecting with potential roommates and property owners.</p>
                    </div>
                </div>
            </div>

            <div class="about-section">
                <h2>Our Mission</h2>
                <p>
                    At NestMate, we believe that finding the right place to live should be simple and stress-free. Our mission 
                    is to bridge the gap between those seeking accommodation and those offering it, creating a community where 
                    everyone can find their perfect nest.
                </p>
                <p>
                    We're committed to providing a platform that prioritizes user experience, safety, and successful matches 
                    that lead to positive living arrangements.
                </p>
            </div>

            <div class="team-section">
                <h2>Academic Project</h2>
                <p>
                    This project was developed as part of our coursework to demonstrate our understanding of web development, 
                    database management, and user interface design. Through NestMate, we've applied theoretical knowledge 
                    to create a practical solution that addresses real-world challenges in the housing market.
                </p>
            </div>
        </div>
    </main>
</body>
</html>
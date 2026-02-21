<?php
// sports.php - Sports facilities page for Pragati Engineering College
require_once 'config.php'; // Include database connection

// PHP variables for dynamic content
$college_name = "PRAGATI ENGINEERING COLLEGE";
$current_year = date("Y");
$sports_slogan = "Excellence in Sports, Excellence in Life";

// You can also fetch sports data from database if needed
// For now, using static array
$sports = [
    [
        'icon' => '⚽',
        'name' => 'Football',
        'description' => 'Professional football ground with floodlights for evening practice. Regular tournaments and coaching camps.',
        'highlight' => 'FIFA Certified Turf'
    ],
    [
        'icon' => '🏀',
        'name' => 'Basketball',
        'description' => 'Indoor basketball court with wooden flooring and professional hoops. Floodlit court for night matches.',
        'highlight' => 'International Size Court'
    ],
    [
        'icon' => '🏏',
        'name' => 'Cricket',
        'description' => 'Well-maintained cricket ground with practice nets, pitches, and professional coaching staff.',
        'highlight' => '3 Practice Pitches'
    ],
    [
        'icon' => '🏊',
        'name' => 'Swimming',
        'description' => 'Olympic-size swimming pool with trained instructors, separate lanes for practice and competitions.',
        'highlight' => 'Heated Pool Available'
    ],
    [
        'icon' => '🏸',
        'name' => 'Badminton',
        'description' => 'Indoor badminton courts with professional lighting, synthetic flooring, and regular tournaments.',
        'highlight' => '4 International Courts'
    ],
    [
        'icon' => '🏃',
        'name' => 'Athletics',
        'description' => 'Synthetic 400m track for running and field events. Complete with modern equipment.',
        'highlight' => 'IAAF Certified Track'
    ],
    [
        'icon' => '🏋️',
        'name' => 'Gymnasium',
        'description' => 'State-of-the-art gym with modern equipment, personal trainers, and separate sections for men and women.',
        'highlight' => 'Modern Equipment'
    ],
    [
        'icon' => '🎾',
        'name' => 'Tennis',
        'description' => 'Clay and hard court tennis facilities with professional coaching and ball machine practice.',
        'highlight' => 'Floodlit Courts'
    ]
];

// Facilities array
$facilities = [
    'Professional coaches for all sports',
    'Modern gymnasium with latest equipment',
    'Changing rooms and lockers',
    'Sports equipment on rental basis',
    'Regular tournaments and competitions',
    'Sports medicine and physiotherapy',
    'Video analysis room',
    'Sports nutrition guidance',
    'Indoor and outdoor practice facilities',
    'Inter-college sports meets'
];

// Achievement stats
$achievements = [
    ['number' => '50+', 'label' => 'University Champions'],
    ['number' => '25+', 'label' => 'State Level Winners'],
    ['number' => '15+', 'label' => 'National Players'],
    ['number' => '100+', 'label' => 'Annual Tournaments']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $college_name; ?> - Sports</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        header {
            background: #003366;
            color: white;
            padding: 1rem;
            text-align: center;
            position: relative;
        }
        header h1 {
            margin-bottom: 5px;
        }
        header p {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        nav {
            background: #f4f4f4;
            padding: 1rem;
            text-align: center;
            border-bottom: 2px solid #003366;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        nav a {
            color: #333;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 5px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        nav a:hover {
            background: #003366;
            color: white;
        }
        nav a.active {
            background: #003366;
            color: white;
        }
        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }
        h1 {
            color: #003366;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 10px;
        }
        h1:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: #003366;
        }
        .sports-intro {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f0fa 100%);
            border-radius: 10px;
        }
        .sports-intro h2 {
            color: #003366;
            margin-bottom: 15px;
        }
        .sports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        .sport-card {
            background: #f9f9f9;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .sport-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,51,102,0.2);
        }
        .sport-image {
            height: 200px;
            background: linear-gradient(135deg, #003366 0%, #004488 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
        }
        .sport-info {
            padding: 20px;
        }
        .sport-info h3 {
            color: #003366;
            margin-bottom: 10px;
            font-size: 1.4rem;
        }
        .sport-info p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        .sport-highlight {
            display: inline-block;
            background: #e8f4f8;
            color: #003366;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.85rem;
            margin-top: 10px;
        }
        .facilities {
            margin-top: 50px;
            background: linear-gradient(135deg, #f9f9f9 0%, #f0f0f0 100%);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .facilities h2 {
            color: #003366;
            margin-bottom: 20px;
            font-size: 2rem;
        }
        .facilities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .facility-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .facility-item h3 {
            color: #003366;
            margin-bottom: 10px;
            font-size: 1.2rem;
        }
        .facilities ul {
            list-style-position: inside;
            columns: 2;
        }
        .facilities li {
            margin-bottom: 10px;
            padding: 8px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .achievements {
            margin-top: 50px;
            padding: 40px;
            background: #003366;
            color: white;
            border-radius: 10px;
            text-align: center;
        }
        .achievements h2 {
            color: white;
            margin-bottom: 30px;
            font-size: 2rem;
        }
        .achievement-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .cta-section {
            margin-top: 50px;
            text-align: center;
            padding: 40px;
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f0fa 100%);
            border-radius: 10px;
        }
        .cta-button {
            display: inline-block;
            padding: 15px 40px;
            background: #003366;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            margin-top: 20px;
            transition: background 0.3s ease;
        }
        .cta-button:hover {
            background: #004488;
        }
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 50px;
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            text-align: left;
        }
        .footer-section h3 {
            margin-bottom: 15px;
            color: #ffd700;
        }
        .footer-section p, .footer-section a {
            color: #ccc;
            text-decoration: none;
            line-height: 1.8;
        }
        .footer-section a:hover {
            color: white;
        }
        .copyright {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #555;
            text-align: center;
            color: #ccc;
        }
        @media (max-width: 768px) {
            nav a {
                display: inline-block;
                margin: 5px;
                padding: 8px 15px;
            }
            .facilities ul {
                columns: 1;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>🏛️ <?php echo $college_name; ?></h1>
        <p><?php echo $sports_slogan; ?></p>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="admission.php">Admission</a>
        <a href="sports.php" class="active">Sports</a>
        <a href="yoga.php">Yoga</a>
        <a href="library.php">Library</a>
        <a href="login.php">Login</a>
        <a href="register.php">Sign Up</a>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact Us</a>
    </nav>

    <div class="container">
        <h1>🏆 Sports Facilities at Pragati</h1>
        
        <div class="sports-intro">
            <h2>Where Champions Are Made</h2>
            <p>At Pragati Engineering College, we believe in holistic development. Our world-class sports facilities nurture athletic talent alongside academic excellence. With professional coaching and modern infrastructure, we've produced numerous state and national level athletes.</p>
        </div>
        
        <div class="sports-grid">
            <?php foreach ($sports as $sport): ?>
            <div class="sport-card">
                <div class="sport-image"><?php echo $sport['icon']; ?></div>
                <div class="sport-info">
                    <h3><?php echo $sport['name']; ?></h3>
                    <p><?php echo $sport['description']; ?></p>
                    <span class="sport-highlight">✨ <?php echo $sport['highlight']; ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="facilities">
            <h2>🏅 Sports Facilities Include:</h2>
            <ul>
                <?php foreach ($facilities as $facility): ?>
                <li>✓ <?php echo $facility; ?></li>
                <?php endforeach; ?>
            </ul>
            
            <div class="facilities-grid">
                <div class="facility-item">
                    <h3>🕒 Timings</h3>
                    <p>Morning: 6:00 AM - 8:00 AM</p>
                    <p>Evening: 4:00 PM - 7:00 PM</p>
                    <p>Weekends: Special Coaching</p>
                </div>
                <div class="facility-item">
                    <h3>👥 Coaches</h3>
                    <p>12 Professional Coaches</p>
                    <p>National Level Players</p>
                    <p>Certified Trainers</p>
                </div>
                <div class="facility-item">
                    <h3>🏆 Tournaments</h3>
                    <p>Annual Sports Meet</p>
                    <p>Inter-College Tournaments</p>
                    <p>University Championships</p>
                </div>
            </div>
        </div>

        <div class="achievements">
            <h2>🏆 Our Sporting Achievements</h2>
            <div class="achievement-stats">
                <?php foreach ($achievements as $achievement): ?>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $achievement['number']; ?></div>
                    <div class="stat-label"><?php echo $achievement['label']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="cta-section">
            <h2>Ready to Join Our Sports Program?</h2>
            <p>Admissions open for academic year 2024-25. Limited seats available for sports quota.</p>
            <a href="admission.php" class="cta-button">Apply for Sports Quota</a>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3><?php echo $college_name; ?></h3>
                <p>Empowering Engineering Excellence Since 1980</p>
                <p>📍 Sports Complex, Pragati Campus</p>
                <p>📞 Sports Dept: +1 234 567 8920</p>
                <p>✉️ sports@pragati.edu</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <p><a href="sports.php">Sports Facilities</a></p>
                <p><a href="admission.php">Sports Quota</a></p>
                <p><a href="gallery.php">Sports Gallery</a></p>
                <p><a href="achievements.php">Achievements</a></p>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <p><a href="#">Facebook</a></p>
                <p><a href="#">Instagram</a></p>
                <p><a href="#">Twitter</a></p>
                <p><a href="#">YouTube</a></p>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; <?php echo $current_year; ?> <?php echo $college_name; ?>. All rights reserved. | Designed with 🏆 for Champions</p>
        </div>
    </footer>
</body>
</html>
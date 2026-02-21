<?php
// about.php - About Us page
require_once 'config.php';
$pageTitle = 'About Us';
include 'header.php';
?>

<div class="container">
    <h1 style="color: #003366; margin-bottom: 30px; text-align: center;">About <?php echo htmlspecialchars($college_name); ?></h1>
    
    <div style="background: #f9f9f9; padding: 40px; border-radius: 10px; margin-bottom: 40px;">
        <h2 style="color: #003366; margin-bottom: 20px;">Our Story</h2>
        <p style="line-height: 1.8;">Founded in 1980, <?php echo htmlspecialchars($college_name); ?> has been a beacon of academic excellence for over four decades. What started as a small institution with just 50 students has now grown into one of the region's most respected educational establishments, serving over 5,000 students across various disciplines.</p>
        <p style="margin-top: 20px; line-height: 1.8;">Our commitment to holistic education, combined with state-of-the-art facilities and experienced faculty, has made us the preferred choice for students seeking quality higher education.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">
        <div style="background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h2 style="color: #003366; margin-bottom: 15px;">Our Mission</h2>
            <p style="line-height: 1.8;">To provide quality education that nurtures intellectual curiosity, promotes critical thinking, and develops responsible citizens who can contribute meaningfully to society.</p>
        </div>
        <div style="background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h2 style="color: #003366; margin-bottom: 15px;">Our Vision</h2>
            <p style="line-height: 1.8;">To be a globally recognized institution that sets benchmarks in academic excellence, research, and holistic student development.</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 10px;">
            <h3 style="font-size: 2rem; color: #003366; margin-bottom: 10px;">40+</h3>
            <p style="color: #666;">Years of Excellence</p>
        </div>
        <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 10px;">
            <h3 style="font-size: 2rem; color: #003366; margin-bottom: 10px;">5000+</h3>
            <p style="color: #666;">Current Students</p>
        </div>
        <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 10px;">
            <h3 style="font-size: 2rem; color: #003366; margin-bottom: 10px;">250+</h3>
            <p style="color: #666;">Expert Faculty</p>
        </div>
        <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 10px;">
            <h3 style="font-size: 2rem; color: #003366; margin-bottom: 10px;">50+</h3>
            <p style="color: #666;">Courses Offered</p>
        </div>
    </div>

    <!-- Leadership Team Section -->
    <h2 style="color: #003366; margin: 40px 0 30px; text-align: center;">Our Leadership Team</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 40px;">
        <div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <div style="width: 150px; height: 150px; background: #003366; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3em;">👨‍🏫</div>
            <h3 style="color: #003366; margin-bottom: 5px;">Dr. A. Prasad</h3>
            <p style="color: #666; margin-bottom: 10px;">Principal</p>
            <p style="font-size: 0.9em;">Ph.D. in Computer Science, 25 years experience</p>
        </div>
        <div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <div style="width: 150px; height: 150px; background: #003366; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3em;">👩‍🏫</div>
            <h3 style="color: #003366; margin-bottom: 5px;">Dr. S. Reddy</h3>
            <p style="color: #666; margin-bottom: 10px;">Vice Principal</p>
            <p style="font-size: 0.9em;">Ph.D. in Mathematics, 20 years experience</p>
        </div>
        <div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <div style="width: 150px; height: 150px; background: #003366; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3em;">👨‍🔬</div>
            <h3 style="color: #003366; margin-bottom: 5px;">Prof. K. Rao</h3>
            <p style="color: #666; margin-bottom: 10px;">Dean of Academics</p>
            <p style="font-size: 0.9em;">M.Tech, 18 years experience</p>
        </div>
    </div>

    <!-- Campus Facilities -->
    <h2 style="color: #003366; margin: 40px 0 30px; text-align: center;">Our Campus Facilities</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #003366;">
            <h3 style="color: #003366; margin-bottom: 10px;">📚 Central Library</h3>
            <p>50,000+ books, 100+ journals, digital resource center</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #003366;">
            <h3 style="color: #003366; margin-bottom: 10px;">🔬 Modern Labs</h3>
            <p>State-of-the-art laboratories for all departments</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #003366;">
            <h3 style="color: #003366; margin-bottom: 10px;">🏃 Sports Complex</h3>
            <p>Indoor and outdoor sports facilities, gymnasium</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #003366;">
            <h3 style="color: #003366; margin-bottom: 10px;">💻 Computer Center</h3>
            <p>High-speed internet, 500+ computers, Wi-Fi campus</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #003366;">
            <h3 style="color: #003366; margin-bottom: 10px;">🏥 Health Center</h3>
            <p>24/7 medical facility with qualified doctors</p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #003366;">
            <h3 style="color: #003366; margin-bottom: 10px;">🍽️ Cafeteria</h3>
            <p>Multi-cuisine food court, hygienic and affordable</p>
        </div>
    </div>

    <!-- Achievements -->
    <div style="background: linear-gradient(135deg, #003366, #004488); color: white; padding: 40px; border-radius: 10px; margin-bottom: 40px; text-align: center;">
        <h2 style="color: white; margin-bottom: 30px;">Our Achievements</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <h3 style="font-size: 2rem; color: #ffd700; margin-bottom: 10px;">🏆</h3>
                <p>Best Engineering College Award 2023</p>
            </div>
            <div>
                <h3 style="font-size: 2rem; color: #ffd700; margin-bottom: 10px;">⭐</h3>
                <p>NAAC A+ Grade Accreditation</p>
            </div>
            <div>
                <h3 style="font-size: 2rem; color: #ffd700; margin-bottom: 10px;">📊</h3>
                <p>Top 10 in Regional Rankings</p>
            </div>
            <div>
                <h3 style="font-size: 2rem; color: #ffd700; margin-bottom: 10px;">🌍</h3>
                <p>International Collaborations with 15+ Universities</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
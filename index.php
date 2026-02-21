<?php
// index.php - Home page
require_once 'config.php';
$pageTitle = 'Home';
include 'header.php';
?>

<div class="hero" style="background: linear-gradient(rgba(0,51,102,0.9), rgba(0,51,102,0.9)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80'); background-size: cover; background-position: center; color: white; text-align: center; padding: 100px 20px; border-radius: 10px; margin-bottom: 50px;">
    <h2 style="font-size: 3em; margin-bottom: 20px;">Welcome to </h2>
    <p style="font-size: 1.2em; margin-bottom: 30px;">Empowering minds, shaping futures since 1985</p>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn" style="font-size: 1.2em; padding: 15px 40px;">Apply Now</a>
    <?php else: ?>
        <a href="dashboard.php" class="btn" style="font-size: 1.2em; padding: 15px 40px;">Go to Dashboard</a>
    <?php endif; ?>
</div>

<div class="features" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
    <div class="feature" style="text-align: center; padding: 30px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div style="font-size: 3em; margin-bottom: 20px;">📚</div>
        <h3 style="color: #003366; margin-bottom: 15px;">Quality Education</h3>
        <p>Experienced faculty and modern curriculum to prepare you for success.</p>
    </div>
    <div class="feature" style="text-align: center; padding: 30px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div style="font-size: 3em; margin-bottom: 20px;">🏆</div>
        <h3 style="color: #003366; margin-bottom: 15px;">Sports Facilities</h3>
        <p>State-of-the-art sports complex for overall development.</p>
    </div>
    <div class="feature" style="text-align: center; padding: 30px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div style="font-size: 3em; margin-bottom: 20px;">📖</div>
        <h3 style="color: #003366; margin-bottom: 15px;">Library Resources</h3>
        <p>Extensive collection of books and digital resources.</p>
    </div>
    <div class="feature" style="text-align: center; padding: 30px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div style="font-size: 3em; margin-bottom: 20px;">💼</div>
        <h3 style="color: #003366; margin-bottom: 15px;">Placement Support</h3>
        <p>Strong industry connections for excellent career opportunities.</p>
    </div>
</div>

<?php include 'footer.php'; ?>
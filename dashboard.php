<?php
// dashboard.php - User dashboard (after login)
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Get user details
$user_id = intval($_SESSION['user_id']);
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// If user not found, logout
if (!$user) {
    redirect('logout.php');
}

$pageTitle = 'Dashboard';
include 'header.php';
?>

<div class="container">
    <div style="background: #f0f8ff; padding: 40px; border-radius: 10px; margin-bottom: 30px;">
        <h1 style="color: #003366; margin-bottom: 10px;">Welcome, <?php echo htmlspecialchars($user['fullname']); ?>! 👋</h1>
        <p style="color: #666;">We're glad to have you at PRAGATI ENGTIINEERING COLLEGE. Here's your dashboard.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div style="background: #f9f9f9; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h3 style="color: #003366; margin-bottom: 15px; border-bottom: 2px solid #003366; padding-bottom: 10px;">Personal Information</h3>
            <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><strong>Course:</strong> <?php echo htmlspecialchars($user['course']); ?></p>
            <p><strong>Registered:</strong> <?php echo date('d M Y', strtotime($user['registration_date'])); ?></p>
        </div>
        
        <div style="background: #f9f9f9; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h3 style="color: #003366; margin-bottom: 15px; border-bottom: 2px solid #003366; padding-bottom: 10px;">Quick Links</h3>
            <p><a href="admission.php" style="color: #003366; text-decoration: none;">📚 Admission Details</a></p>
            <p><a href="sports.php" style="color: #003366; text-decoration: none;">🏆 Sports Facilities</a></p>
            <p><a href="yoga.php" style="color: #003366; text-decoration: none;">🧘 Yoga Programs</a></p>
            <p><a href="library.php" style="color: #003366; text-decoration: none;">📖 Library Resources</a></p>
            <p><a href="contact.php" style="color: #003366; text-decoration: none;">📞 Contact Support</a></p>
        </div>
        
        <div style="background: #f9f9f9; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h3 style="color: #003366; margin-bottom: 15px; border-bottom: 2px solid #003366; padding-bottom: 10px;">Announcements</h3>
            <p><strong>📅 Exam Schedule:</strong> Coming soon</p>
            <p><strong>🏆 Sports Meet:</strong> Next month</p>
            <p><strong>📚 Library Hours:</strong> Extended during exams</p>
            <p><strong>🎓 Placement Drive:</strong> Register now</p>
        </div>
    </div>
    
    <a href="logout.php" class="btn btn-logout" style="margin-top: 20px;">Logout</a>
</div>

<?php include 'footer.php'; ?>
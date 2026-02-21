<?php
// admission.php - Admission information page
require_once 'config.php';
$pageTitle = 'Admission';
include 'header.php';

// Get current academic year
$current_year = date('Y');
$next_year = $current_year + 1;
$academic_year = $current_year . '-' . $next_year;
?>

<div class="container">
    <h1 style="color: #003366; margin-bottom: 30px; text-align: center;">Admission <?php echo $academic_year; ?></h1>
    
    <!-- Hero Section -->
    <div style="background: linear-gradient(135deg, #003366, #004488); color: white; padding: 60px 40px; border-radius: 15px; margin-bottom: 40px; text-align: center;">
        <h2 style="color: white; font-size: 2.5em; margin-bottom: 20px;">Shape Your Future at <?php echo $college_name; ?></h2>
        <p style="font-size: 1.2em; margin-bottom: 30px;">Join our community of innovators, thinkers, and leaders. Applications now open for <?php echo $academic_year; ?>.</p>
        <a href="register.php" class="btn" style="background: #ffd700; color: #003366; font-size: 1.2em; padding: 15px 40px;">Apply Now</a>
    </div>

    <!-- Quick Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 10px;">
            <h3 style="font-size: 2rem; color: #003366; margin-bottom: 5px;">500+</h3>
            <p>Seats Available</p>
        </div>
        <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 10px;">
            <h3 style="font-size: 2rem; color: #003366; margin-bottom: 5px;">15</h3>
            <p>Programs Offered</p>
        </div>
        <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 10px;">
            <h3 style="font-size: 2rem; color: #003366; margin-bottom: 5px;">85%</h3>
            <p>Placement Rate</p>
        </div>
        <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 10px;">
            <h3 style="font-size: 2rem; color: #003366; margin-bottom: 5px;">₹50L</h3>
            <p>Highest Package</p>
        </div>
    </div>

    <!-- Main Admission Info -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 40px;">
        <!-- Left Column - Programs -->
        <div>
            <h2 style="color: #003366; margin-bottom: 20px;">📚 Programs Offered</h2>
            <div style="background: #f9f9f9; padding: 30px; border-radius: 10px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                    <div>
                        <h3 style="color: #003366; margin-bottom: 10px;">B.Tech Programs</h3>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 8px;">✓ Computer Science & Engineering</li>
                            <li style="margin-bottom: 8px;">✓ Electronics & Communication</li>
                            <li style="margin-bottom: 8px;">✓ Mechanical Engineering</li>
                            <li style="margin-bottom: 8px;">✓ Civil Engineering</li>
                            <li style="margin-bottom: 8px;">✓ Electrical Engineering</li>
                            <li style="margin-bottom: 8px;">✓ Artificial Intelligence & ML</li>
                        </ul>
                    </div>
                    <div>
                        <h3 style="color: #003366; margin-bottom: 10px;">M.Tech Programs</h3>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 8px;">✓ Computer Science</li>
                            <li style="margin-bottom: 8px;">✓ VLSI Design</li>
                            <li style="margin-bottom: 8px;">✓ Thermal Engineering</li>
                            <li style="margin-bottom: 8px;">✓ Structural Engineering</li>
                        </ul>
                    </div>
                    <div>
                        <h3 style="color: #003366; margin-bottom: 10px;">Diploma Programs</h3>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 8px;">✓ Computer Science</li>
                            <li style="margin-bottom: 8px;">✓ Mechanical</li>
                            <li style="margin-bottom: 8px;">✓ Civil</li>
                            <li style="margin-bottom: 8px;">✓ Electrical</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Important Info -->
        <div>
            <div style="background: #f9f9f9; padding: 30px; border-radius: 10px; margin-bottom: 20px;">
                <h2 style="color: #003366; margin-bottom: 20px;">📅 Important Dates</h2>
                <table style="width: 100%;">
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px 0;"><strong>Application Start</strong></td>
                        <td style="padding: 10px 0;">March 1, <?php echo $current_year; ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px 0;"><strong>Last Date to Apply</strong></td>
                        <td style="padding: 10px 0;">June 30, <?php echo $current_year; ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px 0;"><strong>Entrance Exam</strong></td>
                        <td style="padding: 10px 0;">July 15, <?php echo $current_year; ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px 0;"><strong>Result Declaration</strong></td>
                        <td style="padding: 10px 0;">July 30, <?php echo $current_year; ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0;"><strong>Classes Begin</strong></td>
                        <td style="padding: 10px 0;">August 15, <?php echo $current_year; ?></td>
                    </tr>
                </table>
            </div>

            <div style="background: #f0f8ff; padding: 20px; border-radius: 10px;">
                <h3 style="color: #003366; margin-bottom: 10px;">📞 Admission Helpline</h3>
                <p><strong>Phone:</strong> +91 1234567890</p>
                <p><strong>Email:</strong> admissions@<?php echo strtolower(str_replace(' ', '', $college_name)); ?>.edu</p>
                <p><strong>Timing:</strong> Mon-Fri, 9:00 AM - 5:00 PM</p>
            </div>
        </div>
    </div>

    <!-- Eligibility Criteria -->
    <div style="background: #f9f9f9; padding: 30px; border-radius: 10px; margin-bottom: 40px;">
        <h2 style="color: #003366; margin-bottom: 20px;">📋 Eligibility Criteria</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div>
                <h3 style="color: #003366; margin-bottom: 10px;">B.Tech Programs</h3>
                <ul style="list-style-position: inside;">
                    <li>10+2 with Physics, Chemistry, Mathematics</li>
                    <li>Minimum 50% marks (45% for reserved categories)</li>
                    <li>Valid score in state/national entrance exam</li>
                </ul>
            </div>
            <div>
                <h3 style="color: #003366; margin-bottom: 10px;">M.Tech Programs</h3>
                <ul style="list-style-position: inside;">
                    <li>B.Tech/BE in relevant branch</li>
                    <li>Minimum 55% marks (50% for reserved categories)</li>
                    <li>Valid GATE score preferred</li>
                </ul>
            </div>
            <div>
                <h3 style="color: #003366; margin-bottom: 10px;">Diploma Programs</h3>
                <ul style="list-style-position: inside;">
                    <li>10th pass with Science and Mathematics</li>
                    <li>Minimum 45% marks (40% for reserved categories)</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Documents Required -->
    <div style="background: #f9f9f9; padding: 30px; border-radius: 10px; margin-bottom: 40px;">
        <h2 style="color: #003366; margin-bottom: 20px;">📄 Documents Required</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5em;">📄</span>
                <span>10th Mark Sheet</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5em;">📄</span>
                <span>12th Mark Sheet</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5em;">📜</span>
                <span>Transfer Certificate</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5em;">📋</span>
                <span>Character Certificate</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5em;">🖼️</span>
                <span>Passport Size Photos (6 copies)</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5em;">🆔</span>
                <span>ID Proof (Aadhar/PAN)</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5em;">🏫</span>
                <span>Caste Certificate (if applicable)</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.5em;">💳</span>
                <span>Income Certificate (if applicable)</span>
            </div>
        </div>
    </div>

    <!-- Fee Structure -->
    <div style="background: #f9f9f9; padding: 30px; border-radius: 10px; margin-bottom: 40px;">
        <h2 style="color: #003366; margin-bottom: 20px;">💰 Fee Structure (Per Annum)</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #003366; color: white;">
                        <th style="padding: 12px; text-align: left;">Program</th>
                        <th style="padding: 12px; text-align: left;">Tuition Fee</th>
                        <th style="padding: 12px; text-align: left;">Development Fee</th>
                        <th style="padding: 12px; text-align: left;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px;">B.Tech</td>
                        <td style="padding: 10px;">₹85,000</td>
                        <td style="padding: 10px;">₹15,000</td>
                        <td style="padding: 10px;"><strong>₹1,00,000</strong></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px;">M.Tech</td>
                        <td style="padding: 10px;">₹70,000</td>
                        <td style="padding: 10px;">₹10,000</td>
                        <td style="padding: 10px;"><strong>₹80,000</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px;">Diploma</td>
                        <td style="padding: 10px;">₹40,000</td>
                        <td style="padding: 10px;">₹5,000</td>
                        <td style="padding: 10px;"><strong>₹45,000</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p style="margin-top: 15px; font-size: 0.9em; color: #666;">* Scholarships available for meritorious and economically weaker students</p>
    </div>

    <!-- Scholarship Section -->
    <div style="background: linear-gradient(135deg, #ffd700, #ffed4e); padding: 40px; border-radius: 10px; margin-bottom: 40px; text-align: center;">
        <h2 style="color: #003366; margin-bottom: 20px;">🎓 Scholarship Opportunities</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <h3 style="color: #003366;">Merit Scholarship</h3>
                <p>100% tuition fee waiver for top 5% students</p>
            </div>
            <div>
                <h3 style="color: #003366;">Sports Quota</h3>
                <p>50% fee concession for national level players</p>
            </div>
            <div>
                <h3 style="color: #003366;">Economic Weaker</h3>
                <p>Need-based scholarships up to 75%</p>
            </div>
        </div>
    </div>

    <!-- CTA Buttons -->
    <div style="text-align: center; margin: 40px 0;">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="btn" style="margin-right: 10px;">Go to Dashboard</a>
            <a href="register.php" class="btn" style="background: #28a745;">Apply for Admission</a>
        <?php else: ?>
            <a href="register.php" class="btn" style="margin-right: 10px;">Register to Apply</a>
            <a href="login.php" class="btn" style="background: #28a745;">Login</a>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
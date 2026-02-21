<?php
// library.php - Library information page
require_once 'config.php';
$pageTitle = 'Library';
include 'header.php';

// Library statistics data
$library_stats = [
    'books' => '50,000+',
    'journals' => '200+',
    'eresources' => '100+',
    'seating' => '500+'
];

// Library sections
$sections = [
    'reading' => [
        'title' => '📖 Main Reading Hall',
        'icon' => '📚',
        'features' => [
            'Reference books and textbooks',
            'Silent study area',
            'Wi-Fi enabled',
            'Individual study carrels',
            'Book borrowing counter'
        ]
    ],
    'digital' => [
        'title' => '💻 Digital Library',
        'icon' => '🖥️',
        'features' => [
            '50 computer terminals',
            'E-journals and databases',
            'Online research tools',
            'Printing and scanning',
            'Multimedia resources'
        ]
    ],
    'periodical' => [
        'title' => '📰 Periodical Section',
        'icon' => '📑',
        'features' => [
            'National and international journals',
            'Magazines and newspapers',
            'Current awareness service',
            'Back volumes archive'
        ]
    ],
    'reference' => [
        'title' => '📕 Reference Section',
        'icon' => '📘',
        'features' => [
            'Encyclopedias and dictionaries',
            'Theses and dissertations',
            'Rare books collection',
            'Competitive exam materials'
        ]
    ]
];

// Library timing
$library_timing = [
    'weekday' => '8:00 AM - 10:00 PM',
    'weekend' => '9:00 AM - 5:00 PM',
    'holiday' => '10:00 AM - 4:00 PM',
    'special' => '24x7 reading room available for students'
];

// E-resources
$eresources = [
    'IEEE Journals',
    'SpringerLink',
    'ScienceDirect',
    'JSTOR',
    'ProQuest',
    'Delnet',
    'NDL India',
    'SWAYAM'
];
?>

<div class="container">
    <!-- Header with animation -->
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="color: #003366; font-size: 2.5em; margin-bottom: 10px;">📚 Central Library</h1>
        <p style="color: #666; font-size: 1.1em;">The Knowledge Hub of <?php echo $college_name; ?></p>
        <div style="width: 100px; height: 3px; background: #003366; margin: 20px auto;"></div>
    </div>

    <!-- Library Statistics -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: linear-gradient(135deg, #f0f8ff, #e6f3ff); padding: 30px; text-align: center; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <div style="font-size: 3rem; color: #003366; margin-bottom: 10px;">📚</div>
            <div style="font-size: 2.5rem; font-weight: bold; color: #003366;"><?php echo $library_stats['books']; ?></div>
            <p style="color: #666;">Books</p>
        </div>
        <div style="background: linear-gradient(135deg, #f0f8ff, #e6f3ff); padding: 30px; text-align: center; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <div style="font-size: 3rem; color: #003366; margin-bottom: 10px;">📑</div>
            <div style="font-size: 2.5rem; font-weight: bold; color: #003366;"><?php echo $library_stats['journals']; ?></div>
            <p style="color: #666;">Journals</p>
        </div>
        <div style="background: linear-gradient(135deg, #f0f8ff, #e6f3ff); padding: 30px; text-align: center; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <div style="font-size: 3rem; color: #003366; margin-bottom: 10px;">💻</div>
            <div style="font-size: 2.5rem; font-weight: bold; color: #003366;"><?php echo $library_stats['eresources']; ?></div>
            <p style="color: #666;">E-Resources</p>
        </div>
        <div style="background: linear-gradient(135deg, #f0f8ff, #e6f3ff); padding: 30px; text-align: center; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <div style="font-size: 3rem; color: #003366; margin-bottom: 10px;">🪑</div>
            <div style="font-size: 2.5rem; font-weight: bold; color: #003366;"><?php echo $library_stats['seating']; ?></div>
            <p style="color: #666;">Seating Capacity</p>
        </div>
    </div>

    <!-- Library Sections -->
    <h2 style="color: #003366; margin: 40px 0 20px;">Library Sections</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 40px;">
        <?php foreach ($sections as $section): ?>
        <div style="background: #f9f9f9; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: transform 0.3s; hover:transform: translateY(-5px);">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                <span style="font-size: 2em;"><?php echo $section['icon']; ?></span>
                <h3 style="color: #003366; margin: 0;"><?php echo $section['title']; ?></h3>
            </div>
            <ul style="list-style: none; padding: 0;">
                <?php foreach ($section['features'] as $feature): ?>
                <li style="margin-bottom: 10px; padding-left: 25px; position: relative;">
                    <span style="color: #003366; position: absolute; left: 0;">✓</span>
                    <?php echo $feature; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Library Timing -->
    <div style="background: linear-gradient(135deg, #e8f4f8, #d4e8f0); padding: 40px; border-radius: 10px; text-align: center; margin-bottom: 40px;">
        <h2 style="color: #003366; margin-bottom: 30px;">⏰ Library Timings</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <div style="font-size: 2em; color: #003366;">📅</div>
                <p><strong>Monday - Friday</strong></p>
                <p style="color: #003366; font-size: 1.2em;"><?php echo $library_timing['weekday']; ?></p>
            </div>
            <div>
                <div style="font-size: 2em; color: #003366;">📆</div>
                <p><strong>Saturday - Sunday</strong></p>
                <p style="color: #003366; font-size: 1.2em;"><?php echo $library_timing['weekend']; ?></p>
            </div>
            <div>
                <div style="font-size: 2em; color: #003366;">🎉</div>
                <p><strong>Holidays</strong></p>
                <p style="color: #003366; font-size: 1.2em;"><?php echo $library_timing['holiday']; ?></p>
            </div>
        </div>
        <p style="margin-top: 30px; background: #003366; color: white; padding: 15px; border-radius: 5px; display: inline-block;">
            ✨ <?php echo $library_timing['special']; ?> ✨
        </p>
    </div>

    <!-- E-Resources Section -->
    <h2 style="color: #003366; margin: 40px 0 20px;">🔗 Digital Resources</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 40px;">
        <?php foreach ($eresources as $resource): ?>
        <div style="background: #f0f8ff; padding: 15px; text-align: center; border-radius: 5px; border-left: 3px solid #003366;">
            <?php echo $resource; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Library Rules -->
    <div style="background: #f9f9f9; padding: 30px; border-radius: 10px; margin-bottom: 40px;">
        <h2 style="color: #003366; margin-bottom: 20px;">📋 Library Rules</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <ul style="list-style: none;">
                <li style="margin-bottom: 10px;">🔵 Silent study zone - No talking</li>
                <li style="margin-bottom: 10px;">🔵 Mobile phones on silent mode</li>
                <li style="margin-bottom: 10px;">🔵 Books can be issued for 14 days</li>
                <li style="margin-bottom: 10px;">🔵 Late fee: ₹5 per day</li>
            </ul>
            <ul style="list-style: none;">
                <li style="margin-bottom: 10px;">🟢 Library card must be carried</li>
                <li style="margin-bottom: 10px;">🟢 Reference books cannot be issued</li>
                <li style="margin-bottom: 10px;">🟢 Maximum 3 books at a time</li>
                <li style="margin-bottom: 10px;">🟢 Renewal allowed once</li>
            </ul>
        </div>
    </div>

    <!-- Librarian Message -->
    <div style="background: #003366; color: white; padding: 30px; border-radius: 10px; margin-bottom: 40px; text-align: center;">
        <div style="font-size: 3em; margin-bottom: 10px;">👩‍🏫</div>
        <h3 style="color: white; margin-bottom: 10px;">Message from Librarian</h3>
        <p style="max-width: 600px; margin: 0 auto;">"The library is not just a building full of books, but a gateway to knowledge and imagination. We welcome all students to make the most of our resources."</p>
        <p style="margin-top: 15px;">- Dr. S. Reddy, Chief Librarian</p>
    </div>

    <!-- Contact Information -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px;">
        <div style="background: #f0f8ff; padding: 20px; border-radius: 10px;">
            <h3 style="color: #003366; margin-bottom: 10px;">📞 Contact Library</h3>
            <p><strong>Phone:</strong> +91 1234567890</p>
            <p><strong>Email:</strong> library@pec.edu</p>
            <p><strong>Librarian:</strong> Dr. S. Reddy</p>
        </div>
        <div style="background: #f0f8ff; padding: 20px; border-radius: 10px;">
            <h3 style="color: #003366; margin-bottom: 10px;">📍 Location</h3>
            <p>Central Library Building, 2nd Floor</p>
            <p>Main Campus, Near Admin Block</p>
            <p><a href="#" style="color: #003366;">View on Map →</a></p>
        </div>
    </div>

    <!-- Online Resources Access -->
    <?php if (isset($_SESSION['user_id'])): ?>
    <div style="text-align: center; margin: 40px 0;">
        <a href="#" class="btn" style="margin-right: 10px;">🔍 Search Catalog</a>
        <a href="#" class="btn" style="background: #28a745;">📱 Access E-Resources</a>
        <a href="#" class="btn" style="background: #ffc107; color: #003366;">📖 My Account</a>
    </div>
    <?php else: ?>
    <div style="text-align: center; margin: 40px 0; background: #f8f9fa; padding: 30px; border-radius: 10px;">
        <p style="margin-bottom: 20px;">Login to access online resources and library services</p>
        <a href="login.php" class="btn" style="margin-right: 10px;">Login</a>
        <a href="register.php" class="btn" style="background: #28a745;">Register</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
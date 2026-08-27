<?php
require 'config.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Database Setup - Tuition Timeline</title>
    <link href='https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap' rel='stylesheet'>
    <style>
        body { font-family: 'Outfit', sans-serif; background: #0f172a; color: #f8fafc; padding: 40px 20px; }
        .container { max-width: 700px; margin: 0 auto; background: #1e293b; padding: 30px; border-radius: 16px; border: 1px solid #334155; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
        h2 { color: #38bdf8; margin-top: 0; }
        .step { margin: 12px 0; font-size: 1rem; }
        .success { color: #4ade80; }
        .error { color: #f87171; }
        .btn { display: inline-block; padding: 10px 20px; background: #38bdf8; color: #0f172a; text-decoration: none; border-radius: 8px; font-weight: 600; margin-right: 10px; margin-top: 20px; transition: 0.2s; }
        .btn:hover { background: #0ea5e9; }
        .btn-outline { background: transparent; border: 1px solid #475569; color: #f8fafc; }
        .btn-outline:hover { background: #334155; }
        hr { border: 0; border-top: 1px solid #334155; margin: 20px 0; }
        code { background: #0f172a; padding: 2px 6px; border-radius: 4px; color: #f472b6; }
    </style>
</head>
<body>
<div class='container'>
<h2>Tuition Timeline Database Initialization</h2>
<hr>";

// Ensure database exists
$conn->query("CREATE DATABASE IF NOT EXISTS `$db_name` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($db_name);

// 1. Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($sql) === TRUE) {
    echo "<div class='step success'>✓ Table 'users' initialized.</div>";
} else {
    echo "<div class='step error'>❌ Error creating users table: " . $conn->error . "</div>";
}

// 2. Create timeline table
$sql = "CREATE TABLE IF NOT EXISTS timeline (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tuition_date DATE NOT NULL,
    subject VARCHAR(100) NOT NULL,
    class_type VARCHAR(20) DEFAULT 'Theory',
    notes_link VARCHAR(255) DEFAULT NULL,
    practical_link VARCHAR(255) DEFAULT NULL,
    description TEXT NOT NULL,
    note TEXT DEFAULT NULL,
    keywords TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($sql) === TRUE) {
    echo "<div class='step success'>✓ Table 'timeline' initialized.</div>";
} else {
    echo "<div class='step error'>❌ Error creating timeline table: " . $conn->error . "</div>";
}

// 3. Create settings table
$sql = "CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($sql) === TRUE) {
    echo "<div class='step success'>✓ Table 'settings' initialized.</div>";
    
    // Insert default subjects
    $defaults = [
        'subject_1' => '8085 Microprocessor',
        'subject_2' => 'C Programming & DSA',
        'subject_3' => 'Database Management',
        'subject_4' => 'Theory of Computation',
        'gemini_api_key' => ''
    ];
    foreach ($defaults as $key => $value) {
        $stmt = $conn->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->bind_param("ss", $key, $value);
        $stmt->execute();
        $stmt->close();
    }
} else {
    echo "<div class='step error'>❌ Error creating settings table: " . $conn->error . "</div>";
}

// 4. Create profiles table
$sql = "CREATE TABLE IF NOT EXISTS profiles (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role ENUM('teacher', 'student') NOT NULL DEFAULT 'student',
    name VARCHAR(100) NOT NULL,
    designation_or_batch VARCHAR(150) NOT NULL,
    subject_or_target VARCHAR(150) NOT NULL,
    bio TEXT,
    emoji VARCHAR(20) DEFAULT '🎓',
    image_url VARCHAR(255),
    badge VARCHAR(100),
    skills_or_achievements VARCHAR(255),
    email VARCHAR(100),
    phone_or_social VARCHAR(100),
    attendance_pct INT DEFAULT 95,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($sql) === TRUE) {
    echo "<div class='step success'>✓ Table 'profiles' initialized.</div>";
} else {
    echo "<div class='step error'>❌ Error creating profiles table: " . $conn->error . "</div>";
}

// 5. Create AI knowledge table
$sql = "CREATE TABLE IF NOT EXISTS ai_knowledge (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    category VARCHAR(50) DEFAULT 'General',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($sql) === TRUE) {
    echo "<div class='step success'>✓ Table 'ai_knowledge' initialized.</div>";
} else {
    echo "<div class='step error'>❌ Error creating ai_knowledge table: " . $conn->error . "</div>";
}

// 6. Create AI interactions table
$sql = "CREATE TABLE IF NOT EXISTS ai_interactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_query TEXT NOT NULL,
    bot_response TEXT NOT NULL,
    is_helpful TINYINT DEFAULT NULL,
    admin_correction TEXT DEFAULT NULL,
    admin_approved TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($sql) === TRUE) {
    echo "<div class='step success'>✓ Table 'ai_interactions' initialized.</div>";
} else {
    echo "<div class='step error'>❌ Error creating ai_interactions table: " . $conn->error . "</div>";
}

// Seed default Admin User
$check_admin = $conn->query("SELECT id FROM users WHERE username='admin'");
if ($check_admin && $check_admin->num_rows == 0) {
    $hashed_password = password_hash("admin123", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password) VALUES ('admin', '$hashed_password')");
    echo "<div class='step success'>✓ Default Admin created: Username: <code>admin</code> | Password: <code>admin123</code></div>";
} else {
    echo "<div class='step success'>✓ Admin user already verified.</div>";
}

// Seed sample profiles if empty
$check_p = $conn->query("SELECT COUNT(*) as cnt FROM profiles");
$p_row = $check_p ? $check_p->fetch_assoc() : ['cnt' => 0];
if ($p_row['cnt'] == 0) {
    $conn->query("INSERT INTO profiles (role, name, designation_or_batch, subject_or_target, bio, emoji, badge, skills_or_achievements, email, phone_or_social, attendance_pct, display_order) VALUES
    ('teacher', 'BKP Sir', 'Lead CS & Microprocessor Educator', '8085 Architecture, C, C++, Data Structures', 'Passionate computer science mentor with 10+ years of teaching experience. Specializing in 8085 Microprocessor assembly, hardware interfacing, and core programming paradigms.', '👨‍🏫', 'Founder & Master Instructor', '8085 Microprocessor, C, C++, DBMS, System Architecture', 'bkpsir@tuition.edu', '+91 98765 43210', 100, 1),
    ('teacher', 'Assistant Faculty', 'Senior Technical Mentor', 'Database Systems & Networking', 'Expert in SQL database design and network fundamentals. Guiding students with hands-on coding and lab demonstrations.', '💻', 'Database Specialist', 'MySQL, Computer Networks, Linux, Lab Demonstrations', 'tech@tuition.edu', 'tech_mentor', 100, 2),
    ('student', 'Rahul Sharma', 'Batch 2025-26 (Sem 4)', 'B.Tech CS / WBUT', 'Top performing student scoring 98% in Microprocessor assembly lab exams. Solved 100+ 8085 programming challenges!', '⚡', 'Star Student 🌟', '98% in Assembly Lab, 8085 Master, 1st Rank in Quiz', 'rahul@student.edu', '@rahul_cs', 98, 1),
    ('student', 'Priya Roy', 'Batch 2025-26 (Sem 4)', 'BCA / Computer Applications', 'Dedicated learner with outstanding performance in Database Management Systems and algorithm optimizations.', '🌟', 'Top Ranker 🏆', 'DBMS Topper, Perfect Attendance, Project Excellence', 'priya@student.edu', '@priya_roy', 96, 2)");
    echo "<div class='step success'>✓ Default Teacher and Student showcase profiles seeded.</div>";
}

// Seed sample timeline data if empty
$check_t = $conn->query("SELECT COUNT(*) as cnt FROM timeline");
$t_row = $check_t ? $check_t->fetch_assoc() : ['cnt' => 0];
if ($t_row['cnt'] == 0) {
    $conn->query("INSERT INTO timeline (tuition_date, subject, class_type, notes_link, practical_link, description, note, keywords) VALUES
    (CURDATE(), '8085 Microprocessor', 'Theory', 'https://drive.google.com', '', 'Pin configuration, Demultiplexing of Address/Data Bus (AD0-AD7) using 74LS373 latch and ALE signal.', 'Revise bus timing diagram for next quiz.', '8085, ALE, Demultiplexing, Latch, Bus Timing'),
    (DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'C Programming & DSA', 'Practical', 'https://github.com', 'https://onlinegdb.com', 'Implementation of Singly and Doubly Linked List with insertion, deletion, and reverse operations.', 'Practical assignment submitted by batch.', 'Linked List, Pointers, Memory Allocation, C'),
    (DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Database Management', 'Theory', 'https://drive.google.com', '', 'Relational Algebra operations: Selection, Projection, Cartesian Product, Join, and Division with SQL mapping.', 'Complete exercises 4.1 to 4.5.', 'DBMS, Relational Algebra, SQL, Joins'),
    (DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'Theory of Computation', 'Theory', 'https://drive.google.com', '', 'Deterministic Finite Automata (DFA) construction for string ending with 01 and substring containing 101.', 'Practice state minimization techniques.', 'TOC, DFA, Automata, State Diagram')");
    echo "<div class='step success'>✓ Sample Timeline entries seeded.</div>";
}

// Seed sample AI Knowledge if empty
$check_k = $conn->query("SELECT COUNT(*) as cnt FROM ai_knowledge");
$k_row = $check_k ? $check_k->fetch_assoc() : ['cnt' => 0];
if ($k_row['cnt'] == 0) {
    $conn->query("INSERT INTO ai_knowledge (question, answer, category) VALUES
    ('When are the tuition classes held?', 'Tuition classes are held on scheduled weekdays and weekend batches as posted in the tuition timeline announcements.', 'Schedule'),
    ('Where can I download class notes and code files?', 'Every session on the timeline has a direct download link for lecture notes and practical code snippets.', 'Materials'),
    ('How can I contact BKP Sir for doubt clearing?', 'You can reach out during batch doubt sessions or contact via email at bkpsir@tuition.edu or the registered batch phone group.', 'Contact')");
    echo "<div class='step success'>✓ Default AI Knowledge FAQ entries seeded.</div>";
}

echo "<hr>
<p style='color:#94a3b8;'>Database setup completed successfully! You can now start using the application.</p>
<a href='index.php' class='btn'>View Live Timeline</a>
<a href='login.php' class='btn btn-outline'>Admin Login</a>
</div>
</body>
</html>";

$conn->close();
?>

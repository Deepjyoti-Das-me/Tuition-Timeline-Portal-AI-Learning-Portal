<?php
require 'config.php';

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save_settings') {
    for ($i=1; $i<=4; $i++) {
        $val = $conn->real_escape_string($_POST['subject_'.$i]);
        $conn->query("UPDATE settings SET setting_value='$val' WHERE setting_key='subject_$i'");
    }
    header("Location: admin.php?success=settings_saved");
    exit();
}

// Fetch Settings
$subjects = [];
$res = $conn->query("SELECT * FROM settings");
if ($res) {
    while($row = $res->fetch_assoc()) {
        $subjects[$row['setting_key']] = $row['setting_value'];
    }
}
$sub1 = $subjects['subject_1'] ?? 'Subject 1';
$sub2 = $subjects['subject_2'] ?? 'Subject 2';
$sub3 = $subjects['subject_3'] ?? 'Subject 3';
$sub4 = $subjects['subject_4'] ?? 'Subject 4';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify Subjects - Tuition Timeline</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body class="admin-body">
    <nav class="admin-nav glass-panel">
        <div class="nav-brand">
            <i class='bx bx-book-reader'></i> Tuition Manager
        </div>
        <div class="nav-links">
            <a href="admin.php" class="nav-link"><i class='bx bx-arrow-back'></i> Back to Dashboard</a>
        </div>
    </nav>

    <div class="admin-container">
        <div class="admin-card glass-panel" style="max-width: 500px; margin: 0 auto;">
            <div class="card-header">
                <h3><i class='bx bx-cog'></i> Subject Settings</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="modify_subjects.php">
                    <input type="hidden" name="action" value="save_settings">
                    
                    <div class="form-group">
                        <label>Subject 1 Name</label>
                        <input type="text" name="subject_1" value="<?php echo htmlspecialchars($sub1); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Subject 2 Name</label>
                        <input type="text" name="subject_2" value="<?php echo htmlspecialchars($sub2); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Subject 3 Name</label>
                        <input type="text" name="subject_3" value="<?php echo htmlspecialchars($sub3); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Subject 4 Name</label>
                        <input type="text" name="subject_4" value="<?php echo htmlspecialchars($sub4); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block"><i class='bx bx-check-double'></i> Update Subjects</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

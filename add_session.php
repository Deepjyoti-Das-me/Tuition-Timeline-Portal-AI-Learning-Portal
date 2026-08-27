<?php
require 'config.php';

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Handle Add/Edit actions securely
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $date = $conn->real_escape_string($_POST['tuition_date']);
        $subject = $conn->real_escape_string($_POST['subject']);
        $class_type = $conn->real_escape_string($_POST['class_type']);
        $link = $conn->real_escape_string($_POST['notes_link']);
        $prac_link = $conn->real_escape_string($_POST['practical_link']);
        $desc = $conn->real_escape_string($_POST['description']);
        $note = $conn->real_escape_string($_POST['note']);

        $stmt = $conn->prepare("INSERT INTO timeline (tuition_date, subject, class_type, notes_link, practical_link, description, note) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Database Error (Insert): " . $conn->error . " <br><br><b>Hint:</b> Please make sure you have run init_db.php or imported database.sql.");
        }
        $stmt->bind_param("sssssss", $date, $subject, $class_type, $link, $prac_link, $desc, $note);
        $stmt->execute();
        $stmt->close();
        
        header("Location: admin.php?success=added");
        exit();
    } elseif ($_POST['action'] == 'edit') {
        $id = (int)$_POST['id'];
        $date = $conn->real_escape_string($_POST['tuition_date']);
        $subject = $conn->real_escape_string($_POST['subject']);
        $class_type = $conn->real_escape_string($_POST['class_type']);
        $link = $conn->real_escape_string($_POST['notes_link']);
        $prac_link = $conn->real_escape_string($_POST['practical_link']);
        $desc = $conn->real_escape_string($_POST['description']);
        $note = $conn->real_escape_string($_POST['note']);

        $stmt = $conn->prepare("UPDATE timeline SET tuition_date=?, subject=?, class_type=?, notes_link=?, practical_link=?, description=?, note=? WHERE id=?");
        if (!$stmt) {
            die("Database Error (Update): " . $conn->error . " <br><br><b>Hint:</b> Please make sure you have run init_db.php or imported database.sql.");
        }
        $stmt->bind_param("sssssssi", $date, $subject, $class_type, $link, $prac_link, $desc, $note, $id);
        $stmt->execute();
        $stmt->close();
        
        header("Location: admin.php?success=updated");
        exit();
    }
}

$edit_entry = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM timeline WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $edit_entry = $res->fetch_assoc();
    }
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
    <title><?php echo $edit_entry ? 'Edit Session' : 'Add New Session'; ?> - Tuition Timeline</title>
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
        <div class="admin-card glass-panel" style="max-width: 600px; margin: 0 auto;">
            <div class="card-header">
                <h3><i class='bx bx-<?php echo $edit_entry ? "edit" : "plus-circle"; ?>'></i> <?php echo $edit_entry ? 'Edit Session' : 'Add New Session'; ?></h3>
            </div>
            <div class="card-body">
                <form method="POST" action="add_session.php">
                    <input type="hidden" name="action" value="<?php echo $edit_entry ? 'edit' : 'add'; ?>">
                    <?php if($edit_entry): ?><input type="hidden" name="id" value="<?php echo $edit_entry['id']; ?>"><?php endif; ?>
                    
                    <div class="form-group">
                        <label for="tuition_date">Session Date <span>*</span></label>
                        <input type="date" id="tuition_date" name="tuition_date" value="<?php echo $edit_entry ? htmlspecialchars($edit_entry['tuition_date']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject <span>*</span></label>
                        <select id="subject" name="subject" required>
                            <option value="" disabled <?php echo !$edit_entry ? 'selected' : ''; ?>>Select a subject</option>
                            <option value="<?php echo htmlspecialchars($sub1); ?>" <?php echo ($edit_entry && $edit_entry['subject'] == $sub1) ? 'selected' : ''; ?>><?php echo htmlspecialchars($sub1); ?></option>
                            <option value="<?php echo htmlspecialchars($sub2); ?>" <?php echo ($edit_entry && $edit_entry['subject'] == $sub2) ? 'selected' : ''; ?>><?php echo htmlspecialchars($sub2); ?></option>
                            <option value="<?php echo htmlspecialchars($sub3); ?>" <?php echo ($edit_entry && $edit_entry['subject'] == $sub3) ? 'selected' : ''; ?>><?php echo htmlspecialchars($sub3); ?></option>
                            <option value="<?php echo htmlspecialchars($sub4); ?>" <?php echo ($edit_entry && $edit_entry['subject'] == $sub4) ? 'selected' : ''; ?>><?php echo htmlspecialchars($sub4); ?></option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="class_type">Type of Class <span>*</span></label>
                        <select id="class_type" name="class_type" required>
                            <option value="Theory" <?php echo (!$edit_entry || $edit_entry['class_type'] == 'Theory') ? 'selected' : ''; ?>>Theory</option>
                            <option value="Practical" <?php echo ($edit_entry && $edit_entry['class_type'] == 'Practical') ? 'selected' : ''; ?>>Practical</option>
                            <option value="Theory + Practical" <?php echo ($edit_entry && $edit_entry['class_type'] == 'Theory + Practical') ? 'selected' : ''; ?>>Theory + Practical</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes_link">Notes / Drive Link</label>
                        <input type="url" id="notes_link" name="notes_link" placeholder="https://drive.google.com/..." value="<?php echo $edit_entry ? htmlspecialchars($edit_entry['notes_link']) : ''; ?>">
                    </div>

                    <div class="form-group" id="practical-link-group" style="display: none;">
                        <label for="practical_link">Practical Link</label>
                        <input type="url" id="practical_link" name="practical_link" placeholder="Practical Material Link..." value="<?php echo $edit_entry ? htmlspecialchars($edit_entry['practical_link'] ?? '') : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Topic Description</label>
                        <textarea id="description" name="description" rows="2" placeholder="Main topic covered..."><?php echo $edit_entry ? htmlspecialchars($edit_entry['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="note">Note (Optional)</label>
                        <textarea id="note" name="note" rows="2" placeholder="Any additional notes for the sheet..."><?php echo $edit_entry ? htmlspecialchars($edit_entry['note'] ?? '') : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block"><i class='bx bx-save'></i> <?php echo $edit_entry ? 'Update Session' : 'Save Session'; ?></button>
                    <?php if($edit_entry): ?>
                        <a href="admin.php" class="btn btn-outline btn-block" style="margin-top: 10px; text-align: center;">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const classTypeSelect = document.getElementById('class_type');
        const practicalLinkGroup = document.getElementById('practical-link-group');

        function togglePracticalLink() {
            if (classTypeSelect.value === 'Practical' || classTypeSelect.value === 'Theory + Practical') {
                practicalLinkGroup.style.display = 'block';
            } else {
                practicalLinkGroup.style.display = 'none';
            }
        }

        // Run on load
        togglePracticalLink();

        // Run on change
        classTypeSelect.addEventListener('change', togglePracticalLink);
    });
</script>
</html>

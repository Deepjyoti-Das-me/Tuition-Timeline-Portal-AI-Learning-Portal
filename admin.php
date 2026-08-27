<?php
require 'config.php';

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM timeline WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?success=deleted");
    exit();
}

// Fetch existing entries
$entries = $conn->query("SELECT * FROM timeline ORDER BY tuition_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Tuition Timeline</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Boxicons for icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body class="admin-body">
    <nav class="admin-nav glass-panel">
        <div class="nav-brand">
            <i class='bx bx-book-reader'></i> Tuition Manager
        </div>
        <div class="nav-links">
            <a href="index.php" class="nav-link" target="_blank"><i class='bx bx-link-external'></i> View Live</a>
            <a href="logout.php" class="btn btn-outline"><i class='bx bx-log-out'></i> Logout</a>
        </div>
    </nav>

    <div class="admin-container">
        <?php if(isset($_GET['success'])): ?>
            <div class="alert success glass-panel animate-fade-in">
                <i class='bx bx-check-circle'></i> 
                <?php 
                    if ($_GET['success'] == 'added') echo 'Entry successfully added!';
                    elseif ($_GET['success'] == 'updated') echo 'Entry successfully updated!';
                    elseif ($_GET['success'] == 'settings_saved') echo 'Subject settings successfully updated!';
                    else echo 'Entry successfully deleted!'; 
                ?>
            </div>
        <?php endif; ?>

        <div style="display: flex; gap: 15px; margin-bottom: 25px; flex-wrap: wrap;">
            <a href="add_session.php" class="btn btn-primary"><i class='bx bx-plus-circle'></i> Add Session / Note</a>
            <a href="manage_profiles.php" class="btn btn-outline" style="border-color: var(--primary); color: #c084fc;"><i class='bx bx-user-pin'></i> Teachers & Student Profiles</a>
            <a href="modify_subjects.php" class="btn btn-outline"><i class='bx bx-cog'></i> Modify Subjects</a>
            <a href="ai_training.php" class="btn btn-outline" style="border-color: var(--secondary); color: var(--secondary);"><i class='bx bx-brain'></i> AI Training Center</a>
        </div>

        <div class="admin-grid" style="grid-template-columns: 1fr;"> <!-- Full width -->
            <!-- Recent Entries List -->
            <div class="admin-card glass-panel">
                <div class="card-header">
                    <h3><i class='bx bx-list-ul'></i> Recent Sessions & Notes</h3>
                </div>
                <div class="card-body table-responsive">
                    <?php if($entries && $entries->num_rows > 0): ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Subject</th>
                                    <th>Type</th>
                                    <th>Note</th>
                                    <th>Links</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $entries->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo date('M d, Y', strtotime($row['tuition_date'])); ?></strong></td>
                                        <td><span class="badge badge-<?php echo strtolower(str_replace(' ', '-', $row['subject'])); ?>"><?php echo htmlspecialchars($row['subject']); ?></span></td>
                                        <td><small><?php echo isset($row['class_type']) ? htmlspecialchars($row['class_type']) : 'Theory'; ?></small></td>
                                        <td><small><?php echo !empty($row['note']) ? htmlspecialchars($row['note']) : '-'; ?></small></td>
                                        <td>
                                            <?php if($row['notes_link']): ?>
                                                <a href="<?php echo htmlspecialchars($row['notes_link']); ?>" target="_blank" class="link-icon" title="View Notes"><i class='bx bx-link'></i></a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="add_session.php?edit=<?php echo $row['id']; ?>" class="btn-icon" title="Edit" style="color:var(--secondary); margin-right:5px;">
                                                <i class='bx bx-edit-alt'></i>
                                            </a>
                                            <a href="admin.php?delete=<?php echo $row['id']; ?>" class="btn-icon delete" onclick="return confirm('Are you sure you want to delete this entry?');" title="Delete">
                                                <i class='bx bx-trash'></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class='bx bx-folder-open'></i>
                            <p>No timeline entries found in the database.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

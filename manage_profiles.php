<?php
require 'config.php';

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$conn->select_db($db_name);

$msg = '';
$error = '';

// Handle Delete Action
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM profiles WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) {
        $msg = "Profile deleted successfully.";
    } else {
        $error = "Failed to delete profile.";
    }
    $stmt->close();
    header("Location: manage_profiles.php?success=" . urlencode($msg));
    exit();
}

// Handle Form Submission (Add / Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $role = $_POST['role'] === 'teacher' ? 'teacher' : 'student';
    $name = trim($_POST['name']);
    $designation_or_batch = trim($_POST['designation_or_batch']);
    $subject_or_target = trim($_POST['subject_or_target']);
    $bio = trim($_POST['bio']);
    $emoji = !empty($_POST['emoji']) ? trim($_POST['emoji']) : ($role === 'teacher' ? '👨‍🏫' : '🎓');
    $image_url = trim($_POST['image_url']);
    $badge = trim($_POST['badge']);
    $skills_or_achievements = trim($_POST['skills_or_achievements']);
    $email = trim($_POST['email']);
    $phone_or_social = trim($_POST['phone_or_social']);
    $attendance_pct = isset($_POST['attendance_pct']) ? (int)$_POST['attendance_pct'] : 95;
    $display_order = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0;

    if (empty($name)) {
        $error = "Name is required.";
    } else {
        if ($id > 0) {
            // Update
            $stmt = $conn->prepare("UPDATE profiles SET role=?, name=?, designation_or_batch=?, subject_or_target=?, bio=?, emoji=?, image_url=?, badge=?, skills_or_achievements=?, email=?, phone_or_social=?, attendance_pct=?, display_order=? WHERE id=?");
            $stmt->bind_param("sssssssssssiii", $role, $name, $designation_or_batch, $subject_or_target, $bio, $emoji, $image_url, $badge, $skills_or_achievements, $email, $phone_or_social, $attendance_pct, $display_order, $id);
            if ($stmt->execute()) {
                $msg = "Profile updated successfully!";
            } else {
                $error = "Failed to update profile: " . $stmt->error;
            }
            $stmt->close();
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO profiles (role, name, designation_or_batch, subject_or_target, bio, emoji, image_url, badge, skills_or_achievements, email, phone_or_social, attendance_pct, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssssssii", $role, $name, $designation_or_batch, $subject_or_target, $bio, $emoji, $image_url, $badge, $skills_or_achievements, $email, $phone_or_social, $attendance_pct, $display_order);
            if ($stmt->execute()) {
                $msg = "New profile created successfully!";
            } else {
                $error = "Failed to create profile: " . $stmt->error;
            }
            $stmt->close();
        }
        if (empty($error)) {
            header("Location: manage_profiles.php?success=" . urlencode($msg));
            exit();
        }
    }
}

// Fetch edit data if editing
$edit_profile = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM profiles WHERE id=?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $edit_profile = $result->fetch_assoc();
    }
    $stmt->close();
}

// Fetch all profiles
$teachers = $conn->query("SELECT * FROM profiles WHERE role='teacher' ORDER BY display_order ASC, id DESC");
$students = $conn->query("SELECT * FROM profiles WHERE role='student' ORDER BY display_order ASC, id DESC");

if (isset($_GET['success'])) {
    $msg = $_GET['success'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Profiles - Tuition Timeline</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .profile-badge-tag {
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }
        .badge-teacher { background: rgba(139, 92, 246, 0.2); color: #c084fc; border: 1px solid rgba(139, 92, 246, 0.4); }
        .badge-student { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.4); }
        .avatar-thumb {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--glass-border);
        }
    </style>
</head>
<body class="admin-body">
    <nav class="admin-nav glass-panel">
        <div class="nav-brand">
            <i class='bx bx-user-pin' style="color: var(--primary);"></i> Teacher & Student Profiles
        </div>
        <div class="nav-links">
            <a href="admin.php" class="nav-link"><i class='bx bx-arrow-back'></i> Back to Dashboard</a>
            <a href="index.php" class="nav-link" target="_blank"><i class='bx bx-link-external'></i> View Live Site</a>
            <a href="logout.php" class="btn btn-outline sm"><i class='bx bx-log-out'></i> Logout</a>
        </div>
    </nav>

    <div class="admin-container">
        <?php if(!empty($msg)): ?>
            <div class="alert success glass-panel animate-fade-in">
                <i class='bx bx-check-circle'></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>
        
        <?php if(!empty($error)): ?>
            <div class="alert error glass-panel animate-fade-in">
                <i class='bx bx-error-circle'></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="admin-grid" style="grid-template-columns: 420px 1fr;">
            <!-- Form Card -->
            <div class="admin-card glass-panel">
                <div class="card-header">
                    <h3><i class='bx <?php echo $edit_profile ? "bx-edit" : "bx-user-plus"; ?>'></i> <?php echo $edit_profile ? 'Edit Profile' : 'Create Teacher / Student Profile'; ?></h3>
                </div>
                <div class="card-body">
                    <form action="manage_profiles.php" method="POST">
                        <?php if($edit_profile): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_profile['id']; ?>">
                        <?php endif; ?>

                        <div class="form-group">
                            <label>Profile Type <span>*</span></label>
                            <select name="role" required>
                                <option value="teacher" <?php echo ($edit_profile && $edit_profile['role'] === 'teacher') ? 'selected' : ''; ?>>👨‍🏫 Teacher / Faculty</option>
                                <option value="student" <?php echo ($edit_profile && $edit_profile['role'] === 'student') ? 'selected' : ''; ?>>🎓 Student Profile</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Full Name <span>*</span></label>
                            <input type="text" name="name" placeholder="e.g. BKP Sir or Rahul Sharma" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['name']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Designation / Batch <span>*</span></label>
                            <input type="text" name="designation_or_batch" placeholder="e.g. Senior Microprocessor Faculty OR Batch 2025-26" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['designation_or_batch']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Specialization / Target Exam <span>*</span></label>
                            <input type="text" name="subject_or_target" placeholder="e.g. 8085 Assembly & DBMS OR B.Tech CS / WBUT" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['subject_or_target']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Special Badge / Tag (Optional)</label>
                            <input type="text" name="badge" placeholder="e.g. Founder, Star Student 🌟, Top Ranker 🏆" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['badge']) : ''; ?>">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label>Profile Emoji Avatar</label>
                                <input type="text" name="emoji" placeholder="👨‍🏫, 🎓, ⚡, 🚀, 🌟, 💻, 🤖" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['emoji'] ?? '🎓') : '🎓'; ?>">
                            </div>
                            <div class="form-group">
                                <label>Attendance %</label>
                                <input type="number" name="attendance_pct" placeholder="98" min="0" max="100" value="<?php echo $edit_profile ? (int)($edit_profile['attendance_pct'] ?? 95) : 98; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Avatar / Image URL (Optional)</label>
                            <input type="text" name="image_url" placeholder="https://example.com/photo.jpg" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['image_url']) : ''; ?>">
                            <small style="color:var(--text-muted); font-size:0.75rem;">If empty, the emoji avatar above will be displayed.</small>
                        </div>

                        <div class="form-group">
                            <label>Skills / Highlights</label>
                            <input type="text" name="skills_or_achievements" placeholder="e.g. 8085, C, DBMS OR 98% in Microprocessor, 1st Rank" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['skills_or_achievements']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label>About / Bio</label>
                            <textarea name="bio" rows="3" placeholder="Short description or student accomplishment note..."><?php echo $edit_profile ? htmlspecialchars($edit_profile['bio']) : ''; ?></textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label>Email (Optional)</label>
                                <input type="text" name="email" placeholder="email@domain.com" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['email']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label>Social / Contact</label>
                                <input type="text" name="phone_or_social" placeholder="@username or Phone" value="<?php echo $edit_profile ? htmlspecialchars($edit_profile['phone_or_social']) : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Display Order Priority</label>
                            <input type="number" name="display_order" value="<?php echo $edit_profile ? (int)$edit_profile['display_order'] : 1; ?>" min="0">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class='bx <?php echo $edit_profile ? "bx-check-circle" : "bx-save"; ?>'></i> <?php echo $edit_profile ? 'Update Profile' : 'Save Profile'; ?>
                        </button>

                        <?php if($edit_profile): ?>
                            <a href="manage_profiles.php" class="btn btn-outline btn-block" style="margin-top:10px;">Cancel Editing</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Profiles List -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Teachers Section -->
                <div class="admin-card glass-panel">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <h3><i class='bx bx-user-voice' style="color: var(--primary);"></i> Teacher Profiles</h3>
                        <span class="profile-badge-tag badge-teacher"><?php echo $teachers ? $teachers->num_rows : 0; ?> Teachers</span>
                    </div>
                    <div class="card-body table-responsive">
                        <?php if($teachers && $teachers->num_rows > 0): ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Name & Designation</th>
                                        <th>Subject</th>
                                        <th>Badge</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($t = $teachers->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <?php if(!empty($t['image_url'])): ?>
                                                    <img src="<?php echo htmlspecialchars($t['image_url']); ?>" class="avatar-thumb" alt="Avatar">
                                                <?php else: ?>
                                                    <div class="avatar-thumb-emoji" style="font-size: 1.8rem; text-align: center; line-height: 44px; background: rgba(255,255,255,0.05); border-radius: 50%; width: 44px; height: 44px;"><?php echo htmlspecialchars($t['emoji'] ?? '👨‍🏫'); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($t['name']); ?></strong> <small style="color:var(--cyan-glow);">(<?php echo (int)($t['attendance_pct'] ?? 100); ?>% Attd)</small><br>
                                                <small style="color:var(--text-muted);"><?php echo htmlspecialchars($t['designation_or_batch']); ?></small>
                                            </td>
                                            <td><small><?php echo htmlspecialchars($t['subject_or_target']); ?></small></td>
                                            <td>
                                                <?php if(!empty($t['badge'])): ?>
                                                    <span class="profile-badge-tag badge-teacher"><?php echo htmlspecialchars($t['badge']); ?></span>
                                                <?php else: ?>-<?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="manage_profiles.php?edit=<?php echo $t['id']; ?>" class="btn-icon" title="Edit" style="color:var(--secondary); margin-right:8px;"><i class='bx bx-edit-alt'></i></a>
                                                <a href="manage_profiles.php?delete=<?php echo $t['id']; ?>" class="btn-icon delete" onclick="return confirm('Delete this teacher profile?');" title="Delete"><i class='bx bx-trash'></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>No teacher profiles created yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Students Section -->
                <div class="admin-card glass-panel">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <h3><i class='bx bx-id-card' style="color: var(--secondary);"></i> Student Profiles (Showcase)</h3>
                        <span class="profile-badge-tag badge-student"><?php echo $students ? $students->num_rows : 0; ?> Students</span>
                    </div>
                    <div class="card-body table-responsive">
                        <?php if($students && $students->num_rows > 0): ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Photo / Emoji</th>
                                        <th>Name & Batch</th>
                                        <th>Course/Target</th>
                                        <th>Badge / Highlight</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($s = $students->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <?php if(!empty($s['image_url'])): ?>
                                                    <img src="<?php echo htmlspecialchars($s['image_url']); ?>" class="avatar-thumb" alt="Avatar">
                                                <?php else: ?>
                                                    <div class="avatar-thumb-emoji" style="font-size: 1.8rem; text-align: center; line-height: 44px; background: rgba(255,255,255,0.05); border-radius: 50%; width: 44px; height: 44px;"><?php echo htmlspecialchars($s['emoji'] ?? '🎓'); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($s['name']); ?></strong> <small style="color:var(--emerald-glow);">(<?php echo (int)($s['attendance_pct'] ?? 95); ?>% Attd)</small><br>
                                                <small style="color:var(--text-muted);"><?php echo htmlspecialchars($s['designation_or_batch']); ?></small>
                                            </td>
                                            <td><small><?php echo htmlspecialchars($s['subject_or_target']); ?></small></td>
                                            <td>
                                                <?php if(!empty($s['badge'])): ?>
                                                    <span class="profile-badge-tag badge-student"><?php echo htmlspecialchars($s['badge']); ?></span>
                                                <?php else: ?>-<?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="manage_profiles.php?edit=<?php echo $s['id']; ?>" class="btn-icon" title="Edit" style="color:var(--secondary); margin-right:8px;"><i class='bx bx-edit-alt'></i></a>
                                                <a href="manage_profiles.php?delete=<?php echo $s['id']; ?>" class="btn-icon delete" onclick="return confirm('Delete this student profile?');" title="Delete"><i class='bx bx-trash'></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>No student profiles created yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>

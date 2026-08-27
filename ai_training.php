<?php
require 'config.php';

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add_knowledge') {
            $q = $conn->real_escape_string($_POST['question']);
            $a = $conn->real_escape_string($_POST['answer']);
            $conn->query("INSERT INTO ai_knowledge (question, answer) VALUES ('$q', '$a')");
            header("Location: ai_training.php?success=added");
            exit();
        }
        if ($_POST['action'] == 'delete_knowledge') {
            $id = (int)$_POST['id'];
            $conn->query("DELETE FROM ai_knowledge WHERE id=$id");
            header("Location: ai_training.php?success=deleted");
            exit();
        }
        if ($_POST['action'] == 'save_api_key') {
            $key = $conn->real_escape_string($_POST['api_key']);
            // Check if key exists
            $res = $conn->query("SELECT * FROM settings WHERE setting_key='gemini_api_key'");
            if ($res->num_rows > 0) {
                $conn->query("UPDATE settings SET setting_value='$key' WHERE setting_key='gemini_api_key'");
            } else {
                $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES ('gemini_api_key', '$key')");
            }
            header("Location: ai_training.php?success=key_saved");
            exit();
        }
        if ($_POST['action'] == 'approve_feedback') {
            $id = (int)$_POST['id'];
            $correction = $conn->real_escape_string($_POST['correction']);
            $query = $conn->real_escape_string($_POST['user_query']);
            
            // Add to knowledge base
            $conn->query("INSERT INTO ai_knowledge (question, answer) VALUES ('$query', '$correction')");
            // Mark interaction as approved
            $conn->query("UPDATE ai_interactions SET admin_correction='$correction', admin_approved=1 WHERE id=$id");
            
            header("Location: ai_training.php?success=approved");
            exit();
        }
    }
}

// Fetch Data
$knowledge = $conn->query("SELECT * FROM ai_knowledge ORDER BY created_at DESC");
$feedback = $conn->query("SELECT * FROM ai_interactions WHERE is_helpful = 0 AND admin_approved = 0 ORDER BY created_at DESC");
$recent_chats = $conn->query("SELECT * FROM ai_interactions ORDER BY created_at DESC LIMIT 10");

// Fetch API Key
$key_res = $conn->query("SELECT setting_value FROM settings WHERE setting_key='gemini_api_key'");
$api_key = ($key_res && $key_res->num_rows > 0) ? $key_res->fetch_row()[0] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Training Center - BKP Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .ai-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 900px) { .ai-grid { grid-template-columns: 1fr; } }
        .knowledge-item { 
            background: rgba(255,255,255,0.03); 
            border: 1px solid var(--glass-border); 
            padding: 15px; 
            border-radius: 10px; 
            margin-bottom: 15px;
            position: relative;
        }
        .knowledge-item .delete-btn {
            position: absolute; right: 10px; top: 10px; color: #ef4444; border: none; background: none; cursor: pointer;
        }
        .feedback-card { border-left: 4px solid #ef4444; }
        .badge-helpful { background: #10b981; padding: 2px 8px; border-radius: 4px; font-size: 10px; }
        .badge-unhelpful { background: #ef4444; padding: 2px 8px; border-radius: 4px; font-size: 10px; }
    </style>
</head>
<body class="admin-body">
    <nav class="admin-nav glass-panel">
        <div class="nav-brand"><i class='bx bx-brain'></i> AI Training Center</div>
        <div class="nav-links">
            <a href="admin.php" class="nav-link"><i class='bx bx-arrow-back'></i> Admin Dashboard</a>
        </div>
    </nav>

    <div class="admin-container">
        <?php if(isset($_GET['success'])): ?>
            <div class="alert success glass-panel">
                <i class='bx bx-check-circle'></i> Action performed successfully!
            </div>
        <?php endif; ?>

        <!-- API KEY SECTION -->
        <div class="admin-card glass-panel" style="margin-bottom: 30px;">
            <div class="card-header"><h3><i class='bx bxs-key'></i> Gemini API Configuration</h3></div>
            <div class="card-body">
                <form method="POST" style="display: flex; gap: 10px; align-items: flex-end;">
                    <input type="hidden" name="action" value="save_api_key">
                    <div class="form-group" style="flex: 1; margin-bottom: 0;">
                        <label>Gemini API Key</label>
                        <input type="password" name="api_key" value="<?php echo htmlspecialchars($api_key); ?>" placeholder="Enter your API Key here...">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Key</button>
                </form>
                <p style="font-size: 11px; margin-top: 8px; color: var(--text-muted);">Get a free key from <a href="https://aistudio.google.com/app/apikey" target="_blank" style="color: var(--secondary);">Google AI Studio</a>.</p>
            </div>
        </div>

        <div class="ai-grid">
            <!-- MANUAL TRAINING -->
            <div>
                <div class="admin-card glass-panel">
                    <div class="card-header"><h3><i class='bx bx-plus-circle'></i> Add Manual Knowledge</h3></div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="add_knowledge">
                            <div class="form-group">
                                <label>Common Question / Fact</label>
                                <input type="text" name="question" placeholder="e.g. Where is the tuition located?" required>
                            </div>
                            <div class="form-group">
                                <label>The Answer</label>
                                <textarea name="answer" rows="3" placeholder="e.g. We are located at Sector 5, Salt Lake, Kolkata." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Add to Knowledge Base</button>
                        </form>
                    </div>
                </div>

                <div class="admin-card glass-panel" style="margin-top: 25px;">
                    <div class="card-header"><h3><i class='bx bx-book'></i> Existing Knowledge</h3></div>
                    <div class="card-body">
                        <?php while($k = $knowledge->fetch_assoc()): ?>
                            <div class="knowledge-item">
                                <form method="POST" onsubmit="return confirm('Delete this knowledge?');">
                                    <input type="hidden" name="action" value="delete_knowledge">
                                    <input type="hidden" name="id" value="<?php echo $k['id']; ?>">
                                    <button type="submit" class="delete-btn"><i class='bx bx-trash'></i></button>
                                </form>
                                <strong style="color: var(--secondary); display: block; margin-bottom: 5px;">Q: <?php echo htmlspecialchars($k['question']); ?></strong>
                                <p style="font-size: 0.9rem; color: var(--text-main);"><?php echo htmlspecialchars($k['answer']); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <!-- FEEDBACK & RECENT CHATS -->
            <div>
                <div class="admin-card glass-panel">
                    <div class="card-header"><h3><i class='bx bx-message-error'></i> "Not Helpful" Feedback</h3></div>
                    <div class="card-body">
                        <?php if($feedback->num_rows == 0): ?>
                            <p class="text-muted">No pending feedback to review.</p>
                        <?php else: ?>
                            <?php while($f = $feedback->fetch_assoc()): ?>
                                <div class="knowledge-item feedback-card">
                                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 5px;">User asked: "<?php echo htmlspecialchars($f['user_query']); ?>"</p>
                                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 10px;">Bot replied: "<?php echo htmlspecialchars(substr($f['bot_response'], 0, 100)); ?>..."</p>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="approve_feedback">
                                        <input type="hidden" name="id" value="<?php echo $f['id']; ?>">
                                        <input type="hidden" name="user_query" value="<?php echo htmlspecialchars($f['user_query']); ?>">
                                        <div class="form-group">
                                            <label style="font-size: 11px;">Correct Answer (Training):</label>
                                            <textarea name="correction" rows="2" style="font-size: 12px; padding: 8px;" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-outline sm btn-block">Approve & Train</button>
                                    </form>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="admin-card glass-panel" style="margin-top: 25px;">
                    <div class="card-header"><h3><i class='bx bx-history'></i> Recent User Chats</h3></div>
                    <div class="card-body table-responsive">
                        <table class="admin-table" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th>Query</th>
                                    <th>Helpful?</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($chat = $recent_chats->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars(substr($chat['user_query'], 0, 30)); ?>...</td>
                                        <td>
                                            <?php 
                                            if($chat['is_helpful'] === null) echo '<span class="badge" style="background:#475569">No Rating</span>';
                                            elseif($chat['is_helpful'] == 1) echo '<span class="badge-helpful">YES</span>';
                                            else echo '<span class="badge-unhelpful">NO</span>';
                                            ?>
                                        </td>
                                        <td><?php echo date('H:i', strtotime($chat['created_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

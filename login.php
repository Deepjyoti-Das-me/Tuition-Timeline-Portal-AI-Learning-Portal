<?php
require 'config.php';

if(isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    try {
        $result = $conn->query("SELECT * FROM users WHERE username='$username'");
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['admin'] = $user['username'];
                header("Location: admin.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found. (Did you run init_db.php?)";
        }
    } catch (mysqli_sql_exception $e) {
        $error = "Database Error: " . $e->getMessage() . ". Please run init_db.php first.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Tuition Timeline</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-container glass-panel">
        <div class="login-header">
            <h2>Admin Gateway</h2>
            <p>Sign in to manage the tuition timeline</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="login-form">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required placeholder="admin">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>
        <div class="login-footer">
            <a href="index.php">← Back to Timeline</a>
        </div>
    </div>
</body>
</html>

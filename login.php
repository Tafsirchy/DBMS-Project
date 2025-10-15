<?php
require_once 'includes/db_config.php';
require_once 'includes/auth.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$message = "";

// admin login
if (isset($_POST['admin_login'])) {
    $password = $_POST['password'] ?? '';
    if ($password === "#Tasfir16") {
        $_SESSION['role'] = "admin";
        $_SESSION['name'] = "Administrator";
        header("Location: index.php");
        exit;
    } 
    else {
        $message = "Invalid Admin Password!";
    }
}

// user sign up
if (isset($_POST['signup'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            $message = "Signup successful! Please login now.";
        } 
        else {
            $message = "Signup failed: " . $stmt->error;
        }
        $stmt->close();
    }
}

// user login
if (isset($_POST['user_login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['role'] = "user";
            $_SESSION['name'] = $user['name'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: index.php");
            exit;
        } 
        else {
            $message = "Invalid password.";
        }
    } 
    else {
        $message = "User not found.";
    }
    $stmt->close();
}
?>


<?php include 'includes/head.php'; ?>

<div class="container">

    <div class="hotel-name text-center mb-20">
        <h1>Luxe X chy Hotel</h1>
    </div>

    <div class="section active">
        <div class="section-header"><h2 class="welcome-text" style="text-align: center;">Welcome</h2></div>
        <div class="section-content">

            <?php if (!empty($message)): ?>
            <div class="alert error"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header"><h3>Admin Login</h3></div>
                <div class="form-padding">
                    <form method="POST">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" name="admin_login" class="btn">Login as Admin</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3>User Login</h3></div>
                <div class="form-padding">
                    <form method="POST">
                    <div class="form-group"><label>Email</label>
                        <input type="email" name="email" required></div>
                    <div class="form-group"><label>Password</label>
                        <input type="password" name="password" required></div>
                    <button type="submit" name="user_login" class="btn">Login as User</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3>User Signup</h3></div>
                <div class="form-padding">
                    <form method="POST">
                    <div class="form-group"><label>Name</label>
                        <input type="text" name="name" required></div>
                    <div class="form-group"><label>Email</label>
                        <input type="email" name="email" required></div>
                    <div class="form-group"><label>Password</label>
                        <input type="password" name="password" required></div>
                    <button type="submit" name="signup" class="btn">Sign Up</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

</div>
</body>
</html>

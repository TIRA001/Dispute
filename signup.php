<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    // Basic validation
    if (!$full_name || !$username || !$email || !$password || !$confirm_password || !$role) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM signup WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email or Username already registered!";
        } else {
            $stmt = $conn->prepare("INSERT INTO signup (full_name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $full_name, $username, $email, $hashed_password, $role);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['role'] = $role;

                header("Location: login.php");
                exit();
            } else {
                $error = "Error: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Staff Signup</title> 
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <form method="POST" action="signup.php">
        <?php if (isset($error)) echo '<p style="color:red;text-align:center;">'.$error.'</p>'; ?>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="Your Full Name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="example@company.com" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="username" name="username" placeholder="Your Preferred Username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>
        <div class="form-group">

            <label>Select Role</label>
                <select name="role" required>
                    <option value="">-- Choose Role --</option>
                    <option value="frontline_support">Frontline Support</option>
                    <option value="operations_supervisor">Operations Supervisor</option>
                    <option value="compliance_officer">Compliance Officer</option>
                    <option value="executive_partner_liason">Executive-Partner Liason</option>
                </select>
        </div>
        <button type="submit" class="btn">Sign Up</button>
        <p style="text-align:center; margin-top:10px;">
            Already have an account? <a href="login.php" style="color:#00c6ff;">Login</a>
        </p>
    </form>
</div>

<script src="signupscript.js"></script>
</body>
</html>
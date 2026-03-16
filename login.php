<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {

        $error = "Both fields are required.";

    } else {

        $stmt = $conn->prepare("SELECT id, full_name, username, password, role FROM signup WHERE username = ? LIMIT 1");

        if ($stmt) {

            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {

                    // Create session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role'] = strtolower(trim($user['role']));

                    $role = $_SESSION['role'];

                    // Role based redirect
                    switch ($role) {

                        case 'admin':
                            header("Location: admin.php");
                            break;

                        case 'frontline_support':
                            header("Location: frontline_support.php");
                            break;

                        case 'operations_supervisor':
                            header("Location: operations_supervisor.php");
                            break;

                        case 'compliance_officer':
                            header("Location: compliance_officer.php");
                            break;

                        case 'executive_partner_liason':
                            header("Location: executive_partner_liason.php");
                            break;

                        default:
                            $error = "Unauthorized role.";
                    }

                    exit();

                } else {

                    $error = "Invalid username or password.";

                }

            } else {

                $error = "Invalid username or password.";

            }

            $stmt->close();

        } else {

            $error = "Database error. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="form-container">

<form method="POST" action="login.php">

<h2 style="text-align:center;margin-bottom:20px;">Staff Login</h2>

<?php if (!empty($error)) { ?>
<p style="color:red;text-align:center;"><?php echo $error; ?></p>
<?php } ?>

<div class="form-group">
<label>Username</label>
<input type="text" name="username" placeholder="Enter Username" required>
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>
</div>

<button type="submit" class="btn">Login</button>

<p style="text-align:center;margin-top:10px;">
Don't have an account? 
<a href="signup.php" style="color:#00c6ff;">Sign Up</a>
</p>

</form>

</div>

<script src="loginscript.js"></script>

</body>
</html>


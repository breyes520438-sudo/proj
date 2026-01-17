<?php
session_start();
// Assuming db.php handles the connection variable $conn
include 'db.php'; 

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Fetch user credentials and 2FA status using prepared statement
    $sql = "SELECT id, name, password, enable_2fa FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            
            // Check for 2FA requirement
            if ($user['enable_2fa']) {
                 $_SESSION["pre_auth_user_id"] = $user["id"];
                 $_SESSION["email"] = $user["email"];
                 header("Location: 2fa_verification.php"); 
                 exit();
            }

            // Successful login 
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["name"];
            header("Location: main.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Email not found.";
    }
    
    if (isset($stmt)) $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Maple Co-working</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", sans-serif;
            background-color: #1f1f1f;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background-color: #2b2b2b;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(255, 165, 0, 0.3);
            width: 350px;
        }

        .login-card h2 {
            margin: 0;
            color: orange;
        }

        .login-card p {
            margin: 0.5rem 0 1.5rem;
        }
        
        /* === CRITICAL SIZING FIXES === */
        /* 1. Shared styles for all inputs */
        .input-field {
            width: 100%; 
            box-sizing: border-box; 
            padding: 0.8rem;
            border: none;
            border-radius: 8px;
            background-color: #3a3a3a;
            color: white;
            /* Enforce fixed height and line-height for vertical stability */
            height: 40px; 
            line-height: 40px;
        }

        /* 2. Style the password/email inputs to use the new class */
        input[type="email"],
        input[type="password"] {
            /* Inherit base styles from .input-field */
            /* Ensure the email field reserves space for the eye icon */
            padding-right: 2.5rem !important; 
            margin-bottom: 0; /* Handled by the wrapper */
        }
        
        /* 3. Wrapper ensures consistent vertical and horizontal margins */
        .input-wrapper {
            position: relative;
            margin-bottom: 20px;
            height: 40px; /* Match the fixed input height */
        }
        /* ================================================= */

        .toggle-password {
            position: absolute;
            top: 50%; 
            right: 0.75rem;
            transform: translateY(-50%);
            cursor: pointer;
            color: #AEAEAEFF;
            /* Match the height/line-height for vertical alignment */
            height: 40px;
            line-height: 40px; 
            width: 40px;
            text-align: center;
        }

        button {
            width: 100%;
            background-color: orange;
            color: #1f1f1f;
            padding: 0.8rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 5px; /* Adjust spacing after the password wrapper */
        }

        button:hover {
            background-color: #ffb84d;
        }

        .error {
            background: #ff4d4d;
            color: white;
            padding: 0.5rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            font-weight: bold;
        }

        a {
            display: block;
            color: orange;
            text-align: center;
            margin-top: 1rem;
            text-decoration: none;
            transition: color 0.2s;
        }
        a:hover {
            color: #ffb84d;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h2>Welcome To Maple</h2>
            <p>Sign in to Maple Co-working</p>

            <?php if ($error): ?>
                <div class="error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                
                <div class="input-wrapper">
                    <input type="email" name="email" placeholder="Email" class="input-field" required>
                </div>

                <div class="input-wrapper">
                    <input type="password" id="password" name="password" placeholder="Password" class="input-field" required>
                    <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
                </div>

                <button type="submit">Login</button>
            </form>
            <a href="register.php">Create New Account</a>
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById("password");
            const icon = document.querySelector(".toggle-password");
            
            if (passwordField.type === "password") {
                // Show password
                passwordField.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash"); 
            } else {
                // Hide password
                passwordField.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye"); 
            }
        }
    </script>
</body>
</html>
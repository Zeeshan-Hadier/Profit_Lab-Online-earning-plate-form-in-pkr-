<?php
session_start();

// ✅ Database connection
   $host = "localhost";      
$usernamed = "root";       
$password = "";           
$conn = mysqli_connect($host, $usernamed, $password, "logedin_users");
if (!$conn) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}

$passwordDiv = ""; // For displaying result messages

/* ---------------------------
   1️⃣ SEND OTP
---------------------------- */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_otp'])) {
    $user_name = trim($_POST['username']);

    $stmt = $conn->prepare("SELECT email FROM `users_list` WHERE `Name` = ?");
    $stmt->bind_param('s', $user_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $email = $data['email'];

        // ✅ Generate OTP
        $otp = rand(100000, 999999);

        // ✅ Save OTP + expiry in session
        $_SESSION['otp'] = $otp;
        $_SESSION['reset_user'] = $user_name;
        $_SESSION['otp_expires'] = time() + 300; // 5 minutes validity

        // ✅ Email subject & message
        $subject = "Password Reset Request - ProfitLab";
        $message = "
        <html>
            <body>
                <h2>Password Reset Request</h2>
                <p>Hello <strong>$user_name</strong>,</p>
                <p>Your OTP is:</p>
                <h2 style='color:blue;'>$otp</h2>
                <p>This OTP will expire in 5 minutes.<br>
                ⚠️ Do not share your OTP with anyone.</p>
            </body>
        </html>";

        // ✅ Proper email headers
        $headers  = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: ProfitLab <noreply@profitlab.store>" . "\r\n";

        if (mail($email, $subject, $message, $headers)) {
            $success = "✅ OTP has been sent to your email.";
        } else {
            $error = "❌ Failed to send email. Please contact support.";
        }
    } else {
        $error = "⚠️ Username not found.";
    }
}

/* ---------------------------
   2️⃣ VERIFY OTP
---------------------------- */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verify_otp'])) {
    $enteredOtp = trim($_POST['otp']);

    if (
        isset($_SESSION['otp'], $_SESSION['otp_expires'], $_SESSION['reset_user']) &&
        time() < $_SESSION['otp_expires'] &&
        $enteredOtp == $_SESSION['otp']
    ) {
        $user_name = $_SESSION['reset_user'];

        $stmt = $conn->prepare("SELECT pasword FROM users_list WHERE Name = ?");
        $stmt->bind_param("s", $user_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $passwordDiv = "<div class='password-box'>Your Password: <b>" . htmlspecialchars($row['pasword']) . "</b></div>";
        } else {
            $passwordDiv = "<div class='password-box'>❌ User not found</div>";
        }

        $stmt->close();

        unset($_SESSION['otp'], $_SESSION['otp_expires']); // Destroy OTP
    } else {
        $passwordDiv = "<div class='password-box'>❌ Invalid or expired OTP</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ✅ Mobile responsive -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="icon" type="image/png" href="favi-icon.png">
    <style>
        body {
            background: linear-gradient(90deg, #4f46e5, #10b981);
            font-family: Arial, sans-serif;
        }
        #login-wrapper {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
        h1 {
            text-align: center;
            color: rgb(7, 70, 97);
            font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;
        }
        .login-btn {
            width: 100%;
            padding: 10px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            
        }
        .login-btn:hover {
            background: #0056b3;
        }
        .password-box { margin-top: 15px; font-weight: bold; }
        .message-error { color: red; margin-bottom: 10px; }
        .message-success { color: green; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div id="login-wrapper" class="w-100">
            <h1>Forget Password</h1>
            <hr>
            <p class="text-muted text-center"><small><em>Please enter your username to reset your password</em></small></p>

            <?php if(isset($error)): ?>
                <div class="message-error"><?= $error ?></div>
            <?php elseif(isset($success)): ?>
                <div class="message-success"><?= $success ?></div>
            <?php endif; ?>

            <!-- Username Form -->
            <form action="" method="POST" class="mb-3">
                <div class="form-group">
                    <label for="username" class="input-label">Username</label>
                    <div class="d-flex">
                        <input type="text" id="username" name="username" class="form-control mr-2" value="<?= $_POST['username'] ?? "" ?>" required>
                        <button type="submit" name="send_otp" class="btn btn-primary" style="width:50%; background-color:rgb(7, 70, 97);">Send OTP</button>
                    </div>
                </div>
            </form>

            <!-- OTP Form -->
            <form action="" method="POST">
                <div class="form-group">
                    <label for="otp" class="input-label">OTP</label>
                    <input type="text" id="otp" name="otp" class="form-control" placeholder="Kindly write your OTP" value="<?= $_POST['otp'] ?? "" ?>" required>
                </div>
                <button type="submit" name="verify_otp" class="login-btn" style="background-color:rgb(7, 70, 97);">Fetch Password</button>
                <a href="https://profitlab.store/login.php"style="margin-left:25%; color:rgb(7, 70, 97);">Back to login page</a>
            </form>

            <!-- Result -->
            <div><?= $passwordDiv ?></div>
        </div>
    </div>
</body>
</html>

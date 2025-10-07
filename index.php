<?php
session_start(); // ✅ Start session
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profit Lab Registration </title>
<link rel="stylesheet" href="css/loginpage.css?v=6">
<link rel="icon" type="image/png" href="favi-icon.png">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
</head>
<body class="mx-4 " style="overflow:hidden">
    
<div class="form-container px-8 py-10">
   
    <h5 class="text-3xl font-bold text-center mb-5" style="color:rgb(7,70,97); font-family:Impact;">
          <i class="p-0 m-0 fab fa-joomla mx-1" style="font-size:30px"></i>PROFIT LAB</h5>

<?php
// DB connection   $host = "localhost"; 
$host = "localhost";     
$usernamed = "root";       
$password = "";           
$conn = mysqli_connect($host, $usernamed, $password, "logedin_users");

if (!$conn) die("Connection failed: " . mysqli_connect_error());

function generateCode($conn) {
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $digits = '0123456789';
    do {
        $code = str_shuffle(
            substr(str_shuffle($letters), 0, 2) .
            substr(str_shuffle($digits), 0, 3)
        );
        $stmt = mysqli_prepare($conn, "SELECT 1 FROM users_list WHERE joiningcode=?");
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
    } while ($exists);
    return $code;
}

function usernameExists($conn, $username) {
    $stmt = mysqli_prepare($conn, "SELECT 1 FROM users_list WHERE Name=?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    return mysqli_stmt_num_rows($stmt) > 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $referral_code = $_POST['referral_code'] ?? '';
    $joiningcode = generateCode($conn);

    $errors = [];

    if (empty($username)) $errors[] = "Username is required";
    elseif (usernameExists($conn, $username)) $errors[] = "Username '$username' is taken";
    elseif (strpos($username, ' ') !== false) $errors[] = "Username should not contain spaces";

    if (empty($email)) $errors[] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";

    if (empty($password) || strlen(trim($password)) < 4) $errors[] = "Password must be at least 4 characters";

    if (empty($errors)) {
      
        $stmt = mysqli_prepare($conn, "INSERT INTO users_list (Name, Email, Pasword, ref_code, joiningcode) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "sssss", $username, $email, $password, $referral_code, $joiningcode);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['username'] = $username;
            header("Location: myaccount.php");
            exit();
        } else {
            echo "Database error: " . mysqli_error($conn);
        }
    } else {
        echo '<div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded"><p class="font-bold">Please correct the following errors:</p><ul class="list-disc pl-5">';
        foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
        echo '</ul></div>';
    }
}
?>

<form method="POST">
    <div class="mb-6">
        <label for="username" class="block text-white mb-2">Username</label>
        <input type="text" id="username" name="username" class="w-full px-4 py-3 rounded-lg" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
    </div>
    <div class="mb-6">
        <label for="email" class="block text-white mb-2">Email</label>
        <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-lg" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
    </div>
    <div class="mb-6">
        <label for="password" class="block text-white mb-2">Password</label>
        <input type="password" id="password" name="password" class="w-full px-4 py-3 rounded-lg" required>
    </div>
    <input type="hidden" name="referral_code" id="referral_code" value="<?php echo htmlspecialchars($referral_code ?? ''); ?>">
    <div class=" d-flex justify-content-between gap-4">
        <button type="submit" style="background-color:rgb(7,70,97); width:48%;" class="text-white px-5  py-3 rounded-lg">Register</button>
        <button type="reset" style="background-color:rgb(7,70,97); width:48%;" class="text-white px-5 py-3 rounded-lg">Clear</button>
    </div>
    <a href="login.php" class="loginlink">Already Have an Account? Log In</a>
</form>
<hr>
<ul>
    <li>Do Not Shere your password</li>
     <li>Kindly Enter a Valid Email</li>
      <li>Always Stay updated</li>
    </ul>

<?php
if (isset($_GET['ref'])) {
    $code = htmlspecialchars(trim($_GET['ref']));
    echo "<script>document.getElementById('referral_code').value = '$code';</script>";
}
?>
</div>
</body>
</html>

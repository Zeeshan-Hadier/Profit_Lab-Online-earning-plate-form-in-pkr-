<?php
// PHP wrapper to satisfy InfinityFree scanner
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROFIT LAB</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <link rel="stylesheet" href="homepage/homepage.css?v=8">
    
    
</head>
<body class="mx-auto">
    <?php
session_start();

// 🔒 Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username']; 

// Database connection
$host = "localhost";     
$usernamed = "root";       
$password = "";           
$conn = mysqli_connect($host, $usernamed, $password, "logedin_users");


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Escape username for safety
$username = mysqli_real_escape_string($conn, $username);
// Run the query
$sqla = "SELECT Name FROM users_list WHERE Name = '$username'";
$result = mysqli_query($conn, $sqla);

// Check if user exists
if(mysqli_num_rows($result) == 0){
    // No user found → redirect to login
    echo "<script>
            window.location.href = 'login.php';
          </script>";
}
?>

<!-------------------pop up------------------------------->
<style>

    #openPopUp {
      text-align: center;
      background-color: #1abc9c;
      padding: 15px 20px;
      color: #ffffff;
      font-size: 1.2em;
      border-radius: 4px;
      text-decoration: none;
      transition: background-color 0.2s linear;
      display: inline-block;
      margin-top: 2em;
    }
    #openPopUp:hover {
      cursor: pointer;
      background-color: #16a085;
    }

    /* Overlay */
    .popup {
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: rgba(0,0,0,0.75);
      display: flex;
      justify-content: center;
      align-items: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.35s ease;
    }
    .popup.active {
      opacity: 1;
      pointer-events: auto;
    }

    /* Modal box */
    .popup .popUpContainer {
      width: 90%;
      max-width: 500px;
      background-color: rgb(7, 70, 97);
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      border-radius: 8px;
      overflow: hidden;
      transform: scale(0.8);
      transition: transform 0.35s ease;
    }
    .popup.active .popUpContainer {
      transform: scale(1);
    }

    .popup header {
      position: relative;
      background: rgb(7, 70, 97);
      padding: 1em;
    }
    .popup h1 {
      margin: 0;
      color: #ffffff;
     
    }

    .popup article {
      padding: 20px;
      background-color: rgb(7, 70, 97);
      color: white;
    }

    /* Close button */
    .popup a.closePopUp {
      color: #e74c3c;
      position: absolute;
      top: 0.5em;
      right: 0.7em;
      font-weight: bold;
      font-size: 1.5em;
      text-decoration: none;
    }
    .popup a.closePopUp:hover {
      color: #c0392b;
    }
  </style>

  <!-- POP UP -->
  <aside id="popUp" class="popup ">
    <div class="popUpContainer mx-3">
      <header>
        <a href="#!" class="closePopUp" onclick="closePopup()">×</a>
      
        <h2 class="mx-4 my-0 m-0 p-0" style="font-weight:800">
          
          <i class="p-0 m-0 fab fa-joomla mx-1" style="font-size:30px"></i>
        Profit Lab </h2>
      </header>
      <article>
        <div>
        <i class="fa-solid fa-bell mx-2"></i>Launching Date "Sep 01 ,2025"<br><br>
          <i class="fa-solid fa-bell mx-2"></i> We offer Salary System & prizes on VIP Levels"<br><br>
            <i class="fa-solid fa-bell mx-2"></i>When a member upload Withdraw company will aprove 105 percent uper 5 percent goes to leader account<br><br>
              <a class="btn btn-success mx-2 text-light" style="width:90%" href="https://chat.whatsapp.com/FnWMG5CqMk3FFFwZR6w7Wt?mode=ac_t" style="color:red " class="mx-4">Join our whatsapp group </a><br>
           <a class="btn btn-success my-1 mx-2 text-light" style="width:90%" href="https://youtu.be/D9M0bP42FLQ?si=-wcZ24Rg2I-jZv2b" style="color:red " class="mx-4"> Watch video of work process </a><br><br>
            </div>
      </article>
    </div>
  </aside>

  

  <script>
    // Open popup automatically on load
    window.onload = function() {
      document.getElementById("popUp").classList.add("active");
    };

    // Functions to control popup manually
    function openPopup() {
      document.getElementById("popUp").classList.add("active");
    }
    function closePopup() {
      document.getElementById("popUp").classList.remove("active");
    }
  </script>

<!-------------------pop up------------------------------->
<?php
// ✅ Always fetch balance fresh from DB
$sql = "SELECT balance ,ref_code, joiningcode , plan , statefordeposit FROM users_list WHERE Name = '$username'";
$result = mysqli_query($conn, $sql);
$sumSql  = "SELECT COALESCE(SUM(`Withdraw amount`), 0) AS total 
            FROM withdraw 
            WHERE User_Name = ? AND State = 'approved'";

$sumStmt = $conn->prepare($sumSql);
if (!$sumStmt) { 
    die("Prepare failed: " . $conn->error); 
}
$sumStmt->bind_param("s", $username);
$sumStmt->execute();
$sumStmt->bind_result($total_withdrawal);
$sumStmt->fetch();
$sumStmt->close();

$pendingSql  = "SELECT COALESCE(SUM(`Withdraw amount`), 0) AS total 
                FROM withdraw 
                WHERE User_Name = ? AND State = 'pending'";

$pendingStmt = $conn->prepare($pendingSql);
if (!$pendingStmt) { 
    die("Prepare failed: " . $conn->error); 
}
$pendingStmt->bind_param("s", $username);
$pendingStmt->execute();
$pendingStmt->bind_result($total_pending_withdrawal);
$pendingStmt->fetch();
$pendingStmt->close();


$pendingdSql  = "SELECT plan  
                FROM users_list 
                WHERE Name = ? AND Statefordeposit = 'pending'";

$pendingdStmt = $conn->prepare($pendingdSql);
if (!$pendingStmt) { 
    die("Prepare failed: " . $conn->error); 
}
$pendingdStmt->bind_param("s", $username);
$pendingdStmt->execute();
$pendingdStmt->bind_result($total_pending_plan);
$pendingdStmt->fetch();
$pendingdStmt->close();
 if($total_pending_plan==="plane1"){
  $pendingdep=400;
 }elseif($total_pending_plan==="plane2"){
  $pendingdep=800;
 }elseif($total_pending_plan==="plane3"){
  $pendingdep=1600;
 }elseif($total_pending_plan==="plane4"){
  $pendingdep=6400;
 }elseif($total_pending_plan==="plane5"){
  $pendingdep=12800;
 }else{
  $pendingdep=0;
 }


if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $balance = $row['balance'];
    $joiningcode = $row['joiningcode'];
    $plan = $row['plan'];
   $feestate = $row['statefordeposit'];
 $leaderjoiningcode = $row['ref_code'];
$sql = "SELECT Name FROM users_list WHERE joiningcode = '$leaderjoiningcode'";
$resultL = mysqli_query($conn, $sql);

$stmt = $conn->prepare("SELECT * FROM users_list WHERE ref_code = ?");
$stmt->bind_param("s", $joiningcode);
$stmt->execute();
$result = $stmt->get_result();
$total_team = $result->num_rows; // total number of rows

$stmtp = $conn->prepare("SELECT * FROM users_list WHERE ref_code = ? AND Statefordeposit = 'Approved' AND plan != 'plane0'");

$stmtp->bind_param("s", $joiningcode);
$stmtp->execute();
$resultp = $stmtp->get_result();
$total_paid_team = $resultp->num_rows; // total number of rows


$stmtp = $conn->prepare("SELECT plan FROM users_list WHERE ref_code = ? AND Statefordeposit = 'Approved' AND plan != 'plane0'");
$stmtp->bind_param("s", $joiningcode);
$stmtp->execute();
$resultp = $stmtp->get_result();

$total_paid_team = $resultp->num_rows; // total team members
$inv_total_team = 0; // investment accumulator

while ($rowp = $resultp->fetch_assoc()) {
    switch ($rowp['plan']) {
        case 'plane0':
            $inv_total_team += 0;
            break;
        case 'plane1':
            $inv_total_team += 400;
            break;
        case 'plane2':
            $inv_total_team += 800;
            break;
        case 'plane3':
            $inv_total_team += 1600;
            break;
        case 'plane4':
            $inv_total_team += 6400;
            break;
        case 'plane5':
            $inv_total_team += 12800;
            break;
    }
}



if ($resultL && mysqli_num_rows($resultL) > 0) {
    $rowLeader = mysqli_fetch_assoc($resultL);
    $leaderid = $rowLeader['Name']; // Fetch the Name column
} else {
    $leaderid = "None";
}


} else {
    $balance = 0;
}



?>
<?php
date_default_timezone_set("Asia/Karachi"); // Pakistan timezone

$username = $_SESSION['username'];


// Fetch user data
$sql = "SELECT balance, plan, last_update, next_update FROM users_list WHERE Name='$username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
$planactivation = "false";
$balance = $user['balance'];
$last_update = $user['last_update'];
$next_update = $user['next_update'];
 $plan = $user['plan'];
 if ($plan == 'plane1'&&$feestate=="Approved") {
    $increment = 25;
    $planactivation = "true";
    $investment = 400;
      echo "<script>window.addEventListener('DOMContentLoaded', function() {
        document.getElementById('plane1')?.classList.remove('hidden');
    });</script>";
} elseif ($plan == 'plane2'&&$feestate=="Approved") {
    $increment = 50;
    $planactivation = "true";
    $investment = 800;
    echo "<script>window.addEventListener('DOMContentLoaded', function() {
        document.getElementById('plane2')?.classList.remove('hidden');
    });</script>";
} elseif ($plan == 'plane0'&&$feestate=="Approved") {
    $increment = 10;
    $planactivation = "true";
    $investment = 0;
    echo "<script>window.addEventListener('DOMContentLoaded', function() {
        document.getElementById('plane0')?.classList.remove('hidden');
    });</script>";
} 

elseif ($plan == 'plane3'&&$feestate=="Approved") {
    $increment = 100;
    $planactivation = "true";
    $investment = 1600;
      echo "<script>window.addEventListener('DOMContentLoaded', function() {
        document.getElementById('plane3')?.classList.remove('hidden');
    });</script>";
} elseif ($plan == 'plane4'&&$feestate=="Approved") {
    $increment = 400;
    $planactivation = "true";
    $investment= 6400;
      echo "<script>window.addEventListener('DOMContentLoaded', function() {
        document.getElementById('plane4')?.classList.remove('hidden');
    });</script>";
} elseif ($plan == 'plane5'&&$feestate=="Approved") {
    $increment = 800;
    $planactivation = "true";
    $investment =12800;
      echo "<script>window.addEventListener('DOMContentLoaded', function() {
        document.getElementById('plane5')?.classList.remove('hidden');
    });</script>";
} else {
  $investment= 0;
    $increment = 0;
     // Default if no plan selected
      echo "<script>window.addEventListener('DOMContentLoaded', function() {
        document.getElementById('planbtn')?.classList.remove('hidden');
    });</script>";
}?>
<?php
//handling daily earning
    $sql = "SELECT btnstatus FROM users_list WHERE Name='$username'";
    $result = $conn->query($sql);

    if ($row = $result->fetch_assoc()) {
        $hidden = $row['btnstatus'];}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['collect_btn'])) {
        if ($planactivation == "true") {
            $balance += $increment;

            // 1. Hide the button
            $update_sql5 = "UPDATE users_list SET btnstatus = 'hidden' WHERE Name = '$username'";
            mysqli_query($conn, $update_sql5);

            // 2. Update balance + timestamps
            $update_time = date("Y-m-d H:i:s"); 
            $target_time = date("Y-m-d H:i:s", strtotime($update_time . " +1 day"));
            $update_sql = "UPDATE users_list 
                           SET balance='$balance', last_update='$update_time', next_update='$target_time'
                           WHERE Name='$username'";
            mysqli_query($conn, $update_sql);

            // 3. Redirect AFTER all updates
         echo "<script>window.location.href='myaccount.php';</script>";
            exit;
        } else {
            echo "<script>alert('Kindly Buy a plan');</script>";
        }
    }
}



    $sql = "SELECT next_update FROM users_list WHERE Name='$username'";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    $next_update = $row['next_update'];  // e.g. "2025-09-01 19:50:00"

    // Current time (server time)
    $current_time = date("Y-m-d H:i:s");

    // Convert both times to UNIX timestamps
    $next_ts = strtotime($next_update);
    $current_ts = strtotime($current_time);

    // Calculate difference in seconds
    $diff = $next_ts - $current_ts;

    if ($diff > 0) {
        // Convert into H:i:s
        $hours   = floor($diff / 3600);
        $minutes = floor(($diff % 3600) / 60);
        $seconds = $diff % 60;

        // Show as  HH:MM:SS
       
          $update_sql1 = "UPDATE users_list SET btnstatus = 'hidden' WHERE Name = '$username'";
          mysqli_query($conn, $update_sql1);
    } else {
         $update_sql1 = "UPDATE users_list SET btnstatus = ' ' WHERE Name = '$username'";
          mysqli_query($conn, $update_sql1);
  // already passed
    }
}


// 🟢 Handle withdraw POST request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['withdraw'])) {
    $amountw = (float) $_POST['amount'];
    $account = trim($_POST['account']);
    $method  = trim($_POST['method']);
    $state   = trim($_POST['state']);  // ✅ fixed missing semicolon
    $amountc = $amountw*(2/100);
    $amount = $amountw;
if ($balance < 100 || $plan === "plane0"|| $total_paid_team <2) {
    if($balance<100){
    echo "<script>
            alert('Balance is less than 100.');
            window.location.href = 'myaccount.php';
        </script>";
         exit();
        
    }else{

    if ($plan === "plane0") {
        echo "<script>
            alert('On free plan you can’t withdraw money');
            window.location.href = 'myaccount.php';
        </script>";
         exit();
    }
    if($total_paid_team<2){
       echo "<script>
            alert('Total Paid team is Less then 2 so you cant withdraw your money');
            window.location.href = 'myaccount.php';
        </script>";
    }
  }
   
}
 else {
        if ($balance < $amount) {
            echo "<script>alert('Your entered amount is more than your balance.');
              window.location.href = 'myaccount.php';
            </script>";
        } else {
 

         $stmtb = $conn->prepare("SELECT balance FROM users_list WHERE joiningcode = ?");
$stmtb->bind_param("s",  $leaderjoiningcode);
$stmtb->execute();
$resultb = $stmtb->get_result();

if ($rowb = $resultb->fetch_assoc()) {
    $leaderbal = $rowb['balance'];
    $newleaderbal = $leaderbal + $amountc;
    $update_sql = "UPDATE users_list SET balance = '$newleaderbal' WHERE joiningcode = '$leaderjoiningcode'";
if ($conn->query($update_sql) === TRUE) {
    // ✅ Query executed successfully → do nothing
} else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
}

} 

            $balance = $balance - $amountw;

            // ✅ Update balance in users_list
            $update_sql = "UPDATE users_list SET balance = '$balance' WHERE Name = '$username'";
            
            if (mysqli_query($conn, $update_sql)) {

                // ✅ Insert withdrawal request into withdraw table
                $insert_sql = "INSERT INTO withdraw (`User_Name`, `Withdraw amount`, `Account NO`, `Account type`, `State`) 
                               VALUES ('$username', '$amount', '$account', '$method', '$state')";
                
                if (mysqli_query($conn, $insert_sql)) {
                    echo "<script>alert(' Your request is currently in pending status and will be approved shortly.');</script>";
                } else {
                    echo "<script>alert('Error inserting withdrawal record: " . mysqli_error($conn) . "');</script>";
                }

                echo "<script>window.location.href = 'myaccount.php';</script>";

            } else {
                echo "<script>alert('Error updating balance: " . mysqli_error($conn) . "');
                window.location.href = 'myaccount.php';
                </script>";
            }
        }
        exit();
    }
}


?>
   
 
   
<?php
// handling id level
$idlevel=0;
if($inv_total_team>4999 && $inv_total_team<11751){
  $idlevel=1;
}elseif($inv_total_team>11750 && $inv_total_team<20901){
  $idlevel=2;
}elseif($inv_total_team>20900 && $inv_total_team<34162){
  $idlevel=3;
}elseif($inv_total_team>34161 && $inv_total_team<54067){
  $idlevel=4;
}elseif( $inv_total_team>85907){
  $idlevel=5;
}
//end of level
?>
    
     <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light d-flex justify-content-between" style="z-index:150; background:rgb(7,70,97);">
  <a class="navbar-brand logo text-light" href="https://profitlab.store/myaccount.php">PROFIT LAB</a>
  <div class="d-flex">
    <button class="mx-1 p-1 btn btn-outline-light px-3" type="button"><i class="fa-solid fa-crown mx-1"></i>VIP<?php echo $idlevel; ?></button>
   <button class="zindx mx-2 p-1 btn btn-outline-light" style="font-size:20px; width:40px;" id="toggleBtn">☰</button>

  </div>
</nav>

<!------------------------------------------- Sidebar & Overlay ---------------------------->
<style>
  .zindx { z-index: 200; }

  #overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8); /* semi-transparent black */
    z-index: 150; /* below sidebar but above content */
    display: none;
  }

  .sidebar {
    position: fixed;
    top: 0;
    right: -200px; /* updated width */
    width: 200px;   /* updated width */
    height: 100%;
    background: rgb(7,70,97);
    transition: right 0.4s ease;
    padding-top: 60px;
    box-shadow: -2px 0 5px rgba(0,0,0,0.2);
    z-index: 200;
    border-left: 5px solid white;
  }

  .sidebar.active { right: 0; }

  .sidebar ul {
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .sidebar ul li {
    border-bottom: 1px solid white;
    width: 100%; /* full width of sidebar */
  }

  .sidebar ul li a {
    display: block;
    padding: 12px;
    color: white;
    text-decoration: none;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 13px;
    margin: 0;
    width: 100%; /* full width */
  }

  .sidebar ul li a:hover {
    background: white;
    color: rgb(7,70,97);
  }
  footer{
    z-index: 1000
  }
</style>

<div id="overlay"></div>

       

<div class="sidebar" id="sidebar">
  <ul>
    <li><a href="https://profitlab.store/myaccount.php"><i class="fa-solid fa-house mx-3"></i>My Account</a></li>
    <li><a href="https://profitlab.store/cashout.php"> <i class="fa-regular fa-credit-card mx-3"></i>Payment</a></li>
    <li><a href="https://profitlab.store/chat.php"><i class="fa-solid fa-comment mx-3"></i>Admin Contact</a></li>
    <li><a href="https://profitlab.store/homepage/home.php"><i class="fa-solid fa-handshake mx-3"></i>Plans</a></li>
     <li><a href="https://profitlab.store/withdrawalhistory.php"><i class="fa-solid fa-money-bill-transfer mx-3"></i>Withdra History</a></li>
      <li><a href="https://profitlab.store/level.php"><i class="fa-solid fa-wallet mx-3"></i>Salary & Prize</a></li>
       <li class="mx-auto my-2" style="width:120px; list-style:none;"><a href="https://profitlab.store/logout.php" class="bg-danger rounded-pill my-1 mb-2 d-block text-center text-white text-decoration-none py-2"> <i class="fa-solid fa-right-from-bracket mx-1"></i> LOG-OUT </a> </li>
  </ul>
</div>

<script>
const btn = document.getElementById('toggleBtn');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');

// Navbar always fixed
const navbar = document.querySelector('nav.navbar');
navbar.style.position = "fixed";
navbar.style.top = "0";
navbar.style.left = "0";
navbar.style.width = "100%";
navbar.style.zIndex = "300";

// Add padding-top for body so content not hidden behind navbar
const navbarHeight = navbar.offsetHeight;
document.body.style.paddingTop = navbarHeight + "px";

// Store original width of toggle button
const originalBtnWidth = btn.offsetWidth;

// Toggle sidebar
btn.addEventListener('click', () => {
  sidebar.classList.toggle('active');
  overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';

  if (sidebar.classList.contains('active')) {
    // Sidebar open → show ✖ → normal width
    btn.textContent = '✖';
    btn.classList.remove('btn-outline-light');
    btn.classList.add('btn-danger');
    btn.style.paddingLeft = "15px";
    btn.style.paddingRight = "15px";
    btn.style.width = originalBtnWidth* 1 + "px"; // normal width
  } else {
    // Sidebar closed → show ☰ → 2x width
    btn.textContent = '☰';
    btn.classList.remove('btn-danger');
    btn.classList.add('btn-outline-light');
    btn.style.paddingLeft = "8px";
    btn.style.paddingRight = "8px";
    btn.style.width = originalBtnWidth * 1 + "px"; // 2x width
  }
});

// Close sidebar if overlay clicked
overlay.addEventListener('click', () => {
  sidebar.classList.remove('active');
  overlay.style.display = 'none';
  btn.textContent = '☰';
  btn.classList.remove('btn-danger');
  btn.classList.add('btn-outline-light');
  btn.style.paddingLeft = "8px";
  btn.style.paddingRight = "8px";
  btn.style.width = originalBtnWidth * 1 + "px"; // 2x width when sidebar closed
});

</script>


    
       <div class="text-center  marqueeline">
        <marquee> <p>
    This web is Launch on 01 sep 2025 <span style="margin-left:8em; padding:0%; margin:0%;"></span> kindly make 1 account in one device<span style="margin-left:8em; padding:0%; margin:0%;"></span> Make sure to not shere your password with any one <span style="margin-left:8em; padding:0%; margin:0%;"></span> In the case of any confusion contect with the sppourt manger of our team<span style="margin-left:8em; padding:0%; margin:0%;"></span> Withdraw once in a day donot submit 2nd withdrawal request until 1st approved
  </p></marquee>
    </div>
    
    <div class="col-12 col-md-12 col-lg-12">
        <!--card-->
<div class="card p-0 m-0 mt-2 mb-3" style="width: 18rem;">
  <div class="card-body">
    <h3 class="card-title logoweb">PROFIT LAB</h3>
    <h6 class="card-subtitle text-body-secondary">Welcome</h6>
    <p class="card-text">  <h6> <ul id="userdet" class="p-1 "> 
            <li class="mx-4"> <?php echo htmlspecialchars($username) ?> </li>
           
        </ul>
        </h6></p>
   
  </div>
</div></div><style>
 .st2 {
  fill: #fff; /* main text stays white */
}

.st3 {
  font-size: 30px;
  font-weight: bold;
  font-family: Arial, sans-serif;
}

.st5 {
  font-size: 22px;
  font-family: Arial, sans-serif;
}

.st6 {
  font-size: 18px;
}

.st7 {
  fill: rgba(255, 255, 255, 0.7); /* lighter blue for labels */
}

.st8 {
  font-family: Arial, sans-serif;
}

.st9 {
  font-size: 20px;
}

.st12 {
  fill: rgba(3, 6, 8, 1); /* blue for chip details */
}

.lightcolor.grey {
  fill: rgba(60, 161, 205, 0.85); /* background (slightly lighter for contrast) */
}

.darkcolor.greydark {
  fill: rgb(7, 70, 97); /* overlay strong blue */
}

svg {
  width: 100%;
  height: auto;
}
</style>
<div class="margnclass mx-3">
<div class="container preload my-5" bis_skin_checked="1">
  <div class="creditcard" bis_skin_checked="1">
    <div class="front" bis_skin_checked="1">
      <div id="ccsingle" bis_skin_checked="1"></div>
      <svg version="1.1" id="cardfront" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 750 471" style="enable-background:new 0 0 750 471;" xml:space="preserve">
        <g id="Front">
          <g id="CardBackground">
            <g id="Page-1_1_">
              <g id="amex_1_">
                <path id="Rectangle-1_1_" class="lightcolor grey" d="M40,0h670c22.1,0,40,17.9,40,40v391c0,22.1-17.9,40-40,40H40c-22.1,0-40-17.9-40-40V40 C0,17.9,17.9,0,40,0z"></path>
              </g>
            </g>
            <path class="darkcolor greydark" d="M750,431V193.2c-217.6-57.5-556.4-13.5-750,24.9V431c0,22.1,17.9,40,40,40h670C732.1,471,750,453.1,750,431z"></path>
          </g>
          <!-- Label -->
          <text x="375" y="241.5" text-anchor="middle" class="st7 st5 st8">Current Balance</text>
          <!-- Value -->
          <text x="375" y="295.0121" text-anchor="middle" id="svgnumber" class="st2 st3 st4"> <?php echo $balance ?> </text>
          <text transform="matrix(1 0 0 1 54.1064 428.1723)" id="svgname" class="st2 st5 st6">- 0 </text>
          <text transform="matrix(1 0 0 1 54.1074 389.8793)" class="st7 st5 st8"> Debit</text>
          <text transform="matrix(1 0 0 1 479.7754 388.8793)" class="st7 st5 st8"> Credit</text>
          <g>
            <text transform="matrix(1 0 0 1 574.4219 433.8095)" id="svgexpire" class="st2 st5 st9">+ 0 </text>
          </g>
          <g id="cchip">
            <g>
              <path class="st2" d="M168.1,143.6H82.9c-10.2,0-18.5-8.3-18.5-18.5V74.9c0-10.2,8.3-18.5,18.5-18.5h85.3 c10.2,0,18.5,8.3,18.5,18.5v50.2C186.6,135.3,178.3,143.6,168.1,143.6z"></path>
            </g>
            <g>
              <g>
                <rect x="82" y="70" class="st12" width="1.5" height="60"></rect>
              </g>
              <g>
                <rect x="167.4" y="70" class="st12" width="1.5" height="60"></rect>
              </g>
              <g>
                <path class="st12" d="M125.5,130.8c-10.2,0-18.5-8.3-18.5-18.5c0-4.6,1.7-8.9,4.7-12.3c-3-3.4-4.7-7.7-4.7-12.3 c0-10.2,8.3-18.5,18.5-18.5s18.5,8.3,18.5,18.5c0,4.6-1.7,8.9-4.7,12.3c3,3.4,4.7,7.7,4.7,12.3 C143.9,122.5,135.7,130.8,125.5,130.8z M125.5,70.8c-9.3,0-16.9,7.6-16.9,16.9c0,4.4,1.7,8.6,4.8,11.8l0.5,0.5l-0.5,0.5 c-3.1,3.2-4.8,7.4-4.8,11.8c0,9.3,7.6,16.9,16.9,16.9s16.9-7.6,16.9-16.9c0-4.4-1.7-8.6-4.8-11.8l-0.5-0.5l0.5-0.5 c3.1-3.2,4.8-7.4,4.8-11.8C142.4,78.4,134.8,70.8,125.5,70.8z"></path>
              </g>
              <g>
                <rect x="82.8" y="82.1" class="st12" width="25.8" height="1.5"></rect>
              </g>
              <g>
                <rect x="82.8" y="117.9" class="st12" width="26.1" height="1.5"></rect>
              </g>
              <g>
                <rect x="142.4" y="82.1" class="st12" width="25.8" height="1.5"></rect>
              </g>
              <g>
                <rect x="142" y="117.9" class="st12" width="26.2" height="1.5"></rect>
              </g>
            </g>
          </g>
        </g>
        <g id="Back"></g>
      </svg>
    </div>
  </div></div>
  <!----------------------------------buttons ................-->
  <div class="continer shadow card my-5 p-2">
    <div class="col-12 mb-3">
      <h3 style="color:rgb(7, 70, 97)" class="logoweb"><?php echo $username; ?></h3>
       <div class="my-0 lightcolor">Invited by <?php echo $leaderid;?> </div>
    </div>
   
    <div class=" row col-12 col-lg-12 col-md-12 d-flex justify-content-between mx-auto ">
      <div class="btnnew col-5 col-lg-5 col-md-5   my-1   d-flex flex-column">
<div class="size">Total Deposit </div>
<h5 class="mx-auto my-auto"><?php echo $investment ;?>RS.</h5>

      </div>
       <div class="btnnew col-5 col-lg-5 col-md-5 d-flex flex-column  my-1   ">
<div class="size">Total Earning</div>
<h5 class="mx-auto my-auto"><?php
$total_earn = $total_withdrawal + $total_pending_withdrawal + $balance;
echo $total_earn ;?>  RS.</h5>
      </div>
    </div>

    <div class=" row col-12 col-lg-12 col-md-12 d-flex justify-content-between mx-auto">
      <div class="btnnew col-5 col-lg-5 col-md-5  d-flex flex-column my-1   ">
<div class="size">Pending Withdrawal</div>
<h5 class="mx-auto my-auto"><?php echo $total_pending_withdrawal ;?>RS.</h5>
      </div>
       <div class="btnnew col-5 col-lg-5 col-md-5 d-flex flex-column  my-1   ">
<div class=" size">Total Withdrawal </div>
<h5 class="mx-auto my-auto"><?php echo $total_withdrawal ;?>RS.</h5>
      </div>
    </div>

  <div class=" row col-12 col-lg-12 col-md-12 d-flex justify-content-between mx-auto">
      <div class="btnnew col-5 col-lg-5 col-md-5  d-flex flex-column my-1   ">
<div class="size">Pending Deposit</div>
<h5 class="mx-auto my-auto"><?php echo $pendingdep ;?>RS.</h5>
      </div>
       <div class="btnnew col-5 col-lg-5 col-md-5 d-flex flex-column  my-1   ">
<div class=" size">Total pending Payment </div>
<h5 class="mx-auto my-auto"><?php echo $pendingdep + $total_pending_withdrawal ;?>RS.</h5>
      </div>
    </div>


 <div class=" row col-12 col-lg-12 col-md-12 d-flex justify-content-between mx-auto">
      <div class="btnnew col-5 col-lg-5 col-md-5  d-flex flex-column my-1   ">
<div class="size"> Total Team Members (Direct)</div>
<h5 class="mx-auto my-auto"><?php echo $total_team ;?></h5>
      </div>
       <div class="btnnew col-5 col-lg-5 col-md-5 d-flex flex-column  my-1   ">
<div class=" size">Paid Team (Direct)</div>
<h5 class="mx-auto my-auto"><?php echo $total_paid_team ;?></h5>
      </div>
    </div>



 <div  class="btnnew col-11 col-lg-11 col-md-11 d-flex flex-column mx-auto my-2 ">
  <h8 class="my-auto mb-2"><?php echo "Total Team Investment" ; ?></h8>
<h4 class="mx-auto my-auto mb-2"><?php echo $inv_total_team ; echo".Rs"; ?></h4>
  </div>

  </div>
 
  <!----------------------------------buttons ................-->
        <!--cards--><div class="row d-flex justify-content-around mx-2 rowbuttons mt-3  " >
           <div class="d-flex flex-column mx-1">
             <div class="col cardhead " id="cd1">
               <h2 class="card-title "><i class="fa-solid fa-people-group "></i></h2>
             </div>
             <div class="mx-auto">
              Built Team
             </div>
           </div>
           
           <div class="d-flex flex-column  mx-1">
             <div class="col cardhead " id="earnbtn">
             <h2 class="card-title"><i class="fa-solid fa-money-bill-trend-up"></i></h2>  
                    </div>
                    <div class="mx-auto"> Earning</div>
           </div>
            <div class="d-flex flex-column mx-1">
           <div class="col cardhead " id ="withdrawbutton">
                        <h2 class="card-title"><i class="fa-solid fa-outdent"></i></h2>
            </div>
            <div class="mx-auto">Withdrawal</div>
            </div>
            
                
           
            
        </div>
        <!--end of cards-->
        
<div id="invitetext" class=" col-12 col-md-12 col-lg-8 m-auto">
<div class="card p-3" style="width: auto">
<div class="card-body ">
    <h5 class="card-title logoweb">Invite Members</h5>
    <h6  class=" card-subtitle mb-2 text-body-secondary">Your refral code and link  <div class="card mx-1   refcode">
      <div class="card-body d-flex colorit refcode">  
      <div id="refcode" ><?php echo $joiningcode ?></div>
      <div id="buttonofcopyrefcode"  style="cursor:pointer;">
        <i class="fa-solid fa-copy"></i>
      </div>
    </div>
      </div>

       <div class="card mx-1  refcode">
      <div class="card-body colorit d-flex refcode">  
      <div id="reflink" >http://profitlab.store?ref=<?php echo$joiningcode?></div>
      <div id="buttonofcopyreflink"  style="cursor:pointer;">
        <i class="fa-solid fa-copy"></i>
      </div>
    </div>

    </div>
    </div>
     <p class="card-text"> <ul>
             <li><i class="fa-solid fa-award mx-3 text-danger "></i>If you invite a person you will recive <b>10%</b> Direct commision of his activation fee </li>
             <li><i class="fa-solid fa-award mx-3 text-danger "></i>If your member invites a person you will recive <b>5%</b>Indirect commision of his activation fee </li>
            </ul></p>
    </div>
  
  </h6>
   
</div>
</div>
</div>
 <!----daily earning-->
 <div class="d-flex">
 <div  id="dailyearn" class="dnone mx-auto">
<div class="card" style="width: 18rem;">
  <img src="teamwork.jpeg" class="card-img-top" alt="...">
  <div class="card-body">
    <h4 class="card-title"><u>Your Daily Earning</u></h4>






   <p class="card-text text-center"> <div class="timercard ">
                       <h5 class="card-title">
<?php 
$sql = "SELECT next_update FROM users_list WHERE Name='$username'";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    $next_update = $row['next_update'];  // e.g. "2025-09-01 19:50:00"
    // Convert both times to UNIX timestamps
    $next_ts = strtotime($next_update);
    $current_ts = time();
    // Difference in seconds
    $diff = $next_ts - $current_ts;
    if ($diff > 0) {
        echo "<span id='timer'></span>"; // placeholder for countdown
        echo "<script>
        let diff = $diff; // seconds from PHP

        function repeatTask() {
            if (diff <= 0) {
                document.getElementById('timer').innerHTML = '00:00:00';
                return;
            }

            let hours = Math.floor(diff / 3600);
            let minutes = Math.floor((diff % 3600) / 60);
            let seconds = diff % 60;

            document.getElementById('timer').innerHTML =
                ('0' + hours).slice(-2) + ':' +
                ('0' + minutes).slice(-2) + ':' +
                ('0' + seconds).slice(-2);

            diff--; // decrease by 1 second
        }

        repeatTask(); // run immediately
        setInterval(repeatTask, 1000);
        </script>";
    }
    else{
         echo "<span id='timer'></span>"; 
  echo"<script>
  
   document.getElementById('timer').innerHTML ='00:00:00<br>';
   
  </script>";
  
}
}
?>
</h5>

            </div></p>





             <p class="card-text text-center"> <div class="timercard ">
                        <h5 class="card-title">Increment :<?php echo $increment ?></h5>
            </div></p>
           <?php
// --- PHP Part: Fetch data from DB ---
$sql = "SELECT btnstatus, next_update FROM users_list WHERE Name='$username'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$btnstatus = $row['btnstatus'];
$next_update = $row['next_update'];
?>

<!-- Collect Button -->
<form method="POST" action="">
    <button id="buttoncollectit" type="submit" name="collect_btn"
        class="btn btn-primary <?php echo $btnstatus; ?>">
        Collect
    </button>
</form>

<script>
// --- JS Part: Auto-check every second ---
function checkButtonStatus() {
    fetch("check_status.php")  // separate backend check
    .then(res => res.json())
    .then(data => {
        let btn = document.getElementById("buttoncollectit");

        if (data.showButton === true) {
            btn.style.display = "inline-block"; // show
        } else {
            btn.style.display = "none"; // hide
        }
    })
    .catch(err => console.error(err));
}

// run every second
setInterval(checkButtonStatus, 1000);
</script>

           

  </div>
</div>
 
</div></div>
 <!--end of daily earning-->
    <!--start of withdraw-->
    <div class="d-flex">
     <div  id="withdraw" class="dnone mx-auto">
<div class="card" style="width: 18rem;">
  <img src="withdrawal.jpeg" class="card-img-top" alt="...">
  <div class="card-body">
    <h4 class="card-title"><u>Withdrawable Amount</u></h4>
    <p class="card-text text-center"> <div class="timercard ">
                        <h5  class="card-title"><?php 
                        if($balance>99){
                        echo $balance;
                   }else{
                            echo "0";
                        } ?></h5>
            </div></p>
            <form method="POST" class="form-container">


    <div class="form-group">
      <label for="amount">Withdrawal Amount</label>
      <input type="number" id="amount" name="amount" placeholder="Enter amount" required>
    </div>

    <div class="form-group">
      <label for="account">Account No</label>
      <input type="number" id="account" name="account" placeholder="Enter account number" required>
    </div>
                        <input id="state" type="hidden" name="state" value="pending">
    <div class="form-group">
      <label for="method">Select Method</label>
      <select id="method" name="method" class="paymentmehtodwth" required>
        <option value="JazzCash">JazzCash </option>
        <option value="Easypaisa">Easypaisa </option>
         <option value="HBL_Bank">HBL Bank </option>
         <option value="UBL_Bank">UBL Bank </option>
        <option value="Allied_Bank">Allied Bank </option>
         <option value="Askari_Bank">Askari Bank </option>
           <option value="Naya-Pay">Naya pay </option>
              <option value="Sada-pay">Sada pay </option>
      </select>
    </div>

   
  <button type="submit" name="withdraw">Submit</button>
  </form>

    
  </div>
</div>
 
</div>
                    </div></div>
    <!--end of withdraw-->
    <div id="wf" class="withdrawpage lg-6 col-12 md-12 dnone">
                         <style>
    .form-container {
      background: transparent;
      
      border-radius: 12px;
      width: 90%;
      max-width: 350px;
     
      margin-top:20px;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 15px;
      color: white;
      
    }
    .paymentmehtodwth{
      margin-left:-3px;
    }
    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      font-size: 14px;
      margin-bottom: 5px;
      color: white;
    }
  

    input, select {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #aaa;
      font-size: 16px;
    }

    form button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #4CAF50;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }

    form button:hover {
      background: #45a049;
    }

    @media (max-width: 768px) {
      .form-container {
        width: 95%;
      }
    }
  </style>
  
</div>

        <div class="col-12 col-md-12 col-lg-12 d-flex justify-content-center mt-3 logoweb">
            <h3 ><u>Active Plan</u></h3>
    </div>
    
    


<div class="card my-3 hidden" id="plane1">
  <h5 class="card-header">PROFIT LAB</h5>
  <div class="card-body ">
    <div id="cardbody" class="visibility">
    <h3 class="card-title "><span class="epheading" id="plane_name"></span></h3>
    <p class="card-text">
    <ul class="ep1ul">
        <li>Activation Fee : 400 Rs</li>
        <li>Daily Earning : 25 RS</li>
        <li>Validity : 45 Days</li>
           <!---------------------------->
  <li class="mb-4">  <?php
// Step 1: Fetch date from DB
$sql = "SELECT pad FROM users_list WHERE Name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($db_date);
$stmt->fetch();
$stmt->close();

// Check if date exists
if ($db_date) {
    if ($db_date === "0000-00-00") {
        // Special case
        $diff = "zzzz-zz-zz";
        echo "Days Remaining: $diff";
    } else {
        // Step 2: Add 45 days to stored date
        $expiry_date = date('Y-m-d', strtotime($db_date . " +45 days"));

        // Step 3: Get today’s date
        $today = date('Y-m-d');

        // Step 4: Calculate remaining days
        $diff = (strtotime($expiry_date) - strtotime($today)) / (60 * 60 * 24);

        if ($diff > 0) {
            echo "$diff days remaining until expiry.";
        } elseif ($diff == 0) {
            echo " Today is the last day!";
        } else {
              //clear the plane
                            $sql = "UPDATE users_list SET plan = '' WHERE Name = ?";
$stmt3 = $conn->prepare($sql);
$stmt3->bind_param("s", $username);

if ($stmt3->execute()) {
    echo " ";
} else {
    echo "❌ Error: " ;
}
                            //end
            echo "Expired " . abs($diff) . " days ago.";
        }
    }
} else {
    echo "User not found or no date available.";
}
?></li>

    <!---------------------------->
        <div class="m-auto colorit text-center p-2 "><?php echo $feestate; ?></div>
    </ul>
    </p></div></div></div>

      <div class="card my-3 hidden" id="plane0">
  <h5 class="card-header">PROFIT LAB</h5>
  <div class="card-body ">
    <div id="cardbody" class="visibility">
    <h3 class="card-title "><span class="epheading" id="plane_name"></span></h3>
    <p class="card-text">
    <ul class="ep1ul">
        <li>Activation Fee : 0 Rs</li>
        <li>Daily Earning : 10 RS</li>
        <li>Validity : 45 Days</li>
         <!---------------------------->
  <li class="mb-4">  <?php
// Step 1: Fetch date from DB
$sql = "SELECT pad FROM users_list WHERE Name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($db_date);
$stmt->fetch();
$stmt->close();

// Check if date exists
if ($db_date) {
    if ($db_date === "0000-00-00") {
        // Special case
        $diff = "zzzz-zz-zz";
        echo "Days Remaining: $diff";
    } else {
        // Step 2: Add 45 days to stored date
        $expiry_date = date('Y-m-d', strtotime($db_date . " +45 days"));

        // Step 3: Get today’s date
        $today = date('Y-m-d');

        // Step 4: Calculate remaining days
        $diff = (strtotime($expiry_date) - strtotime($today)) / (60 * 60 * 24);

        if ($diff > 0) {
            echo "$diff days remaining until expiry.";
        } elseif ($diff == 0) {
            echo " Today is the last day!";
        } else {
            echo "Expired " . abs($diff) . " days ago.";
        }
    }
} else {
    echo "User not found or no date available.";
}
?></li>

    <!---------------------------->
        <div class="m-auto colorit text-center p-2 "><?php echo $feestate; ?></div>
    </ul>
    </p></div></div></div>

  <div class="card my-3 hidden" id="plane2">
  <h5 class="card-header">PROFIT LAB</h5>
  <div class="card-body ">
    <div id="cardbody" class="visibility">
    <h3 class="card-title "><span class="epheading" id="plane_name"></span></h3>
    <p class="card-text">
    <ul class="ep1ul">
        <li>Activation Fee : 800 Rs</li>
        <li>Daily Earning : 50 RS</li>
        <li>Validity : 45 Days</li>
         <!---------------------------->
  <li class="mb-4">  <?php
// Step 1: Fetch date from DB
$sql = "SELECT pad FROM users_list WHERE Name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($db_date);
$stmt->fetch();
$stmt->close();

// Check if date exists
if ($db_date) {
    if ($db_date === "0000-00-00") {
        // Special case
        $diff = "zzzz-zz-zz";
        echo "Days Remaining: $diff";
    } else {
        // Step 2: Add 45 days to stored date
        $expiry_date = date('Y-m-d', strtotime($db_date . " +45 days"));

        // Step 3: Get today’s date
        $today = date('Y-m-d');

        // Step 4: Calculate remaining days
        $diff = (strtotime($expiry_date) - strtotime($today)) / (60 * 60 * 24);

        if ($diff > 0) {
            echo "$diff days remaining until expiry.";
        } elseif ($diff == 0) {
            echo " Today is the last day!";
        } else {
              //clear the plane
                            $sql = "UPDATE users_list SET plan = '' WHERE Name = ?";
$stmt4 = $conn->prepare($sql);
$stmt4->bind_param("s", $username);

if ($stmt4->execute()) {
    echo " ";
} else {
    echo "❌ Error: " ;
}
                            //end
            echo "Expired " . abs($diff) . " days ago.";
        }
    }
} else {
    echo "User not found or no date available.";
}
?></li>

    <!---------------------------->
        <div class="m-auto colorit text-center p-2 "><?php echo $feestate; ?></div>
    </ul>
    </p></div></div></div>


  <div class="card my-3 hidden" id="plane3">
  <h5 class="card-header">PROFIT LAB</h5>
  <div class="card-body ">
    <div id="cardbody" class="visibility">
    <h3 class="card-title "><span class="epheading" id="plane_name"></span></h3>
    <p class="card-text">
    <ul class="ep1ul">
        <li>Activation Fee : 1600 Rs</li>
        <li>Daily Earning : 100 RS</li>
        <li>Validity : 45 Days</li>
           <!---------------------------->
  <li class="mb-4">  <?php
// Step 1: Fetch date from DB
$sql = "SELECT pad FROM users_list WHERE Name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($db_date);
$stmt->fetch();
$stmt->close();

// Check if date exists
if ($db_date) {
    if ($db_date === "0000-00-00") {
        // Special case
        $diff = "zzzz-zz-zz";
        echo "Days Remaining: $diff";
    } else {
        // Step 2: Add 45 days to stored date
        $expiry_date = date('Y-m-d', strtotime($db_date . " +45 days"));

        // Step 3: Get today’s date
        $today = date('Y-m-d');

        // Step 4: Calculate remaining days
        $diff = (strtotime($expiry_date) - strtotime($today)) / (60 * 60 * 24);

        if ($diff > 0) {
            echo "$diff days remaining until expiry.";
        } elseif ($diff == 0) {
            echo " Today is the last day!";
        } else {
              //clear the plane
                            $sql = "UPDATE users_list SET plan = '' WHERE Name = ?";
$stmt4 = $conn->prepare($sql);
$stmt4->bind_param("s", $username);

if ($stmt4->execute()) {
    echo " ";
} else {
    echo "❌ Error: " ;
    
}
                            //end
            echo "Expired " . abs($diff) . " days ago.";
        }
    }
} else {
    echo "User not found or no date available.";
}
?></li>

    <!---------------------------->
        <div class="m-auto colorit text-center p-2 "><?php echo $feestate; ?></div>
    </ul>
    </p></div></div></div>

    
  <div class="card my-3 hidden" id="plane4">
  <h5 class="card-header">PROFIT LAB</h5>
  <div class="card-body ">
    <div id="cardbody" class="visibility">
    <h3 class="card-title "><span class="epheading" id="plane_name"></span></h3>
    <p class="card-text">
    <ul class="ep1ul">
        <li>Activation Fee : 6400 Rs</li>
        <li>Daily Earning : 400 RS</li>
        <li>Validity : 45 Days</li>
         <!---------------------------->
  <li class="mb-4">  <?php
// Step 1: Fetch date from DB
$sql = "SELECT pad FROM users_list WHERE Name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($db_date);
$stmt->fetch();
$stmt->close();

// Check if date exists
if ($db_date) {
    if ($db_date === "0000-00-00") {
        // Special case
        $diff = "zzzz-zz-zz";
        echo "Days Remaining: $diff";
    } else {
        // Step 2: Add 45 days to stored date
        $expiry_date = date('Y-m-d', strtotime($db_date . " +45 days"));

        // Step 3: Get today’s date
        $today = date('Y-m-d');

        // Step 4: Calculate remaining days
        $diff = (strtotime($expiry_date) - strtotime($today)) / (60 * 60 * 24);

        if ($diff > 0) {
            echo "$diff days remaining until expiry.";
        } elseif ($diff == 0) {
            echo " Today is the last day!";
        } else {
                            //clear the plane
                            $sql = "UPDATE users_list SET plan = '' WHERE Name = ?";
$stmt4 = $conn->prepare($sql);
$stmt4->bind_param("s", $username);

if ($stmt4->execute()) {
    echo " ";
} else {
    echo "❌ Error: " ;
}
                            //end
            echo "Expired " . abs($diff) . " days ago.";
        }
    }
} else {
    echo "User not found or no date available.";
}
?></li>

    <!---------------------------->
        <div class="m-auto colorit text-center p-2 "><?php echo $feestate; ?></div>
    </ul>
    </p></div></div></div>


  <div class="card my-3 hidden" id="plane5">
  <h5 class="card-header">PROFIT LAB</h5>
  <div class="card-body ">
    <div id="cardbody" class="visibility">
    <h3 class="card-title "><span class="epheading" id="plane_name"></span></h3>
    <p class="card-text">
    <ul class="ep1ul">
        <li>Activation Fee : 12800 Rs</li>
        <li>Daily Earning : 800 RS</li>
        <li>Validity : 45 Days</li>
         <!---------------------------->
  <li class="mb-4">  <?php
// Step 1: Fetch date from DB
$sql = "SELECT pad FROM users_list WHERE Name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($db_date);
$stmt->fetch();
$stmt->close();

// Check if date exists
if ($db_date) {
    if ($db_date === "0000-00-00") {
        // Special case
        $diff = "zzzz-zz-zz";
        echo "Days Remaining: $diff";
    } else {
        // Step 2: Add 45 days to stored date
        $expiry_date = date('Y-m-d', strtotime($db_date . " +45 days"));

        // Step 3: Get today’s date
        $today = date('Y-m-d');

        // Step 4: Calculate remaining days
        $diff = (strtotime($expiry_date) - strtotime($today)) / (60 * 60 * 24);

        if ($diff > 0) {
            echo "$diff days remaining until expiry.";
        } elseif ($diff == 0) {
            echo " Today is the last day!";
        } else {
              //clear the plane
                            $sql = "UPDATE users_list SET plan = '' WHERE Name = ?";
$stmt4 = $conn->prepare($sql);
$stmt4->bind_param("s", $username);

if ($stmt4->execute()) {
    echo " ";
} else {
    echo "❌ Error: " ;
}
                            //end
            echo "Expired " . abs($diff) . " days ago.";
        }
    }
} else {
    echo "User not found or no date available.";
}
?></li>

    <!---------------------------->
       
        <div class="m-auto colorit text-center p-2 "><?php echo $feestate; ?></div>
    </ul>
    </p></div></div></div>

     <div class="col-12 col-md-12 col-lg-12 d-flex justify-content-center  ">
          
    </div>
     <div class="col-12 col-md-12 col-lg-12 d-flex justify-content-center  mb-1">
     <!-- active plane--->
      
<!---------------------end of active plane----->
     <button type="submit" id="planbtn" class="btn btn-success mb-4 hidden" onclick="openplan()">Buy Plan</button>
    </div>
   <div class=" card contectus d-flex flex-row mx-3">
      <div class=" card   contectlogo">
        <img src="female.png" class="img-fluid imgrepresenter">
    </div>
    <div class="contect-body">
      <div><h4>Customer service</h4>
      <a href="https://wa.me/923087221646" target="_blank" title="923087221646" class=" pt-2 pb-1 color-light px-3 badge rounded-pill bg-success"><h6><i class="me-3 fa-brands fa-whatsapp"></i>Contect US</h6></a></div>
    </div>
   
   </div>
    <!--------------------------Salary System-----> 

    <!---------------------------Salary System-----> 
   
    <!---Team-----> 
    
    <style>
    
    table {
        width: 90%;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.1); /* semi-transparent */
    }
    th, td {
        padding: 10px;

        text-align: left;
    }
   
    tr:hover {
        background: rgba(255, 255, 255, 0.05);
    }
  .tableresponse{
    overflow-x: auto;
    margin:10px;
  }
  .tableresponse::-webkit-scrollbar {
    height: 10px;              /* height of horizontal scrollbar */
}

.tableresponse::-webkit-scrollbar-thumb {
    background-color: rgba(4, 42, 58, 1);    /* scrollbar color */
    border-radius: 5px;
}

.tableresponse::-webkit-scrollbar-track {
    background-color:  rgba(5, 45, 62, 1); /* track color */
}

/* For Firefox */
.tableresponse {
    scrollbar-width: auto;     /* "auto" or "thin" */
    scrollbar-color:#09c69aa3  #ffffff;
}

    </style>
<div class="col-12 col-md-12 col-lg-12 d-flex justify-content-center logoweb mt-3">
            <h3 ><u>Your Team</u></h3>
    </div>
<?php

// Prepare and execute query
$stmt = $conn->prepare("SELECT * FROM users_list WHERE ref_code = ?");
$stmt->bind_param("s", $joiningcode);
$stmt->execute();
$result = $stmt->get_result();
$Sr_no = 1;
?>
<div class=" tableresponse">
<table class="mx-auto ">
    <thead class="colorit">
        <tr>
          <th>Sr NO</th>
            <th>User Name</th>
            <th>Investment</th>
          
            <th title="These are the persons that are joined from the link of your member (your indirect members from this member)">Team Members</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): 
         $invest = $row['plan'];
         if($invest=="plane1"){
          $invested = 400;
         }else if ($invest=="plane2"){
          $invested = 800;
         }else if ($invest=="plane3"){
          $invested = 1600;
         }else if ($invest=="plane4"){
          $invested = 6400;
         }else if ($invest=="plane5"){
          $invested = 12800;
         }else{
              $invested =0;
         }
        // Step 1: Get the joining_code
$stmta = $conn->prepare("SELECT joiningcode FROM users_list WHERE Name = ?");
$stmta->bind_param("s", $row['Name']);
$stmta->execute();
$stmta->bind_result($member_joining_code); // store in variable
$stmta->fetch();
$stmta->close();

// Step 2: Count how many users have ref_code = $member_joining_code
$stmtb = $conn->prepare("SELECT COUNT(*) FROM users_list WHERE ref_code = ?");
$stmtb->bind_param("s", $member_joining_code);
$stmtb->execute();
$stmtb->bind_result($indirect_member);
$stmtb->fetch();
$stmtb->close();

// Now $member_joining_code has the joining code of the user
// $indirect_member has the number of indirect members

          ?>

        <tr>
            <td data-label="ID"><?php echo $Sr_no;  ?></td>
            <td data-label="ID"><?php echo $row['Name']; ?></td>
            <td data-label="Name"><?php echo $invested; ?>.Rs</td>
           
             <td data-label="Email"><?php echo  $indirect_member; ?></td>
        </tr>
        <?php $Sr_no =$Sr_no+1; ?>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5">Oops! Looks like you don’t have any team members yet. Invite members to see them here!</td></tr>
    <?php endif; ?>
    </tbody>
</table></div>
<!---end of team---->
   <!-- Footer -->
        <div class="footer">
       <p style="text-align:center; font-size:14px; margin-top:20px; margin-bottom:55px " >
    © 2025 <strong>Zee Coders</strong>. All rights reserved. <br>
    Designed & Developed with ❤️ by <strong>Zeeshan Jameel</strong>.
</p>
        </div>
    </div>
  <!-- Footer -->
   <footer>
  <div class="footer-container">
    <!-- Home -->
    <div class="footer-item">
      <a href="https://profitlab.store/myaccount.php">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
    </div>

    <!-- Team -->
    <div class="footer-item">
      <a href="https://profitlab.store/cashout.php">
        <i class="fa-regular fa-credit-card"></i>
        <span>Payment</span>
      </a>
    </div>

    <!-- Chat -->
    <div class="footer-item">
      <a href="https://profitlab.store/chat.php">
        <i class="fa-solid fa-comment"></i>
        <span>Admin Contect</span>
      </a>
    </div>

    <!-- Deals -->
    <div class="footer-item">
      <a href="https://profitlab.store/homepage/home.php">
        <i class="fa-solid fa-handshake"></i>
        <span>Planss</span>
      </a>
    </div>
  </div>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="homepage/homepage.js"></script>
</body>
</html>
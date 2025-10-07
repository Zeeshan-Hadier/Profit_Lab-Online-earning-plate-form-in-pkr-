<?php
     $host = "localhost";      
$usernamed = "root";       
$password = "";           
$conn = mysqli_connect($host, $usernamed, $password, "logedin_users");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
    session_start(); //n 
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    // 🔒 Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
    // Get from session
            }else{
                {
    die("Connection failed: ");
}
            }
       
          
}
// PHP wrapper to satisfy InfinityFree scanner
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROFIT LAB</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="homepage.css?v=6">
    <link rel="icon" type="image/png" href="favi-icon.png">
    
</head>
<body>
    <?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['myValue']) && $_POST['myValue'] === 'plane0') {
        $sql = "SELECT plan FROM users_list WHERE Name = '$username'";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
     $row = mysqli_fetch_assoc($result);
      $plan = $row['plan'];
}if (in_array($plan, ["plane1", "plane2", "plane3", "plane4", "plane5"])){

    echo "<script>alert('You already have a paid plan so cant active this plan!');</script>";
} 
else {
    $sql = "UPDATE users_list 
        SET plan = 'plane0', statefordeposit = 'Approved' 
        WHERE Name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
if ($stmt->execute()) {
  echo "<script>alert('Free Plan Activated Successfully!');</script>";
} else{
        echo "<script>alert('error occors');</script>";}
    }
    } }
?>
    <!-- Navbar -->
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light d-flex justify-content-between" style="z-index:150; background:rgb(7,70,97);">
  <a class="navbar-brand logo text-light" href="https://profitlab.store/myaccount.php">PROFIT LAB</a>
  <div class="d-flex">
    <button class="mx-1 p-1 btn btn-outline-light" type="button">My Account</button>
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
  btn.style.width = originalBtnWidth * 2 + "px"; // 2x width when sidebar closed
});

</script>


  <!-- Marquee -->
  <div class="text-center marqueeline">
    <marquee>
      <p>
        This web is Launch on 01 sep 2025 
        <span style="margin-left:8em;"></span> kindly make 1 account in one device 
        <span style="margin-left:8em;"></span> Make sure to not shere your password with any one 
        <span style="margin-left:8em;"></span> In the case of any confusion contect with the sppourt manger of our team 
        <span style="margin-left:8em;"></span> Withdraw once in a day donot submit 2nd withdrawal request until 1st approved
      </p>
    </marquee>
  </div>

    <!-- Cards Section -->
    <div class="container">
        

        <!-- Earning Plans Section -->
       <div class="containerp"> <div class="row my-5 ">
            <div class="col-md-6">
                <h3>Earning Plans</h3>
                <p>Choose one From these </p>
            </div>
            <hr>
            <!--start of plane-->
            <div class="col-12 ep py-3 my-3 row">
                <form action=" " method="Post">
                    <input type="hidden" name="myValue" value="plane0">
                <button id="epbtn" class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Free Plan</h4>
               <h6>Deposit 0 RS <br> Daily Profit :10Rs<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                  <h5 style="background-color:Green;border-radius:40px">Available</h5>
               </div>
                </button></form>
            </div>
            <!----plane end---->
            <!--start of plane-->
            <div class="col-12 ep py-3 my-3 row">
                <form action="ep1.php" method="Post">
                    <input type="hidden" name="myValue" value="plane1">
                <button id="epbtn" onclick="epshow()" class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Starter Plan</h4>
               <h6>Deposit 400 RS <br> Daily Profit :25Rs<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                  <h5 style="background-color:Green;border-radius:40px">Available</h5>
               </div>
                </button></form>
            </div>
            <!----plane end---->
         <!--start of plane 2-->
            <div class="col-12 ep py-3 my-3 row">
                <form action="ep1.php" method="Post">
                    <input type="hidden" name="myValue" value="plane2">
                <button id="epbtn" onclick="epshow()" class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Basic Plan</h4>
               <h6>Deposit 800 Rs <br> Daily Profit :50 RS<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                  <h5 style="background-color:Green;border-radius:40px">Available</h5>
               </div>
                </button></form>
            </div>
            <!----plane end---->
            <!--start of plane 3-->
            <div class="col-12 ep py-3 my-3 row">
                <form action="ep1.php" method="Post">
                    <input type="hidden" name="myValue" value="plane3">
                <button id="epbtn" onclick="epshow()" class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Bronze Plan</h4>
               <h6>Deposit 1600 RS <br> Daily Profit :100 RS<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                  <h5 style="background-color:Green;border-radius:40px">Available</h5>
               </div>
                </button></form>
            </div>
            <!----plane end---->
             <!--start of plane 4-->
            <div class="col-12 ep py-3 my-3 row">
                <form action="ep1.php" method="Post">
                    <input type="hidden" name="myValue" value="plane4">
                <button id="epbtn" onclick="epshow()" class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Ultimate Plan</h4>
               <h6>Deposit 6400 RS <br> Daily Profit :400 RS<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                  <h5 style="background-color:Green;border-radius:40px">Available</h5>
               </div>
                </button></form>
            </div>
            <!----plane end---->
             <!--start of plane 5-->
            <div class="col-12 ep py-3 my-3 row">
                <form action="ep1.php" method="Post">
                    <input type="hidden" name="myValue" value="plane5">
                <button id="epbtn" onclick="epshow()" class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Standard Plan</h4>
               <h6>Deposit 12800 RS <br> Daily Profit :800 RS<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                  <h5 style="background-color:Green;border-radius:40px">Available</h5>
               </div>
                </button></form>
            </div>
            <!----plane end---->
             <!-------------------start of plane locked planes-------------------->
            <div class="col-12 ep py-3 my-3 row">
                
                    
                <button id=""  class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Elite Plan</h4>
               <h6>Deposit 18000 RS <br> Daily Profit :1125 RS<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                <h5 style="background-color:red;border-radius:40px">Locked</h5>
               </div>
                </button>
            </div>
            <!---- plane end---->
             <div class="col-12 ep py-3 my-3 row">
                
                    
                <button id=""  class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Sumpreme Plan</h4>
               <h6>Deposit 26000 RS <br> Daily Profit :1625 RS<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                <h5 style="background-color:red;border-radius:40px">Locked</h5>
               </div>
                </button>
            </div>
            <!---- plane end---->
             <div class="col-12 ep py-3 my-3 row">
                
                    
                <button id=""  class="earningplanebtn row">
                 <div class="circle"></div>
                <div class="col-6">
                   
               <h4 class="logoweb">   Master Plan</h4>
               <h6>Deposit 40000 RS <br> Daily Profit :2500 RS<br>Days:45</h6>
               </div>
               <div class="col-5 float-end img">
                <img src="bnimg.webp" class="img-fluid img ">
                <h5 style="background-color:red;border-radius:40px">Locked</h5>
               </div>
                </button>
            </div>
            <!---- locked plane end---->
            
            
        </div>
        </div>

        <!-- Footer -->
        <div class="footer mb-3">
            <p style="text-align:center; font-size:14px; margin-top:20px;">
    © 2025 <strong>Zee Coders</strong>. All rights reserved. <br>
    Designed & Developed with ❤️ by <strong>Zeeshan Jameel</strong>.
</p>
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
</footer>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="homepage.js"></script>
</body>
</html>

<?php
// Database connection
$host = "localhost";     
$usernamed = "root";       
$password = "";           
$conn = mysqli_connect($host, $usernamed, $password, "logedin_users");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "DELETE FROM `viptable` WHERE `total_team_investment` = 0";

if ($conn->query($sql) === TRUE) {
    
} else {
    echo "Error deleting rows: " . $conn->error;
}

// Run insert only if form submitted with POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data safely
    $username = $conn->real_escape_string($_POST['username']);
    $vip_level = $conn->real_escape_string($_POST['vip_level']);
    $total_team_investment = $conn->real_escape_string($_POST['total_team_investment']);
    $own_investment = $conn->real_escape_string($_POST['own_investment']);

    // Insert into viptable
    $sql = "INSERT INTO viptable (username, vip_level, total_team_investment, own_investment) 
            VALUES ('$username', '$vip_level', '$total_team_investment', '$own_investment')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Application submitted successfully!'); window.location='level.php';</script>";
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ID LEVEL</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="homepage/homepage.css?v=7">
</head>
<style>
    .mainvip{
        background-color:rgba(255, 255, 255, 0.71);
        color:rgb(7, 70, 97);
        border-radius: 10px;
         box-shadow: 0px 0px 2px  black;
    }
    .vip1{
          border-radius: 10px;
         box-shadow: 0px 0px 2px  black;
    }
    .button-86 {
  all: unset;
  width: 80px;
  height: 20px;
  font-size: 16px;
  background: transparent;
  border: none;
  position: relative;
  color: white;
  cursor: pointer;
  z-index: 1;
  padding: 10px 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  white-space: nowrap;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
}

.button-86::after,
.button-86::before {
  content: '';
  position: absolute;
  bottom: 0;
  right: 0;
  z-index: -99999;
  transition: all .4s;
}

.button-86::before {
  transform: translate(0%, 0%);
  width: 100%;
  height: 100%;
  background:  rgb(7,70,97);
  border-radius: 10px;
}

.button-86::after {
  transform: translate(10px, 10px);
  width: 35px;
  height: 35px;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(5px);
  -webkit-backdrop-filter: blur(5px);
  border-radius: 50px;
}

.button-86:hover::before {
  transform: translate(5%, 20%);
  width: 110%;
  height: 110%;
}

.button-86:hover::after {
  border-radius: 10px;
  transform: translate(0, 0);
  width: 100%;
  height: 100%;
}

.button-86:active::after {
  transition: 0s;
  transform: translate(0, 5%);
}
.colorblack{
    color:black;
}

 .form-container {
      background: transparent;
      padding: 15px;
      border-radius: 12px;
      box-shadow: 5px 5px 0px rgba(7,70,97);
      width: 300px;
      border:2px solid rgb(7,70,97);
      background-color:rgba(255, 255, 255, 0.71);
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #444;
    }
    .form-group input {
      width: 100%;
      padding: 10px;
      border-radius: 4px;
      
      
      font-size: 14px;
    }
    .form-group input:focus {
      border-color: #4f46e5;
      outline: none;
    }
    .btns {
      width: 100%;
      padding: 12px;
      background: rgb(7,70,97);
      color: white;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btns:hover {
      background: rgba(2, 33, 46, 0.88);
     
    }
</style>
<body class="mx-auto">

  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light d-flex justify-content-between" style="z-index:150; background:rgb(7,70,97);">
  <a class="navbar-brand logo text-light" href="https://profitlab.store/myaccount.php">PROFIT LAB</a>
  <div class="d-flex">
    <button class="mx-1 p-1 btn btn-outline-light" type="button">My Account</button>
   <button class="zindx mx-2  p-1 btn btn-outline-light" style="font-size:20px; width:40px;" id="toggleBtn">☰</button>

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
</style>

<div id="overlay"></div>

<div class="sidebar" id="sidebar">
  <ul>
    <li><a href="https://profitlab.store/myaccount.php"><i class="fa-solid fa-house mx-3"></i>My Account</a></li>
    <li><a href="https://profitlab.store/cashout.php"><i class="fa-solid fa-comment mx-3"></i>Payment</a></li>
    <li><a href="https://profitlab.store/chat.php"><i class="fa-solid fa-comment mx-3"></i>Admin Contact</a></li>
    <li><a href="https://profitlab.store/homepage/home.php"><i class="fa-solid fa-handshake mx-3"></i>Plans</a></li>
    <li><a href="https://profitlab.store/homepage/home.php"><i class="fa-solid fa-wallet mx-3"></i>Salary & Prize</a></li>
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
<!--------------------------------------------------------------------------------------------------------->
<div class="d-flex my-3">
<h1 id="heading" style="color:rgb(7,70,97)" class="mx-auto"><u>Salary & Prize</u></h1>
</div>


<div class=" m-3  d-flex flex-column" >
    <div class="form-container mx-auto ">
    <h2 style="color:rgb(7,70,97);">Application</h2>
    <form  method="POST">
        <div class="d-flex">
      <div class="form-group mx-1">
        
        <input type="text" name="username" placeholder="User_name" id="username" required>
      </div>
      <div class="form-group">
        
        <input type="text" name="vip_level" placeholder="Vip level" id="vip_level" required>
      </div></div>
      <div class="d-flex">
      <div class="form-group mx-1">
        
        <input type="number" step="1" placeholder="Team investment" name="total_team_investment" id="total_team_investment" required>
      </div>
      <div class="form-group">
        
        <input type="number" step="1" placeholder="Your Investment" name="own_investment" id="own_investment" required>
      </div></div>
      <button type="submit" class="btns">Submit Application</button>
    </form>
  </div></div>


<div class="mainvip mx-3 my-2 mb-5 d-flex flex-column">
<div class="mx-auto my-4"><h3><u>Privileges unlocked 💰 </u></h3></div>
<div class="vip1 mx-4 my-2">
   <h5 class="my-2 mx-2"> <i class="fa-solid fa-crown mx-1"></i>Vip 1</h5>
   <hr>
   <div class="colorblack mx-3 my-2">
    Bounous Price: 500.RS<br><hr>
    Requirement ?<br>
    Total level 1 Team investment : 5000.Rs<br>
    Own Investment : 400.RS <br>
     <button class="button-86 mx-auto my-3" role="button">Salary 0.RS</button>
   </div>
</div>
<!--------->
<div class="vip1 mx-4 my-2">
   <h5 class="my-2 mx-2"> <i class="fa-solid fa-crown mx-1"></i>Vip 2</h5>
   <hr>
   <div class="colorblack mx-3 my-2">
    Bounous Price: 1000.RS<br><hr>
    Requirement ?<br>
    Total level 1 Team investment : 11750.RS<br>
    Own Investment : 800.RS
    <br>
     <button class="button-86 mx-auto my-3" role="button">Salary 0.RS</button>
   </div>
</div>
<!--------->
<div class="vip1 mx-4 my-2">
   <h5 class="my-2 mx-2"> <i class="fa-solid fa-crown mx-1"></i>Vip 3</h5>
   <hr>
   <div class="colorblack mx-3 my-2">
    Bounous Price: 2000.RS<br><hr>
    Requirement ?<br>
    Total level 1 Team investment : 20900.RS<br>
    Own Investment : 1600.RS<br>
     <button class="button-86 mx-auto my-3" role="button">Salary 0.RS</button>
   </div>
</div>
<!--------->
<div class="vip1 mx-4 my-2">
   <h5 class="my-2 mx-2"> <i class="fa-solid fa-crown mx-1"></i>Vip 4</h5>
   <hr>
   <div class="colorblack mx-3 my-2">
    Bounous Price: 4000.RS<br><hr>
    Requirement ?<br>
    Total level 1 Team investment :54067.RS<br>
    Own Investment : 6400.Rs
     <button class="button-86 mx-auto my-3" role="button">Salary 4000.RS</button>
   </div>
</div>
<!--------->
<div class="vip1 mx-4 my-2">
   <h5 class="my-2 mx-2"> <i class="fa-solid fa-crown mx-1"></i>Vip 5</h5>
   <hr>
   <div class="colorblack mx-3 my-2">
    Bounous Price: 10000.RS<br><hr>
    Requirement ?<br>
    Total level 1 Team investment :85907.RS<br>
    Own Investment : 6400.RS<br>
     <button class="button-86 mx-auto my-3" role="button">Salary 10000.RS</button>
   </div>
</div>
<!--------->

</div>




<hr>


<!--------------------------------------------------------------------------------------------------------->

<hr>

  <footer style="z-index:1000;">
  <div class="footer-container">
    <!-- Home -->
    <div class="footer-item">
      <a href="https://profitlab.store/myaccount.php">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
    </div>

    <!-- Team -->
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
        <span>Chat</span>
      </a>
    </div>

    <!-- Deals -->
    <div class="footer-item">
      <a href="https://profitlab.store/homepage/home.php">
        <i class="fa-solid fa-handshake"></i>
        <span>Deals</span>
      </a>
    </div>
  </div>
</footer>

  <script src="https://kit.fontawesome.com/a076d05399.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="homepage/homepage.js"></script>
</body>
</html>

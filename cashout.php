<?php
// PHP wrapper to satisfy InfinityFree scanner
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profit Lab</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="homepage/homepage.css?v=6">
  <link rel="icon" type="image/png" href="favi-icon.png">
</head>
<body class="mx-auto">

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
<!-------------------------------------------------->
<!-- Chat Header -->
  <div class="card mx-2 chead mx-auto">
    <div class="row container" style="height:100%">
      <div class="col-lg-3 col-md-3 col-3 d-flex align-items-center m-0 p-0">
        <h2 class="colorit my-auto py-1 px-2 fw-bold chatpl">PL</h2>
      </div>
      <div class="col-lg-5 col-md-5 col-5 d-flex align-items-center m-0 p-0">
        <div class="m-0 p-0">
          <h6 class="fw-bold m-0 p-0" style="color:rgb(7, 70, 97);font-weight:900;">Methods </h6>
          <span class="chatherotext m-0 p-0" style="font-size:15px">Details are given</span>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-4 d-flex align-items-center m-0 p-0">
        <h4 class="seclogo m-0 "><i class="fa-solid fa-shield-halved m-0 "></i> secure</h4>
      </div>
    </div>
  </div>

  <!-- Main Chat -->
  <div class="mainchat card mx-auto">
    <h4 class="seclogo"><i class="fa-regular fa-credit-card"></i> Payment</h4>
    <h3 style="color:rgb(7, 70, 97); margin-left:15px; font-weight:600;">Payment Methods</h3>
    <div class="textmain">All methods are given kindly read carefully and select the most suitable one for you , </div>

    <!-- Easypasa -->
    <span  class="color-light badge">
      <div class="row contectrow mx-auto my-5">
        <div class="col-md-3 col-lg-3 col-3 mx-2 my-1">
            
          <div style="font-size:50px "><i class="fa-brands fa-1 chatlogo py-1"></i></div>
        </div>
        <div class="col-md-7 col-7 col-lg-7 mx-2 my-1 mx-2 py-1 p-0 m-0 justify-content-around">
          <h3 class="contectbodyheading p-0 m-0">Easypaisa</h3>
          <div class="contectbodytext p-0 my-1">Tax : 0% || With in Half day </div>
        </div>
      </div>
</span>

    <!-- Jazz Cash -->
   <span  class="color-light badge">
      <div class="row contectrow mx-auto mb-5">
        <div class="col-md-3 col-lg-3 col-3 mx-2 my-1">
          <div style="font-size:50px"><i class="fa-brands fa-2 chatlogo py-1"></i></div>
        </div>
        <div class="col-md-7 col-7 col-lg-7 mx-2 my-1 py-1 p-0 m-0 justify-content-around">
          <h3 class="contectbodyheading p-0 m-0">Jazz Cash</h3>
          <div class="contectbodytext p-0 my-1">Tax : 0.5% || With in Half day </div>
        </div>
      </div>
</span>
   <!-- Naya pay -->
   <span  class="color-light badge">
      <div class="row contectrow mx-auto mb-5">
        <div class="col-md-3 col-lg-3 col-3 my-1">
          <div style="font-size:50px"><i class="fa-brands fa-3 chatlogo py-1"></i></div>
        </div>
        <div class="col-md-7 col-7 col-lg-7 mx-2 my-1 py-1 p-0 m-0 justify-content-around">
          <h3 class="contectbodyheading p-0 m-0">Naya Pay</h3>
          <div class="contectbodytext p-0 my-1">Tax : 1% || With in Half day </div>
        </div>
      </div>
</span>
<!-- Sada pay -->
   <span  class="color-light badge">
      <div class="row contectrow mx-auto mb-5">
        <div class="col-md-3 col-lg-3 col-3 mx-2 my-1">
          <div style="font-size:50px"><i class="fa-brands fa-4 chatlogo py-1"></i></div>
        </div>
        <div class="col-md-7 col-7 col-lg-7 mx-2 my-1 py-1 p-0 m-0 justify-content-around">
          <h3 class="contectbodyheading p-0 m-0">Sada pay</h3>
          <div class="contectbodytext p-0 my-1">Tax : 0% || With in Half day </div>
        </div>
      </div>
</span>

    <!---tips--->
<hr>
<ol class="tipsforchat mx-3">
<li>if your deposit or withdrawal status doesnot approved within Half working day then kindly contect to admin</li>
<li>Admin will never ask for your password or any OTP</li>
<li>Stay updated</li>
<li><br><span style="color:red;">Disclaimer : These are just Method Details Withdwal will be uploded from home page</span></li>
</ol>
</div>  </div>

  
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

  <script src="https://kit.fontawesome.com/a076d05399.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="homepage/homepage.js"></script>
</body>
</html>

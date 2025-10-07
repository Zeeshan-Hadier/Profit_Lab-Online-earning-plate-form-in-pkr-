<?php
// PHP wrapper to satisfy InfinityFree scanner
?>
<!DOCTYPE html>
<html lang="en" class="m-0 p-0 " style="overflow-x:hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROFIT LAB </title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/png" href="favi-icon.png">
    <link rel="stylesheet" href="homepage.css?v=6">
  
</head>
<body style=" width:100%; overflow-x:hidden;">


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
    if (isset($_POST["myValue"])) {
        $receivedValue = $_POST["myValue"];
            $_SESSION["myValue"] = $receivedValue;
            if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Get from session
            }

          
}

//data base file uploding
if (isset($_POST['upload'])) {
    if (!isset($_SESSION['username'])) {
        die("No username in session.");
    }
    $username = $_SESSION['username'];

    // Get plan value from the session
    $receivedValue = $_SESSION['myValue'] ?? '';

    // Check if both plan and image are provided
    if (empty($receivedValue)) {
        die("No plan selected. Please select a plan first.");
    }
  $trxtid = $_POST['TrxtID'] ?? '';
   $state   = trim($_POST['statefordeposit']);
        if (empty($trxtid)) {
            die("No Trxt ID provided.");
        }
    if (empty($_FILES['image']['name'])) {
        die("No image uploaded. Please upload an image.");
    }

    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $targetPath = "images/" . basename($imageName);

    if (move_uploaded_file($tmpName, $targetPath)) {
        // Only update if both conditions are met
        $sql = "UPDATE users_list 
                SET images = '$targetPath', plan = '$receivedValue' , trxtID = '$trxtid', Statefordeposit ='$state'
                WHERE Name = '$username'";
        if ($conn->query($sql) === TRUE) {
            header("Location: ../myaccount.php");
            exit();
        } else {
            echo "Database error: " . $conn->error;
        }
    } else {
        echo "Error uploading file.";
    }
}

//end of file uploading


        if ($receivedValue == "plane1") {
           
        echo "<script>
    document.addEventListener(`DOMContentLoaded`, function() {
       eps1(); // Call your function here
   });
   
</script>";
    
        }
         else if  ($receivedValue == "plane2") {
           
        echo "<script>
    document.addEventListener(`DOMContentLoaded`, function() {
       ep2(); // Call your function here
   });
   
</script>";
    
        } else if  ($receivedValue == "plane3") {
           
        echo "<script>
    document.addEventListener(`DOMContentLoaded`, function() {
       ep3(); // Call your function here
   });
   
</script>";
    
        } 
         else if  ($receivedValue == "plane4") {
          
        echo "<script>
    document.addEventListener(`DOMContentLoaded`, function() {
       ep4(); // Call your function here
   });
   
</script>";
    } 
     else if  ($receivedValue == "plane5") {
          
        echo "<script>
    document.addEventListener(`DOMContentLoaded`, function() {
       ep5(); // Call your function here
   });
   
</script>";
    } 
    }
 else {
    
echo "<script>
    let a = 1;
    if (a === 1) {
        if (confirm('You did not  select any plan. Kindly go to the plans section and select a page')) {
            a++;
        }
    }
    document.getElementsByTagName('body')[0].classList.add('hidden');
</script>";


}
?>  
    <!-- Navbar -->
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

    <!------------ep1------------->
   <div class="card">
  <h5 class="card-header">PROFIT LAB</h5>
  <div class="card-body ">
    <div id="cardbody" class="visibility">
    <h3 class="card-title "><span class="epheading" id="plane_name"></span></h3>
    <p class="card-text">
    <ul class="ep1ul">
        <li id="dpositpay"></li>
        <li id="dayearn"></li>
        <li id="validation"></li>
    </ul>
    </p>
    <h3 class="card-title "><span class="epheading">Payment Process</span></h3>
    <p>if the limit of our one account is full you should try alternative   </p>
    
    <!--card foradid--->
    
<div class="card m-0 p-0" style="width: 18rem;">
  <div class="card-body">
   
    <h4 class="d-flex align-items-center">

  <img src="../jclogo.png" class="img-fluid ms-2" alt="JazzCash Logo" style="height: 60px;">
</h4>
    
    <div class="d-flex justify-content-between align-items-center">
      <span>Account NO</span> 
      <div id="accountno">03030271955</div>
      <div id="buttonofcopyaccountno" class="ms-2" style="cursor:pointer;">
        <i class="fa-solid fa-copy"></i>
      </div>
    </div>

    <br>
    <p class="card-text">Account Holder: Zeeshan Malik</p>
  </div>
</div>
    <!---card end-->
    <!--card foradid--->
<div class="card m-0 p-0 my-1" style="width: 18rem;">
  <div class="card-body">
    <h4 class="d-flex align-items-center">
      <img src="../eplogo.png" class="img-fluid ms-2" alt="Easypaisa Logo" style="height: 60px;">
    </h4>
    
    <div class="d-flex justify-content-between align-items-center">
      <span>Account NO</span> 
      <span id="epaccountno">03421421646</span>
      <div id="buttonofcopyepaccountno" class="ms-2" style="cursor:pointer;">
        <i class="fa-solid fa-copy"></i>
      </div>
    </div>

    <br>
    <p class="card-text">Account Holder: Zeeshan Haider</p>
  </div>
</div>
<!---card end-->

<script>
document.addEventListener("DOMContentLoaded", () => {
  const epcopyBtn = document.getElementById("buttonofcopyepaccountno");
  const epaccountNo = document.getElementById("epaccountno");

  if (epcopyBtn && epaccountNo) {
    epcopyBtn.addEventListener("click", () => {
      const textToCopy = epaccountNo.textContent.trim();
      navigator.clipboard.writeText(textToCopy)
        .then(() => alert("Copied: " + textToCopy))
        .catch(err => alert("Failed to copy: " + err));
    });
  }
});
</script>


   
    <form action="" method="post" enctype="multipart/form-data">
    <input type="file" accept=".png, .jpg, .jpeg" name="image" id="payproof" required>
    <input type="text" id="trxt" name="TrxtID" class="bg-light" placeholder="Enter Trxt ID Please" required>
    <input id="statefordeposit" type="hidden" name="statefordeposit" value="pending">
    <button type="submit" name="upload" class="btn epbtn btn-primary">submit</button>
    </form>
   </div>
  </div>
   
</div>

    <!-- end of ep-->
    <!-- Footer -->
        <div class="footer mb-4 ft">
           <p style="text-align:center; font-size:14px; margin-top:20px;">
    © 2025 <strong>Zee Coders</strong>. All rights reserved. <br>
    Designed & Developed with ❤️ by <strong>Zeeshan Jameel</strong>.
</p>
        </div>
    </div>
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
    <script src="homepage.js" defer></script>
    
</body>
</html>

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
 <link rel="stylesheet" href="homepage/homepage.css?v=6">
    
    
</head>
<style>
    .tophead{
    background-color:rgb(7,70,97);  
    border-radius:30px;

    }


    </style>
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
// Database connection
$host = "localhost";      
$usernamed = "u857903104_Zeeshan";       
$password = "Qutbalg#46";           
$conn = mysqli_connect($host, $usernamed, $password, "u857903104_logedin_users");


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
        <li><a href="https://profitlab.store/withdraw.php"><i class="fa-solid fa-money-bill-transfer mx-3"></i>Withdra History</a></li>
       <li class="mx-auto my-2" style="width:120px; list-style:none;">
  <a href="https://profitlab.store/logout.php" 
     class="bg-danger rounded-pill my-1 mb-2 d-block text-center text-white text-decoration-none py-2">
    <i class="fa-solid fa-right-from-bracket mx-1"></i> LOG-OUT
  </a>
</li>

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


       <div class="text-center  marqueeline">
        <marquee> <p>
    This web is Launch on 01 sep 2025 <span style="margin-left:8em; padding:0%; margin:0%;"></span> kindly make 1 account in one device<span style="margin-left:8em; padding:0%; margin:0%;"></span> Make sure to not shere your password with any one <span style="margin-left:8em; padding:0%; margin:0%;"></span> In the case of any confusion contect with the sppourt manger of our team<span style="margin-left:8em; padding:0%; margin:0%;"></span> Withdraw once in a day donot submit 2nd withdrawal request until 1st approved
  </p></marquee>
    </div >
   
<?php
// Example connection (adjust with your own DB details)

// Fetch withdrawals for this user
$sql = "SELECT User_Name, `Withdraw amount`,`Account NO`,`Account type`, State FROM withdraw WHERE User_Name = '$username'";
$result = $conn->query($sql);
?>

<style>
  h4 {
    text-align: center;
    color: #074661;
  }
  table.withdraw-table {
    width: 100%;
    border-collapse: collapse;
    margin: 15px 0;
    font-size: 15px;
    text-align: center;
    background: White;
    color:black;
    border-radius: 8px;
    overflow: hidden;
  }
  table.withdraw-table , table.withdraw-table td {
    padding: 12px 15px;
    border: 1px solid #074661;
    color: black;
  }
  th{
     padding: 12px 15px;
    border: 1px solid #074661;
    color: white;
  }
  table.withdraw-table th {
    background: #074661;
    font-weight: bold;
  }
  .state-approved {
    color: lightgreen;
    font-weight: bold;
  }
  .state-pending {
    color: orange;
    font-weight: bold;
  }
  .state-rejected {
    color: red;
    font-weight: bold;
  }
/* ensure wrapper allows horizontal scroll */
.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch; /* smooth on mobile */
  width: 100%;
}

/* make table wider than wrapper so scroll appears */
.withdraw-table {
  min-width: 800px; /* adjust to your needs (set to total columns width) */
  width: auto;      /* remove width:100% if present */
  border-collapse: collapse;
}

/* prevent wrapping inside cells to force horizontal overflow */
.withdraw-table th,
.withdraw-table td {
  white-space: nowrap;
  padding: 12px 15px;
  border: 1px solid #074661;
  color: black;
}

/* header style */
.withdraw-table th {
  background: #074661;
  color: #fff;
}

/* alternating rows and hover */
.withdraw-table tr:nth-child(even) { background: #f7f7f7; }
.withdraw-table tr:nth-child(odd)  { background: #ffffff; }
.withdraw-table tr:hover { background: #e6f3f8; }

/* custom horizontal scrollbar (WebKit browsers) */
.table-responsive::-webkit-scrollbar { height: 10px; }
.table-responsive::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 5px; }
.table-responsive::-webkit-scrollbar-thumb { background: #074661; border-radius: 5px; }
.table-responsive::-webkit-scrollbar-thumb:hover { background: #06384d; }

/* custom scrollbar for Firefox */
.table-responsive { scrollbar-width: thin; scrollbar-color: #074661 #f1f1f1; }


</style>

<div class="card m-1 p-1">
  <h4 class="my-1 bg-light">User Withdrawal History</h4>

  <?php
  if ($result->num_rows > 0) {
    echo "<div class='table-responsive'>";
      echo "<table class='withdraw-table '>";
      echo "<tr><th>User</th><th>Amount</th><th>Account No</th><th>Account Type</th><th>Status</th></tr>";

      while ($row = $result->fetch_assoc()) {
          $stateClass = "";
          if ($row['State'] == "Approved") $stateClass = "state-approved";
          elseif ($row['State'] == "pending") $stateClass = "state-pending";
          elseif ($row['State'] == "Rejected") $stateClass = "state-rejected";

          echo "<tr>";
          echo "<td>" . htmlspecialchars($row['User_Name']) . "</td>";
          echo "<td>Rs. " . htmlspecialchars($row['Withdraw amount']) . "</td>";
         echo "<td>" . htmlspecialchars($row['Account NO']) . "</td>";
echo "<td>" . htmlspecialchars($row['Account type']) . "</td>";
          echo "<td class='$stateClass'>" . htmlspecialchars($row['State']) . "</td>";
          echo "</tr>";
      }

      echo "</table>";
      echo "</div>";
  } else {
       echo "<div class='table-responsive'>";
       echo "<table class='withdraw-table '>";
        echo "<tr><th>User</th><th>Amount</th><th>Status</th></tr>";
        echo "<td>". htmlspecialchars($username) ."</td>";
         echo "<td> No Data Found </td>";
         echo "<td> No Data Found </td>";
             echo "</table>";
             echo "</div>";
  }
  ?>
</div>
<!---------------------Company Recent 10 Withdrawals -------------------------- -->
<div class="d-flex">
    <h5 class="tophead p-2 mx-auto  mt-3">Company Recent Withdraws</h5>
</div>
<div class="mx-2 my-2 p-1">
<?php
// Fetch last 10 rows regardless of username
$sql = "SELECT User_Name, `Withdraw amount`, `Account NO`, `Account type`, State 
        FROM withdraw 
        ORDER BY id DESC 
        LIMIT 10";
$result = $conn->query($sql);
?>

<style>
.comp-container {
  margin: 15px 0;
}

.comp-row {
  background: white;
  border: 1px solid #074661;
  border-radius: 8px;
  padding: 10px 15px;
  margin-bottom: 8px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.08);
}

.comp-value {
  display: inline-block;
  font-size: 14px;
  color: black;
}

.comp-username {
  width: 150px;   /* fixed width for username */
}

.comp-amount {
  width: 120px;   /* fixed width for amount */
}

.comp-state {
  width: 100px;   /* fixed width for state */
  font-weight: bold;
}

.state-approved { color: green; }
.state-pending { color: orange; }
.state-rejected { color: red; }

</style>

<div class="comp-container">
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $stateClass = "";
        if ($row['State'] == "Approved") $stateClass = "state-approved";
        elseif ($row['State'] == "Pending") $stateClass = "state-pending";
        elseif ($row['State'] == "Rejected") $stateClass = "state-rejected";

      echo '<div class="comp-row">';
echo '<span class="comp-value comp-username">' . htmlspecialchars($row['User_Name']) . '</span>';
echo '<span class="comp-value comp-amount">Rs. ' . htmlspecialchars($row['Withdraw amount']) . '</span>';
echo '<span class="comp-value comp-state ' . $stateClass . '">' . htmlspecialchars($row['State']) . '</span>';
echo '</div>';

    }
} else {
    echo "<p style='text-align:center; color:gray;'>No withdrawal records found.</p>";
}
?>
</div>
</div>
<!---------------------Company Recent 10 Withdrawals End -------------------------- -->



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
</footer>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="homepage/homepage.js"></script>
</body>
</html>
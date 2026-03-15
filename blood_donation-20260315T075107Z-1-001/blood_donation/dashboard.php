<form action="search_results.php" method="GET" style="margin-bottom: 20px;">
    <input type="text" name="location" placeholder="Enter location (city or area)" required>
    <button type="submit">Search Blood Availability</button>
</form>
<?php
include("db.php");
// Threshold for low stock
$threshold = 500;

// Fetch all blood stock
$low_stock_result = mysqli_query($conn, "SELECT blood_group, units FROM blood_stock WHERE units < $threshold");

$low_stock_alerts = [];

while ($row = mysqli_fetch_assoc($low_stock_result)) {
    $low_stock_alerts[] = "{$row['blood_group']} ({$row['units']} units)";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blood Bank DBMS Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
.blink-alert {
    background-color: #ff4d4d;
    color: white;
    padding: 20px;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 20px;
    border-radius: 5px;
    animation: blinker 1s linear infinite;
    text-align: center;
}
@keyframes blinker {
    50% { opacity: 0.5; }
}
   body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: url('images/bg2.jpeg'); /* Add your image file here */
    background-size: cover;  /* Make sure the background covers the entire screen */
    background-position: center center;  /* Center the background image */
    background-attachment: fixed;  /* Keep the background image fixed when scrolling */
    color: white; /* Optional: Adjust text color to contrast the background */
}
    header {
      background: #d9534f;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    .dashboard {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 40px;
    }
    .icon-box {
      width: 120px;
      height: 120px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      text-align: center;
      text-decoration: none;
      color: #333;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      transition: transform .2s;
    }
    .icon-box:hover {
      transform: translateY(-5px);
    }
    .icon-box img {
      width: 40px;
      height: 40px;
    }
    .icon-box p {
      margin: 10px 0 0;
      font-weight: bold;
      font-size: 0.9rem;
    }
  </style>
</head>
<?php if (!empty($low_stock_alerts)) : ?>
    <div style="
        background-color: #ff4d4d;
        color: white;
        padding: 20px;
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 20px;
        border-radius: 5px; ">
        ALERT: Low blood stock for 
        <?= implode(', ', $low_stock_alerts); ?>. 
        Please request or donate urgently!
    </div>
<?php endif; ?>
<body>

  <header>
    <h1>Welcome to Blood Donation Portal</h1>
    <p>Every drop counts,every life matters!</p>
  </header>

  <div class="dashboard">
    <a href="view_donors.php"    class="icon-box"><img src="images/p1.jpeg"   alt="Donors"><p>Donors</p></a>
    <a href="view_patients.php"  class="icon-box"><img src="images/picon.jpeg" alt="Patients"><p>Patients</p></a>
    <a href="view_donations.php" class="icon-box"><img src="images/dicon.jpeg" alt="Donations"><p>Donations</p></a>
    <a href="view_requests.php"  class="icon-box"><img src="images/br.jpeg" alt="Blood Requests"><p>Requests</p></a>
    <a href="view_blood_history.php"class="icon-box"><img src="images/bh.jpeg"  alt="Blood History"><p>History</p></a>
    <a href="blood_stock.php"   class="icon-box"><img src="images/stockicon.jpeg"   alt="Blood Stocks"><p>Stocks</p></a>
    <a href="logout.php" style="position: absolute; top: 20px; right: 30px; font-size: 14px; color: white; text-decoration: none;">Logout</a>
  </div>

</body>
</html>
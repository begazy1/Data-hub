<?php
session_start();
$servername = 'localhost';
$username = 'root'; // Your database username
$password = ''; // Your database password
$dbname = 'Data hub';

$conn = new mysqli($servername, $username, $password, $dbname);

// You would add PHP logic here to fetch MTN bundles from your database.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MTN Data Bundles</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <style>
    /* Notice card styles */
    .notice {
      padding: 16px;
      margin: 15px 10px;
      border-radius: 10px;
      font-family: Arial, sans-serif;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .notice h3 {
      margin: 0 0 8px 0;
      font-size: 18px;
    }
    .notice p {
      margin: 5px 0;
      line-height: 1.5;
    }
    .notice.policy {
      border: 2px solid #9c27b0;
      background: #f3e5f5;
      color: #4a148c;
    }
    .notice.policy h3 {
      color: #7b1fa2;
    }
    .notice.important {
      border: 2px solid #f44336;
      background: #ffebee;
      color: #b71c1c;
    }
    .notice.important h3 {
      color: #d32f2f;
    }

    /* Bundle card styles */
    .bundle-page {
      max-width: 900px;
      margin: auto;
      padding: 20px;
    }
    .bundle-header {
      text-align: center;
      margin-bottom: 20px;
    }
    .bundle-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
    }
    .bundle-card {
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 15px;
      text-align: center;
      background: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .deposit-btn {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 14px;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      transition: background 0.3s;
    }
    .deposit-btn:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="bundle-page">
    <!-- Notices -->
    <div class="notice policy">
      <h3>⚠ STRICT POLICY: NO SOCIAL MEDIA ADVERTISING</h3>
      <p>We do NOT allow social media advertisements of our services. If we find this page or our services advertised on your social media accounts, your account will be PERMANENTLY DELETED from our system without warning.</p>
      <p>This policy is strictly enforced to maintain service quality and prevent abuse. No exceptions will be made.</p>
    </div>

    <div class="notice important">
      <h3>❗ Important Notice</h3>
      <p>Turbonet and Broadband Sim Cards are <b>not eligible for this offer.</b></p>
      <ul>
        <li>Please do not place orders for the same number at the same time interval. One will be rejected and <b>no refund</b> will be provided.</li>
        <li>Data bundle delivery is not instant. Some numbers may receive data faster while others take some time.</li>
      </ul>
    </div>

    <!-- Header -->
    <div class="bundle-header">
      <h2>MTN Data Bundles</h2>
      <p>Select a bundle to purchase.</p>
    </div>

    <!-- Bundles -->
    <div class="bundle-list">
      <div class="bundle-card">
        <h3>1 GB</h3>
        <p>Price: GHS 5.00</p>
        <p>No Expiry</p>
        <a href="deposit.php" class="deposit-btn">Buy Now</a>
      </div>
      <div class="bundle-card">
        <h3>2 GB</h3>
        <p>Price: GHS 9.00</p>
        <p>No Expiry</p>
        <a href="deposit.php" class="deposit-btn">Buy Now</a>
      </div>
      <div class="bundle-card">
        <h3>5 GB</h3>
        <p>Price: GHS 20.00</p>
        <p>No Expiry</p>
        <a href="deposit.php" class="deposit-btn">Buy Now</a>
      </div>
      <div class="bundle-card">
        <h3>10 GB</h3>
        <p>Price: GHS 35.00</p>
        <p>No Expiry</p>
        <a href="deposit.php" class="deposit-btn">Buy Now</a>
      </div>
    </div>
  </div>
</body>
</html>

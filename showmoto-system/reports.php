<?php require_once __DIR__.'/includes/bootstrap.php'; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Reports</title>
  <link rel="stylesheet" href="assets/theme.css">
<meta name="csrf-token" content="<?= h(csrfToken()) ?>"><meta name="api-url" content="api/index.php">
</head>
<body>

<!-- PHP LATER: move this block to includes/header.php (Admin version).
     This whole page must start with requireRole('Admin'). -->
<header class="nav">
  <div class="container nav-inner">
    <a class="logo" href="admin.php">SHOW<b>MOTO</b></a>
    <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="navLinks">Menu</button>
    <nav class="nav-links" id="navLinks" aria-label="Admin">
      <a href="admin.php">Dashboard</a>
      <a href="walkin.php">Walk-In</a>
      <a href="admin_shows.php">Productions</a>
      <a href="admin_promos.php">Promos</a>
      <a href="reports.php" class="active" aria-current="page">Reports</a>
      <span class="badge-user">Logged in as: <?= currentUser() ? h(currentUser()["full_name"]) : "Admin" ?> | Admin</span>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <div class="container">

    <div class="admin-head">
      <h1>Reports</h1>
      <div class="toolbar" role="group" aria-label="Report period" style="padding:0">
        <button class="tab" data-period="all" aria-pressed="true">All time</button>
        <button class="tab" data-period="today" aria-pressed="false">Today</button>
        <button class="tab" data-period="7" aria-pressed="false">Last 7 days</button>
        <button class="tab" data-period="30" aria-pressed="false">Last 30 days</button>
      </div>
    </div>

    <!-- PHP LATER: these numbers come from SQL queries on the bookings and booking_seats tables. -->
    <div class="kpis" id="kpis"></div>

    <section class="card chart-card" aria-labelledby="chartTitle" style="margin-top:18px">
      <h2 id="chartTitle">Sales per production</h2>
      <div id="bars"></div>
    </section>

    <section class="card table-card" aria-label="Sales table">
      <table class="data-table" style="min-width:560px">
        <thead>
          <tr>
            <th>Production</th>
            <th class="num">Confirmed bookings</th>
            <th class="num">Seats sold</th>
            <th class="num">Sales</th>
            <th class="num">Share</th>
          </tr>
        </thead>
        <tbody id="rows"></tbody>
        <tfoot id="foot"></tfoot>
      </table>
    </section>

    <p class="muted-text" style="margin:-8px 0 24px">
      Sales count Confirmed and Completed bookings, including walk-ins, after discounts. Cancelled and expired bookings are never counted as sales.
    </p>
  </div>
</main>

<script src="assets/reports.js"></script>
</body>
</html>
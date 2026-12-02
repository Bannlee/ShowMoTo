<?php require_once __DIR__.'/includes/bootstrap.php'; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Admin Dashboard</title>
  <link rel="stylesheet" href="assets/theme.css">
<meta name="csrf-token" content="<?= h(csrfToken()) ?>"><meta name="api-url" content="api/index.php">
</head>
<body>

<!-- PHP LATER: move this block to includes/header.php (Admin version). Admins have no My Booking link.
     This whole page must start with requireRole('Admin'). -->
<header class="nav">
  <div class="container nav-inner">
    <a class="logo" href="admin.php">SHOW<b>MOTO</b></a>
    <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="navLinks">Menu</button>
    <nav class="nav-links" id="navLinks" aria-label="Admin">
      <a href="admin.php" class="active" aria-current="page">Dashboard</a>
      <a href="walkin.php">Walk-In</a>
      <a href="admin_shows.php">Productions</a>
      <a href="admin_promos.php">Promos</a>
      <a href="reports.php">Reports</a>
      <span class="badge-user">Logged in as: <?= currentUser() ? h(currentUser()["full_name"]) : "Admin" ?> | Admin</span>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <div class="container">

    <div class="kpis" id="kpis" style="margin-top:28px"></div>

    <div class="admin-head">
      <h1>Reservations</h1>
      <div class="toolbar" role="group" aria-label="Filter reservations" style="padding:0">
        <button class="tab" data-filter="all" aria-pressed="true">All</button>
        <button class="tab" data-filter="Pending" aria-pressed="false">Pending</button>
        <button class="tab" data-filter="Confirmed" aria-pressed="false">Confirmed</button>
        <button class="tab" data-filter="Expired" aria-pressed="false">Expired</button>
      </div>
      <a class="btn" href="walkin.php">+ Walk-In Booking</a>
    </div>

    <!-- PHP LATER: rows come from the bookings, users, schedules and booking_seats tables. -->
    <div class="card table-card">
      <table class="data-table">
        <thead>
          <tr>
            <th>Ref #</th><th>Client</th><th>Production &amp; Schedule</th><th>Seats</th>
            <th>Total</th><th>Hold Expires</th><th>Status</th><th>Actions</th>
          </tr>
        </thead>
        <tbody id="rows"></tbody>
      </table>
    </div>
  </div>
</main>

<!-- VIEW RECEIPT -->
<dialog id="receiptDlg" aria-labelledby="rcTitle">
  <div class="dlg-body">
    <div class="dlg-receipt" id="rcImage">[Receipt screenshot]</div>
    <div class="dlg-info">
      <h2 id="rcTitle">Payment Proof</h2>
      <div class="dlg-lines" id="rcLines"></div>
      <div class="notice">Match the reference number and amount against the theater&#39;s payment records before approving.</div>
      <div class="dlg-actions">
        <button type="button" class="btn" id="rcApprove">Approve</button>
        <button type="button" class="btn btn-outline" id="rcCancel">Cancel / Override</button>
        <button type="button" class="btn btn-outline" id="rcClose">Close</button>
      </div>
    </div>
  </div>
</dialog>

<!-- CONFIRM CANCEL -->
<dialog id="confirmDlg" class="dlg-narrow" aria-labelledby="cfTitle">
  <div class="dlg-body">
    <h2 id="cfTitle">Cancel this reservation?</h2>
    <p id="cfText"></p>
    <div class="dlg-actions">
      <button type="button" class="btn btn-danger-solid" id="cfYes">Yes, Cancel Reservation</button>
      <button type="button" class="btn btn-outline" id="cfNo">Keep Reservation</button>
    </div>
  </div>
</dialog>

<div class="toast" id="toast" role="status" hidden></div>

<script src="assets/admin.js"></script>
</body>
</html>
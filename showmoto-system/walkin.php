<?php require_once __DIR__.'/includes/bootstrap.php'; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Walk-In Reservation</title>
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
      <a href="walkin.php" class="active" aria-current="page">Walk-In</a>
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
    <div class="walk-layout">

      <!-- FORM AND SUMMARY -->
      <!-- PHP LATER: this becomes a form posting to actions/walkin_action.php with a CSRF token,
           the schedule id, the seat ids and the guest name. -->
      <form class="card side walk-form" id="walkForm" novalidate>
        <h2>Walk-In Reservation</h2>

        <div class="field">
          <label for="production">Production</label>
          <div class="input-wrap">
            <select id="production">
              <option value="">Select production</option>
            </select>
          </div>
          <div class="err" id="production-err"></div>
        </div>

        <div class="field">
          <label for="schedule">Schedule</label>
          <div class="input-wrap">
            <select id="schedule" disabled>
              <option value="">Select schedule</option>
            </select>
          </div>
          <div class="err" id="schedule-err"></div>
        </div>

        <div class="field">
          <label for="guestName">Walk-in guest name</label>
          <div class="input-wrap"><input id="guestName" type="text" autocomplete="off" placeholder="Enter walk-in guest name"></div>
          <div class="err" id="guestName-err"></div>
        </div>

        <div class="sum-row divider"><span>Seats</span><b id="seatList">None yet</b></div>
        <div class="sum-row"><span>Price per seat</span><b id="seatPrice">&mdash;</b></div>
        <div class="sum-row total-row divider"><span>Total</span><b id="total">&#8369;0.00</b></div>

        <div id="formAlert" role="alert" hidden></div>
        <button type="submit" class="btn btn-block" id="confirmBtn" disabled>Mark as Confirmed (Paid On-Site)</button>
        <p class="hold-note">Walk-in reservations are saved as Confirmed right away. Collect the payment at the counter first.</p>
      </form>

      <!-- SEAT MAP -->
      <section class="seat-map" aria-label="Seat map">
        <div class="map-empty" id="mapEmpty">Select a production and a schedule to see the seat map.</div>
        <div id="mapWrap" hidden style="width:100%;display:flex;flex-direction:column;align-items:center;gap:18px">
          <div class="stage">MAIN STAGE</div>
          <div id="seatGrid" class="seat-grid"></div>
          <ul class="legend" aria-label="Seat legend">
            <li><span class="seat-sw"></span>Available</li>
            <li><span class="seat-sw sel"></span>Selected</li>
            <li><span class="seat-sw p"></span>Pending / On Hold</li>
            <li><span class="seat-sw b"></span>Booked / Confirmed</li>
          </ul>
        </div>
      </section>
    </div>
  </div>
</main>

<footer>
  <div class="container">&copy; ShowMoTo. A seat reservation system for local stage theaters.</div>
</footer>

<script src="assets/walkin.js"></script>
</body>
</html>
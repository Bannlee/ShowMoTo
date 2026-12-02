<?php require_once __DIR__.'/includes/bootstrap.php';  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Select Your Seats</title>
  <link rel="stylesheet" href="assets/theme.css">
<meta name="csrf-token" content="<?= h(csrfToken()) ?>"><meta name="api-url" content="api/index.php">
</head>
<body>

<!-- PHP LATER: move this block to includes/header.php (Guest / Client / Admin versions).
     Client version shown here. seatselect.js swaps it for the Guest version when ROLE = 'guest'. -->
<header class="nav">
  <div class="container nav-inner">
    <a class="logo" href="index.php">SHOW<b>MOTO</b></a>
    <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="navLinks">Menu</button>
    <nav class="nav-links" id="navLinks" aria-label="Main">
      <a href="index.php">Home</a>
      <a href="index.php#productions" class="active" aria-current="page">Book Tickets</a>
      <a href="booking.php">My Booking</a>
      <span class="badge-user"><?= currentUser() ? h(currentUser()["full_name"])." | ".h(currentUser()["role"]) : "Guest" ?></span>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <div class="container">
    <a class="back" id="backLink" href="index.php#productions"><span class="arrow" aria-hidden="true">&larr;</span> Schedules</a>

    <div id="notFound" class="card" hidden style="margin:24px 0; text-align:center">
      <h2>Schedule not found</h2>
      <p class="meta">That schedule doesn't exist or is no longer available.</p>
      <a class="btn" href="index.php#productions" style="align-self:center">Browse productions</a>
    </div>

    <div id="seatPage" class="seat-layout">

      <!-- SEAT MAP -->
      <section class="seat-map" aria-label="Seat map">
        <div id="banner" role="alert" hidden></div>
        <div class="stage">MAIN STAGE</div>
        <!-- PHP LATER: build this grid from the seats table plus the active booking_seats rows. -->
        <div id="seatGrid" class="seat-grid"></div>
        <ul class="legend" aria-label="Seat legend">
          <li><span class="seat-sw"></span>Available</li>
          <li><span class="seat-sw sel"></span>Selected</li>
          <li><span class="seat-sw p"></span>Pending / On Hold</li>
          <li><span class="seat-sw b"></span>Booked / Confirmed</li>
        </ul>
      </section>

      <!-- SUMMARY PANEL -->
      <!-- PHP LATER: this becomes a form posting to actions/reserve.php with a CSRF token,
           hidden schedule_id, the chosen seat ids and the promo code. -->
      <aside class="card side" aria-label="Reservation summary">
        <h2 id="showTitle">Production</h2>
        <div class="meta" id="showWhen"></div>

        <div class="sum-row divider"><span>Seats</span><b id="seatList">None yet</b></div>
        <div class="sum-row"><span>Price per seat</span><b id="seatPrice"></b></div>
        <div class="sum-row"><span>Subtotal</span><b id="subtotal">&#8369;0.00</b></div>

        <div class="divider">
          <label class="label" for="promoCode" style="display:block;margin:0 0 6px">Promo code</label>
          <div class="promo-row">
            <input id="promoCode" type="text" placeholder="e.g. STAGE20" autocomplete="off">
            <button type="button" class="btn btn-outline" id="applyPromo">Apply</button>
          </div>
          <div class="promo-msg" id="promoMsg"></div>
        </div>

        <div class="sum-row" id="discountRow" hidden><span>Discount</span><b id="discount"></b></div>
        <div class="sum-row total-row divider"><span>Total</span><b id="total">&#8369;0.00</b></div>

        <div class="notice" id="guestNote" hidden>You are browsing as a Guest. Log in or register as a Client to reserve seats. Your picks are saved.</div>
        <div id="formAlert" role="alert" hidden></div>

        <button type="button" class="btn btn-block" id="proceed" disabled>Proceed to QR Reservation</button>
        <p class="hold-note">Your seats are held for 12 hours once you reserve. Pay by QR transfer and upload your proof before the hold expires.</p>
      </aside>
    </div>
  </div>
</main>

<footer>
  <div class="container">&copy; ShowMoTo. A seat reservation system for local stage theaters.</div>
</footer>

<script src="assets/seatselect.js"></script>
</body>
</html>
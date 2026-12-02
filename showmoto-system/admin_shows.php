<?php require_once __DIR__.'/includes/bootstrap.php'; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Manage Productions</title>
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
      <a href="admin_shows.php" class="active" aria-current="page">Productions</a>
      <a href="admin_promos.php">Promos</a>
      <a href="reports.php">Reports</a>
      <span class="badge-user">Logged in as: <?= currentUser() ? h(currentUser()["full_name"]) : "Admin" ?> | Admin</span>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <div class="container">

    <div class="admin-head">
      <h1>Productions &amp; Schedules</h1>
      <button type="button" class="btn" id="addProd">+ Add Production</button>
    </div>

    <!-- PHP LATER: rows come from the productions and schedules tables. -->
    <div class="card table-card">
      <table class="data-table" style="min-width:760px">
        <thead>
          <tr><th>Title</th><th>Run</th><th>Schedules</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody id="rows"></tbody>
      </table>
    </div>

    <!-- SCHEDULES PANEL -->
    <section class="card sched-panel" id="schedPanel" aria-labelledby="schedTitle" hidden>
      <div class="sched-head">
        <h2 id="schedTitle" style="font-size:20px;margin-right:auto"></h2>
        <button type="button" class="btn btn-outline btn-sm" id="schedClose">Close</button>
      </div>
      <div class="sched-list" id="schedList"></div>

      <!-- PHP LATER: posts to the schedule action with a CSRF token. -->
      <form id="schedForm" novalidate>
        <h3 id="schedAddTitle">Add schedule</h3>
        <div class="sched-add">
          <div class="field">
            <label for="sc-date">Schedule date</label>
            <div class="input-wrap"><input id="sc-date" type="date"></div>
            <div class="err" id="sc-date-err"></div>
          </div>
          <div class="field">
            <label for="sc-time">Time</label>
            <div class="input-wrap"><input id="sc-time" type="time"></div>
            <div class="err" id="sc-time-err"></div>
          </div>
          <div class="field">
            <label for="sc-price">Seat price (&#8369;)</label>
            <div class="input-wrap"><input id="sc-price" type="number" min="1" max="100000" step="0.01" inputmode="decimal" placeholder="e.g. 350"></div>
            <div class="err" id="sc-price-err"></div>
          </div>
          <button type="submit" class="btn">Add Schedule</button>
        </div>
      </form>
    </section>
  </div>
</main>

<!-- ADD / EDIT PRODUCTION -->
<dialog id="prodDlg" class="dlg-medium" aria-labelledby="pfHeading">
  <!-- PHP LATER: posts to the production action with a CSRF token and enctype="multipart/form-data". -->
  <form class="dlg-form" id="prodForm" novalidate>
    <h2 id="pfHeading">Add Production</h2>

    <div class="field">
      <label for="pf-title">Title</label>
      <div class="input-wrap"><input id="pf-title" type="text" maxlength="150" autocomplete="off"></div>
      <div class="err" id="pf-title-err"></div>
    </div>

    <div class="field">
      <label for="pf-synopsis">Synopsis, director and cast</label>
      <div class="input-wrap"><textarea id="pf-synopsis" maxlength="2000"></textarea></div>
    </div>

    <div class="field">
      <label for="pf-poster">Poster (JPG or PNG, up to 2 MB)</label>
      <div class="input-wrap"><input id="pf-poster" type="file" accept="image/png,image/jpeg"></div>
      <div class="hint" id="pf-poster-hint"></div>
      <div class="err" id="pf-poster-err"></div>
    </div>

    <div class="form-2">
      <div class="field">
        <label for="pf-start">Run starts</label>
        <div class="input-wrap"><input id="pf-start" type="date"></div>
      </div>
      <div class="field">
        <label for="pf-end">Run ends</label>
        <div class="input-wrap"><input id="pf-end" type="date"></div>
        <div class="err" id="pf-end-err"></div>
      </div>
    </div>

    <div class="field">
      <label for="pf-status">Status</label>
      <div class="input-wrap">
        <select id="pf-status">
          <option>Showing Soon</option>
          <option>Now Showing</option>
          <option>Archived</option>
        </select>
      </div>
    </div>

    <div class="dlg-actions">
      <button type="submit" class="btn" id="pfSave">Save Production</button>
      <button type="button" class="btn btn-outline" id="pfCancel">Cancel</button>
    </div>
  </form>
</dialog>

<!-- CONFIRM -->
<dialog id="confirmDlg" class="dlg-narrow" aria-labelledby="cfTitle">
  <div class="dlg-body">
    <h2 id="cfTitle"></h2>
    <p id="cfText"></p>
    <div class="dlg-actions">
      <button type="button" class="btn" id="cfYes"></button>
      <button type="button" class="btn btn-outline" id="cfNo">Keep it</button>
    </div>
  </div>
</dialog>

<div class="toast" id="toast" role="status" hidden></div>

<script src="assets/admin_shows.js"></script>
</body>
</html>
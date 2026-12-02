<?php require_once __DIR__.'/includes/bootstrap.php'; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Manage Promos</title>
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
      <a href="admin_promos.php" class="active" aria-current="page">Promos</a>
      <a href="reports.php">Reports</a>
      <span class="badge-user">Logged in as: <?= currentUser() ? h(currentUser()["full_name"]) : "Admin" ?> | Admin</span>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <div class="container">

    <div class="admin-head">
      <h1>Promos</h1>
      <button type="button" class="btn" id="addPromo">+ Add Promo</button>
    </div>

    <!-- PHP LATER: rows come from the promos table. -->
    <div class="card table-card">
      <table class="data-table" style="min-width:820px">
        <thead>
          <tr><th>Code</th><th>Title</th><th>Discount</th><th>Valid until</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody id="rows"></tbody>
      </table>
    </div>

    <p class="muted-text" style="margin:-8px 0 24px">Only Active promos appear in the homepage Promos tab and can be applied at checkout. A promo stops working after its valid-until date.</p>
  </div>
</main>

<!-- ADD / EDIT PROMO -->
<dialog id="promoDlg" class="dlg-medium" aria-labelledby="pfHeading">
  <!-- PHP LATER: posts to the promo action with a CSRF token. -->
  <form class="dlg-form" id="promoForm" novalidate>
    <h2 id="pfHeading">Add Promo</h2>

    <div class="field">
      <label for="pf-code">Promo code</label>
      <div class="input-wrap"><input id="pf-code" class="upper" type="text" maxlength="30" autocomplete="off" placeholder="e.g. STAGE20"></div>
      <div class="hint">3 to 30 letters or numbers, no spaces.</div>
      <div class="err" id="pf-code-err"></div>
    </div>

    <div class="field">
      <label for="pf-title">Title</label>
      <div class="input-wrap"><input id="pf-title" type="text" maxlength="100" autocomplete="off"></div>
      <div class="err" id="pf-title-err"></div>
    </div>

    <div class="field">
      <label for="pf-desc">Description</label>
      <div class="input-wrap"><textarea id="pf-desc" maxlength="500"></textarea></div>
      <div class="err" id="pf-desc-err"></div>
    </div>

    <div class="form-2">
      <div class="field">
        <label for="pf-percent">Discount (%)</label>
        <div class="input-wrap"><input id="pf-percent" type="number" min="1" max="100" step="0.01" inputmode="decimal" placeholder="e.g. 20"></div>
        <div class="err" id="pf-percent-err"></div>
      </div>
      <div class="field">
        <label for="pf-until">Valid until</label>
        <div class="input-wrap"><input id="pf-until" type="date"></div>
        <div class="err" id="pf-until-err"></div>
      </div>
    </div>

    <div class="field">
      <label for="pf-active">Status</label>
      <div class="input-wrap">
        <select id="pf-active">
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
    </div>

    <div class="dlg-actions">
      <button type="submit" class="btn">Save Promo</button>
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
      <button type="button" class="btn btn-danger-solid" id="cfYes"></button>
      <button type="button" class="btn btn-outline" id="cfNo">Keep it</button>
    </div>
  </div>
</dialog>

<div class="toast" id="toast" role="status" hidden></div>

<script src="assets/admin_promos.js"></script>
</body>
</html>
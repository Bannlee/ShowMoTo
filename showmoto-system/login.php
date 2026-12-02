<?php require_once __DIR__.'/includes/bootstrap.php';  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Login / Register</title>
  <link rel="stylesheet" href="assets/theme.css">
<meta name="csrf-token" content="<?= h(csrfToken()) ?>"><meta name="api-url" content="api/index.php">
</head>
<body>

<!-- PHP LATER: move this block to includes/header.php (Guest version). -->
<header class="nav">
  <div class="container nav-inner">
    <a class="logo" href="index.php">SHOW<b>MOTO</b></a>
    <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="navLinks">Menu</button>
    <nav class="nav-links" id="navLinks" aria-label="Main">
      <a href="index.php">Home</a>
      <a href="index.php#productions">Book Tickets</a>
      <a class="nav-cta" href="login.php" aria-current="page">Login / Register</a>
    </nav>
  </div>
</header>

<main class="page">
  <div class="auth-card">
    <div class="tabs" role="tablist" aria-label="Account">
      <button class="tab" role="tab" id="tab-login" aria-selected="true" aria-controls="panel-login">Sign In</button>
      <button class="tab" role="tab" id="tab-register" aria-selected="false" aria-controls="panel-register">Create Client Account</button>
    </div>

    <?php if(!empty($_SESSION['auth_error'])): ?><div class="alert alert-error"><?= h($_SESSION['auth_error']); unset($_SESSION['auth_error']); ?></div><?php endif; ?>
    <div id="formAlert" role="alert" hidden></div>

    <!-- SIGN IN -->
    <section id="panel-login" role="tabpanel" aria-labelledby="tab-login">
      <h1>Sign in to reserve your seat</h1>
      <p class="sub">Your selected seats are kept while you sign in.</p>
      <!-- PHP LATER: add a hidden CSRF token and a hidden "next" field. -->
      <form id="loginForm" action="actions/auth.php" method="post" novalidate><input type="hidden" name="mode" value="login"><input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
        <div class="field">
          <label for="l-id">Email or username</label>
          <div class="input-wrap"><input id="l-id" name="identifier" type="text" autocomplete="username"></div>
          <div class="err" id="l-id-err"></div>
        </div>
        <div class="field">
          <label for="l-pw">Password</label>
          <div class="input-wrap has-toggle">
            <input id="l-pw" name="password" type="password" autocomplete="current-password">
            <button type="button" class="toggle" data-target="l-pw" aria-label="Show password">Show</button>
          </div>
          <div class="err" id="l-pw-err"></div>
        </div>
        <button class="btn btn-block" type="submit">Sign In</button>
      </form>
    </section>

    <!-- REGISTER -->
    <section id="panel-register" role="tabpanel" aria-labelledby="tab-register" hidden>
      <h1>Create your Client account</h1>
      <p class="sub">You need an account to reserve seats.</p>
      <!-- PHP LATER: add a hidden CSRF token. Never send a role field. -->
      <form id="registerForm" action="actions/auth.php" method="post" novalidate><input type="hidden" name="mode" value="register"><input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
        <div class="field">
          <label for="r-name">Full name</label>
          <div class="input-wrap"><input id="r-name" name="full_name" type="text" autocomplete="name"></div>
          <div class="err" id="r-name-err"></div>
        </div>
        <div class="field">
          <label for="r-user">Username</label>
          <div class="input-wrap"><input id="r-user" name="username" type="text" autocomplete="username"></div>
          <div class="hint">3 to 30 characters: letters, numbers and underscores.</div>
          <div class="err" id="r-user-err"></div>
        </div>
        <div class="field">
          <label for="r-email">Email</label>
          <div class="input-wrap"><input id="r-email" name="email" type="email" autocomplete="email"></div>
          <div class="err" id="r-email-err"></div>
        </div>
        <div class="field">
          <label for="r-pw">Password</label>
          <div class="input-wrap has-toggle">
            <input id="r-pw" name="password" type="password" autocomplete="new-password">
            <button type="button" class="toggle" data-target="r-pw" aria-label="Show password">Show</button>
          </div>
          <div class="hint">At least 8 characters.</div>
          <div class="err" id="r-pw-err"></div>
        </div>
        <button class="btn btn-block" type="submit">Create Account</button>
        <p class="note">New accounts are always Client accounts.</p>
      </form>
    </section>
  </div>
</main>

<footer>
  <div class="container">&copy; ShowMoTo. A seat reservation system for local stage theaters.</div>
</footer>

<script src="assets/login.js"></script>
</body>
</html>
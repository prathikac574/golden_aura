<?php
require 'includes/db.php';
require 'includes/functions.php';

if (isLoggedIn()) {
  header('Location: user_portal.php');
  exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!dbIsAvailable($pdo)) {
    $error = $dbError ?? 'Database connection is unavailable.';
  } else {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
      $error = 'Incorrect username or password.';
    } else {
      loginUser($user);
      header('Location: user_portal.php');
      exit;
    }
  }
}
?>
<?php include 'includes/header.php'; ?>

<section class="page-hero page-hero-booking" style="--page-hero-img: url('https://images.pexels.com/photos/261156/pexels-photo-261156.jpeg?auto=compress&cs=tinysrgb&w=1920');">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content">
      <p class="eyebrow text-white">Guest Login</p>
      <h1 class="page-hero-title">Sign in to see your bookings and room availability.</h1>
      <p class="page-hero-copy">Guests can use a username and password to review existing reservations, check room counts, and plan another stay.</p>
    </div>
  </div>
</section>

<section class="section-booking section-booking-redesign">
  <div class="container">
    <div class="booking-layout">
      <div class="booking-form-card">
        <p class="eyebrow mb-2">Portal Access</p>
        <h2 class="booking-room-name mb-4">Guest portal login</h2>

        <?php if ($error): ?>
        <div class="booking-alert booking-alert-error">
          <strong>Unable to sign in.</strong> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" novalidate>
          <div class="row g-4">
            <div class="col-12">
              <label class="form-label-ga" for="portalUsername">Username</label>
              <input
                type="text"
                name="username"
                id="portalUsername"
                class="form-control-ga"
                placeholder="Enter your username"
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                required>
            </div>

            <div class="col-12">
              <label class="form-label-ga" for="portalPassword">Password</label>
              <input
                type="password"
                name="password"
                id="portalPassword"
                class="form-control-ga"
                placeholder="Enter your password"
                required>
            </div>

            <div class="col-12 pt-2">
              <button type="submit" class="btn-submit-ga w-100">Login to Portal</button>
            </div>
          </div>
        </form>
      </div>

      <aside class="booking-side-panel">
        <p class="eyebrow">Demo Credentials</p>
        <h3 class="booking-side-title">Use one of the seeded guest accounts to test the portal right away.</h3>
        <div class="portal-credentials">
          <div class="portal-credential-card">
            <strong>Username:</strong> user1234<br>
            <strong>Password:</strong> user1234
          </div>
        </div>
        <p class="booking-success-note mt-3">After login, guests can review their own bookings and see which room categories still have availability.</p>
      </aside>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

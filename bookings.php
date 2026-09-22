<?php
require 'includes/db.php';
require 'includes/functions.php';
// Guests are allowed to book without logging in.
// If logged in, we'll link the booking to the user.
$user = currentUser();
$id = isset($_GET['room_id']) ? (int) $_GET['room_id'] : 0;
$room = null;

if (dbIsAvailable($pdo)) {
  $roomStmt = $pdo->prepare("SELECT * FROM rooms WHERE room_id = ?");
  $roomStmt->execute([$id]);
  $room = $roomStmt->fetch();
}

$bookingSuccess = false;
$noAvailability = false;
$bookedRoomNo = null;
$formError = null;

if (!dbIsAvailable($pdo)) {
  $formError = $dbError ?? 'Database connection is unavailable.';
} elseif (!$room) {
  $formError = 'The selected room could not be found.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $checkIn = $_POST['checkin'] ?? '';
  $checkOut = $_POST['checkout'] ?? '';

  if (!$checkIn || !$checkOut || $checkIn >= $checkOut) {
    $formError = 'Please choose a valid check-in and check-out date.';
  } else {
    $check = $pdo->prepare("
      SELECT ri.room_number
      FROM room_inventory ri
      WHERE ri.room_id = ?
      AND ri.room_number NOT IN (
        SELECT b.room_number FROM bookings b
        WHERE b.status = 'confirmed'
        AND b.check_in < ?
        AND b.check_out > ?
      )
      LIMIT 1
    ");
    $check->execute([
      $id,
      $checkOut,
      $checkIn,
    ]);
    $bookedRoomNo = $check->fetchColumn();

    if (!$bookedRoomNo) {
      $noAvailability = true;
    } else {
      $pdo->prepare("
        INSERT INTO bookings (
          booking_ref, user_id, room_id, room_number, full_name, email,
          check_in, check_out, total_price, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')
      ")->execute([
        bookingRef(),
        $user['id'] ?? null,
        $id,
        $bookedRoomNo,
        trim($_POST['name']),
        trim($_POST['email']),
        $checkIn,
        $checkOut,
        $room['price'],
      ]);
      $bookingSuccess = true;
    }
  }
}
?>
<?php include 'includes/header.php'; ?>

<section class="page-hero page-hero-booking" style="--page-hero-img: url('https://images.pexels.com/photos/261156/pexels-photo-261156.jpeg?auto=compress&cs=tinysrgb&w=1920');">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content">
      <p class="eyebrow text-white">Reserve Your Stay</p>
      <h1 class="page-hero-title">Your lakeside escape begins here.</h1>
      <p class="page-hero-copy">A cleaner, more elegant booking experience designed to match the refreshed look of the site.</p>
    </div>
  </div>
</section>

<section class="section-booking section-booking-redesign">
  <div class="container">
    <?php if ($bookingSuccess): ?>
      <div class="booking-form-card booking-success-card text-center">
        <p class="eyebrow">Reservation Confirmed</p>
        <h3 class="booking-room-name mb-3">Booking Confirmed!</h3>
        <p class="booking-success-copy">
          Room <strong><?= htmlspecialchars($bookedRoomNo) ?></strong> has been reserved for you.
        </p>
        <p class="booking-success-copy">
          We look forward to welcoming you, <strong><?= htmlspecialchars($_POST['name']) ?></strong>.
        </p>
        <p class="booking-success-note">
          A confirmation will be sent to <?= htmlspecialchars($_POST['email']) ?>.
        </p>
        <?php if ($user): ?>
        <p class="booking-success-note">
          View this stay in your <a href="user_portal.php">guest portal</a>.
        </p>
        <?php endif; ?>
        <a href="rooms.php" class="btn-primary-ga d-inline-block mt-3">Explore More Rooms</a>
      </div>
    <?php else: ?>
      <?php if ($formError): ?>
      <div class="booking-alert booking-alert-error container" style="max-width: 760px;">
        <strong>Unable to continue.</strong> <?= htmlspecialchars($formError) ?>
      </div>
      <?php endif; ?>

      <?php if ($noAvailability): ?>
      <div class="booking-alert booking-alert-error container" style="max-width: 760px;">
        <strong>No rooms available</strong> for your selected dates. Please try a different date range.
      </div>
      <?php endif; ?>

      <div class="booking-layout">
        <div class="booking-form-card">
          <p class="eyebrow mb-2">Reserve Your Stay</p>
          <h2 class="booking-room-name mb-1"><?= htmlspecialchars($room['room_name'] ?? 'Room unavailable') ?></h2>
          <p class="booking-room-price mb-4">From INR <?= number_format($room['price'] ?? 0) ?> per night</p>

          <form method="POST" id="bookingForm" novalidate>
            <div class="row g-4">
              <div class="col-12">
                <label class="form-label-ga" for="guestName">Full Name</label>
                <input type="text" name="name" id="guestName" class="form-control-ga" placeholder="Your full name" value="<?= htmlspecialchars($_POST['name'] ?? ($user['full_name'] ?? '')) ?>" required>
              </div>
              <div class="col-12">
                <label class="form-label-ga" for="guestEmail">Email Address</label>
                <input type="email" name="email" id="guestEmail" class="form-control-ga" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? ($user['email'] ?? '')) ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label-ga" for="checkin">Check In</label>
                <input type="date" name="checkin" id="checkin" class="form-control-ga" value="<?= htmlspecialchars($_POST['checkin'] ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label-ga" for="checkout">Check Out</label>
                <input type="date" name="checkout" id="checkout" class="form-control-ga" value="<?= htmlspecialchars($_POST['checkout'] ?? '') ?>" required>
              </div>
              <div class="col-12 pt-2">
                <button type="submit" class="btn-submit-ga w-100"<?= $room ? '' : ' disabled' ?>>Confirm Reservation</button>
              </div>
            </div>
          </form>
        </div>

        <aside class="booking-side-panel">
          <p class="eyebrow">Why Guests Love It</p>
          <h3 class="booking-side-title">A smoother booking flow with guest login, live availability, and room categories that reflect your 50-room hotel.</h3>
          <ul class="booking-side-list">
            <li>50 rooms split across standard, deluxe, premium, and elite categories</li>
            <li>Only elite suites include a private swimming pool</li>
            <li>Logged-in guests can review bookings in their portal</li>
            <li>Availability is checked against actual room inventory</li>
          </ul>
          <?php if (!$user): ?>
          <a href="user_login.php" class="text-link-ga mt-3">Guest login for booking history</a>
          <?php endif; ?>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>


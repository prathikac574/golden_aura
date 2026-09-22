<?php
require 'includes/db.php';
require 'includes/functions.php';
// Guests can view their portal only after logging in - but they can view bookings page without login
$user = currentUser();
$stayDate = selectedStayDate($_GET['stay_date'] ?? date('Y-m-d'));
$nextDate = date('Y-m-d', strtotime($stayDate . ' +1 day'));

$availability = [];
$bookings = [];

if (dbIsAvailable($pdo)) {
  $availabilityStmt = $pdo->prepare("
    SELECT
      r.room_id,
      r.room_name,
      r.room_type,
      r.room_description,
      r.price,
      r.has_private_pool,
      COUNT(ri.id) AS total_rooms,
      COUNT(ri.id) - COUNT(active.room_number) AS available_rooms
    FROM rooms r
    LEFT JOIN room_inventory ri ON ri.room_id = r.room_id
    LEFT JOIN (
      SELECT DISTINCT room_number
      FROM bookings
      WHERE status = 'confirmed'
        AND check_in < ?
        AND check_out > ?
    ) active ON active.room_number = ri.room_number
    GROUP BY r.room_id, r.room_name, r.room_type, r.room_description, r.price, r.has_private_pool
    ORDER BY r.price ASC
  ");
  $availabilityStmt->execute([$nextDate, $stayDate]);
  $availability = $availabilityStmt->fetchAll();

$bookingStmt = $pdo->prepare("
    SELECT
      b.full_name,
      b.booking_ref,
      b.room_number,
      b.check_in,
      b.check_out,
      b.status,
      b.total_price,
      r.room_name,
      r.room_type,
      r.has_private_pool
    FROM bookings b
    INNER JOIN rooms r ON r.room_id = b.room_id
    WHERE b.user_id = ? OR b.email = ?
    ORDER BY b.created_at DESC
  ");

  $bookingStmt->execute([$user['id'], $user['email']]);
  $bookings = $bookingStmt->fetchAll();
}
?>
<?php include 'includes/header.php'; ?>

<section class="page-hero page-hero-booking" style="--page-hero-img: url('https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=1920');">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content">
      <p class="eyebrow text-white">Guest Portal</p>
      <h1 class="page-hero-title">Welcome back, <?= htmlspecialchars($user['full_name']) ?>.</h1>
      <p class="page-hero-copy">Review your bookings, check current room availability, and see which elite suites include private swimming pools.</p>
    </div>
  </div>
</section>

<section class="portal-section">
  <div class="container">

      </div>
      <div class="portal-summary-card">
        <span class="portal-summary-label">Email</span>
        <strong><?= htmlspecialchars($user['email']) ?></strong>
      </div>
      <div class="portal-summary-card">
        <span class="portal-summary-label">My Bookings</span>
        <strong><?= count($bookings) ?></strong>
      </div>
    </div>
  </div>
</section>

<section class="portal-section portal-section-soft">
  <div class="container">
    <?php if (!dbIsAvailable($pdo)): ?>
    <div class="booking-alert booking-alert-error">
      <strong>Portal data unavailable.</strong> <?= htmlspecialchars($dbError ?? 'Please start MySQL in XAMPP and refresh the page.') ?>
    </div>
    <?php else: ?>

    <div class="portal-head">
      <div>
        <p class="eyebrow mb-2">Availability</p>
        <h2 class="booking-room-name mb-2">Room availability</h2>
      </div>
    </div>


    <div class="row g-4">
      <?php foreach ($availability as $room): ?>
      <div class="col-lg-6">
        <article class="portal-availability-card">
          <div class="portal-availability-top">
            <div>
              <p class="room-card-kicker mb-2"><?= htmlspecialchars($room['room_type']) ?></p>
              <h3 class="room-card-title mb-2"><?= htmlspecialchars($room['room_name']) ?></h3>
            </div>
            <?php if ((int) $room['has_private_pool'] === 1): ?>
            <span class="room-badge-pool">Private Pool</span>
            <?php endif; ?>
          </div>
          <p class="room-card-desc"><?= htmlspecialchars($room['room_description']) ?></p>
          <div class="portal-availability-meta">
            <span><?= (int) $room['available_rooms'] ?> available</span>
            <span><?= (int) $room['total_rooms'] ?> total</span>
            <span>From INR <?= number_format($room['price']) ?></span>
          </div>
          <a href="bookings.php?room_id=<?= (int) $room['room_id'] ?>" class="text-link-ga">Book this room type</a>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="portal-section">
  <div class="container">




    <p class="eyebrow mb-2">My Bookings</p>
    <h2 class="booking-room-name mb-4">Customer reservations</h2>


    <?php if (!dbIsAvailable($pdo)): ?>
    <div class="booking-form-card">
      <p class="booking-success-copy mb-0">Bookings will appear here after MySQL is running again.</p>
    </div>
    <?php elseif (empty($bookings)): ?>
    <div class="booking-form-card">
      <p class="booking-success-copy mb-3">No bookings are linked to this guest account yet.</p>
      <a href="rooms.php" class="btn-primary-ga">Browse Rooms</a>
    </div>
    <?php else: ?>
    <div class="portal-table-wrap">
      <table class="portal-table">

        <thead>
          <tr>
            <th>Name</th>
            <th>Reference</th>
            <th>Room</th>
            <th>Room No.</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
            <th>Total</th>
          </tr>
        </thead>

        <tbody>

            <?php foreach ($bookings as $booking): ?>
            <tr>
              <td><?= htmlspecialchars($booking['full_name']) ?></td>
              <td><?= htmlspecialchars($booking['booking_ref']) ?></td>

            <td>
              <?= htmlspecialchars($booking['room_name']) ?>
              <?php if ((int) $booking['has_private_pool'] === 1): ?>
              <span class="room-badge-pool room-badge-inline">Private Pool</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($booking['room_number']) ?></td>
            <td><?= htmlspecialchars($booking['check_in']) ?></td>
            <td><?= htmlspecialchars($booking['check_out']) ?></td>
            <td><?= htmlspecialchars(ucfirst($booking['status'])) ?></td>
            <td>INR <?= number_format($booking['total_price']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

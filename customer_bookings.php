<?php
require 'includes/db.php';
require 'includes/functions.php';
include 'includes/header.php';
?>
<section class="portal-section">
  <div class="container">
    <p class="eyebrow mb-2">Customer Bookings</p>
    <h2 class="booking-room-name mb-4">All reservations</h2>
    <div class="portal-table-wrap">
      <table class="portal-table">
        <thead>
          <tr>
            <th>Customer Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Room</th>
            <th>Room No.</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $bookings = [];
          if (dbIsAvailable($pdo)) {
            $stmt = $pdo->prepare("
              SELECT b.*, r.room_name, r.room_type, r.has_private_pool, u.full_name, u.email as user_email
              FROM bookings b
              INNER JOIN rooms r ON b.room_id = r.room_id
              LEFT JOIN users u ON b.user_id = u.id
              ORDER BY b.created_at DESC
            ");
            $stmt->execute();
            $bookings = $stmt->fetchAll();
          }
          ?>
          <?php if (empty($bookings)): ?>
          <tr>
            <td colspan="8" class="text-center py-4">No bookings found.</td>
          </tr>
          <?php else: ?>
          <?php foreach ($bookings as $b): ?>
          <tr>
            <td><?= htmlspecialchars($b['full_name']) ?></td>
            <td><?= htmlspecialchars($b['user_email'] ?? $b['email']) ?></td>
            <td>-</td>
            <td>
              <?= htmlspecialchars($b['room_name']) ?> (<?= htmlspecialchars($b['room_type']) ?>)
              <?php if ((int) $b['has_private_pool'] === 1): ?>
              <span class="room-badge-pool room-badge-inline">Private Pool</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($b['room_number']) ?></td>
            <td><?= htmlspecialchars($b['check_in']) ?></td>
            <td><?= htmlspecialchars($b['check_out']) ?></td>
            <td><?= htmlspecialchars($b['status']) ?></td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>


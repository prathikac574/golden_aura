<?php
require 'includes/db.php';
require 'includes/functions.php';
include 'includes/header.php';

$roomImages = [
  'https://images.pexels.com/photos/271618/pexels-photo-271618.jpeg?auto=compress&cs=tinysrgb&w=1200',
  'https://images.pexels.com/photos/1743229/pexels-photo-1743229.jpeg?auto=compress&cs=tinysrgb&w=1200',
  'https://images.pexels.com/photos/6585756/pexels-photo-6585756.jpeg?auto=compress&cs=tinysrgb&w=1200',
  'https://images.pexels.com/photos/164595/pexels-photo-164595.jpeg?auto=compress&cs=tinysrgb&w=1200',
];
$roomAlts = [
  'Spacious suite with elegant interior',
  'Calm room with terrace and soft furnishings',
  'Luxury bedroom with refined detailing',
  'Bright hotel suite with scenic atmosphere',
];
$roomDescs = [
  'Unwind with understated textures, soft light, and a stay experience built around comfort.',
  'A polished retreat with room to breathe, generous proportions, and elevated detailing.',
  'Wake to quiet mornings and an atmosphere designed for deep rest and long stays.',
  'Thoughtfully styled for guests who want elegance without excess.',
];
$i = 0;

$rooms = [];
if (dbIsAvailable($pdo)) {
  $stmt = $pdo->prepare("
    SELECT r.*, 
    COUNT(ri.id) AS total_rooms
    FROM rooms r
    LEFT JOIN room_inventory ri ON ri.room_id = r.room_id
    GROUP BY r.room_id
    ORDER BY r.price ASC
  ");
  $stmt->execute();
  $rooms = $stmt->fetchAll();
}
?>

<section class="page-hero" style="--page-hero-img: url('https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg?auto=compress&cs=tinysrgb&w=1920');">
  <div class="page-hero-overlay"></div>
  <div class="container">
    <div class="page-hero-content">
      <p class="eyebrow text-white">Rooms &amp; Suites</p>
      <h1 class="page-hero-title">Spaces shaped by calm light, lake views, and timeless comfort.</h1>
      <p class="page-hero-copy">Choose from thoughtfully composed rooms and signature suites inspired by the same refined hospitality style as your reference design.</p>
    </div>
  </div>
</section>

<section class="rooms-intro">
  <div class="container">
    <div class="rooms-intro-card">
      <p class="eyebrow">Select Your Retreat</p>
      <h2 class="section-title">A room collection designed to feel polished, peaceful, and quietly luxurious.</h2>
    </div>
  </div>
</section>

<section class="section-rooms section-rooms-redesign">
  <div class="container">
    <?php if (!dbIsAvailable($pdo)): ?>
      <div class="booking-alert booking-alert-error">
        <strong>No room data.</strong> <?= htmlspecialchars($dbError ?? 'Please start MySQL and refresh.') ?>
      </div>
    <?php elseif (empty($rooms)): ?>
      <p class="no-rooms-msg">No rooms available at the moment. Please check back soon.</p>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($rooms as $r): ?>
      <div class="col-lg-4 col-md-6 d-flex">
        <article class="room-card-luxe w-100">
          <div class="room-card-media">
            <img src="<?= $roomImages[$i % count($roomImages)] ?>" alt="<?= htmlspecialchars($roomAlts[$i % count($roomAlts)]) ?>" class="room-card-img">
          </div>
          <div class="room-card-body">
            <p class="room-card-kicker"><?= htmlspecialchars($r['room_type']) ?></p>
            <h3 class="room-card-title"><?= htmlspecialchars($r['room_name']) ?></h3>
            <p class="room-card-price">From INR <?= number_format($r['price']) ?> per night</p>
            <p class="room-card-desc"><?= htmlspecialchars($r['room_description'] ?: $roomDescs[$i % count($roomDescs)]) ?></p>
            <div class="room-card-meta">
              <span><?= (int) $r['total_rooms'] ?> rooms in this category</span>
              <?php if ((int) $r['has_private_pool'] === 1): ?>
              <span class="room-badge-pool">Private Pool Suite</span>
              <?php endif; ?>
            </div>
            <a href="bookings.php?room_id=<?= (int)$r['room_id'] ?>" class="btn-primary-ga btn-room-card">Book This Room</a>
          </div>
        </article>
      </div>
      <?php $i++; endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="inline-promo" style="--promo-img: url('https://images.pexels.com/photos/1838554/pexels-photo-1838554.jpeg?auto=compress&cs=tinysrgb&w=1920');">
  <div class="container">
    <div class="inline-promo-card">
      <p class="eyebrow">Need Guidance?</p>
      <h2 class="section-title">We can help match the right room to your trip, whether you want a family trip or a longer lakeside escape.</h2>
      <a href="mailto:info@goldenaura.com" class="btn-primary-ga">Email Our Team</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>


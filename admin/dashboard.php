<?php
require '../includes/db.php';

$total = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$bookings = $pdo->query("
  SELECT booking_ref, room_number, full_name, email, check_in, check_out, total_price, status
  FROM bookings
  ORDER BY id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Golden Aura Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f6f1e8;
      --panel: #ffffff;
      --ink: #1d2730;
      --muted: #66707a;
      --line: rgba(29, 39, 48, 0.12);
      --accent: #4b6658;
      --serif: 'Cormorant Garamond', Georgia, serif;
      --sans: 'Manrope', Arial, sans-serif;
    }

    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: var(--sans);
      background: var(--bg);
      color: var(--ink);
    }
    .wrap {
      max-width: 1200px;
      margin: 0 auto;
      padding: 48px 20px;
    }
    .hero {
      display: flex;
      justify-content: space-between;
      align-items: end;
      gap: 24px;
      margin-bottom: 28px;
    }
    h1 {
      margin: 0 0 8px;
      font-family: var(--serif);
      font-size: clamp(2.2rem, 5vw, 4rem);
      font-weight: 500;
      line-height: 1;
    }
    .eyebrow {
      margin: 0 0 8px;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: 0.22em;
      font-size: 0.72rem;
    }
    .summary {
      background: var(--panel);
      border: 1px solid var(--line);
      padding: 18px 22px;
      min-width: 180px;
    }
    .summary strong {
      display: block;
      font-size: 2rem;
      line-height: 1;
      margin-top: 4px;
    }
    .panel {
      background: var(--panel);
      border: 1px solid var(--line);
      overflow: hidden;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 16px 18px;
      text-align: left;
      border-bottom: 1px solid var(--line);
      font-size: 0.95rem;
    }
    th {
      font-size: 0.72rem;
      text-transform: uppercase;
      letter-spacing: 0.18em;
      color: var(--muted);
      background: #fbf8f3;
    }
    .status {
      display: inline-block;
      padding: 6px 10px;
      background: rgba(75, 102, 88, 0.12);
      color: var(--accent);
      text-transform: capitalize;
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.06em;
    }
    .empty {
      padding: 32px 20px;
      color: var(--muted);
    }
    @media (max-width: 900px) {
      .hero {
        flex-direction: column;
        align-items: start;
      }
      .panel {
        overflow-x: auto;
      }
      table {
        min-width: 900px;
      }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="hero">
      <div>
        <p class="eyebrow">Golden Aura Admin</p>
        <h1>Bookings</h1>
      </div>
      <div class="summary">
        Total Bookings
        <strong><?= (int) $total ?></strong>
      </div>
    </div>

    <div class="panel">
      <?php if (empty($bookings)): ?>
        <div class="empty">No bookings have been made yet.</div>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Reference</th>
              <th>Room</th>
              <th>Guest</th>
              <th>Email</th>
              <th>Check In</th>
              <th>Check Out</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $booking): ?>
              <tr>
                <td><?= htmlspecialchars($booking['booking_ref']) ?></td>
                <td><?= htmlspecialchars($booking['room_number']) ?></td>
                <td><?= htmlspecialchars($booking['full_name']) ?></td>
                <td><?= htmlspecialchars($booking['email']) ?></td>
                <td><?= htmlspecialchars($booking['check_in']) ?></td>
                <td><?= htmlspecialchars($booking['check_out']) ?></td>
                <td>INR <?= number_format((float) $booking['total_price']) ?></td>
                <td><span class="status"><?= htmlspecialchars($booking['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

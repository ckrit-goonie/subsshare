<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>
<?php require_once 'database.php'; ?>

<section class="browse">
  <h1>Available Subscriptions</h1>

  <?php if (isset($_GET['request']) && $_GET['request'] === 'sent'): ?>
    <p style="color: green; font-weight: bold;">Request sent successfully!</p>
  <?php elseif ($_GET['request'] === 'exists'): ?>
    <p style="color: red; font-weight: bold;">You already requested this subscription.</p>
  <?php endif; ?>


  <?php
  $stmt = $db->query("SELECT * FROM subscriptions WHERE available_seats > 0 ORDER BY created_at DESC");
  $subscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ?>

  <?php if (count($subscriptions) > 0): ?>
    <div class="subscription-list">
      <?php foreach ($subscriptions as $sub): ?>
        <div class="subscription-card">
          <h2><?= ucfirst(htmlspecialchars($sub['name'])) ?></h2>

          <p><strong>Price:</strong> $<?= number_format($sub['price_per_seat'], 2) ?>/<?= htmlspecialchars($sub['frequency']) ?></p>
          <p><strong>Seats:</strong> <?= $sub['available_seats'] ?> available</p>

          <?php if (!empty($sub['location'])): ?>
            <p><strong>Location:</strong> <?= htmlspecialchars($sub['location']) ?></p>
          <?php endif; ?>

          <p><?= nl2br(htmlspecialchars($sub['details'])) ?></p>

          <form action="request.php" method="POST">
            <input type="hidden" name="subscription_id" value="<?= $sub['id'] ?>">
            <button type="submit" class="cta-button">Request Access</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p>No subscriptions available.</p>
  <?php endif; ?>
</section>



<style>
.browse {
  max-width: 900px;
  margin: 0 auto;
  padding: 2rem;
  font-family: Arial, sans-serif;
}

.subscription-card {
  border: 2px solid #000;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  background: #fff;
}

.subscription-card h2 {
  text-transform: capitalize;
  font-size: 1.4rem;
}

.cta-button {
  margin-top: 1rem;
  padding: 0.5rem 1rem;
  border: 2px solid #000;
  background: #000;
  color: #fff;
  cursor: pointer;
}
</style>

<?php include 'footer.php'; ?>
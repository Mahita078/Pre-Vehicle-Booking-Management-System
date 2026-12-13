<?php
require_once 'includes/db.php';
$vehicles = $pdo->query("SELECT * FROM vehicles WHERE status='Available' ORDER BY id DESC")->fetchAll();
include 'includes/header.php';
?>
<section class="hero">
  <div><p class="eyebrow">PRE-BOOK YOUR RIDE</p><h1>Find the right vehicle.<br><span>Book it in advance.</span></h1>
  <p>Browse vehicles, choose your dates and submit a booking request in a few simple steps.</p>
  <a class="btn" href="#vehicles">Explore vehicles</a></div>
  <div class="hero-art">🚘<small>YOUR JOURNEY STARTS HERE</small></div>
</section>
<section id="vehicles" class="section"><div class="section-head"><div><p class="eyebrow">OUR FLEET</p><h2>Available vehicles</h2></div><span class="muted"><?= count($vehicles) ?> vehicles listed</span></div>
<div class="cards">
<?php foreach($vehicles as $v): ?>
<article class="vehicle-card"><div class="vehicle-icon"><?= htmlspecialchars($v['icon']) ?></div><div class="vehicle-body"><span class="tag"><?= htmlspecialchars($v['vehicle_type']) ?></span><h3><?= htmlspecialchars($v['name']) ?></h3><p class="muted"><?= htmlspecialchars($v['model_year']) ?> · <?= htmlspecialchars($v['fuel_type']) ?></p><div class="price">₹<?= number_format($v['price_per_day'],2) ?><small> / day</small></div><a class="btn btn-small" href="book.php?vehicle_id=<?= $v['id'] ?>">Pre-book now</a></div></article>
<?php endforeach; ?>
<?php if(!$vehicles): ?><p>No vehicles are currently available. Please check again later.</p><?php endif; ?>
</div></section>
<?php include 'includes/footer.php'; ?>
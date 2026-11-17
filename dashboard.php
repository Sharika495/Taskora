<?php
require "includes/auth.php";

// One query that counts everything for this user.
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total,
           SUM(status = 'Completed') AS done,
           SUM(status = 'Pending') AS pending,
           SUM(status = 'Pending' AND deadline < CURDATE()) AS overdue,
           SUM(status = 'Pending' AND deadline = CURDATE()) AS today
    FROM tasks WHERE user_id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$s = $stmt->get_result()->fetch_assoc();

$total   = (int) $s["total"];
$done    = (int) $s["done"];
$pending = (int) $s["pending"];
$overdue = (int) $s["overdue"];
$today   = (int) $s["today"];
$percent = $total > 0 ? round($done / $total * 100) : 0;

// The next 5 deadlines.
$up = $conn->prepare("
    SELECT title, deadline, priority FROM tasks
    WHERE user_id = ? AND status = 'Pending' AND deadline >= CURDATE()
    ORDER BY deadline ASC LIMIT 5");
$up->bind_param("i", $uid);
$up->execute();
$upcoming = $up->get_result();

$pageTitle = "Dashboard";
$active = "dashboard";
require "includes/header.php";
?>
<h1>Hello, <?= e($_SESSION["name"]) ?>!</h1>
<p class="subtitle">Ready to make today productive?</p>

<section class="stats">
  <div class="stat"><span class="num"><?= $total ?></span><span class="label">Total tasks</span></div>
  <div class="stat stat-done"><span class="num"><?= $done ?></span><span class="label">Completed</span></div>
  <div class="stat stat-pending"><span class="num"><?= $pending ?></span><span class="label">Pending</span></div>
<a href="tasks.php?view=overdue" class="stat stat-overdue">
    <span class="num"><?= $overdue ?></span>
    <span class="label">Overdue</span>
</a>
</section>

<section class="card">
  <h2>Your progress</h2>
  <div class="progress"><div class="progress-fill" style="width: <?= $percent ?>%"></div></div>
  <p class="muted"><?= $percent ?>% done · <?= $done ?> of <?= $total ?> tasks completed · <?= $today ?> due today</p>
</section>

<section class="card">
  <h2>Upcoming deadlines</h2>
  <?php if ($upcoming->num_rows === 0): ?>
    <p class="muted">No upcoming deadlines. <a href="tasks.php?view=all">Add a task</a> to get started.</p>
  <?php else: ?>
    <ul class="deadline-list">
      <?php while ($t = $upcoming->fetch_assoc()): ?>
        <li>
          <span><?= e($t["title"]) ?></span>
          <span class="badge pri-<?= e($t["priority"]) ?>"><?= e($t["priority"]) ?></span>
          <span class="muted"><?= date("M j, Y", strtotime($t["deadline"])) ?></span>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php endif; ?>
</section>
<?php require "includes/footer.php"; ?>

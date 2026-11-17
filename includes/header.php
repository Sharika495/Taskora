<?php
// Needs $pageTitle and $active to be set before it is included.
$nav = [
    "dashboard" => ["dashboard.php",         "Dashboard"],
    "all"       => ["tasks.php?view=all",       "My Tasks"],
    "today"     => ["tasks.php?view=today",     "Today's Tasks"],
    "upcoming"  => ["tasks.php?view=upcoming",  "Upcoming"],
    "completed" => ["tasks.php?view=completed", "Completed"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> · Taskora</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="app">
  <aside class="sidebar">
    <div class="logo">Taskora</div>
    <nav>
      <?php foreach ($nav as $key => $item): ?>
        <a href="<?= $item[0] ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= $item[1] ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="user-box">
      <span><?= e($_SESSION["name"]) ?></span>
      <a href="logout.php">Log out</a>
    </div>
  </aside>
  <main class="content">

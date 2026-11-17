<?php
require "includes/auth.php";

$categories = ["Academic", "Personal", "Work", "Other"];
$priorities = ["High", "Medium", "Low"];
$view = $_GET["view"] ?? "all";
$id   = (int) ($_GET["id"] ?? $_POST["task_id"] ?? 0);

// Load the task, but only if it belongs to the logged-in user.
$stmt = $conn->prepare("SELECT * FROM tasks WHERE task_id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $uid);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();
if (!$task) {
    header("Location: tasks.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title    = trim($_POST["title"] ?? "");
    $desc     = trim($_POST["description"] ?? "");
    $category = in_array($_POST["category"] ?? "", $categories) ? $_POST["category"] : "Other";
    $priority = in_array($_POST["priority"] ?? "", $priorities) ? $_POST["priority"] : "Medium";
    $deadline = ($_POST["deadline"] ?? "") !== "" ? $_POST["deadline"] : null;

    if ($title === "") {
        $error = "Please give your task a title.";
    } else {
        $upd = $conn->prepare("UPDATE tasks SET title = ?, description = ?, category = ?, priority = ?, deadline = ? WHERE task_id = ? AND user_id = ?");
        $upd->bind_param("sssssii", $title, $desc, $category, $priority, $deadline, $id, $uid);
        $upd->execute();
        header("Location: tasks.php?view=" . urlencode($view) . "&msg=updated");
        exit;
    }
    // Keep what the user typed if there was an error.
    $task = array_merge($task, ["title" => $title, "description" => $desc, "category" => $category, "priority" => $priority, "deadline" => $deadline]);
}

$pageTitle = "Edit task";
$active = "all";
require "includes/header.php";
?>
<h1>Edit task</h1>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<section class="card">
  <form method="post" class="task-form">
    <input type="hidden" name="task_id" value="<?= $id ?>">

    <label for="title">Task title</label>
    <input type="text" id="title" name="title" value="<?= e($task["title"]) ?>" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3"><?= e($task["description"]) ?></textarea>

    <div class="row">
      <div>
        <label for="category">Category</label>
        <select id="category" name="category">
          <?php foreach ($categories as $c): ?><option <?= $c === $task["category"] ? "selected" : "" ?>><?= $c ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
          <?php foreach ($priorities as $p): ?><option <?= $p === $task["priority"] ? "selected" : "" ?>><?= $p ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="deadline">Deadline</label>
        <input type="date" id="deadline" name="deadline" value="<?= e($task["deadline"]) ?>">
      </div>
    </div>

    <div class="form-buttons">
      <button type="submit" class="btn btn-inline">Save changes</button>
      <a href="tasks.php?view=<?= e($view) ?>" class="cancel">Cancel</a>
    </div>
  </form>
</section>
<?php require "includes/footer.php"; ?>

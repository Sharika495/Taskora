
<?php
require "includes/auth.php";

$categories = ["Academic", "Personal", "Work", "Other"];
$priorities = ["High", "Medium", "Low"];
$sortOptions = [
    "deadline_asc"  => "(deadline IS NULL), deadline ASC, task_id DESC",
    "deadline_desc" => "(deadline IS NULL), deadline DESC, task_id DESC",
    "priority_high" => "FIELD(priority, 'High', 'Medium', 'Low'), deadline ASC",
    "priority_low"  => "FIELD(priority, 'Low', 'Medium', 'High'), deadline ASC",
    "newest"        => "created_at DESC, task_id DESC",
    "oldest"        => "created_at ASC, task_id ASC"
];

$sort = $_GET["sort"] ?? $_POST["filter_sort"] ?? "deadline_asc";

if (!isset($sortOptions[$sort])) {
    $sort = "deadline_asc";
}

$views = [
    "all"       => ["My Tasks",       ""],
    "today"     => ["Today's Tasks",  "AND status = 'Pending' AND deadline = CURDATE()"],
    "upcoming"  => ["Upcoming",       "AND status = 'Pending' AND deadline > CURDATE()"],
    "overdue"   => ["Overdue Tasks",  "AND status = 'Pending' AND deadline < CURDATE()"],
    "completed" => ["Completed",     "AND status = 'Completed'"],
];

$view = $_GET["view"] ?? $_POST["view"] ?? "all";

if (!isset($views[$view])) {
    $view = "all";
}

// Read search and filter values.
// Hidden filter fields preserve them after task actions.
$search = trim($_GET["search"] ?? $_POST["filter_search"] ?? "");

$categoryFilter = $_GET["category"] ?? $_POST["filter_category"] ?? "";
$priorityFilter = $_GET["priority"] ?? $_POST["filter_priority"] ?? "";

// Only allow valid category and priority values.
if (!in_array($categoryFilter, $categories)) {
    $categoryFilter = "";
}

if (!in_array($priorityFilter, $priorities)) {
    $priorityFilter = "";
}

$error = "";

// Prepare the filter information for redirects.
$redirectParams = http_build_query([
    "view" => $view,
    "search" => $search,
    "category" => $categoryFilter,
    "priority" => $priorityFilter,
    "sort" => $sort
]);

// ---------- Actions: add, complete/undo, delete ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "add") {
        $title = trim($_POST["title"] ?? "");
        $desc = trim($_POST["description"] ?? "");

        $category = in_array($_POST["category"] ?? "", $categories)
            ? $_POST["category"]
            : "Other";

        $priority = in_array($_POST["priority"] ?? "", $priorities)
            ? $_POST["priority"]
            : "Medium";

        $deadline = ($_POST["deadline"] ?? "") !== ""
            ? $_POST["deadline"]
            : null;

        if ($title === "") {
            $error = "Please give your task a title.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO tasks (user_id, title, description, category, priority, deadline)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isssss",
                $uid,
                $title,
                $desc,
                $category,
                $priority,
                $deadline
            );

            $stmt->execute();

            header("Location: tasks.php?" . $redirectParams . "&msg=added");
            exit;
        }
    }

    if ($action === "toggle") {
        $id = (int) ($_POST["task_id"] ?? 0);

        $stmt = $conn->prepare(
            "UPDATE tasks
             SET status = IF(status = 'Pending', 'Completed', 'Pending')
             WHERE task_id = ? AND user_id = ?"
        );

        $stmt->bind_param("ii", $id, $uid);
        $stmt->execute();

        header("Location: tasks.php?" . $redirectParams);
        exit;
    }

    if ($action === "delete") {
        $id = (int) ($_POST["task_id"] ?? 0);

        $stmt = $conn->prepare(
            "DELETE FROM tasks WHERE task_id = ? AND user_id = ?"
        );

        $stmt->bind_param("ii", $id, $uid);
        $stmt->execute();

        header("Location: tasks.php?" . $redirectParams . "&msg=deleted");
        exit;
    }
}

// ---------- Load tasks using the selected view and filters ----------
// ---------- Load tasks using the selected view and filters ----------
$sql = "SELECT * FROM tasks
        WHERE user_id = ?
        " . $views[$view][1] . "
        AND (? = '' OR title LIKE CONCAT('%', ?, '%')
             OR description LIKE CONCAT('%', ?, '%'))
        AND (? = '' OR category = ?)
        AND (? = '' OR priority = ?)
        ORDER BY (status = 'Completed'), " . $sortOptions[$sort];

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "isssssss",
    $uid,
    $search,
    $search,
    $search,
    $categoryFilter,
    $categoryFilter,
    $priorityFilter,
    $priorityFilter
);

$stmt->execute();
$tasks = $stmt->get_result();

// ---------- Messages ----------
$messages = [
    "added" => "Task added.",
    "deleted" => "Task deleted.",
    "updated" => "Task updated."
];

$msg = $messages[$_GET["msg"] ?? ""] ?? "";

$pageTitle = $views[$view][0];
$active = $view;

require "includes/header.php";
?>

<h1><?= e($pageTitle) ?></h1>

<?php if ($msg): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($view === "all"): ?>
<section class="card">
    <h2>Add a new task</h2>

    <form method="post" class="task-form">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="view" value="<?= e($view) ?>">

        <input type="hidden" name="filter_search" value="<?= e($search) ?>">
        <input type="hidden" name="filter_category" value="<?= e($categoryFilter) ?>">
        <input type="hidden" name="filter_priority" value="<?= e($priorityFilter) ?>">
        <input type="hidden" name="filter_sort" value="<?= e($sort) ?>">

        <label for="title">Task title</label>
        <input type="text" id="title" name="title" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="2"></textarea>

        <div class="row">
            <div>
                <label for="category">Category</label>
                <select id="category" name="category">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c) ?>"><?= e($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                    <?php foreach ($priorities as $p): ?>
                        <option value="<?= e($p) ?>" <?= $p === "Medium" ? "selected" : "" ?>>
                            <?= e($p) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="deadline">Deadline</label>
                <input type="date" id="deadline" name="deadline">
            </div>
        </div>

        <button type="submit" class="btn btn-inline">Add task</button>
    </form>
</section>
<?php endif; ?>

<!-- Search and filter section -->
<section class="card">
    <h2>Search and filter tasks</h2>

    <form method="get" class="task-form">
        <input type="hidden" name="view" value="<?= e($view) ?>">

        <label for="search">Search tasks</label>
        <input
            type="text"
            id="search"
            name="search"
            placeholder="Search by title or description..."
            value="<?= e($search) ?>"
        >

        <div class="row">
            <div>
                <label for="category_filter">Category</label>
                <select id="category_filter" name="category">
                    <option value="">All categories</option>

                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c) ?>" <?= $categoryFilter === $c ? "selected" : "" ?>>
                            <?= e($c) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="priority_filter">Priority</label>
                <select id="priority_filter" name="priority">
                    <option value="">All priorities</option>

                    <?php foreach ($priorities as $p): ?>
                        <option value="<?= e($p) ?>" <?= $priorityFilter === $p ? "selected" : "" ?>>
                            <?= e($p) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div>
    <label for="sort">Sort tasks by</label>
    <select id="sort" name="sort">
        <option value="deadline_asc" <?= $sort === "deadline_asc" ? "selected" : "" ?>>
            Earliest deadline first
        </option>

        <option value="deadline_desc" <?= $sort === "deadline_desc" ? "selected" : "" ?>>
            Latest deadline first
        </option>

        <option value="priority_high" <?= $sort === "priority_high" ? "selected" : "" ?>>
            High priority first
        </option>

        <option value="priority_low" <?= $sort === "priority_low" ? "selected" : "" ?>>
            Low priority first
        </option>

        <option value="newest" <?= $sort === "newest" ? "selected" : "" ?>>
            Recently added
        </option>

        <option value="oldest" <?= $sort === "oldest" ? "selected" : "" ?>>
            Oldest first
        </option>
    </select>
</div>

        <button type="submit" class="btn btn-inline">Apply Filters</button>

        <a href="tasks.php?view=<?= e($view) ?>" class="btn btn-inline">
            Clear Filters
        </a>
    </form>
</section>

<!-- Task list -->
<section class="card">

    <?php if ($tasks->num_rows === 0): ?>
        <p class="muted">No tasks match your search or filters.</p>
    <?php endif; ?>

    <?php while ($t = $tasks->fetch_assoc()):
        $isDone = $t["status"] === "Completed";
        $isLate = !$isDone && $t["deadline"] && $t["deadline"] < date("Y-m-d");
    ?>

    <div class="task <?= $isDone ? 'task-done' : '' ?>">

        <form method="post">
            <input type="hidden" name="action" value="toggle">
            <input type="hidden" name="task_id" value="<?= (int) $t["task_id"] ?>">
            <input type="hidden" name="view" value="<?= e($view) ?>">

            <input type="hidden" name="filter_search" value="<?= e($search) ?>">
            <input type="hidden" name="filter_category" value="<?= e($categoryFilter) ?>">
            <input type="hidden" name="filter_priority" value="<?= e($priorityFilter) ?>">
            <input type="hidden" name="filter_sort" value="<?= e($sort) ?>">

            <button
                type="submit"
                class="check"
                title="<?= $isDone ? 'Mark as pending' : 'Mark as completed' ?>"
            ><?= $isDone ? "✓" : "" ?></button>
        </form>

        <div class="task-main">
            <strong class="task-title"><?= e($t["title"]) ?></strong>

            <?php if ($t["description"]): ?>
                <div class="muted"><?= e($t["description"]) ?></div>
            <?php endif; ?>

            <div class="task-meta">
                <span class="badge cat"><?= e($t["category"]) ?></span>

                <span class="badge pri-<?= e($t["priority"]) ?>">
                    <?= e($t["priority"]) ?>
                </span>

                <?php if ($t["deadline"]): ?>
                    <span class="muted <?= $isLate ? 'late' : '' ?>">
                        <?= $isLate ? "Overdue · " : "" ?>
                        <?= date("M j, Y", strtotime($t["deadline"])) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="task-actions">
            <a href="edit_task.php?id=<?= (int) $t["task_id"] ?>&view=<?= e($view) ?>">Edit</a>

            <form method="post" onsubmit="return confirm('Delete this task?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="task_id" value="<?= (int) $t["task_id"] ?>">
                <input type="hidden" name="view" value="<?= e($view) ?>">

                <input type="hidden" name="filter_search" value="<?= e($search) ?>">
                <input type="hidden" name="filter_category" value="<?= e($categoryFilter) ?>">
                <input type="hidden" name="filter_priority" value="<?= e($priorityFilter) ?>">
                <input type="hidden" name="filter_sort" value="<?= e($sort) ?>">

                <button type="submit" class="link-btn">Delete</button>
            </form>
        </div>

    </div>

    <?php endwhile; ?>

</section>

<?php require "includes/footer.php"; ?>

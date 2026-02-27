<?php
require_once "db.php";

$search = trim($_GET["search"] ?? "");

if ($search !== "") {
    $stmt = $conn->prepare("SELECT id, name, email FROM students WHERE name LIKE ? ORDER BY id DESC");
    $like = "%" . $search . "%";
    $stmt->bind_param("s", $like);
} else {
    $stmt = $conn->prepare("SELECT id, name, email FROM students ORDER BY id DESC");
}

if ($stmt && $stmt->execute()) {
    $result = $stmt->get_result();
} else {
    $result = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
    <header class="page-header">
        <h1>Student Enrollment System</h1>
        <p>Manage student records with a simple, professional CRUD interface.</p>
    </header>

    <main class="page-content">
        <section class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Enrolled Students</div>
                    <p class="muted">
                        <span class="badge">Searchable</span>
                        Use the search box to quickly filter by name.
                    </p>
                </div>
                <a class="btn btn-success" href="admin.php">+ Add Student</a>
            </div>

            <form class="search-row" method="GET" action="">
                <label for="search">Search</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Search students by name"
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <button type="submit" class="btn btn-primary">Apply</button>
                <?php if ($search !== ""): ?>
                    <a href="index.php" class="btn btn-outline btn-sm">Clear</a>
                <?php endif; ?>
            </form>

            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row["id"]); ?></td>
                                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                <td>
                                    <a class="btn btn-outline btn-sm" href="edit_student.php?id=<?php echo urlencode($row['id']); ?>">Edit</a>
                                    <a
                                        class="btn btn-danger btn-sm"
                                        href="delete_student.php?id=<?php echo urlencode($row['id']); ?>"
                                        onclick="return confirm('Are you sure you want to permanently delete this student?');"
                                    >
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <?php if ($search !== ""): ?>
                        No students found for "<?php echo htmlspecialchars($search); ?>".
                    <?php else: ?>
                        No students enrolled yet. Start by adding a new record.
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="page-footer">
        Student Enrollment System · Listing
    </footer>
</div>
</body>
</html>


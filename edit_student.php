<?php
require_once "db.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$message = "";

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Fetch existing student
$stmt = $conn->prepare("SELECT id, name, email FROM students WHERE id = ?");
if (!$stmt) {
    die("Failed to prepare statement: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($name === "" || $email === "") {
        $message = "Please fill in both name and email.";
    } else {
        $updateStmt = $conn->prepare("UPDATE students SET name = ?, email = ? WHERE id = ?");
        if ($updateStmt) {
            $updateStmt->bind_param("ssi", $name, $email, $id);
            if ($updateStmt->execute()) {
                $message = "Student details updated successfully.";
                $student["name"] = $name;
                $student["email"] = $email;
            } else {
                $message = "Error updating student: " . $updateStmt->error;
            }
            $updateStmt->close();
        } else {
            $message = "Error preparing update: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
    <header class="page-header">
        <h1>Edit Student</h1>
        <p>Update basic information for an existing student record.</p>
    </header>

    <main class="page-content">
        <section class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Student #<?php echo htmlspecialchars($student['id']); ?></div>
                    <p class="muted">Modify the details below and save your changes.</p>
                </div>
                <a class="btn btn-outline" href="index.php">Back to student list</a>
            </div>

            <form method="POST" action="" novalidate>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?php echo htmlspecialchars($student['name']); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo htmlspecialchars($student['email']); ?>"
                            required
                        >
                    </div>
                </div>

                <div class="actions-row">
                    <a class="btn btn-outline" href="index.php">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        Save changes
                    </button>
                </div>
            </form>

            <?php if ($message !== ""): ?>
                <div class="message <?php echo (strpos($message, 'successfully') !== false) ? 'message-success' : 'message-error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="page-footer">
        Student Enrollment System · Edit
    </footer>
</div>
</body>
</html>


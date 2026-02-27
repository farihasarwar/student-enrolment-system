<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($name === "" || $email === "") {
        $message = "Please fill in both name and email.";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, email) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $name, $email);
            if ($stmt->execute()) {
                $message = "Student added successfully!";
            } else {
                $message = "Error inserting student: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing statement: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin · Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
    <header class="page-header">
        <h1>Administration Panel</h1>
        <p>Add new students to the enrollment system.</p>
    </header>

    <main class="page-content">
        <section class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Add New Student</div>
                    <p class="muted">Provide a valid name and email address to register a student.</p>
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
                            placeholder="e.g. Sara Khan"
                            required
                        >
                        <span class="field-helper">Use the student&#39;s legal full name.</span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="e.g. sara.khan@example.com"
                            required
                        >
                        <span class="field-helper">This must be unique for each student.</span>
                    </div>
                </div>

                <div class="actions-row">
                    <button type="submit" class="btn btn-success">
                        Save student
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
        Student Enrollment System · Admin
    </footer>
</div>
</body>
</html>


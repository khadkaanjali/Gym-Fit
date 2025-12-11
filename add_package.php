
<?php
include 'inc.php';

$success = "";
$error   = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get and sanitize form values
    $name            = trim($_POST["name"] ?? "");
    $price           = trim($_POST["price"] ?? "");
    $feature_text    = trim($_POST["feature_text"] ?? "");
    $duration_months = trim($_POST["duration_months"] ?? "");

    // Basic validation
    if ($name === "" || $price === "" || $feature_text === "" || $duration_months === "") {
        $error = "Please fill in all required fields.";
    } else {
        // Use prepared statement to insert
        $stmt = $conn->prepare(
            "INSERT INTO packages (name, price, feature_text, duration_months)
             VALUES (?, ?, ?, ?)"
        );
        if ($stmt) {
            $stmt->bind_param("sdsis", $name, $price, $feature_text, $duration_months);

            if ($stmt->execute()) {
                $success = "Package added successfully!";
            } else {
                $error = "Error inserting package: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $error = "Failed to prepare statement.";
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Package</title>
    <style>
        form { max-width: 400px; margin: 20px auto; }
        label { display: block; margin-top: 10px; }
        input, textarea, select { width: 100%; padding: 6px; box-sizing: border-box; }
        .message { max-width: 400px; margin: 10px auto; font-weight: bold; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

<?php if ($success): ?>
    <div class="message success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form action="add_package.php" method="post">
    <h2>Add New Package</h2>

    <label for="name">Name *</label>
    <input type="text" id="name" name="name" required>

    <label for="price">Price (e.g. 29.99) *</label>
    <input type="number" step="0.01" id="price" name="price" required>

    <label for="feature_text">Feature Text *</label>
    <textarea id="feature_text" name="feature_text" rows="3" maxlength="100" required></textarea>

    <label for="duration_months">Duration (months) *</label>
    <input type="number" id="duration_months" name="duration_months" min="1" required>

    <button type="submit" style="margin-top:15px;">Save Package</button>
</form>

</body>
</html>

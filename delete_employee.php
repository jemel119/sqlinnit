<?php
session_start();

require __DIR__ . "/db.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$employeeId = "";
$errors = [];
$message = "";

function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $employeeId = isset($_POST["emp_id"]) && is_string($_POST["emp_id"])
        ? trim($_POST["emp_id"])
        : "";

    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)) {
        $errors[] = "Invalid form submission. Refresh the page and try again.";
    }

    $validatedId = filter_var(
        $employeeId,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1, "max_range" => 2147483647]]
    );

    if ($validatedId === false) {
        $errors[] = "Employee ID must be a positive whole number.";
    }

    if (($_POST["confirm_delete"] ?? "") !== "yes") {
        $errors[] = "Confirm that you want to delete this employee.";
    }

    if (!$errors) {
        try {
            $stmt = $conn->prepare(
                "DELETE FROM employees WHERE emp_id = ?"
            );

            $stmt->bind_param("i", $validatedId);
            $stmt->execute();
            $affectedRows = $stmt->affected_rows;
            $stmt->close();

            $message = $affectedRows > 0
                ? "Employee deleted successfully."
                : "No employee was found with that ID.";
        } catch (mysqli_sql_exception $exception) {
            $errors[] = "The employee could not be deleted. Please try again.";
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Delete Employee</h1>
        <nav aria-label="Employee navigation">
            <a href="index.php">Home</a>
            <a href="create_employee.php">Create Employee</a>
            <a href="read_employees.php">View Employees</a>
            <a href="update_employee.php">Update Salary</a>
            <a href="delete_employee.php">Delete Employee</a>
        </nav>
    </header>

    <main>
        <section aria-labelledby="delete-heading">
            <h2 id="delete-heading">Remove an Employee</h2>

            <p>
                Check the employee ID on the View Employees page.
                Deleting a record permanently removes it from the database.
            </p>

            <?php if ($message !== ""): ?>
                <p role="status"><?php echo escape($message); ?></p>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo escape($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="delete_employee.php">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo escape($_SESSION["csrf_token"]); ?>"
                >

                <div>
                    <label for="emp-id">Employee ID</label>
                    <input
                        type="number"
                        id="emp-id"
                        name="emp_id"
                        min="1"
                        max="2147483647"
                        step="1"
                        value="<?php echo escape($employeeId); ?>"
                        required
                    >
                </div>

                <div>
                    <label for="confirm-delete">
                        <input
                            type="checkbox"
                            id="confirm-delete"
                            name="confirm_delete"
                            value="yes"
                            required
                        >
                        I confirm that this employee should be deleted.
                    </label>
                </div>

                <button type="submit">Delete Employee</button>
            </form>
        </section>
    </main>
</body>
</html>
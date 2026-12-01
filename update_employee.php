<?php
session_start();

require __DIR__ . "/db.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$employeeId = "";
$salaryInput = "";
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

    $salaryInput = isset($_POST["salary"]) && is_string($_POST["salary"])
        ? trim($_POST["salary"])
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

    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $salaryInput)) {
        $errors[] = "Salary must be between 0 and 99999999.99, with up to two decimal places.";
    }

    if (!$errors) {
        $salary = (float) $salaryInput;

        try {
            $stmt = $conn->prepare(
                "UPDATE employees SET salary = ? WHERE emp_id = ?"
            );

            $stmt->bind_param("di", $salary, $validatedId);
            $stmt->execute();
            $affectedRows = $stmt->affected_rows;
            $stmt->close();

            if ($affectedRows > 0) {
                $message = "Employee salary updated successfully.";
            } else {
                $stmt = $conn->prepare(
                    "SELECT emp_id FROM employees WHERE emp_id = ?"
                );

                $stmt->bind_param("i", $validatedId);
                $stmt->execute();
                $stmt->store_result();

                $message = $stmt->num_rows > 0
                    ? "This employee already has that salary. No change was needed."
                    : "No employee was found with that ID.";

                $stmt->close();
            }
        } catch (mysqli_sql_exception $exception) {
            $errors[] = "The salary could not be updated. Please try again.";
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
    <title>Update Employee Salary</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Update Employee Salary</h1>
        <nav aria-label="Employee navigation">
            <a href="index.php">Home</a>
            <a href="create_employee.php">Create Employee</a>
            <a href="read_employees.php">View Employees</a>
            <a href="update_employee.php">Update Salary</a>
            <a href="delete_employee.php">Delete Employee</a>
        </nav>
    </header>

    <main>
        <section aria-labelledby="update-heading">
            <h2 id="update-heading">Change a Salary</h2>

            <p>
                Find the employee ID on the View Employees page,
                then enter the ID and new salary below.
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

            <form method="post" action="update_employee.php">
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
                    <label for="salary">New salary</label>
                    <input
                        type="number"
                        id="salary"
                        name="salary"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        value="<?php echo escape($salaryInput); ?>"
                        required
                    >
                </div>

                <button type="submit">Update Salary</button>
            </form>
        </section>
    </main>
</body>
</html>
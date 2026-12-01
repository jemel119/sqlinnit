<?php
session_start();

require __DIR__ . "/db.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$values = [
    "emp_name" => "",
    "job_name" => "",
    "hire_date" => "",
    "salary" => "",
    "department_id" => "",
    "department_name" => "",
    "department_location" => ""
];

$errors = [];
$message = "";

function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $field => $value) {
        $values[$field] = isset($_POST[$field]) && is_string($_POST[$field])
            ? trim($_POST[$field])
            : "";
    }

    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)) {
        $errors[] = "Invalid form submission. Refresh the page and try again.";
    }

    foreach ([
        "emp_name" => "Employee name",
        "job_name" => "Job title",
        "department_name" => "Department name",
        "department_location" => "Department location"
    ] as $field => $label) {
        if ($values[$field] === "" || strlen($values[$field]) > 100) {
            $errors[] = $label . " is required and must be at most 100 bytes.";
        }
    }

    $date = DateTime::createFromFormat("!Y-m-d", $values["hire_date"]);

    if (!$date ||
        $date->format("Y-m-d") !== $values["hire_date"] ||
        $values["hire_date"] < "1000-01-01") {
        $errors[] = "Enter a valid hire date from the year 1000 onward.";
    }

    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $values["salary"])) {
        $errors[] = "Salary must be between 0 and 99999999.99, with up to two decimal places.";
    }

    $departmentId = filter_var(
        $values["department_id"],
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1, "max_range" => 2147483647]]
    );

    if ($departmentId === false) {
        $errors[] = "Department ID must be a positive whole number.";
    }

    if (!$errors) {
        $salary = (float) $values["salary"];

        try {
            $stmt = $conn->prepare(
                "INSERT INTO employees (
                    emp_name, job_name, hire_date, salary,
                    department_id, department_name, department_location
                ) VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssdiss",
                $values["emp_name"],
                $values["job_name"],
                $values["hire_date"],
                $salary,
                $departmentId,
                $values["department_name"],
                $values["department_location"]
            );

            $stmt->execute();
            $stmt->close();

            header("Location: create_employee.php?created=1");
            exit;
        } catch (mysqli_sql_exception $exception) {
            $errors[] = "The employee could not be saved. Please try again.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET" &&
    ($_GET["created"] ?? "") === "1") {
    $message = "Employee created successfully.";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Create Employee</h1>
        <nav aria-label="Employee navigation">
            <a href="index.php">Home</a>
            <a href="create_employee.php">Create Employee</a>
            <a href="read_employees.php">View Employees</a>
            <a href="update_employee.php">Update Salary</a>
            <a href="delete_employee.php">Delete Employee</a>
        </nav>
    </header>

    <main>
        <section aria-labelledby="create-heading">
            <h2 id="create-heading">Employee Details</h2>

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

            <form method="post" action="create_employee.php">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo escape($_SESSION["csrf_token"]); ?>"
                >

                <div>
                    <label for="emp-name">Employee name</label>
                    <input
                        type="text"
                        id="emp-name"
                        name="emp_name"
                        maxlength="100"
                        value="<?php echo escape($values["emp_name"]); ?>"
                        required
                    >
                </div>

                <div>
                    <label for="job-name">Job title</label>
                    <input
                        type="text"
                        id="job-name"
                        name="job_name"
                        maxlength="100"
                        value="<?php echo escape($values["job_name"]); ?>"
                        required
                    >
                </div>

                <div>
                    <label for="hire-date">Hire date</label>
                    <input
                        type="date"
                        id="hire-date"
                        name="hire_date"
                        min="1000-01-01"
                        max="9999-12-31"
                        value="<?php echo escape($values["hire_date"]); ?>"
                        required
                    >
                </div>

                <div>
                    <label for="salary">Salary</label>
                    <input
                        type="number"
                        id="salary"
                        name="salary"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        value="<?php echo escape($values["salary"]); ?>"
                        required
                    >
                </div>

                <div>
                    <label for="department-id">Department ID</label>
                    <input
                        type="number"
                        id="department-id"
                        name="department_id"
                        min="1"
                        max="2147483647"
                        step="1"
                        value="<?php echo escape($values["department_id"]); ?>"
                        required
                    >
                </div>

                <div>
                    <label for="department-name">Department name</label>
                    <input
                        type="text"
                        id="department-name"
                        name="department_name"
                        maxlength="100"
                        value="<?php echo escape($values["department_name"]); ?>"
                        required
                    >
                </div>

                <div>
                    <label for="department-location">Department location</label>
                    <input
                        type="text"
                        id="department-location"
                        name="department_location"
                        maxlength="100"
                        value="<?php echo escape($values["department_location"]); ?>"
                        required
                    >
                </div>

                <button type="submit">Create Employee</button>
            </form>
        </section>
    </main>
</body>
</html>
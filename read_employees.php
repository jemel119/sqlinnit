<?php
require __DIR__ . "/db.php";

$result = $conn->query(
    "SELECT emp_id, emp_name, job_name, hire_date, salary,
            department_id, department_name, department_location
     FROM employees
     ORDER BY emp_id"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Records</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Employee Records</h1>
        <nav aria-label="Employee navigation">
            <a href="index.php">Home</a>
            <a href="create_employee.php">Create Employee</a>
            <a href="read_employees.php">View Employees</a>
            <a href="update_employee.php">Update Salary</a>
            <a href="delete_employee.php">Delete Employee</a>
        </nav>
    </header>

    <main>
        <section aria-labelledby="employees-heading">
            <h2 id="employees-heading">Employees</h2>

            <?php if ($result->num_rows === 0): ?>
                <p>No employee records found.</p>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <caption>Employee and department information</caption>
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Job</th>
                                <th scope="col">Hire Date</th>
                                <th scope="col">Salary</th>
                                <th scope="col">Department ID</th>
                                <th scope="col">Department</th>
                                <th scope="col">Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo (int) $row["emp_id"]; ?></td>
                                    <td><?php
                                        echo htmlspecialchars(
                                            $row["emp_name"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        );
                                    ?></td>
                                    <td><?php
                                        echo htmlspecialchars(
                                            $row["job_name"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        );
                                    ?></td>
                                    <td><?php
                                        echo htmlspecialchars(
                                            $row["hire_date"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        );
                                    ?></td>
                                    <td>$<?php
                                        echo number_format(
                                            (float) $row["salary"],
                                            2
                                        );
                                    ?></td>
                                    <td><?php
                                        echo (int) $row["department_id"];
                                    ?></td>
                                    <td><?php
                                        echo htmlspecialchars(
                                            $row["department_name"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        );
                                    ?></td>
                                    <td><?php
                                        echo htmlspecialchars(
                                            $row["department_location"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        );
                                    ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
<?php
$result->free();
$conn->close();
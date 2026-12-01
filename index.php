<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Employee Management</h1>
        <p>INC 13: PHP and MySQL</p>
    </header>

    <main>
        <section aria-labelledby="operations-heading">
            <h2 id="operations-heading">Manage Employees</h2>

            <nav aria-label="Employee management">
                <ul>
                    <li>
                        <a href="create_employee.php">Create Employee</a>
                        <p>Add an employee and department information.</p>
                    </li>
                    <li>
                        <a href="read_employees.php">View Employees</a>
                        <p>Display saved employee records.</p>
                    </li>
                    <li>
                        <a href="update_employee.php">Update Salary</a>
                        <p>Change one employee's salary using their ID.</p>
                    </li>
                    <li>
                        <a href="delete_employee.php">Delete Employee</a>
                        <p>Remove one employee after confirming their ID.</p>
                    </li>
                </ul>
            </nav>
        </section>

        <section aria-labelledby="connection-heading">
            <h2 id="connection-heading">Database Connection</h2>
            <p>
                <a href="test_conn.php">Test Database Connection</a>
            </p>
        </section>
    </main>
</body>
</html>
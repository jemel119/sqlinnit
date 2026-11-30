USE jhenryatohengbe1;

CREATE TABLE IF NOT EXISTS employees (
    emp_id INT AUTO_INCREMENT PRIMARY KEY,
    emp_name VARCHAR(100) NOT NULL,
    job_name VARCHAR(100) NOT NULL,
    hire_date DATE NOT NULL,
    salary DECIMAL(10,2) NOT NULL,
    department_id INT NOT NULL,
    department_name VARCHAR(100) NOT NULL,
    department_location VARCHAR(100) NOT NULL
);

INSERT INTO employees (
    emp_name,
    job_name,
    hire_date,
    salary,
    department_id,
    department_name,
    department_location
)
VALUES
(
    'Ana Lopez',
    'Developer',
    '2025-09-15',
    73000.00,
    1,
    'Technology',
    'Atlanta'
),
(
    'David Kim',
    'Analyst',
    '2025-11-01',
    68000.00,
    2,
    'Finance',
    'Atlanta'
);

SHOW TABLES;

DESCRIBE employees;

SELECT *
FROM employees
ORDER BY emp_id;

SELECT emp_id, emp_name, job_name, salary
FROM employees
WHERE salary > 70000
ORDER BY salary DESC;

SELECT COUNT(*) AS total_employees
FROM employees;
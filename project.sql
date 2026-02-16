CREATE TABLE adminreg (
    username VARCHAR(50),
    pass VARCHAR(50),
    email VARCHAR(100),
    phonenum VARCHAR(15)
);

CREATE TABLE department (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(50),
    dept_short_name VARCHAR(20),
    dept_code VARCHAR(10),
    creation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE employee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Employeecode INT,
    EmployeeName VARCHAR(50),
    Gender VARCHAR(10),
    password VARCHAR(50),
    DOB DATE,
    dept VARCHAR(10),
    Email VARCHAR(100),
    MobileNumber VARCHAR(15),
    City_Town VARCHAR(50),
    Registered_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE leave_applications (
    employee_id INT,
    department VARCHAR(100),
    leave_type VARCHAR(50),
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    start_date DATE,
    end_date DATE,
    reason VARCHAR(255)
);

CREATE TABLE leave_type (
    id INT PRIMARY KEY,
    leave_type VARCHAR(50),
    leaves INT,
    description VARCHAR(255),
    creation_date TIMESTAMP
);

CREATE TABLE rejected (
    Employeecode INT,
    dept VARCHAR(50),
    date_of_rejected DATE,
    Leave_Type VARCHAR(50),
    starting_date DATE,
    ending_date DATE,
    Reason VARCHAR(255)
);
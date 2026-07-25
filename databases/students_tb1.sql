CREATE TABLE students
(
    id INT AUTO_INCREMENT PRIMARY KEY,

    student_id VARCHAR(20) UNIQUE NOT NULL,

    name VARCHAR(150) NOT NULL,

    mobile_number VARCHAR(15) NOT NULL,

    email VARCHAR(150) NOT NULL,

    standard VARCHAR(20) NOT NULL,

    password VARCHAR(255) NOT NULL,

    reason_for_join TEXT,

    is_premium TINYINT(1) NOT NULL DEFAULT 0,

    status ENUM('Active','Suspended')
    DEFAULT 'Active',

    added_date DATETIME NOT NULL
);
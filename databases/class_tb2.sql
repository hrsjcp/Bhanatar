CREATE TABLE classes
(
    id INT AUTO_INCREMENT PRIMARY KEY,

    class_name VARCHAR(100) NOT NULL,

    description TEXT,

    status ENUM('Active','Inactive')
    DEFAULT 'Active'
);
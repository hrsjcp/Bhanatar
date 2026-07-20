CREATE TABLE subjects
(
    id INT AUTO_INCREMENT PRIMARY KEY,

    class_id INT NOT NULL,

    subject_name VARCHAR(100) NOT NULL,

    description VARCHAR(255) DEFAULT NULL,

    icon VARCHAR(100) DEFAULT 'bi-book',

    color VARCHAR(50) DEFAULT 'primary',

    status ENUM('Active','Inactive')
    DEFAULT 'Active',

    added_date DATETIME
    DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_subject_class
    FOREIGN KEY (class_id)
    REFERENCES classes(id)
    ON DELETE CASCADE
);
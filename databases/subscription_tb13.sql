CREATE TABLE subscriptions (
    id INT NOT NULL AUTO_INCREMENT,
    student_id VARCHAR(9) NOT NULL,
    transaction_id VARCHAR(100) NOT NULL,
    payment_bank VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    added_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    CONSTRAINT fk_subscription_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
);
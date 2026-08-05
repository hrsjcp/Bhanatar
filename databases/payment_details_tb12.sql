CREATE TABLE payment_details (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(9) NOT NULL,
    transaction_id VARCHAR(100) NOT NULL,
    payment_bank VARCHAR(100) NOT NULL,
    notes TEXT DEFAULT NULL,
    added_date DATETIME DEFAULT CURRENT_TIMESTAMP
);
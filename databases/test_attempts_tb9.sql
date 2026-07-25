CREATE TABLE test_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(9) NOT NULL,
    test_id INT NOT NULL,
    started_at DATETIME,
    submitted_at DATETIME,
    total_questions INT,
    max_score INT DEFAULT 0
    score INT DEFAULT 0,
    percentage DECIMAL(5,2) DEFAULT 0
    correct_answers INT NOT NULL DEFAULT 0,
    wrong_answers INT NOT NULL DEFAULT 0,
    unanswered INT NOT NULL DEFAULT 0,
    time_taken INT NOT NULL DEFAULT 0,
    ip_address VARCHAR(50) NULL,
    browser TEXT NULL,
    device_type ENUM('Desktop','Mobile','Tablet') DEFAULT 'Mobile'
    status ENUM('Started','Submitted') DEFAULT 'Started',
    answer_sheet LONGTEXT NULL
);
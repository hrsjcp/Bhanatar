CREATE TABLE test_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    test_id INT NOT NULL,
    started_at DATETIME,
    submitted_at DATETIME,
    total_questions INT,
    score INT DEFAULT 0,
    status ENUM('Started','Submitted') DEFAULT 'Started'
);


ALTER TABLE test_attempts
ADD COLUMN correct_answers INT NOT NULL DEFAULT 0 AFTER score,
ADD COLUMN wrong_answers INT NOT NULL DEFAULT 0 AFTER correct_answers,
ADD COLUMN unanswered INT NOT NULL DEFAULT 0 AFTER wrong_answers,
ADD COLUMN time_taken INT NOT NULL DEFAULT 0 AFTER unanswered,
ADD COLUMN ip_address VARCHAR(50) NULL AFTER time_taken,
ADD COLUMN browser TEXT NULL AFTER ip_address;
CREATE TABLE student_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT,
    question_id INT,
    selected_option TINYINT,
    is_correct TINYINT DEFAULT 0
);
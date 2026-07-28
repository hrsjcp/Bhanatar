CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    test_id INT DEFAULT NULL,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    chapter_id INT NOT NULL,
    question TEXT NOT NULL,
    option1 VARCHAR(500) NOT NULL,
    option2 VARCHAR(500) NOT NULL,
    option3 VARCHAR(500) DEFAULT NULL,
    option4 VARCHAR(500) DEFAULT NULL,
    answer TINYINT NOT NULL COMMENT '1=Option1, 2=Option2, 3=Option3, 4=Option4',
    status ENUM('Active','Inactive') DEFAULT 'Inactive',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    INDEX(test_id)
);
CREATE TABLE tests
(
    id INT AUTO_INCREMENT PRIMARY KEY,

    class_id INT NOT NULL,

    subject_id INT NOT NULL,

    chapter_id INT NULL,

    test_name VARCHAR(255) NOT NULL,

    short_description TEXT NULL,

    instructions TEXT NULL,

    test_type ENUM(
        'Practice',
        'Mock Test',
        'Unit Test',
        'Chapter Test',
        'Final Test'
    ) DEFAULT 'Practice',

    total_questions INT NOT NULL DEFAULT 0,

    total_marks INT NOT NULL DEFAULT 0,

    passing_marks INT NOT NULL DEFAULT 0,

    duration_minutes INT NOT NULL DEFAULT 30,

    status ENUM(
        'Active',
        'Inactive'
    ) DEFAULT 'Active',

    is_premium TINYINT(1) NOT NULL DEFAULT 0,

    added_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    INDEX(class_id),
    INDEX(subject_id),
    INDEX(chapter_id)
);
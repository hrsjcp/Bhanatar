CREATE TABLE chapters
(
    id INT AUTO_INCREMENT PRIMARY KEY,

    subject_id INT NOT NULL,

    chapter_name VARCHAR(255) NOT NULL,

    description VARCHAR(500) DEFAULT NULL,

    status ENUM('Active','Inactive')
    DEFAULT 'Active',

    added_at DATETIME
    DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_chapter_subject
    FOREIGN KEY (subject_id)
    REFERENCES subjects(id)
    ON DELETE CASCADE
);
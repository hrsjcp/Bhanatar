CREATE TABLE lessons
(
    id INT AUTO_INCREMENT PRIMARY KEY,

    chapter_id INT NOT NULL,

    lesson_no INT NOT NULL,

    lesson_title VARCHAR(255) NOT NULL,

    short_description VARCHAR(500),

    quick_notes TEXT,

    lesson_content LONGTEXT,

    video_url VARCHAR(500),

    notes_file VARCHAR(255),

    pdf_file VARCHAR(255),

    status ENUM('Active','Inactive')
    DEFAULT 'Active',

    added_at DATETIME
    DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_lesson_chapter
    FOREIGN KEY (chapter_id)
    REFERENCES chapters(id)
    ON DELETE CASCADE
);
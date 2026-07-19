
// Project Structure

learning-portal/
│
├── index.php
├── learning.php
├── tests.php
├── login.php
│
├── admin/
│   ├── classes.php
│   ├── subjects.php
│   ├── learning-content.php
│   ├── tests.php
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── config/
│   ├── db.php
│   └── constants.php
│
└── uploads/


// Flow

Home
 └── Learning
      ├── Std 1
      ├── Std 2
      ├── Std 3
      ├── ...
      └── Std 12
             │
             ▼
        subjects.php
             │
             ▼
        chapters.php
             │
             ▼
        lesson.php


// Databases

classes
--------
id
class_name
description
status

subjects
---------
id
class_id
subject_name
icon
status

chapters
---------
id
subject_id
chapter_name
description

lessons
---------
id
chapter_id
title
content
video_url
pdf_file
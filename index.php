<?php
session_start();

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// If your project is inside a folder, e.g.
// http://localhost/learning-portal/
// then uncomment the next two lines and change the folder name.

$base = '/dashboard/LearnMe';
if (strpos($request, $base) === 0) {
    $request = substr($request, strlen($base));
}

$request = trim($request, '/');

$routes = [

    // Home
    '' => 'home.php',
    'home' => 'home.php',

    // User Pages
    'learnings'        => 'learning.php',
    'subjects'        => 'subjects.php',
    'chapters'        => 'chapters.php',
    'lessons'          => 'lesson.php',
    'study-notes'     => 'study-notes.php',
    'video-lessons'   => 'video-lessons.php',
    'tests'           => 'tests.php',
    'login'           => 'login.php',
    'logout'          => 'logout.php',
    'register'        => 'register.php',

    // Admin URLs

    // Dashboard
    'admin/dashboard' =>    'admin/dashboard.php',

    //Settings
    'admin/settings'  =>    'admin/settings.php',

    // Classes
    'admin/classes/show-class'           => 'admin/classes/list.php',
    'admin/classes/add-class'            => 'admin/classes/add.php',
    'admin/classes/delete-class'         => 'admin/classes/delete.php',
    'admin/classes/change-status'  => 'admin/classes/change-status.php',

    // Subjects
    'admin/subjects/show-subject'           => 'admin/subjects/list.php',
    'admin/subjects/add-subject'            => 'admin/subjects/add.php',
    'admin/subjects/delete-subject'         => 'admin/subjects/delete.php',

    // Chapters
    'admin/chapters/show-chapter'           => 'admin/chapters/list.php',
    'admin/chapters/add-chapter'            => 'admin/chapters/add.php',
    'admin/chapters/delete-chapter'         => 'admin/chapters/delete.php',

    // Lessons
    'admin/lessons/show-lesson'           => 'admin/lessons/list.php',
    'admin/lessons/add-lesson'            => 'admin/lessons/add.php',
    'admin/lessons/delete-lesson'         => 'admin/lessons/delete.php',

    // Tests
    'admin/tests/show-test'           => 'admin/tests/list.php',
    'admin/tests/add-test'            => 'admin/tests/add.php',
    'admin/tests/delete-test'         => 'admin/tests/delete.php',
    'admin/tests/change-status'       => 'admin/tests/change-status.php',

    // Questions
    'admin/questions/show-question'           => 'admin/questions/list.php',
    'admin/questions/add-question'            => 'admin/questions/add.php',
    'admin/questions/delete-question'         => 'admin/questions/delete.php',
    'admin/questions/change-status'       => 'admin/questions/change-status.php',

    // Students
    'admin/students/show-student'           => 'admin/students/list.php',
    'admin/students/delete-student'         => 'admin/students/delete.php',
    'admin/students/change-status'       => 'admin/students/change-status.php'
];

if (array_key_exists($request, $routes)) {
    require $routes[$request];
    exit;
}

// 404
http_response_code(404);
require 'page-not-found.php';
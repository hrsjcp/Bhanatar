<?php
    if(session_status() === PHP_SESSION_NONE)
    {
        session_start();
    }

    function isStudent()
    {
        return
            isset($_SESSION['is_logged_in'])
            &&
            $_SESSION['is_logged_in'] === true
            &&
            isset($_SESSION['user_type'])
            &&
            $_SESSION['user_type'] === 'student';
    }

    function requireStudent()
    {
        if(!isStudent())
        {
            header('Location: login.php');
            exit;
        }
    }

    
?>
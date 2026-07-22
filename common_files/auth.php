<?php
    if(session_status() === PHP_SESSION_NONE)
    {
        session_start();
    }

    function isLoggedIn()
    {
        return
            isset($_SESSION['is_logged_in'])
            &&
            $_SESSION['is_logged_in'] === true;
    }

    function requireLogin()
    {
        if(!isLoggedIn())
        {
            header('Location: index.php');
            exit;
        }
    }
?>
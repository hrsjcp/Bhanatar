<?php
    if(session_status() === PHP_SESSION_NONE)
    {
        session_start();
    }

    require_once 'auth.php';

    function isAdmin()
    {
        return
            isset($_SESSION['is_admin_loggedIn'])
            &&
            $_SESSION['is_admin_loggedIn'] === true
            &&
            isset($_SESSION['admin_id'])
            &&
            $_SESSION['admin_id'] === 'ADM000001'
            &&
            isset($_SESSION['user_type'])
            &&
            $_SESSION['user_type'] === 'admin';
    }

    function requireAdmin()
    {
        if(!isAdmin())
        {
            header(
                "Location: " . SITE_URL . "index.php"
            );
            exit;
        }
    }
?>
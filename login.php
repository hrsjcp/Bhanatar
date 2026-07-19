<?php
require_once 'config/constants.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | <?php echo SITE_NAME; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    min-height:100vh;
    background:linear-gradient(135deg,#1e2023,#0a58ca);
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
}

.left-panel{
    background:linear-gradient(135deg,#0a58ca,#052c65);
    color:white;
    padding:50px;
    height:100%;
}

.right-panel{
    padding:50px;
    background:white;
}

.portal-icon{
    font-size:80px;
}

.form-control{
    height:50px;
}

.btn-login{
    height:50px;
    border-radius:10px;
}

.auth-links a{
    text-decoration:none;
}

.password-wrapper{
    position:relative;
}

.password-toggle{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
}

@media(max-width:768px){

    .left-panel{
        display:none;
    }

    .right-panel{
        padding:30px;
    }
}

</style>
</head>
<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card login-card">

                <div class="row g-0">

                    <!-- Left Section -->

                    <div class="col-md-6">

                        <div class="left-panel d-flex flex-column justify-content-center">

                            <div class="text-center">

                                <i class="bi bi-mortarboard-fill portal-icon"></i>

                                <h2 class="mt-4 fw-bold">
                                    Learning Portal
                                </h2>

                                <p class="mt-3">
                                    Learn, Practice & Achieve Success.
                                </p>

                                <hr>

                                <div class="mt-4">

                                    <p>
                                        📚 Interactive Learning
                                    </p>

                                    <p>
                                        📝 Online Tests
                                    </p>

                                    <p>
                                        🎯 Track Progress
                                    </p>

                                    <p>
                                        🏆 Improve Performance
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Right Section -->

                    <div class="col-md-6">

                        <div class="right-panel">

                            <div class="text-center mb-4">

                                <h2 class="fw-bold">
                                    Login
                                </h2>

                                <p class="text-muted">
                                    Access your learning dashboard
                                </p>

                            </div>

                            <?php
                            if(isset($_SESSION['error']))
                            {
                                echo '
                                <div class="alert alert-danger">
                                    '.$_SESSION['error'].'
                                </div>';
                                unset($_SESSION['error']);
                            }
                            ?>

                            <form action="login-process.php"
                                  method="POST">

                                <!-- Student ID -->

                                <div class="mb-3">

                                    <label class="form-label">
                                        Student ID
                                    </label>

                                    <input
                                        type="text"
                                        name="student_id"
                                        class="form-control"
                                        placeholder="Enter Student ID (e.g. SID000001)"
                                        required>

                                </div>

                                <!-- Password -->

                                <div class="mb-3">

                                    <label class="form-label">
                                        Password
                                    </label>

                                    <div class="password-wrapper">

                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="form-control"
                                            placeholder="Enter Password"
                                            required>

                                        <i class="bi bi-eye-slash password-toggle"
                                           id="togglePassword">
                                        </i>

                                    </div>

                                </div>

                                <!-- Remember -->

                                <div class="d-flex justify-content-between mb-4">

                                    <div class="form-check">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="remember">

                                        <label
                                            class="form-check-label"
                                            for="remember">

                                            Remember Me

                                        </label>

                                    </div>

                                    <a href="forgot-password.php">
                                        Forgot Password?
                                    </a>

                                </div>

                                <!-- Button -->

                                <button
                                    type="submit"
                                    class="btn btn-primary btn-login w-100">

                                    <i class="bi bi-box-arrow-in-right"></i>

                                    Login

                                </button>

                            </form>

                            <!-- Register -->

                            <div class="text-center mt-4 auth-links">

                                <span class="text-muted">
                                    Don't have an account?
                                </span>

                                <a href="register.php">
                                    Register Now
                                </a>

                            </div>

                            <!-- Back -->

                            <div class="text-center mt-3">

                                <a href="index.php"
                                   class="btn btn-outline-secondary">

                                    <i class="bi bi-arrow-left"></i>

                                    Back To Home

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const togglePassword =
document.getElementById("togglePassword");

const password =
document.getElementById("password");

togglePassword.addEventListener("click", function(){

    const type =
    password.getAttribute("type") === "password"
    ? "text"
    : "password";

    password.setAttribute("type", type);

    this.classList.toggle("bi-eye");
    this.classList.toggle("bi-eye-slash");

});

</script>

</body>
</html>
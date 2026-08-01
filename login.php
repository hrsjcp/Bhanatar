<?php
require_once 'config/constants.php';
require_once 'config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $password   = trim($_POST['password']);

    /*
    |--------------------------------------------------------------------------
    | Admin Login
    |--------------------------------------------------------------------------
    */

    if ($student_id === 'ADM000001' && $password === 'admin@123') {
        $_SESSION['is_logged_in'] = true;
        $_SESSION['is_admin_loggedIn'] = true;
        $_SESSION['user_type']    = 'admin';
        $_SESSION['admin_id']     = 'ADM000001';
        $_SESSION['admin_name']   = 'Administrator';
        $_SESSION['subscription_type'] = 'premium-user';

        header("Location: " . SITE_URL . "admin/dashboard.php");
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Student Login
    |--------------------------------------------------------------------------
    */

    $sql = "
    SELECT
        id,
        student_id,
        name,
        email,
        standard,
        password,
        status,
        is_premium
    FROM students
    WHERE student_id = ?
    LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $student_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 0) {
        $_SESSION['error'] =
            "Invalid Student ID or Password.";

        header('Location: login.php');
        exit;
    }

    $student = mysqli_fetch_assoc($result);

    /*
    |--------------------------------------------------------------------------
    | Password Validation
    |--------------------------------------------------------------------------
    */

    if (
        !password_verify(
            $password,
            $student['password']
        )
    ) {
        $_SESSION['error'] =
            "Invalid Student ID or Password.";

        header('Location: login.php');
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Account Status Check
    |--------------------------------------------------------------------------
    */

    if (
        strtolower($student['status']) === 'suspended'
    ) {
        $_SESSION['error'] =
            "* Your account has been suspended. Please contact administrator.<br>* Email us with your Student ID (Ex. SID000000) on " . SITE_EMAIL;

        header('Location: login.php');
        exit;
    }

    if (
        strtolower($student['status']) !== 'active'
    ) {
        $_SESSION['error'] =
            "Your account is not active.";

        header('Location: login.php');
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Login Success
    |--------------------------------------------------------------------------
    */

    $_SESSION['is_logged_in'] = true;
    $_SESSION['user_type']    = 'student';
    $_SESSION['student_db_id'] = $student['id'];
    $_SESSION['student_id'] = $student['student_id'];
    $_SESSION['student_name'] = $student['name'];
    if ($student['is_premium'] === 1) {
        $_SESSION['subscription_type'] = 'premium-user';
    } else {
        $_SESSION['subscription_type'] = 'normal-user';
    }

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | <?php echo SITE_NAME; ?></title>

    <?php include 'common_files/third_party_urls.php'; ?>

    <style>
        body {
            min-height: 100vh;
            /* background:linear-gradient(135deg,#1e2023,#0a58ca); */
            background: linear-gradient(135deg, #f1f1f1, #f1f1f1);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
        }

        .left-panel {
            background: linear-gradient(135deg, #0a58ca, #052c65);
            color: white;
            padding: 50px;
            height: 100%;
        }

        .right-panel {
            padding: 50px;
            background: white;
        }

        .portal-icon {
            font-size: 80px;
        }

        .form-control {
            height: 50px;
        }

        .btn-login {
            height: 50px;
            border-radius: 10px;
        }

        .auth-links a {
            text-decoration: none;
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        @media(max-width:768px) {

            .left-panel {
                display: none;
            }

            .right-panel {
                padding: 30px;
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
                                if (isset($_SESSION['error'])) {
                                    echo '
                                <div class="alert alert-danger">
                                    ' . $_SESSION['error'] . '
                                </div>';
                                    unset($_SESSION['error']);
                                }
                                ?>

                                <form method="POST">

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

                                        <a href="change-password.php">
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

        togglePassword.addEventListener("click", function() {

            const type =
                password.getAttribute("type") === "password" ?
                "text" :
                "password";

            password.setAttribute("type", type);

            this.classList.toggle("bi-eye");
            this.classList.toggle("bi-eye-slash");

        });
    </script>

</body>

</html>
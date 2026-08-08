<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/send_welcome_email.php';
session_start();
$sql = "
SELECT
    allow_registration
FROM settings
WHERE id = 1
LIMIT 1
";
$result = mysqli_query($conn, $sql);
$settings = mysqli_fetch_assoc($result);
$success = false;
$generated_student_id = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name             = trim($_POST['name']);
    $mobile_number    = trim($_POST['mobile_number']);
    $email            = trim($_POST['email']);
    $standard         = trim($_POST['standard']);
    $password         = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $reason_for_join  = trim($_POST['reason_for_join']);
    if ($password != $confirm_password) {
        $_SESSION['error'] = "Password and Confirm Password do not match.";
    } else {
        $sql = "SELECT id FROM students WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $_SESSION['error'] = "Email already registered.";
        } else {
            $sql = "SELECT id FROM students WHERE mobile_number = ? LIMIT 1";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $mobile_number);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $_SESSION['error'] = "Mobile number already registered.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $added_date = date('Y-m-d H:i:s');
                $sql = "INSERT INTO students
                (student_id,name,mobile_number,email,standard,password,reason_for_join,added_date)
                VALUES('',?,?,?,?,?,?,?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssssss",
                    $name,
                    $mobile_number,
                    $email,
                    $standard,
                    $hashed_password,
                    $reason_for_join,
                    $added_date
                );
                if (mysqli_stmt_execute($stmt)) {
                    $id = mysqli_insert_id($conn);
                    $generated_student_id = 'SID' . str_pad($id, 6, '0', STR_PAD_LEFT);
                    $stmt2 = mysqli_prepare(
                        $conn,
                        "UPDATE students SET student_id=? WHERE id=?"
                    );
                    mysqli_stmt_bind_param($stmt2, "si", $generated_student_id, $id);
                    mysqli_stmt_execute($stmt2);
                    $success = true;
                    sendWelcomeEmail($email, $name, $generated_student_id, $password);
                } else {
                    $_SESSION['error'] = "Registration failed. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | <?php echo SITE_NAME; ?></title>
    <?php include 'common_files/third_party_urls.php'; ?>
    <style>
        body {
            min-height: 100vh;
            /* background: linear-gradient(135deg, #1e2023, #0a58ca); */
            background: linear-gradient(135deg, #f1f1f1, #f1f1f1);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
        }

        .left-panel {
            background: linear-gradient(135deg, #0a58ca, #052c65);
            color: #fff;
            padding: 50px;
            height: 100%;
        }

        .right-panel {
            background: #fff;
            padding: 40px;
        }

        .portal-icon {
            font-size: 80px;
        }

        .form-control,
        .form-select {
            min-height: 50px;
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
            z-index: 5;
        }

        @media(max-width:768px) {
            .left-panel {
                display: none;
            }

            .right-panel {
                padding: 25px;
            }
        }
    </style>
</head>

<body>
    <?php if ($success) { ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5 text-center">
                            <i class="bi bi-check-circle-fill text-success" style="font-size:90px"></i>
                            <h1 class="mt-3 text-success">Registration Successful</h1>
                            <p class="lead text-muted">Welcome to Learning Portal</p>
                            <div class="alert alert-success text-start mt-4">
                                <h5>Your Login Credentials</h5>
                                <hr>
                                <p><strong>Student ID:</strong> <?php echo $generated_student_id; ?></p>
                                <p><strong>Password:</strong> <?php echo htmlspecialchars($password); ?></p>
                            </div>
                            <a href="login.php" class="btn btn-success btn-lg">
                                <i class="bi bi-box-arrow-in-right"></i> Proceed To Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <div class="card register-card">
                        <div class="row g-0">
                            <div class="col-md-5">
                                <div class="left-panel d-flex flex-column justify-content-center">
                                    <div class="text-center">
                                        <i class="bi bi-mortarboard-fill portal-icon"></i>
                                        <h2 class="mt-4 fw-bold">Learning Portal</h2>
                                        <p class="mt-3">Start Your Learning Journey Today</p>
                                        <hr>
                                        <p>📚 Study Notes</p>
                                        <p>📝 Practice Questions</p>
                                        <p>🎯 Online Tests</p>
                                        <p>🏆 Track Progress</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="right-panel">
                                    <div class="text-center mb-4">
                                        <h2 class="fw-bold">Create Account</h2>
                                        <p class="text-muted">Join Learning Portal</p>
                                    </div>
                                    <?php
                                    if (isset($_SESSION['error'])) {
                                        echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
                                        unset($_SESSION['error']);
                                    }
                                    ?>
                                    <?php if ($settings['allow_registration'] == 'No') { ?>
                                        <div class="alert alert-warning text-center p-4">
                                            <i class="bi bi-exclamation-triangle-fill fs-1"></i>
                                            <h4 class="mt-3">
                                                Registration is currently disabled.
                                            </h4>
                                            <p class="mb-0">
                                                New user registration is not allowed at the moment.
                                                Please try again later.
                                            </p>
                                        </div>
                                    <?php } else { ?>
                                        <div class="alert alert-info">
                                            Student ID will be generated automatically after registration.
                                        </div>
                                        <form method="POST">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Full Name</label>
                                                    <input type="text" name="name" class="form-control" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Mobile Number</label>
                                                    <input type="tel" name="mobile_number" class="form-control" maxlength="10" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="email" class="form-control" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Standard</label>
                                                    <!-- <select name="standard" class="form-select" required>
                                                    <option value="">Select Standard</option>
                                                    <?php for ($i = 1; $i <= 12; $i++) { ?>
                                                        <option value="Std <?php echo $i; ?>">Std <?php echo $i; ?></option>
                                                    <?php } ?>
                                                </select> -->
                                                    <input type="text" name="standard" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Password</label>
                                                    <div class="password-wrapper">
                                                        <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                                                        <i class="bi bi-eye-slash password-toggle" onclick="togglePassword('password',this)"></i>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Confirm Password</label>
                                                    <div class="password-wrapper">
                                                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
                                                        <i class="bi bi-eye-slash password-toggle" onclick="togglePassword('confirm_password',this)"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Reason For Joining</label>
                                                <textarea name="reason_for_join" rows="4" class="form-control"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary w-100 py-3">
                                                <i class="bi bi-person-plus-fill"></i> Create Account
                                            </button>
                                            <div class="text-center mt-4">
                                                Already have an account?
                                                <a href="login.php">Login Here</a>
                                            </div>
                                            <div class="text-center mt-3">
                                                <a href="index.php" class="btn btn-outline-secondary">
                                                    <i class="bi bi-arrow-left"></i> Back To Home
                                                </a>
                                            </div>
                                        </form>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <script>
        function togglePassword(id, icon) {
            const field = document.getElementById(id);
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                field.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>
</body>

</html>
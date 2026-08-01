<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php'; // Change according to your project

$message = "";
$messageType = "";
$showResetForm = false;

$student_id = "";
$email = "";
$mobile = "";

/*
|--------------------------------------------------------------------------
| Validate Student
|--------------------------------------------------------------------------
*/
if (isset($_POST['validate'])) {

    $student_id = trim($_POST['student_id']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);

    $stmt = $conn->prepare("SELECT id FROM students WHERE student_id=? AND email=? AND mobile_number=? LIMIT 1");
    $stmt->bind_param("sss", $student_id, $email, $mobile);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $_SESSION['reset_student_id'] = $student_id;
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_mobile'] = $mobile;

        $showResetForm = true;

        $message = "Student verified successfully. Please enter your new password.";
        $messageType = "success";
    } else {

        $message = "Invalid Student ID, Email or Mobile Number.";
        $messageType = "danger";
    }
}

/*
|--------------------------------------------------------------------------
| Reset Password
|--------------------------------------------------------------------------
*/
if (isset($_POST['reset_password'])) {

    if (
        isset($_SESSION['reset_student_id']) &&
        isset($_SESSION['reset_email']) &&
        isset($_SESSION['reset_mobile'])
    ) {

        $student_id = $_SESSION['reset_student_id'];
        $email = $_SESSION['reset_email'];
        $mobile = $_SESSION['reset_mobile'];

        $password = trim($_POST['password']);
        $confirm = trim($_POST['confirm_password']);

        if ($password != $confirm) {

            $showResetForm = true;
            $message = "Passwords do not match.";
            $messageType = "danger";
        } elseif (strlen($password) < 6) {

            $showResetForm = true;
            $message = "Password must be at least 6 characters.";
            $messageType = "danger";
        } else {

            // Hash Password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE students SET password=? WHERE student_id=? AND email=? AND mobile_number=?");
            $stmt->bind_param("ssss", $hashedPassword, $student_id, $email, $mobile);

            if ($stmt->execute()) {

                unset($_SESSION['reset_student_id']);
                unset($_SESSION['reset_email']);
                unset($_SESSION['reset_mobile']);

                $message = "Password changed successfully. Redirecting to Login...";
                $messageType = "success";

                header("refresh:2;url=login.php");
            } else {

                $showResetForm = true;
                $message = "Something went wrong.";
                $messageType = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Forgot Password</title>

    <?php include 'common_files/third_party_urls.php'; ?>

    <style>
        body {
            background: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, .08);
        }
    </style>

</head>

<body>

    <?php include 'common_files/navbar.php'; ?>

    <div class="container mt-5">

        <div class="row justify-content-center mt-5">

            <div class="col-md-6">

                <div class="card">

                    <div class="card-body p-4">

                        <h4 class="text-center mb-4">
                            <u>Change / Forgot Password</u>
                        </h4>

                        <?php if ($message != "") { ?>

                            <div class="alert alert-<?php echo $messageType; ?>">
                                <?php echo $message; ?>
                            </div>

                        <?php } ?>

                        <?php if (!$showResetForm) { ?>

                            <form method="POST">

                                <div class="mb-3">
                                    <label class="form-label">Student ID</label>
                                    <input
                                        type="text"
                                        name="student_id"
                                        class="form-control"
                                        required
                                        value="<?php echo htmlspecialchars($student_id); ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        required
                                        value="<?php echo htmlspecialchars($email); ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Mobile Number</label>
                                    <input
                                        type="text"
                                        name="mobile"
                                        class="form-control"
                                        required
                                        maxlength="10"
                                        value="<?php echo htmlspecialchars($mobile); ?>">
                                </div>

                                <div class="d-grid">

                                    <button
                                        class="btn btn-primary"
                                        name="validate">
                                        Validate
                                    </button>

                                </div>

                            </form>

                        <?php } else { ?>

                            <form method="POST">

                                <div class="mb-3">

                                    <label class="form-label">
                                        New Password
                                    </label>

                                    <input
                                        type="password"
                                        name="password"
                                        class="form-control"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Confirm Password
                                    </label>

                                    <input
                                        type="password"
                                        name="confirm_password"
                                        class="form-control"
                                        required>

                                </div>

                                <div class="d-grid">

                                    <button
                                        class="btn btn-success"
                                        name="reset_password">
                                        Reset Password
                                    </button>

                                </div>

                            </form>

                        <?php } ?>

                        <div class="text-center mt-4">

                            <a href="login.php">
                                Back to Login
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
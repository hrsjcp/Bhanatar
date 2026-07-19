<?php
require_once 'config/constants.php';
require_once 'config/db.php';

session_start();

$success = false;
$generated_student_id = '';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $name             = trim($_POST['name']);
    $mobile_number    = trim($_POST['mobile_number']);
    $email            = trim($_POST['email']);
    $standard         = trim($_POST['standard']);
    $password         = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $reason_for_join  = trim($_POST['reason_for_join']);

    if($password != $confirm_password)
    {
        $_SESSION['error'] = "Password and Confirm Password do not match.";
    }
    else
    {
        // Check Email
        $sql = "SELECT id FROM students WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) > 0)
        {
            $_SESSION['error'] = "Email already registered.";
        }
        else
        {
            // Check Mobile
            $sql = "SELECT id FROM students WHERE mobile_number = ? LIMIT 1";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $mobile_number);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if(mysqli_stmt_num_rows($stmt) > 0)
            {
                $_SESSION['error'] = "Mobile number already registered.";
            }
            else
            {
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $added_date = date('Y-m-d H:i:s');

                $sql = "
                INSERT INTO students
                (
                    student_id,
                    name,
                    mobile_number,
                    email,
                    standard,
                    password,
                    reason_for_join,
                    added_date
                )
                VALUES
                (
                    '',
                    ?, ?, ?, ?, ?, ?, ?
                )
                ";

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

                if(mysqli_stmt_execute($stmt))
                {
                    $id = mysqli_insert_id($conn);

                    $generated_student_id =
                        'SID' .
                        str_pad(
                            $id,
                            6,
                            '0',
                            STR_PAD_LEFT
                        );

                    $sql = "
                    UPDATE students
                    SET student_id = ?
                    WHERE id = ?
                    ";

                    $stmt2 = mysqli_prepare($conn, $sql);

                    mysqli_stmt_bind_param(
                        $stmt2,
                        "si",
                        $generated_student_id,
                        $id
                    );

                    mysqli_stmt_execute($stmt2);

                    $success = true;
                }
                else
                {
                    $_SESSION['error'] =
                        "Registration failed. Please try again.";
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

<title>Student Registration | <?php echo SITE_NAME; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.page-header{
    background:linear-gradient(135deg,#1e2023,#0a58ca);
    color:#fff;
    padding:60px 0;
}

.register-card{
    border:none;
    border-radius:20px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
}

.section-title{
    font-weight:700;
}

.form-control,
.form-select{
    min-height:48px;
}

.required{
    color:red;
}

.info-box{
    background:#eef5ff;
    border-left:5px solid #0d6efd;
    padding:15px;
    border-radius:10px;
}

</style>
</head>
<body>

<?php include 'common_files/navbar.php'; ?>

<!-- Header -->

<section class="page-header">

    <div class="container text-center">

        <h1 class="fw-bold">
            Student Registration
        </h1>

        <p class="lead mb-0">
            Join our Learning Portal and start your learning journey.
        </p>

    </div>

</section>

<?php if(isset($_SESSION['error'])) { ?>
   <div class="alert alert-danger">

        <i class="bi bi-exclamation-triangle-fill"></i>

        <?php
        echo $_SESSION['error'];
        unset($_SESSION['error']);
        ?>

    </div>
<?php } ?>

<?php if($success) { ?>
   
    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card border-0 shadow-lg">

                    <div class="card-body p-5 text-center">

                        <i class="bi bi-check-circle-fill text-success"
                        style="font-size:80px;"></i>

                        <h1 class="text-success mt-3">
                            Registration Successful
                        </h1>

                        <p class="lead text-muted">
                            Welcome to Learning Portal
                        </p>

                        <div class="alert alert-success mt-4 text-start">

                            <h5>
                                <i class="bi bi-person-badge-fill"></i>
                                Your Login Credentials
                            </h5>

                            <hr>

                            <p class="mb-2">
                                <strong>Student ID:</strong>
                                <?php echo $generated_student_id; ?>
                            </p>

                            <p class="mb-0">
                                <strong>Password:</strong>
                                <?php echo htmlspecialchars($password); ?>
                            </p>

                        </div>

                        <div class="alert alert-warning text-start">

                            <strong>Important Notice:</strong>

                            <ul class="mb-0 mt-2">
                                <li>Save your Student ID safely.</li>
                                <li>Save your password safely.</li>
                                <li>You will need these credentials to login.</li>
                                <li>Do not share them with anyone.</li>
                            </ul>

                        </div>

                        <a href="login.php"
                        class="btn btn-success btn-lg mt-3">

                            <i class="bi bi-box-arrow-in-right"></i>

                            Proceed To Login

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

<?php } else { ?>
   
    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card register-card">

                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">

                            <h2 class="section-title">
                                Admission Form
                            </h2>

                            <p class="text-muted">
                                Fill in the details below.
                            </p>

                        </div>

                        <div class="info-box mb-4">

                            <strong>Note:</strong>
                            Student ID will be generated automatically
                            after successful registration.

                        </div>

                        <form method="POST">

                            <!-- Name -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Full Name
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter Full Name"
                                    required>

                            </div>

                            <!-- Mobile -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Mobile Number
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="tel"
                                    name="mobile_number"
                                    class="form-control"
                                    maxlength="10"
                                    pattern="[0-9]{10}"
                                    placeholder="Enter Mobile Number"
                                    required>

                            </div>

                            <!-- Email -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Email Address
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter Email Address"
                                    required>

                            </div>

                            <!-- Standard -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Standard
                                    <span class="required">*</span>
                                </label>

                                <select
                                    name="standard"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Select Standard
                                    </option>

                                    <?php for($i=1; $i<=12; $i++) { ?>

                                        <option value="Std <?php echo $i; ?>">
                                            Std <?php echo $i; ?>
                                        </option>

                                    <?php } ?>

                                </select>

                            </div>

                            <!-- Password -->

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Password
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">

                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="form-control"
                                            placeholder="Enter Password"
                                            minlength="6"
                                            required>

                                        <span class="input-group-text"
                                            onclick="togglePassword('password', this)"
                                            style="cursor:pointer;">

                                            <i class="bi bi-eye"></i>

                                        </span>

                                    </div>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Confirm Password
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">

                                        <input
                                            type="password"
                                            id="confirm_password"
                                            name="confirm_password"
                                            class="form-control"
                                            placeholder="Confirm Password"
                                            minlength="6"
                                            required>

                                        <span class="input-group-text"
                                            onclick="togglePassword('confirm_password', this)"
                                            style="cursor:pointer;">

                                            <i class="bi bi-eye"></i>

                                        </span>

                                    </div>

                                </div>

                            </div>

                            <div class="alert alert-info">

                                <strong>Password Requirements:</strong>

                                <ul class="mb-0 mt-2">
                                    <li>Minimum 6 characters</li>
                                    <li>Use letters and numbers</li>
                                    <li>Keep it secure and memorable</li>
                                </ul>

                            </div>

                            <!-- Reason -->

                            <div class="mb-4">

                                <label class="form-label">
                                    Reason For Joining
                                </label>

                                <textarea
                                    name="reason_for_join"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Tell us why you want to join our learning portal..."></textarea>

                            </div>

                            <!-- Buttons -->

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary flex-fill">

                                    <i class="bi bi-person-plus-fill"></i>

                                    Register

                                </button>

                                <a
                                    href="login.php"
                                    class="btn btn-outline-secondary">

                                    Login

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

<?php } ?>

<?php include 'common_files/footer.php'; ?>

<script>

function togglePassword(fieldId, element)
{
    let field = document.getElementById(fieldId);

    let icon = element.querySelector('i');

    if(field.type === "password")
    {
        field.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    }
    else
    {
        field.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}

</script>

</body>
</html>
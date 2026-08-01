<?php
require_once '../config/constants.php';
require_once '../config/db.php';
require_once '../common_files/auth_admin.php';
requireAdmin();

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $portal_name = trim($_POST['portal_name']);
    $portal_tagline = trim($_POST['portal_tagline']);
    $contact_email = trim($_POST['contact_email']);
    $contact_mobile = trim($_POST['contact_mobile']);
    $allow_registration = trim($_POST['allow_registration']);
    $maintenance_mode = trim($_POST['maintenance_mode']);

    $sql = "
    UPDATE settings
    SET
        portal_name = ?,
        portal_tagline = ?,
        contact_email = ?,
        contact_mobile = ?,
        allow_registration = ?,
        maintenance_mode = ?
    WHERE id = 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $portal_name,
        $portal_tagline,
        $contact_email,
        $contact_mobile,
        $allow_registration,
        $maintenance_mode
    );

    if (mysqli_stmt_execute($stmt)) {
        $success_message =
            "Settings updated successfully.";
    } else {
        $error_message =
            "Unable to save settings.";
    }
}

/*
|--------------------------------------------------------------------------
| Get Settings
|--------------------------------------------------------------------------
*/

$sql = "
SELECT *
FROM settings
WHERE id = 1
LIMIT 1
";

$result = mysqli_query($conn, $sql);

$settings = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Settings</title>

    <?php require_once '../common_files/third_party_urls.php'; ?>
    <link href="css/sidebar_design.css"
        rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .main-content {
            margin-left: 250px;
        }

        .topbar {
            background: #fff;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .form-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }
    </style>

</head>

<body>

    <?php include 'static/admin_sidebar.php'; ?>

    <div class="main-content">

        <!-- Top Bar -->
        <?php
        $pageTitle = "Manage Settings";
        include 'static/topbar.php';
        ?>

        <div class="container-fluid p-4">

            <div class="card form-card">

                <div class="card-header bg-white">

                    <h5 class="mb-0">
                        Portal Settings
                    </h5>

                </div>

                <div class="card-body">

                    <?php if (!empty($success_message)) { ?>

                        <div class="alert alert-success">

                            <?php echo $success_message; ?>

                        </div>

                    <?php } ?>

                    <?php if (!empty($error_message)) { ?>

                        <div class="alert alert-danger">

                            <?php echo $error_message; ?>

                        </div>

                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">

                                Portal Name

                            </label>

                            <input
                                type="text"
                                name="portal_name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($settings['portal_name']); ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Portal Tagline

                            </label>

                            <input
                                type="text"
                                name="portal_tagline"
                                class="form-control"
                                value="<?php echo htmlspecialchars($settings['portal_tagline']); ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Contact Email

                            </label>

                            <input
                                type="email"
                                name="contact_email"
                                class="form-control"
                                value="<?php echo htmlspecialchars($settings['contact_email']); ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Contact Mobile

                            </label>

                            <input
                                type="text"
                                name="contact_mobile"
                                class="form-control"
                                value="<?php echo htmlspecialchars($settings['contact_mobile']); ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Allow Registration

                            </label>

                            <select
                                name="allow_registration"
                                class="form-select">

                                <option
                                    value="Yes"
                                    <?php echo ($settings['allow_registration'] == 'Yes') ? 'selected' : ''; ?>>

                                    Yes

                                </option>

                                <option
                                    value="No"
                                    <?php echo ($settings['allow_registration'] == 'No') ? 'selected' : ''; ?>>

                                    No

                                </option>

                            </select>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                Maintenance Mode

                            </label>

                            <select
                                name="maintenance_mode"
                                class="form-select">

                                <option
                                    value="No"
                                    <?php echo ($settings['maintenance_mode'] == 'No') ? 'selected' : ''; ?>>

                                    Disabled

                                </option>

                                <option
                                    value="Yes"
                                    <?php echo ($settings['maintenance_mode'] == 'Yes') ? 'selected' : ''; ?>>

                                    Enabled

                                </option>

                            </select>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-save"></i>

                            Save Settings

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
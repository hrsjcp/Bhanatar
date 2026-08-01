<?php
require_once 'config/constants.php';
http_response_code(404);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>404 - Page Not Found</title>

    <?php include 'common_files/third_party_urls.php'; ?>

    <style>
        body {
            background: #f8f9fa;
            height: 100vh;
        }

        .error-container {
            height: 100vh;
        }

        .error-icon {
            font-size: 100px;
            color: #dc3545;
        }

        .error-code {
            font-size: 90px;
            font-weight: 700;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="row justify-content-center align-items-center error-container">

            <div class="col-md-8 text-center">

                <i class="bi bi-exclamation-triangle-fill error-icon"></i>

                <h1 class="error-code">
                    404
                </h1>

                <h3>
                    Oops! Page Not Found
                </h3>

                <p class="text-muted">
                    The page you are looking for does not exist or may have been moved.
                </p>

                <a
                    href="<?php echo SITE_URL . 'index.php'; ?>"
                    class="btn btn-primary">

                    Go To Home

                </a>

            </div>

        </div>

    </div>

</body>

</html>
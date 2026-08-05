<?php
    require_once "config/constants.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Database Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
        }

        .error-card {
            max-width: 650px;
            margin: 120px auto;
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }
    </style>
</head>

<body>
    <div class="card error-card">
        <div class="card-body text-center p-5">
            <i class="bi bi-database-fill-x text-danger" style="font-size:70px;"></i>
            <h2 class="mt-4">
                Database Connection Failed
            </h2>
            <p class="text-muted mt-3">
                Sorry!
                We're unable to connect to the database at the moment.
                Please try again later.
            </p>
            <a href="<?php echo SITE_URL; ?>" class="btn btn-primary mt-3">
                Go To Home
            </a>
        </div>
    </div>
</body>

</html>
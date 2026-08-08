<?php
$sql = "
SELECT
    maintenance_mode
FROM settings
WHERE id = 1
LIMIT 1
";
$result = mysqli_query($conn, $sql);
$settings = mysqli_fetch_assoc($result);
if (
    $settings &&
    $settings['maintenance_mode'] == 'Yes'
) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Maintenance</title>
        <?php require_once 'third_party_urls.php'; ?>
    </head>

    <body class="bg-light">
        <div class="container">
            <div class="row justify-content-center mt-5">
                <div class="col-lg-6">
                    <div class="card shadow">
                        <div class="card-body text-center p-5">
                            <i class="bi bi-tools text-warning"
                                style="font-size:70px;"></i>
                            <h2 class="mt-3">
                                Test Module Under Maintenance
                            </h2>
                            <p class="text-muted mt-3">
                                The Test functionality is temporarily unavailable
                                due to maintenance.
                                <br><br>
                                Please try again later.
                            </p>
                            <a href="index.php"
                                class="btn btn-primary mt-3">
                                Go To Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>

    </html>
<?php
    exit;
}

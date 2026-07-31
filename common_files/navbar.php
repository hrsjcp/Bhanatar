<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-mortarboard-fill"></i> <?php echo SITE_NAME; ?>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">

                <?php
                if (isAdmin()) {
                ?>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm" href="admin/dashboard.php">Admin Portal</a>
                    </li>
                <?php
                }
                ?>

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="learning.php">Learning</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="tests.php">Tests</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>

                <?php
                    function isStudentConfig() {
                        return
                            isset($_SESSION['is_logged_in'])
                            &&
                            $_SESSION['is_logged_in'] === true
                            &&
                            isset($_SESSION['user_type'])
                            &&
                            $_SESSION['user_type'] === 'student';
                    }
                    if(isAdmin() || isStudentConfig()) {
                ?>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                <?php } ?>

                <?php if(isLoggedIn()) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php" style="color: red; font-weight:bold;">Logout</a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>
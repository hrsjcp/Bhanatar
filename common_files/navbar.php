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
                function isStudentConfig()
                {
                    return
                        isset($_SESSION['is_logged_in'])
                        &&
                        $_SESSION['is_logged_in'] === true
                        &&
                        isset($_SESSION['user_type'])
                        &&
                        $_SESSION['user_type'] === 'student';
                }
                if (isAdmin() || isStudentConfig()) {
                ?>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                <?php } ?>

                <?php if (isLoggedIn()) { ?>

                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link p-0"
                            href="#"
                            id="profileDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <div class="profile-avatar">
                                <?php
                                    echo '<i class="bi bi-person-fill"></i>';
                                ?>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                            aria-labelledby="profileDropdown">
                            <li class="dropdown-header">
                                <div class="fw-bold">
                                    <?= htmlspecialchars($_SESSION['student_name'] ?? 'Admininstrator') ?>
                                </div>
                                <small class="text-muted">
                                    <?= htmlspecialchars($_SESSION['student_id'] ?? '') ?>
                                </small>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item"
                                    href="<?= SITE_URL ?>profile.php">
                                    <i class="bi bi-person-circle me-2"></i>
                                    My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item"
                                    href="<?= SITE_URL ?>change-password.php">
                                    <i class="bi bi-key me-2"></i>
                                    Change Password
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger"
                                    href="<?= SITE_URL ?>logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= SITE_URL ?>login.php">Login</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>
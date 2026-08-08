<!-- Navbar -->
<?php
    $currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-mortarboard-fill"></i> <?php echo SITE_NAME; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <?php if (isLoggedIn()) { ?>
                <span><?php echo $_SESSION['student_name'] ?></span>
            <?php } ?>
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
                    <a class="nav-link <?= ($currentPage == 'index.php') ? 'active' : '' ?>" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= in_array($currentPage, ['learning.php', 'subjects.php', 'chapters.php', 'lesson.php']) ? 'active' : '' ?>" href="learning.php">Learning</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'tests.php') ? 'active' : '' ?>" href="tests.php">Tests</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'contact.php') ? 'active' : '' ?>" href="contact.php">Contact</a>
                </li>

                <?php if (isLoggedIn()) { ?>

                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link p-0"
                            href="#"
                            id="profileDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <div class="profile-avatar">
                                <?php echo $_SESSION['student_name'][0]; ?>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                            aria-labelledby="profileDropdown">
                            <li class="dropdown-header">
                                <div class="fw-bold">
                                    <?= htmlspecialchars($_SESSION['student_name'] ?? 'Administrator') ?>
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
                            <?php if(isset($_SESSION['subscription_type']) && $_SESSION['subscription_type'] === 'premium-user') { ?>
                                <li>
                                    <a class="dropdown-item text-warning"
                                        href="<?= SITE_URL ?>change-password.php">
                                        <i class="bi bi-gem me-2"></i>
                                        Premium Plan
                                    </a>
                                </li>
                            <?php } ?>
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
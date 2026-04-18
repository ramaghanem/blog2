  <nav class="navbar navbar-expand-lg navbar-light" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="index.html">Start Bootstrap</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                   <ul class="navbar-nav ms-auto py-4 py-lg-0">

                        <!-- Links الأساسية -->
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=post">Sample Post</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=contact">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=blogs">Blogs</a>
                        </li>

                        <!-- Spacer -->
                        <li class="nav-item mx-3"></li>

                        <!-- Auth -->
                        <?php if (isset($_SESSION['user'])): ?>
                        

                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=logout">Logout</a>
                            </li>

                        <?php else: ?>

                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=login">Login</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=register">Register</a>
                            </li>

                        <?php endif; ?>

                    </ul>
                </div>
            </div>
        </nav>
        
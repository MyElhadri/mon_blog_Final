<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="wrapper">

        <!-- HEADER -->
        <header>
            <div class="container header-inner">
                <!-- LOGO -->
                <a href="index.php" class="logo">
                    <img src="images/logo2.jpg" alt="Logo">
                    <span>Mon Blog</span>
                </a>

                <!-- NAVIGATION -->
                <nav class="main-nav">
                    <ul>
                        <li><a href="index.php?action=accueil">Accueil</a></li>
                        <li><a href="index.php?action=blog">Blog</a></li>
                        <li><a href="index.php?action=about">À propos</a></li>
                        <li><a href="index.php?action=team">Équipe</a></li>
                        <li><a href="index.php?action=contact">Contact</a></li>
                    </ul>
                </nav>

                <div class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main>
            <div class="container">
                <?= $contenu ?>
            </div>
        </main>

        <!-- FOOTER -->
        <footer>
            <div class="container">
                <div class="footer-inner">

                    <div class="footer-section">
                        <h3>Contactez-nous</h3>
                        <ul>
                            <li><i class="fas fa-envelope"></i> contact@monblog.com</li>
                            <li><i class="fas fa-phone"></i> +212 600 000 000</li>
                            <li><i class="fas fa-map-marker-alt"></i> Casablanca, Maroc</li>
                        </ul>
                    </div>

                    <div class="footer-section">
                        <h3>Liens Rapides</h3>
                        <ul>
                            <li><a href="index.php?action=accueil">Accueil</a></li>
                            <li><a href="index.php?action=blog">Derniers Articles</a></li>
                            <li><a href="index.php?action=about">Qui sommes-nous ?</a></li>
                        </ul>
                    </div>

                    <div class="footer-section">
                        <h3>Suivez-nous</h3>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>

                </div>

                <div class="copyright">
                    &copy; <?= date("Y") ?> - Mon Blog. Tous droits réservés.
                </div>
            </div>
        </footer>

        <!-- SCROLL TO TOP -->
        <div id="scrollTopBtn">
            <i class="fas fa-arrow-up"></i>
        </div>

    </div>

    <script>
        // Scroll to Top Button Logic
        const scrollTopBtn = document.getElementById("scrollTopBtn");

        window.onscroll = function () {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                scrollTopBtn.classList.add("show");
            } else {
                scrollTopBtn.classList.remove("show");
            }
        };

        scrollTopBtn.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });

        // Mobile Menu Toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const mainNav = document.querySelector('.main-nav');

        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                mainNav.classList.toggle('active');
            });
        }
    </script>

</body>

</html>
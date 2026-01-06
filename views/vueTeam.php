<?php
$titre = "Notre équipe - Mon Blog";
ob_start();
?>

<section class="hero" style="padding: 30px 0; text-align: left;">
    <h2>Notre équipe</h2>
    <p style="margin-bottom: 0;">Découvrez les personnes qui contribuent à la richesse de ce blog.</p>
</section>

<div class="team-grid">

    <div class="team-card">
        <img src="images/author-image-1-646x680.jpg" alt="Youssef El Idrissi">
        <div class="team-card-content">
            <h3>Youssef El Idrissi</h3>
            <p>Auteur • Littérature marocaine</p>
            <div class="social-icons" style="justify-content: center; margin-top: 15px;">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>

    <div class="team-card">
        <img src="images/author-image-2-646x680.jpg" alt="Fatima Zahra El Amrani">
        <div class="team-card-content">
            <h3>Fatima Zahra El Amrani</h3>
            <p>Éditrice • Poésie & patrimoine</p>
            <div class="social-icons" style="justify-content: center; margin-top: 15px;">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>

    <div class="team-card">
        <img src="images/author-image-3-646x680.jpg" alt="Ismaïl Ben Taher">
        <div class="team-card-content">
            <h3>Ismaïl Ben Taher</h3>
            <p>Rédacteur • Histoire & culture</p>
            <div class="social-icons" style="justify-content: center; margin-top: 15px;">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>

    <div class="team-card">
        <img src="images/author-image-4-646x680.jpg" alt="Salma Idrissi">
        <div class="team-card-content">
            <h3>Salma Idrissi</h3>
            <p>Contributrice • Arts & traditions</p>
            <div class="social-icons" style="justify-content: center; margin-top: 15px;">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>

</div>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
?>
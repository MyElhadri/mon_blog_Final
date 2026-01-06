<?php
$titre = "Articles Marocains";
ob_start();
?>

<section class="hero" style="padding: 30px 0; text-align: left;">
    <h2>Articles Marocains</h2>
    <p style="margin-bottom: 0;">Une sélection d'articles inspirés de la culture et de la littérature marocaine.</p>
</section>

<div class="content-with-sidebar">
    <div class="main-content">
        <div class="blog-grid">
            <?php foreach ($articles as $a): ?>
                <article class="card">
                    <h3 class="blog-card-title">
                        <?= htmlspecialchars($a["titre"]) ?>
                    </h3>

                    <p class="blog-card-date">
                        <i class="far fa-calendar-alt"></i> <?= htmlspecialchars($a["date_publication"]) ?>
                        <span style="margin: 0 5px;">|</span>
                        <i class="fas fa-tag"></i> <?= htmlspecialchars($a["categorie"]) ?>
                    </p>

                    <p class="blog-card-content">
                        <?= htmlspecialchars(substr($a["contenu"], 0, 160)) ?>...
                    </p>

                    <a href="index.php?action=articleDetail&id=<?= $a["id"] ?>" class="blog-btn">
                        Lire plus &rarr;
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <aside class="sidebar">
        <div class="sidebar-widget">
            <h3>Rechercher</h3>
            <div class="search-box">
                <input type="text" placeholder="Rechercher...">
                <button><i class="fas fa-search"></i></button>
            </div>
        </div>

        <div class="sidebar-widget">
            <h3>Articles récents</h3>
            <ul>
                <li><a href="#"><i class="widget-icon fas fa-angle-right"></i> Introduction à la littérature
                        marocaine</a></li>
                <li><a href="#"><i class="widget-icon fas fa-angle-right"></i> Les grands auteurs du Maroc</a></li>
                <li><a href="#"><i class="widget-icon fas fa-angle-right"></i> Poésie et patrimoine</a></li>
            </ul>
        </div>

        <div class="sidebar-widget">
            <h3>Catégories</h3>
            <ul>
                <li><a href="#"><i class="widget-icon fas fa-folder"></i> Littérature</a></li>
                <li><a href="#"><i class="widget-icon fas fa-folder"></i> Histoire</a></li>
                <li><a href="#"><i class="widget-icon fas fa-folder"></i> Culture</a></li>
            </ul>
        </div>

        <div class="sidebar-widget">
            <h3>Tags populaires</h3>
            <div class="tag-cloud">
                <a href="#" class="tag">Maroc</a>
                <a href="#" class="tag">Littérature</a>
                <a href="#" class="tag">Poésie</a>
                <a href="#" class="tag">Culture</a>
                <a href="#" class="tag">Histoire</a>
            </div>
        </div>
    </aside>
</div>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
?>
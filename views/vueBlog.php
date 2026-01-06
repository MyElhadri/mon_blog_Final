<?php
$titre = "Blog - Derniers Articles";
ob_start();
?>

<!-- Hero Section -->
<section class="hero" style="padding: 40px 0;">
    <h1 style="font-size: 2.5rem;">Nos derniers articles</h1>
    <p style="max-width: 700px; margin: 0 auto;">
        Découvrez nos nouvelles publications autour de la littérature marocaine.
        Chaque semaine, nous partageons des analyses, des portraits d'auteurs et des réflexions culturelles.
    </p>
</section>

<!-- Featured Article (if first article exists) -->
<?php if (!empty($billets)): ?>
    <div style="margin-bottom: 60px;">
        <div class="card"
            style="padding: 40px; background: linear-gradient(135deg, rgba(44, 62, 80, 0.05), rgba(24, 188, 156, 0.05));">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                <span
                    style="background: var(--accent-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                    <i class="fas fa-star"></i> Article à la une
                </span>
            </div>
            <h2 style="font-size: 2rem; margin-bottom: 1rem; color: var(--primary-color);">
                <?= htmlspecialchars($billets[0]['titre']) ?>
            </h2>
            <p style="font-size: 1.1rem; color: var(--text-color); margin-bottom: 1.5rem; line-height: 1.8;">
                <?= nl2br(htmlspecialchars(substr($billets[0]['contenu'], 0, 300))) ?>...
            </p>
            <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                <span style="color: var(--text-light);">
                    <i class="far fa-calendar-alt"></i> <?= htmlspecialchars($billets[0]['date']) ?>
                </span>
                <a href="index.php?action=billetDetail&id=<?= $billets[0]['id'] ?>" class="btn">
                    Lire l'article complet <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="content-with-sidebar">
    <div class="main-content">
        <!-- Section Title -->
        <h2
            style="font-size: 1.5rem; margin-bottom: 30px; color: var(--primary-color); border-bottom: 2px solid var(--accent-color); padding-bottom: 10px;">
            <i class="fas fa-newspaper"></i> Tous les articles
        </h2>

        <div class="blog-grid">
            <?php
            // Skip first article if it was featured
            $articlesToShow = !empty($billets) ? array_slice($billets, 1) : [];
            foreach ($articlesToShow as $billet):
                ?>
                <article class="card">
                    <h3 class="blog-card-title">
                        <?= htmlspecialchars($billet['titre']) ?>
                    </h3>

                    <p class="blog-card-date">
                        <i class="far fa-calendar-alt"></i> <?= htmlspecialchars($billet['date']) ?>
                    </p>

                    <p class="blog-card-content">
                        <?= nl2br(htmlspecialchars(substr($billet['contenu'], 0, 150))) ?>...
                    </p>

                    <a href="index.php?action=billetDetail&id=<?= $billet['id'] ?>" class="blog-btn">
                        Lire la suite &rarr;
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

        <div class="sidebar-widget"
            style="background: linear-gradient(135deg, var(--primary-color), #34495e); color: white;">
            <h3 style="color: var(--accent-color); border-color: rgba(255,255,255,0.2);">Newsletter</h3>
            <p style="color: #ecf0f1; margin-bottom: 15px; font-size: 0.95rem;">
                Recevez nos derniers articles directement dans votre boîte mail.
            </p>
            <input type="email" placeholder="Votre email"
                style="margin-bottom: 10px; background: rgba(255,255,255,0.9);">
            <button class="btn" style="width: 100%; background: var(--accent-color);">
                <i class="fas fa-envelope"></i> S'abonner
            </button>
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
                <li><a href="#"><i class="widget-icon fas fa-folder"></i> Littérature <span
                            style="float: right; color: var(--text-light); font-size: 0.85rem;">(24)</span></a></li>
                <li><a href="#"><i class="widget-icon fas fa-folder"></i> Histoire <span
                            style="float: right; color: var(--text-light); font-size: 0.85rem;">(18)</span></a></li>
                <li><a href="#"><i class="widget-icon fas fa-folder"></i> Culture <span
                            style="float: right; color: var(--text-light); font-size: 0.85rem;">(32)</span></a></li>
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
                <a href="#" class="tag">Auteurs</a>
            </div>
        </div>
    </aside>
</div>

<?php
$contenu = ob_get_clean();
require 'gabarit.php';
?>
<?php
$titre = "Accueil - Mon Blog";
ob_start();
?>

<!-- Hero Section -->
<section class="hero">
    <h1>Bienvenue dans notre univers littéraire</h1>
    <p>
        Explorez la richesse de la littérature marocaine : ses auteurs, ses traditions,
        ses voix modernes et ses trésors culturels.
    </p>
    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 30px;">
        <a href="index.php?action=blog" class="btn">Découvrir le Blog</a>
        <a href="index.php?action=about" class="btn"
            style="background: transparent; color: var(--accent-color); border: 2px solid var(--accent-color);">En
            savoir plus</a>
    </div>
</section>

<!-- Features Grid -->
<div class="grid-3">
    <div class="card">
        <div style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;">
            <i class="fas fa-feather-alt"></i>
        </div>
        <h3>Auteurs marocains</h3>
        <p>Portraits, parcours et œuvres marquantes des plus grandes plumes du Royaume.</p>
        <a href="index.php?action=article" class="blog-btn">Explorer &rarr;</a>
    </div>

    <div class="card">
        <div style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;">
            <i class="fas fa-book-open"></i>
        </div>
        <h3>Analyse d'œuvres</h3>
        <p>Lectures approfondies, critiques et réflexions sur des livres incontournables.</p>
        <a href="index.php?action=blog" class="blog-btn">Lire &rarr;</a>
    </div>

    <div class="card">
        <div style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;">
            <i class="fas fa-landmark"></i>
        </div>
        <h3>Culture & Histoire</h3>
        <p>Articles inspirés des traditions, du patrimoine et de l'histoire marocaine.</p>
        <a href="index.php?action=about" class="blog-btn">Découvrir &rarr;</a>
    </div>
</div>

<!-- Stats Section -->
<section
    style="background: linear-gradient(135deg, var(--primary-color), #34495e); color: white; padding: 60px 20px; border-radius: var(--radius); margin: 60px 0; text-align: center;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <h2 style="color: var(--accent-color); margin-bottom: 3rem; font-size: 2rem;">Notre Impact</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px;">
            <div>
                <div style="font-size: 3rem; font-weight: 700; color: var(--accent-color);">500+</div>
                <p style="margin-top: 10px; color: #ecf0f1;">Articles publiés</p>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: 700; color: var(--accent-color);">50+</div>
                <p style="margin-top: 10px; color: #ecf0f1;">Auteurs présentés</p>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: 700; color: var(--accent-color);">10K+</div>
                <p style="margin-top: 10px; color: #ecf0f1;">Lecteurs mensuels</p>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: 700; color: var(--accent-color);">5</div>
                <p style="margin-top: 10px; color: #ecf0f1;">Années d'expérience</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section style="margin: 60px 0;">
    <h2 style="text-align: center; font-size: 2rem; margin-bottom: 3rem; color: var(--primary-color);">Pourquoi nous
        choisir ?</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
        <div class="card" style="border-left: 4px solid var(--accent-color);">
            <h3><i class="fas fa-check-circle" style="color: var(--accent-color);"></i> Contenu de qualité</h3>
            <p>Chaque article est soigneusement rédigé et vérifié par nos experts en littérature marocaine.</p>
        </div>
        <div class="card" style="border-left: 4px solid var(--accent-color);">
            <h3><i class="fas fa-users" style="color: var(--accent-color);"></i> Communauté active</h3>
            <p>Rejoignez une communauté passionnée de lecteurs et d'amoureux de la littérature.</p>
        </div>
        <div class="card" style="border-left: 4px solid var(--accent-color);">
            <h3><i class="fas fa-sync-alt" style="color: var(--accent-color);"></i> Mises à jour régulières</h3>
            <p>De nouveaux articles et analyses publiés chaque semaine pour enrichir votre culture.</p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section
    style="background: var(--surface-color); padding: 60px 40px; border-radius: var(--radius); text-align: center; box-shadow: var(--shadow); margin: 60px 0;">
    <h2 style="font-size: 2rem; margin-bottom: 1rem; color: var(--primary-color);">Prêt à explorer ?</h2>
    <p
        style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
        Rejoignez-nous dans ce voyage littéraire et découvrez les trésors de la culture marocaine.
    </p>
    <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
        <a href="index.php?action=blog" class="btn" style="padding: 15px 30px;">Parcourir les articles</a>
        <a href="index.php?action=contact" class="btn"
            style="background: transparent; color: var(--accent-color); border: 2px solid var(--accent-color); padding: 15px 30px;">Nous
            contacter</a>
    </div>
</section>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
?>
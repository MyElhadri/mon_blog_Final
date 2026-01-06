<?php
$titre = "Contact - Mon Blog";
ob_start();
?>

<section class="hero" style="padding: 30px 0; text-align: center;">
    <h2>Contactez-nous</h2>
    <p style="margin-bottom: 0;">Nous serions ravis d'avoir de vos nouvelles</p>
</section>

<div class="content-with-sidebar">
    <div class="main-content">
        <div class="card" style="max-width: 700px; margin: 0 auto;">
            <h3 style="margin-bottom: 2rem;">Envoyez-nous un message</h3>

            <form action="#" method="post">
                <div class="form-group">
                    <label for="name"
                        style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary-color);">Nom
                        complet *</label>
                    <input type="text" id="name" name="name" required placeholder="Votre nom">
                </div>

                <div class="form-group">
                    <label for="email"
                        style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary-color);">Email
                        *</label>
                    <input type="email" id="email" name="email" required placeholder="votre@email.com">
                </div>

                <div class="form-group">
                    <label for="subject"
                        style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary-color);">Sujet
                        *</label>
                    <input type="text" id="subject" name="subject" required placeholder="Sujet de votre message">
                </div>

                <div class="form-group">
                    <label for="message"
                        style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary-color);">Message
                        *</label>
                    <textarea id="message" name="message" rows="6" required placeholder="Votre message..."></textarea>
                </div>

                <button type="submit" class="btn" style="width: 100%; padding: 15px;">
                    <i class="fas fa-paper-plane"></i> Envoyer le message
                </button>
            </form>
        </div>
    </div>

    <aside class="sidebar">
        <div class="sidebar-widget">
            <h3>Informations</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 15px; display: flex; align-items: start; gap: 10px;">
                    <i class="fas fa-envelope" style="color: var(--accent-color); margin-top: 3px;"></i>
                    <div>
                        <strong>Email</strong><br>
                        <a href="mailto:contact@monblog.com">contact@monblog.com</a>
                    </div>
                </li>
                <li style="margin-bottom: 15px; display: flex; align-items: start; gap: 10px;">
                    <i class="fas fa-phone" style="color: var(--accent-color); margin-top: 3px;"></i>
                    <div>
                        <strong>Téléphone</strong><br>
                        +212 600 000 000
                    </div>
                </li>
                <li style="margin-bottom: 15px; display: flex; align-items: start; gap: 10px;">
                    <i class="fas fa-map-marker-alt" style="color: var(--accent-color); margin-top: 3px;"></i>
                    <div>
                        <strong>Adresse</strong><br>
                        Casablanca, Maroc
                    </div>
                </li>
            </ul>
        </div>

        <div class="sidebar-widget">
            <h3>Horaires</h3>
            <p style="color: var(--text-color); line-height: 1.8;">
                <strong>Lundi - Vendredi</strong><br>
                9h00 - 18h00<br><br>
                <strong>Weekend</strong><br>
                Fermé
            </p>
        </div>

        <div class="sidebar-widget">
            <h3>Réseaux sociaux</h3>
            <div class="social-icons" style="justify-content: flex-start;">
                <a href="#" style="font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                <a href="#" style="font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                <a href="#" style="font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
                <a href="#" style="font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </aside>
</div>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
?>
<?php
$titre = $article["titre"] . " - Mon Blog";
ob_start();
?>

<div class="article-container">

    <div class="article-header">
        <h1 class="article-title">
            <?= htmlspecialchars($article["titre"]) ?>
        </h1>

        <p class="article-meta">
            <i class="far fa-calendar-alt"></i> <?= htmlspecialchars($article["date_publication"]) ?>
            <span style="margin: 0 10px;">|</span>
            <i class="fas fa-user"></i> <?= htmlspecialchars($article["auteur"]) ?>
        </p>
    </div>

    <div class="article-content">
        <?= nl2br(htmlspecialchars($article["contenu"])) ?>
    </div>

    <!-- Share Buttons -->
    <div class="share-buttons">
        <a href="#" class="share-btn share-twitter"><i class="fab fa-twitter"></i></a>
        <a href="#" class="share-btn share-facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="share-btn share-linkedin"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" class="share-btn share-whatsapp"><i class="fab fa-whatsapp"></i></a>
    </div>

    <!-- Comments Section -->
    <div class="comments-section">
        <h3 class="comments-title">Commentaires (<?= $nbCommentaires ?>)</h3>

        <?php if ($success): ?>
            <div
                style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                <i class="fas fa-check-circle"></i> Votre commentaire a été publié avec succès !
            </div>
        <?php endif; ?>

        <div class="comment-form">
            <form action="index.php?action=addComment" method="post">
                <div class="form-group">
                    <input type="text" name="auteur" placeholder="Votre nom" required
                        style="margin-bottom: 10px; padding: 10px; width: 100%; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div class="form-group">
                    <textarea name="contenu" rows="3" placeholder="Votre commentaire..." required></textarea>
                </div>
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                <input type="hidden" name="type" value="article">
                <button type="submit" class="btn">Publier</button>
            </form>
        </div>

        <div class="comment-list">
            <?php if (empty($commentaires)): ?>
                <p style="color: var(--text-light); text-align: center; padding: 20px;">
                    <i class="far fa-comment"></i> Aucun commentaire pour le moment. Soyez le premier à commenter !
                </p>
            <?php else: ?>
                <?php foreach ($commentaires as $comment): ?>
                    <div class="comment-item">
                        <div class="comment-avatar"><?= strtoupper(substr($comment['auteur'], 0, 1)) ?></div>
                        <div class="comment-content">
                            <div class="comment-header">
                                <span class="comment-author"><?= htmlspecialchars($comment['auteur']) ?></span>
                                <span class="comment-date">
                                    <?php
                                    $date = new DateTime($comment['date_publication']);
                                    $now = new DateTime();
                                    $diff = $now->diff($date);

                                    if ($diff->d == 0) {
                                        if ($diff->h == 0) {
                                            echo "Il y a " . $diff->i . " minute" . ($diff->i > 1 ? "s" : "");
                                        } else {
                                            echo "Il y a " . $diff->h . " heure" . ($diff->h > 1 ? "s" : "");
                                        }
                                    } elseif ($diff->d == 1) {
                                        echo "Hier";
                                    } else {
                                        echo $date->format('d/m/Y');
                                    }
                                    ?>
                                </span>
                            </div>
                            <p><?= nl2br(htmlspecialchars($comment['contenu'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <a href="index.php?action=article" class="back-link">
        <i class="fas fa-arrow-left"></i> Retour aux articles
    </a>

</div>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
?>
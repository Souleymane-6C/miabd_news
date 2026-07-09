<?php
/**
 * Vue : page 404 (article ou route introuvable).
 */
?>
<div class="container">
    <div class="empty-state">
        <div class="empty-icon">🔍</div>
        <h2>Page introuvable</h2>
        <p>La page ou l'article que vous cherchez n'existe pas ou a été supprimé.</p>
        <a class="btn btn-primary" href="<?= url() ?>">Retour à l'accueil</a>
    </div>
</div>

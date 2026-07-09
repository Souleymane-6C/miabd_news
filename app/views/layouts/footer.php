</main>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="brand-mark">M</span>
            <div>
                <p class="footer-title">MIABD<span class="brand-accent">News</span></p>
                <p class="footer-tagline">L'actualité au Sénégal et dans le monde.</p>
            </div>
        </div>
        <nav class="footer-links">
            <a href="<?= url() ?>">Accueil</a>
            <?php foreach ($navCategories as $cat): ?>
                <a href="<?= url('categorie/' . (int) $cat['id']) ?>"><?= e($cat['libelle']) ?></a>
            <?php endforeach; ?>
        </nav>
        <p class="footer-copy">© <?= date('Y') ?> MIABD News — Projet Ingénierie Logicielle · v2 (MVC)</p>
    </div>
</footer>

<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>

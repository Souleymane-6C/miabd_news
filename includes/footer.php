</main>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="brand-mark">M</span>
            <div>
                <p class="footer-title">MGLSI<span class="brand-accent">News</span></p>
                <p class="footer-tagline">L'actualité au Sénégal et dans le monde.</p>
            </div>
        </div>
        <nav class="footer-links">
            <a href="<?= ($basePath ?? '') ?>index.php">Accueil</a>
            <?php foreach (getCategories() as $cat): ?>
                <a href="<?= ($basePath ?? '') ?>index.php?categorie=<?= (int) $cat['id'] ?>"><?= e($cat['libelle']) ?></a>
            <?php endforeach; ?>
        </nav>
        <p class="footer-copy">© <?= date('Y') ?> MGLSI News — Projet Ingénierie Logicielle · v1</p>
    </div>
</footer>

<script src="<?= ($basePath ?? '') ?>assets/js/main.js"></script>
</body>
</html>

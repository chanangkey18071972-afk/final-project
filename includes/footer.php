</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h4>Ultraman Cinema Store</h4>
            <p>GCS &bull; TGV &bull; Dadi Cinema merchandise and movie tickets.</p>
            <p class="copyright">&copy; <?= date('Y') ?> Ultraman Store. All rights reserved.</p>
        </div>
        <div>
            <h4>Information</h4>
            <ul>
                <li><a href="<?= e($basePath ?? '') ?>about.php">About Us</a></li>
                <li><a href="<?= e($basePath ?? '') ?>contact.php">Contact</a></li>
                <li><a href="<?= e($basePath ?? '') ?>shipping-policy.php">Delivery &amp; Shipping</a></li>
            </ul>
        </div>
        <div>
            <h4>Legal</h4>
            <ul>
                <li><a href="<?= e($basePath ?? '') ?>privacyPolicy.php">Privacy Policy</a></li>
                <li><a href="<?= e($basePath ?? '') ?>terms-of-use.php">Terms of Use</a></li>
            </ul>
        </div>
    </div>
</footer>
</body>
</html>

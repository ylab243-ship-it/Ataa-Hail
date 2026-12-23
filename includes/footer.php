<?php if (empty($hideFooter)): ?>
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a href="<?= e(app_url('index.php')) ?>" class="footer-logo-wrap">
                    <?= brand_logo('brand-logo-footer') ?>
                </a>
                <p><?= e(t('footer_about')) ?></p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div>
                <h3 class="footer-title"><?= e(t('quick_links')) ?></h3>
                <ul class="footer-links">
                    <li><a href="<?= e(app_url('index.php')) ?>"><?= e(t('nav_home')) ?></a></li>
                    <li><a href="<?= e(app_url('opportunities.php')) ?>"><?= e(t('nav_opps')) ?></a></li>
                    <li><a href="<?= e(app_url('associations.php')) ?>"><?= e(t('nav_entities')) ?></a></li>
                    <li><a href="<?= e(app_url('index.php#associations')) ?>"><?= e(t('nav_assoc')) ?></a></li>
                    <li><a href="<?= e(app_url('index.php#certificates')) ?>"><?= e(t('nav_certs')) ?></a></li>
                </ul>
            </div>
            <div>
                <h3 class="footer-title"><?= e(t('support')) ?></h3>
                <ul class="footer-links">
                    <li><a href="<?= e(app_url('index.php#faq')) ?>"><?= e(t('nav_faq')) ?></a></li>
                    <li><a href="<?= e(app_url('verify.php')) ?>"><?= e(t('verify_title')) ?></a></li>
                    <li><a href="<?= e(app_url('contact.php')) ?>"><?= e(t('contact_us')) ?></a></li>
                </ul>
            </div>
            <div>
                <h3 class="footer-title"><?= e(t('contact_us')) ?></h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> <?= e(t('hail_sa')) ?></li>
                    <li><i class="fas fa-envelope"></i> info@ataa-hail.sa</li>
                    <li><i class="fas fa-phone"></i> 920000000</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(t('rights')) ?></p>
            <p><?= e(t('made_with')) ?> <i class="fas fa-heart" style="color:#e74c3c;"></i></p>
        </div>
    </div>
</footer>
<?php endif; ?>
</main>
<?php if (empty($hideFooter)): ?>
<button class="scroll-top" id="scrollTop" type="button"><i class="fas fa-arrow-up"></i></button>
<?php endif; ?>
<button type="button" class="ai-fab" id="aiFab" aria-label="<?= e(t('ai_title')) ?>" title="<?= e(t('ai_title')) ?>">
    <i class="fas fa-robot"></i>
</button>
<div class="ai-panel" id="aiPanel" hidden>
    <div class="ai-panel-head">
        <strong><i class="fas fa-robot"></i> <?= e(t('ai_title')) ?></strong>
        <button type="button" class="theme-toggle" id="aiClose" aria-label="<?= e(t('close')) ?>"><i class="fas fa-times"></i></button>
    </div>
    <div class="ai-messages" id="aiMessages">
        <div class="ai-msg bot"><?= e(t('ai_welcome')) ?></div>
    </div>
    <form class="ai-form" id="aiForm">
        <input type="text" id="aiInput" placeholder="<?= e(t('ai_placeholder')) ?>" autocomplete="off">
        <button type="submit" class="btn btn-gold btn-sm"><?= e(t('send')) ?></button>
    </form>
</div>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="<?= e(app_url('assets/js/main.js')) ?>"></script>
</body>
</html>

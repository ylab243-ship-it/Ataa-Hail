        </main>
    </div>
</div>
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
<script src="<?= e(app_url('assets/js/main.js')) ?>"></script>
</body>
</html>

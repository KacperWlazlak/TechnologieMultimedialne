<?php
// Sesja jest uruchamiana przez stronę przed wysłaniem HTML.
if (empty($_SESSION['visit_token'])) {
    $_SESSION['visit_token'] = bin2hex(random_bytes(32));
}
?>
<footer class="page-footer bg-light border-top text-center py-3 mt-auto">
    <div class="container">
        LAB 4 – Monitorowanie usług w sieciach IP | Politechnika Bydgoska
        <?php if (!empty($monitorPage)): ?>
        <div id="alarm-footer" class="mt-1" aria-live="polite"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9v6h4l5 4V5L7 9z"/><path id="alarm-waves" d="M15 8a6 6 0 0 1 0 8m3-11a10 10 0 0 1 0 14"/><path id="alarm-muted" d="m15 9 6 6m0-6-6 6" style="display:none"/></svg> <span id="alarm-footer-text">Alarm włączony</span></div>
        <?php endif; ?>
        <div class="small mt-1">Portal laboratoryjny zapisuje adres IP i parametry przeglądarki do historii wizyt. Dane IP mogą być przekazywane do usługi ipwho.is w celu przybliżonej geolokalizacji.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="tracker.js" data-token="<?= htmlspecialchars($_SESSION['visit_token'], ENT_QUOTES, 'UTF-8') ?>" defer></script>

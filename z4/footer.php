<?php
// Sesja jest uruchamiana przez stronę przed wysłaniem HTML.
if (empty($_SESSION['visit_token'])) {
    $_SESSION['visit_token'] = bin2hex(random_bytes(32));
}
?>
<footer class="page-footer bg-light border-top text-center py-3 mt-auto">
    <div class="container">
        LAB 4 – Monitorowanie usług w sieciach IP | Politechnika Bydgoska
        <div class="small mt-1">Portal laboratoryjny zapisuje adres IP i parametry przeglądarki do historii wizyt. Dane IP mogą być przekazywane do usługi ipwho.is w celu przybliżonej geolokalizacji.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="tracker.js" data-token="<?= htmlspecialchars($_SESSION['visit_token'], ENT_QUOTES, 'UTF-8') ?>" defer></script>

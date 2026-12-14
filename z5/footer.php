<?php $_SESSION['visit_token'] ??= bin2hex(random_bytes(32)); ?>
<footer class="page-footer bg-light border-top text-center py-3 mt-auto"><div class="container">LAB 5 – MyCloud | Politechnika Bydgoska<div class="small mt-1">Portal laboratoryjny zapisuje IP, parametry przeglądarki i próby logowania. IP może być przekazywane do ipwho.is w celu przybliżonej geolokalizacji.</div></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="tracker.js" data-token="<?= htmlspecialchars($_SESSION['visit_token'], ENT_QUOTES, 'UTF-8') ?>" defer></script>

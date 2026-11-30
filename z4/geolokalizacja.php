<?php
require_once __DIR__ . '/auth.php';

require_once __DIR__ . '/helpers.php';
$ip = client_ip();
$details = geo($ip);
?>

<?php
$pageTitle = 'LAB 4 – Geolokalizacja IP';
require __DIR__ . '/head.php';
?>

<body class="app-page">

<?php include __DIR__ . '/header.php'; ?>

<main class="container">
    <div class="card shadow-sm p-4">
        <h2>Geolokalizacja adresu IP</h2>

        <p><strong>IP:</strong> <?= e($ip) ?></p>

        <?php if ($details): ?>

            <p>Kraj: <?= e($details['country'] ?? '-') ?></p>
            <p>Region: <?= e($details['region'] ?? '-') ?></p>
            <p>Miasto: <?= e($details['city'] ?? '-') ?></p>

            <?php
            $lat = $details['latitude'] ?? null;
            $lon = $details['longitude'] ?? null;
            ?>

            <?php if (is_numeric($lat) && is_numeric($lon)): ?>
                <p>Współrzędne:
                    <?= e($lat) ?>, <?= e($lon) ?>
                </p>

                <a class="btn btn-primary"
                   target="_blank"
                   rel="noopener noreferrer"
                   href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($lat . ',' . $lon) ?>">
                    Otwórz Google Maps
                </a>
            <?php endif; ?>

        <?php else: ?>
            <div class="alert alert-warning">
                Nie udało się określić lokalizacji IP.
            </div>
        <?php endif; ?>

    </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>

</body>
</html>

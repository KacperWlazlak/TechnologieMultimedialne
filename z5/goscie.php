<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

require_once __DIR__ . '/config.php';

$result = $link->query("
    SELECT *
    FROM goscieportalu
    ORDER BY datetime DESC, id DESC
    LIMIT 500
");

$rows = $result->fetch_all(MYSQLI_ASSOC);
?>

<?php
$pageTitle = 'LAB 5 – Historia wizyt';
$useBootstrapTable = true;
require __DIR__ . '/head.php';
?>

<body class="app-page">

<?php include __DIR__ . '/header.php'; ?>

<main class="container-fluid px-4">

    <h2 class="mb-3">Historia wizyt gości portalu</h2>

    <p>Wszystkie informacje o odwiedzających portal.</p>

    <div class="table-responsive">

        <table id="tabela"
               class="table table-striped table-bordered table-hover"
               data-search="true"
               data-pagination="true"
               data-page-size="10"
               data-page-list="[10,25,50,100]"
               data-sortable="true">

            <thead class="table-dark">
            <tr>
                <th data-field="date" data-sortable="true">Data</th>
                <th data-field="event" data-sortable="true">Zdarzenie</th>
                <th data-field="login" data-sortable="true">Login</th>
                <th data-field="ip" data-sortable="true">IP</th>
                <th data-field="location" data-sortable="true">Lokalizacja</th>
                <th>Współrzędne</th>
                <th>Google Maps</th>
                <th data-field="browser" data-sortable="true">Przeglądarka</th>
                <th>Rozdzielczość ekranu</th>
                <th>Rozdzielczość okna</th>
                <th>Kolory</th>
                <th>Cookies</th>
                <th>Java</th>
                <th data-field="language" data-sortable="true">Język</th>
            </tr>
            </thead>

            <tbody>
            <?php foreach ($rows as $row): ?>

                <?php
                $details = geo($row['ipaddress']);

                $location = 'Brak danych';
                $coordinates = '-';
                $map = '-';

                if ($details) {
                    $location = implode(', ', array_filter([
                        $details['country'] ?? '',
                        $details['region'] ?? '',
                        $details['city'] ?? ''
                    ]));

                    $lat = $details['latitude'] ?? null;
                    $lon = $details['longitude'] ?? null;

                    if (is_numeric($lat) && is_numeric($lon)) {
                        $coordinates = $lat . ',' . $lon;

                        $url = 'https://www.google.com/maps/search/?api=1&query='
                            . rawurlencode($coordinates);

                        $map = '<a href="' . e($url) .
                            '" target="_blank" rel="noopener noreferrer">Mapa</a>';
                    }
                }
                ?>

                <tr>
                    <td><?= e($row['datetime']) ?></td>
                    <td><?php if ($row['event_type'] === 'login_ok'): ?><span class="badge text-bg-success">Logowanie OK</span><?php elseif ($row['event_type'] === 'login_failed'): ?><span class="badge text-bg-danger">Błędne logowanie</span><?php else: ?>Wizyta<?php endif; ?></td>
                    <td><?= e($row['login_name'] ?? '-') ?></td>
                    <td><?= e($row['ipaddress']) ?></td>
                    <td><?= e($location) ?></td>
                    <td><?= e($coordinates) ?></td>
                    <td><?= $map ?></td>
                    <td><?= e($row['browser'] ?? '-') ?></td>
                    <td><?= e($row['screen_resolution'] ?? '-') ?></td>
                    <td><?= e($row['window_resolution'] ?? '-') ?></td>
                    <td><?= e($row['color_depth'] ?? '-') ?></td>

                    <td>
                        <?= isset($row['cookies_enabled'])
                            ? ($row['cookies_enabled'] ? 'Tak' : 'Nie')
                            : '-' ?>
                    </td>

                    <td>
                        <?= isset($row['java_enabled'])
                            ? ($row['java_enabled'] ? 'Tak' : 'Nie')
                            : '-' ?>
                    </td>

                    <td><?= e($row['language'] ?? '-') ?></td>
                </tr>

            <?php endforeach; ?>
            </tbody>
        </table>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

<?php require __DIR__ . '/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/bootstrap-table.min.js"></script>

<script>
    $(function () {
        $('#tabela').bootstrapTable();
    });
</script>

</body>
</html>

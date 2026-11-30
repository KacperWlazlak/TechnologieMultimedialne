<?php
if (!isset($rows, $all)) { http_response_code(404); exit; }
// Fragment renderowany na serwerze. Wszystkie dane tekstowe są escapowane.
$alarm = false;
?>
<div class="table-responsive"><table class="table table-hover table-striped align-middle mb-0">
<thead class="table-dark"><tr><th>ID</th><?php if ($all): ?><th>Użytkownik</th><?php endif; ?><th>Host</th><th>Port</th><th>Stan TCP</th><th>Kolejne błędy</th><th>Awaria od</th><th>Łączna niedostępność (szac.)</th></tr></thead><tbody>
<?php foreach ($rows as $r): if (!$r) continue;
$status = $r['last_status'] === null ? null : (int)$r['last_status'];
$seconds = $status === 0 && $r['failure'] ? max(0,time()-strtotime($r['failure'])) : 0;
$alarm = $alarm || ($status === 0 && $seconds > 40);
?>
<tr><td><?= (int)$r['id'] ?></td><?php if ($all): ?><td><?= e($r['username']) ?></td><?php endif; ?><td><?= e($r['host']) ?></td><td><?= (int)$r['port'] ?></td>
<td><span class="d-inline-flex align-items-center gap-2 <?= $status === 1 ? 'text-success' : ($status === 0 ? 'text-danger' : 'text-secondary') ?>">
<svg class="monitor-icon <?= $status === 0 && $seconds > 20 ? 'monitor-pulse' : '' ?>" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="<?= $seconds > 20 ? 3 : 2 ?>" aria-hidden="true"><circle cx="12" cy="12" r="9"/><?php if ($status === 1): ?><path d="m7 12 3 3 7-7"/><?php elseif ($status === 0): ?><path d="m8 8 8 8m0-8-8 8"/><?php else: ?><path d="M8 12h8"/><?php endif; ?></svg>
<?= $status === 1 ? 'OK' : ($status === 0 ? 'Awaria' : 'Brak testu') ?></span>
<?php if ($r['last_error']): ?><div class="small text-muted"><?= e($r['last_error']) ?></div><?php endif; ?></td>
<td><?= (int)$r['errors'] ?></td><td><?= $status === 0 ? e($r['failure'] ?? '-') : '-' ?></td><td><?= monitor_duration((int)$r['total_errors']*10) ?></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="<?= $all ? 8 : 7 ?>" class="text-center py-4">Brak monitorowanych usług. Dodaj host i port.</td></tr><?php endif; ?>
</tbody></table></div><div data-monitor-alarm="<?= $alarm ? '1' : '0' ?>" class="small text-muted p-2">Aktualizacja: <?= e(date('H:i:s')) ?> · Odświeżanie co 10 s</div>

<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/storage.php';
$folder = $_GET['folder'] ?? '';
$view = ($_GET['view'] ?? '') === 'list' ? 'list' : 'media';
$flash = $_SESSION['disk_flash'] ?? null; unset($_SESSION['disk_flash']);
$entries = []; $error = null;
try {
    $dir = current_dir($folder);
    foreach (new DirectoryIterator($dir) as $entry) {
        if ($entry->isDot() || $entry->isLink() || !valid_name($entry->getFilename())) continue;
        if (!$entry->isDir() && !$entry->isFile()) continue;
        $entries[] = ['name'=>$entry->getFilename(),'dir'=>$entry->isDir(),'size'=>$entry->isFile()?$entry->getSize():null,'date'=>$entry->getMTime(),'mime'=>$view==='media' && $entry->isFile()?media_type($entry->getPathname()):null];
    }
    usort($entries,fn($a,$b)=>($b['dir'] <=> $a['dir']) ?: strnatcasecmp($a['name'],$b['name']));
} catch (Throwable $e) { $error = $e->getMessage(); $folder = ''; }
function readable_size(?int $bytes): string {
    if ($bytes === null) return '—';
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return number_format($bytes/1024,1,',',' ') . ' KB';
    return number_format($bytes/1048576,1,',',' ') . ' MB';
}
$pageTitle = 'LAB 5 – Mój dysk'; require __DIR__ . '/head.php';
?>
<body class="app-page"><?php require __DIR__ . '/header.php'; ?>
<main class="container">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h1 class="h3 mb-1">Mój dysk</h1><p class="text-muted mb-0">Prywatne pliki i foldery</p></div><div class="btn-group"><a class="btn btn-<?= $view==='list'?'primary':'outline-primary' ?>" href="<?= e(disk_url($folder,'list')) ?>">Lista</a><a class="btn btn-<?= $view==='media'?'primary':'outline-primary' ?>" href="<?= e(disk_url($folder,'media')) ?>">Multimedia</a></div></div>
<?php if ($flash): ?><div class="alert alert-<?= $flash[1]?'success':'danger' ?>"><?= e($flash[0]) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?> <a href="dysk.php">Wróć do katalogu głównego</a></div><?php else: ?>
<div class="card shadow-sm mb-3"><div class="card-body"><div class="d-flex align-items-center flex-wrap gap-2 mb-3"><a class="text-decoration-none fw-semibold" href="<?= e(disk_url('', $view)) ?>">⌂ <?= e($_SESSION['username']) ?></a><span>/ <?= e($folder) ?></span><?php if ($folder!==''): ?><a class="btn btn-sm btn-outline-secondary ms-auto" href="<?= e(disk_url('', $view)) ?>">↑ Poziom wyżej</a><?php endif; ?></div>
<div class="row g-3"><div class="col-lg"><form action="upload.php" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="folder" value="<?= e($folder) ?>"><input type="hidden" name="view" value="<?= e($view) ?>"><label class="form-label" for="fileToUpload">Prześlij plik</label><div class="input-group"><input class="form-control" type="file" name="fileToUpload" id="fileToUpload" required><button class="btn btn-primary">↑ Prześlij</button></div></form></div>
<?php if ($folder===''): ?><div class="col-lg"><form action="mkdir.php" method="post"><?= csrf_field() ?><input type="hidden" name="view" value="<?= e($view) ?>"><label class="form-label" for="folderName">Nowy folder</label><div class="input-group"><input class="form-control" id="folderName" name="name" maxlength="255" required placeholder="np. Dokumenty"><button class="btn btn-outline-primary">＋ Utwórz</button></div></form></div><?php endif; ?></div></div></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Nazwa</th><th>Rozmiar</th><th>Data modyfikacji</th><th class="text-end">Akcje</th></tr></thead><tbody>
<?php foreach ($entries as $item): ?><tr><td class="file-name"><div class="d-flex align-items-center gap-2"><span aria-hidden="true"><?= $item['dir']?'📁':'📄' ?></span>
<?php if ($item['dir']): ?><a href="<?= e(disk_url($item['name'],$view)) ?>"><?= e($item['name']) ?></a><?php else: ?><a href="<?= e(file_url($folder,$item['name'])) ?>"><?= e($item['name']) ?></a><?php endif; ?></div>
<?php if ($item['mime']): $src=e(file_url($folder,$item['name'],true)); ?>
<?php if (str_starts_with($item['mime'],'image/')): ?><a href="<?= $src ?>" target="_blank" rel="noopener"><img loading="lazy" class="file-preview" src="<?= $src ?>" alt="Miniatura"></a>
<?php elseif (str_starts_with($item['mime'],'audio/')): ?><audio class="media-player" controls preload="none" src="<?= $src ?>"></audio>
<?php else: ?><video class="media-player" controls preload="none" src="<?= $src ?>"></video><?php endif; endif; ?></td><td><?= e(readable_size($item['size'])) ?></td><td><?= e(date('Y-m-d H:i',$item['date'])) ?></td>
<td><div class="d-flex justify-content-end gap-2 flex-wrap"><?php if (!$item['dir']): ?><a class="btn btn-sm btn-outline-primary" href="<?= e(file_url($folder,$item['name'])) ?>">↓ Pobierz</a><?php endif; ?><form action="delete.php" method="post" onsubmit="return confirm('Czy na pewno usunąć ten element?')"><?= csrf_field() ?><input type="hidden" name="folder" value="<?= e($folder) ?>"><input type="hidden" name="name" value="<?= e($item['name']) ?>"><input type="hidden" name="view" value="<?= e($view) ?>"><button class="btn btn-sm btn-outline-danger">Usuń</button></form></div></td></tr><?php endforeach; ?>
<?php if (!$entries): ?><tr><td colspan="4" class="text-center text-muted py-5">Ten katalog jest pusty. Prześlij pierwszy plik.</td></tr><?php endif; ?></tbody></table></div></div>
<?php endif; ?></main><?php require __DIR__ . '/footer.php'; ?></body></html>

<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php'; require_once __DIR__ . '/storage.php';
try { $path = get_file($_GET['folder'] ?? '',$_GET['name'] ?? ''); }
catch (RuntimeException $e) { http_response_code(404); exit('Nie znaleziono pliku.'); }
$fp = @fopen($path,'rb'); if (!$fp) { http_response_code(404); exit; }
$size = fstat($fp)['size']; $name = basename($path);
$mime = ($_GET['inline'] ?? '') === '1' ? media_type($path) : null;
$disposition = $mime ? 'inline' : 'attachment';
$fallback = preg_replace('/[^A-Za-z0-9._-]/','_', $name) ?: 'file';
session_write_close();
header('Content-Type: '.($mime ?? 'application/octet-stream'));
header('Content-Disposition: '.$disposition.'; filename="'.$fallback.'"; filename*=UTF-8\'\''.rawurlencode($name));
header('X-Content-Type-Options: nosniff'); header('Cache-Control: private, no-store');
header('Accept-Ranges: bytes');
$start=0; $end=$size-1; $range=$_SERVER['HTTP_RANGE'] ?? '';
if ($range!=='') {
    if ($size===0 || !preg_match('/\Abytes=(\d*)-(\d*)\z/',$range,$m) || ($m[1]==='' && $m[2]==='')) { http_response_code(416); header('Content-Range: bytes */'.$size); fclose($fp); exit; }
    if ($m[1]==='') { $suffix=(int)$m[2]; $start=max(0,$size-$suffix); } else { $start=(int)$m[1]; if ($m[2]!=='') $end=min($end,(int)$m[2]); }
    if ($start>$end || $start >= $size) { http_response_code(416); header('Content-Range: bytes */'.$size); fclose($fp); exit; }
    http_response_code(206); header("Content-Range: bytes $start-$end/$size");
}
$remaining=max(0,$end-$start+1); header('Content-Length: '.$remaining);
if (($_SERVER['REQUEST_METHOD'] ?? '')==='HEAD') { fclose($fp); exit; }
while (ob_get_level()) ob_end_clean();
fseek($fp,$start);
while ($remaining>0 && !feof($fp) && !connection_aborted()) { $chunk=fread($fp,min(1048576,$remaining)); if ($chunk===false || $chunk==='') break; echo $chunk; $remaining-=strlen($chunk); }
fclose($fp);

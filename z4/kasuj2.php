<?php
require_once __DIR__.'/monitor.php'; monitor_post();
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$id) monitor_redirect('Wybierz usługę.');
$uid=(int)$_SESSION['user_id'];
$s=$link->prepare('DELETE FROM domeny WHERE id=? AND user_id=?'); $s->bind_param('ii',$id,$uid); $s->execute();
monitor_redirect($s->affected_rows?'Usunięto usługę.':'Nie znaleziono Twojej usługi.');

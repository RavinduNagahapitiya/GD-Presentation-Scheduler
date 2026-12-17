<?php
require_once __DIR__.'/../config.php';require_admin();$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$st=db()->prepare("SELECT original_file_name,stored_file_path FROM bookings WHERE id=?");$st->execute([$id]);$b=$st->fetch();if(!$b){http_response_code(404);exit('File not found.');}
$path=realpath(__DIR__.'/../'.$b['stored_file_path']);$root=realpath(__DIR__.'/../uploads/projects');if(!$path||!$root||strpos($path,$root.DIRECTORY_SEPARATOR)!==0||!is_file($path)){http_response_code(404);exit('File not found.');}
header('Content-Type: application/zip');header('Content-Length: '.filesize($path));header('Content-Disposition: attachment; filename="'.str_replace('"','',basename($b['original_file_name'])).'"');readfile($path);exit;

<?php
require_once __DIR__.'/../config.php';
$_SESSION=[];session_regenerate_id(true);flash('success','You have been signed out.');redirect('admin/login.php');

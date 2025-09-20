<?php
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Category.php';
require_once __DIR__ . '/classes/Article.php';
require_once __DIR__ . '/classes/ArticlePermission.php';
require_once __DIR__ . '/classes/Notification.php';
require_once __DIR__ . '/classes/EditRequest.php';
require_once __DIR__ . '/classes/User.php';
// etc.

$databaseObj = new Database();
$userObj = new User();
$articleObj = new Article();

$userObj->startSession();

<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM articles");
$articles = $stmt->fetchAll();


require 'public-index.php';
?>
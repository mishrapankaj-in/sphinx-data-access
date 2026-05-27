<?php

require __DIR__ . '/bootstrap.php';

$page = preg_replace('/[^a-z]/', '', $_GET['page'] ?? 'indexes');
$path = __DIR__ . '/pages/' . $page . '.php';

if (!is_file($path)) {
    $content = '<h2>Not found</h2><p>Unknown page.</p>';
    sphinx_layout('Not found', $content);
    exit;
}

require $path;

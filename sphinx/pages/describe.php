<?php

$table = $_GET['table'] ?? '';

try {
    $client = sphinx_client();
    $fields = $client->describeTable($table);
    $columns = $fields !== [] ? array_keys($fields[0]) : [];

    $content = '<h2>Structure: ' . sphinx_h($table) . '</h2>';
    $content .= '<p class="muted"><a href="' . sphinx_h(sphinx_url('indexes')) . '">&larr; All indexes</a> · ';
    $content .= '<a href="' . sphinx_h(sphinx_url('browse', ['table' => $table])) . '">Browse rows</a></p>';
    $content .= sphinx_render_table($columns, $fields);
    sphinx_layout('Structure ' . $table, $content, 'indexes');
} catch (Throwable $e) {
    $content = '<h2>Structure</h2>' . sphinx_error_box($e);
    sphinx_layout('Structure', $content, 'indexes');
}

<?php

$table = $_GET['table'] ?? '';
$limit = (int) ($_GET['limit'] ?? 50);
$offset = (int) ($_GET['offset'] ?? 0);

try {
    $client = sphinx_client();
    $result = $client->browse($table, $limit, $offset);
    $content = '<h2>Browse: ' . sphinx_h($table) . '</h2>';
    $content .= '<p class="muted"><a href="' . sphinx_h(sphinx_url('indexes')) . '">&larr; All indexes</a></p>';

    $prev = max(0, $offset - $limit);
    $next = $offset + $limit;
    $content .= '<form method="get" class="toolbar">';
    $content .= '<input type="hidden" name="page" value="browse">';
    $content .= '<input type="hidden" name="table" value="' . sphinx_h($table) . '">';
    $content .= '<label>Limit <input type="number" name="limit" value="' . sphinx_h((string) $limit) . '" min="1" max="500"></label>';
    $content .= '<label>Offset <input type="number" name="offset" value="' . sphinx_h((string) $offset) . '" min="0"></label>';
    $content .= '<button type="submit">Apply</button>';
    $content .= '</form>';

    $content .= '<p class="pager">';
    if ($offset > 0) {
        $content .= '<a href="' . sphinx_h(sphinx_url('browse', ['table' => $table, 'limit' => $limit, 'offset' => $prev])) . '">Previous</a> ';
    }
    $content .= '<a href="' . sphinx_h(sphinx_url('browse', ['table' => $table, 'limit' => $limit, 'offset' => $next])) . '">Next</a>';
    $content .= '</p>';

    $content .= sphinx_render_table($result['columns'], $result['rows']);
    sphinx_layout('Browse ' . $table, $content, 'indexes');
} catch (Throwable $e) {
    $content = '<h2>Browse</h2>' . sphinx_error_box($e);
    sphinx_layout('Browse', $content, 'indexes');
}

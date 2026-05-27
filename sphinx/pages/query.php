<?php

$sql = $_POST['sql'] ?? $_GET['sql'] ?? 'SELECT * FROM jobs_index LIMIT 10';
$resultHtml = '';
$errorHtml = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['sql'])) {
    try {
        $client = sphinx_client();
        $result = $client->queryReadOnly($sql);
        $resultHtml = '<h3>Results</h3>';
        $resultHtml .= '<p class="muted">' . count($result['rows']) . ' row(s)</p>';
        $resultHtml .= sphinx_render_table($result['columns'], $result['rows']);
    } catch (Throwable $e) {
        $errorHtml = sphinx_error_box($e);
    }
}

$content = '<h2>SQL (read-only)</h2>';
$content .= '<p class="muted">Allowed: SELECT, SHOW, DESCRIBE, EXPLAIN</p>';
$content .= $errorHtml;
$content .= '<form method="post" class="sql-form">';
$content .= '<textarea name="sql" rows="8" spellcheck="false">' . sphinx_h($sql) . '</textarea>';
$content .= '<p><button type="submit">Run</button></p>';
$content .= '</form>';
$content .= $resultHtml;

sphinx_layout('SQL', $content, 'query');

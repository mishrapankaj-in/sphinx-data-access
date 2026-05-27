<?php

$client = sphinx_client();
$tables = $client->listTables();
$info = $client->serverInfo();

$content = '<h2>Indexes</h2>';
$content .= '<p class="muted">Connected to Manticore at sphinx:9306 — ' . sphinx_h($info) . '</p>';

if ($tables === []) {
    $content .= '<p>No indexes found.</p>';
} else {
    $content .= '<table class="list"><thead><tr><th>Index</th><th>Actions</th></tr></thead><tbody>';

    foreach ($tables as $table) {
        $content .= '<tr>';
        $content .= '<td><strong>' . sphinx_h($table) . '</strong></td>';
        $content .= '<td class="actions">';
        $content .= '<a href="' . sphinx_h(sphinx_url('browse', ['table' => $table])) . '">Browse</a> ';
        $content .= '<a href="' . sphinx_h(sphinx_url('describe', ['table' => $table])) . '">Structure</a>';
        $content .= '</td></tr>';
    }

    $content .= '</tbody></table>';
}

sphinx_layout('Indexes', $content, 'indexes');

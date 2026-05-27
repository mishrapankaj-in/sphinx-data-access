<?php

require_once dirname(__DIR__) . '/src/ManticoreClient.php';

function sphinx_client(): ManticoreClient
{
    static $client;

    if (!$client) {
        $client = new ManticoreClient();
    }

    return $client;
}

function sphinx_h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sphinx_url(string $page, array $params = []): string
{
    $params = array_merge(['page' => $page], $params);

    return '/index.php?' . http_build_query($params);
}

function sphinx_layout(string $title, string $content, string $active = 'indexes'): void
{
    $nav = [
        'indexes' => ['Indexes', sphinx_url('indexes')],
        'query' => ['SQL', sphinx_url('query')],
    ];

    echo '<!DOCTYPE html><html lang="en"><head>';
    echo '<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . sphinx_h($title) . ' — Sphinx Admin</title>';
    echo '<link rel="stylesheet" href="/assets/style.css">';
    echo '</head><body>';
    echo '<header class="topbar"><div class="wrap">';
    echo '<h1><a href="' . sphinx_h(sphinx_url('indexes')) . '">Sphinx Admin</a></h1>';
    echo '<nav class="nav">';

    foreach ($nav as $key => [$label, $href]) {
        $class = $key === $active ? ' class="active"' : '';
        echo '<a' . $class . ' href="' . sphinx_h($href) . '">' . sphinx_h($label) . '</a>';
    }

    echo '</nav></div></header>';
    echo '<main class="wrap">' . $content . '</main>';
    echo '</body></html>';
}

function sphinx_render_table(array $columns, array $rows): string
{
    if ($columns === []) {
        return '<p class="muted">No rows returned.</p>';
    }

    $html = '<div class="table-scroll"><table><thead><tr>';

    foreach ($columns as $col) {
        $html .= '<th>' . sphinx_h($col) . '</th>';
    }

    $html .= '</tr></thead><tbody>';

    foreach ($rows as $row) {
        $html .= '<tr>';
        foreach ($columns as $col) {
            $val = $row[$col] ?? '';
            if (is_array($val) || is_object($val)) {
                $val = json_encode($val);
            }
            $html .= '<td>' . sphinx_h((string) $val) . '</td>';
        }
        $html .= '</tr>';
    }

    $html .= '</tbody></table></div>';

    return $html;
}

function sphinx_error_box(Throwable $e): string
{
    return '<div class="error">' . sphinx_h($e->getMessage()) . '</div>';
}

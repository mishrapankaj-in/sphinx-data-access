<?php

class ManticoreClient
{
    private mysqli $conn;

    public function __construct(
        private string $host = 'sphinx',
        private int $port = 9306,
        private string $user = '',
        private string $password = '',
    ) {
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = new mysqli($this->host, $this->user, $this->password, '', $this->port);

        if ($this->conn->connect_error) {
            throw new RuntimeException('Manticore connection failed: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8');
    }

    public function serverInfo(): string
    {
        return $this->conn->server_info;
    }

    /** @return list<string> */
    public function listTables(): array
    {
        $tables = [];
        $result = $this->conn->query('SHOW TABLES');

        if (!$result) {
            throw new RuntimeException($this->conn->error);
        }

        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }

        return $tables;
    }

    /** @return list<array<string, mixed>> */
    public function describeTable(string $table): array
    {
        $table = $this->assertIdentifier($table);
        $result = $this->conn->query('DESCRIBE `' . $table . '`');

        if (!$result) {
            throw new RuntimeException($this->conn->error);
        }

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * @return array{rows: list<array<string, mixed>>, columns: list<string>, total: int|null}
     */
    public function browse(string $table, int $limit = 50, int $offset = 0): array
    {
        $table = $this->assertIdentifier($table);
        $limit = max(1, min(500, $limit));
        $offset = max(0, $offset);

        $sql = sprintf('SELECT * FROM `%s` LIMIT %d OFFSET %d', $table, $limit, $offset);
        $result = $this->conn->query($sql);

        if (!$result) {
            throw new RuntimeException($this->conn->error);
        }

        $rows = [];
        $columns = [];

        while ($row = $result->fetch_assoc()) {
            if ($columns === []) {
                $columns = array_keys($row);
            }
            $rows[] = $row;
        }

        return [
            'rows' => $rows,
            'columns' => $columns,
            'total' => null,
        ];
    }

    /**
     * @return array{rows: list<array<string, mixed>>, columns: list<string>, affected: int}
     */
    public function queryReadOnly(string $sql): array
    {
        $sql = trim($sql);

        if ($sql === '') {
            throw new InvalidArgumentException('SQL query is empty.');
        }

        if (!$this->isReadOnlySql($sql)) {
            throw new InvalidArgumentException('Only read-only queries are allowed (SELECT, SHOW, DESCRIBE, EXPLAIN).');
        }

        $result = $this->conn->query($sql);

        if ($result === false) {
            throw new RuntimeException($this->conn->error);
        }

        if ($result === true) {
            return [
                'rows' => [],
                'columns' => [],
                'affected' => (int) $this->conn->affected_rows,
            ];
        }

        $rows = [];
        $columns = [];

        while ($row = $result->fetch_assoc()) {
            if ($columns === []) {
                $columns = array_keys($row);
            }
            $rows[] = $row;
        }

        return [
            'rows' => $rows,
            'columns' => $columns,
            'affected' => $result->num_rows,
        ];
    }

    public function isReadOnlySql(string $sql): bool
    {
        $normalized = preg_replace('~/\*.*?\*/~s', '', $sql);
        $normalized = preg_replace('~--.*$~m', '', $normalized ?? $sql);
        $normalized = trim($normalized ?? $sql);

        if ($normalized === '') {
            return false;
        }

        if (!preg_match('/^(SELECT|SHOW|DESCRIBE|DESC|EXPLAIN)\b/i', $normalized)) {
            return false;
        }

        $blocked = '/\b(INSERT|UPDATE|DELETE|DROP|ALTER|CREATE|TRUNCATE|REPLACE|GRANT|REVOKE|CALL|LOAD|INTO\s+OUTFILE|INTO\s+DUMPFILE)\b/i';

        return !preg_match($blocked, $normalized);
    }

    private function assertIdentifier(string $name): string
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $name)) {
            throw new InvalidArgumentException('Invalid table name.');
        }

        return $name;
    }
}

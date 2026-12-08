<?php
/**
 * Database-backed PHP sessions.
 *
 * Vercel functions do not share local session files between instances, so
 * sessions are stored in TiDB/MySQL instead. The `sessions` table is created
 * by database.sql (and lazily by Database::ensureSchema() on Vercel).
 */
class DbSessionHandler implements SessionHandlerInterface {
    private $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    public function open(string $path, string $name): bool {
        return true;
    }

    public function close(): bool {
        return true;
    }

    public function read(string $id): string {
        $minActivity = time() - (int) ini_get('session.gc_maxlifetime');

        $stmt = @$this->conn->prepare(
            'SELECT data FROM sessions WHERE id = ? AND last_activity >= ? LIMIT 1'
        );

        if (!$stmt) {
            return '';
        }

        $stmt->bind_param('si', $id, $minActivity);
        $stmt->execute();
        $stmt->bind_result($data);

        $contents = $stmt->fetch() ? (string) $data : '';
        $stmt->close();

        return $contents;
    }

    public function write(string $id, string $data): bool {
        $now = time();

        $stmt = @$this->conn->prepare(
            'REPLACE INTO sessions (id, data, last_activity) VALUES (?, ?, ?)'
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssi', $id, $data, $now);
        $ok = $stmt->execute();
        $stmt->close();

        return (bool) $ok;
    }

    public function destroy(string $id): bool {
        $stmt = @$this->conn->prepare('DELETE FROM sessions WHERE id = ?');

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('s', $id);
        $ok = $stmt->execute();
        $stmt->close();

        return (bool) $ok;
    }

    public function gc(int $max_lifetime): int {
        $expiresAt = time() - $max_lifetime;

        $stmt = @$this->conn->prepare('DELETE FROM sessions WHERE last_activity < ?');

        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param('i', $expiresAt);
        $stmt->execute();
        $deleted = $stmt->affected_rows;
        $stmt->close();

        return max(0, (int) $deleted);
    }
}

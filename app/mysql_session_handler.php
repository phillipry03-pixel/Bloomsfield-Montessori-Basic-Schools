<?php
declare(strict_types=1);

/** Stores PHP sessions in MySQL so they survive Vercel instance replacement. */
final class MySqlSessionHandler implements SessionHandlerInterface
{
    public function __construct(private PDO $pdo) {}
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }
    public function read(string $id): string|false {
        $q = $this->pdo->prepare('SELECT session_data FROM app_sessions WHERE session_id = ? AND expires_at > UTC_TIMESTAMP()');
        $q->execute([$id]);
        $data = $q->fetchColumn();
        return $data === false ? '' : (string)$data;
    }
    public function write(string $id, string $data): bool {
        $ttl = (int)ini_get('session.gc_maxlifetime');
        $q = $this->pdo->prepare('INSERT INTO app_sessions (session_id, session_data, expires_at) VALUES (?, ?, DATE_ADD(UTC_TIMESTAMP(), INTERVAL ? SECOND)) ON DUPLICATE KEY UPDATE session_data=VALUES(session_data), expires_at=VALUES(expires_at)');
        return $q->execute([$id, $data, $ttl]);
    }
    public function destroy(string $id): bool {
        $q = $this->pdo->prepare('DELETE FROM app_sessions WHERE session_id = ?');
        return $q->execute([$id]);
    }
    public function gc(int $max_lifetime): int|false {
        $q = $this->pdo->prepare('DELETE FROM app_sessions WHERE expires_at <= UTC_TIMESTAMP()');
        return $q->execute() ? $q->rowCount() : false;
    }
}

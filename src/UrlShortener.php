<?php
class UrlShortener {
    private $pdo;
    private $table = 'urls';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function shorten($url) {
        $code = $this->generateCode();
        $stmt = $this->pdo->prepare("INSERT INTO {$this->table} (long_url, short_code) VALUES (?, ?)");
        $stmt->execute([$url, $code]);
        return $code;
    }

    public function getLongUrl($code) {
        $stmt = $this->pdo->prepare("SELECT long_url FROM {$this->table} WHERE short_code = ?");
        $stmt->execute([$code]);
        $row = $stmt->fetch();
        return $row ? $row['long_url'] : null;
    }

    private function generateCode($length = 6) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[random_int(0, strlen($characters) - 1)];
            }
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table} WHERE short_code = ?");
            $stmt->execute([$code]);
        } while ($stmt->fetchColumn() > 0);
        return $code;
    }
}

<?php
declare(strict_types=1);
class User {
    public function __construct(private PDO $pdo) {}
    public function findByLogin(string $login): ?array {
        $s = $this->pdo->prepare('SELECT * FROM users WHERE username = :username OR email = :email LIMIT 1');
        $s->execute(['username'=>$login, 'email'=>$login]); return $s->fetch() ?: null;
    }
    public function create(string $username, string $email, string $password, string $role): void {
        $s=$this->pdo->prepare('INSERT INTO users (username,email,password_hash,role) VALUES (:u,:e,:p,:r)');
        $s->execute(['u'=>$username,'e'=>$email,'p'=>password_hash($password,PASSWORD_DEFAULT),'r'=>$role]);
    }
    public function exists(): bool { return (int)$this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0; }
    public function adminExists(): bool { 
    return (int)$this->pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")
    ->fetchColumn() > 0; 
    }
    public function all(): array {
    return $this->pdo->query('SELECT user_id,username,email,role,created_at FROM users ORDER BY user_id DESC')
    ->fetchAll(); 
    }
}

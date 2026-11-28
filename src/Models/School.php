<?php
declare(strict_types=1);
class School {
    public function __construct(private PDO $pdo) {}
    public function all(string $q=''): array {
        $s=$this->pdo->prepare('SELECT * FROM schools WHERE name LIKE :name OR location 
        LIKE :location OR contact_email LIKE :email ORDER BY school_id DESC');
        $term="%$q%";
        $s->execute(['name'=>$term,'location'=>$term,'email'=>$term]);
        return $s->fetchAll();
    }
    public function find(int $id): ?array { 
    $s=$this->pdo->prepare('SELECT * FROM schools WHERE school_id=?');
    $s->execute([$id]); 
    return $s->fetch() ?: null;
     }
    public function create(array $d): void {
    $s=$this->pdo->prepare('INSERT INTO schools(name,location,contact_email) VALUES(?,?,?)');
    $s->execute([$d['name'],$d['location'],$d['contact_email']]);
     }
    public function update(int $id,array $d): void { 
    $s=$this->pdo->prepare('UPDATE schools SET name=?,location=?,contact_email=? WHERE school_id=?');
    $s->execute([$d['name'],$d['location'],$d['contact_email'],$id]); 
    }
    public function delete(int $id): void { 
    $s=$this->pdo->prepare('DELETE FROM schools WHERE school_id=?');
    $s->execute([$id]); }
}

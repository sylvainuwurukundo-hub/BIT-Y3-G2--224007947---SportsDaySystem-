<?php
declare(strict_types=1);
class Registration {
    public function __construct(private PDO $pdo) {}
    public function all(): array { 
    return $this->pdo->query('SELECT r.*,e.title AS event_title,e.event_date,s.name AS
    school_name FROM registrations r JOIN events e ON e.event_id=r.event_id JOIN
    schools s ON s.school_id=e.school_id ORDER BY r.reg_id DESC')->fetchAll();
    }
    public function forStudent(string $username): array {
    $s=$this->pdo->prepare('SELECT r.*,e.title AS event_title,e.event_date,s.name AS
    school_name FROM registrations r JOIN events e ON e.event_id=r.event_id JOIN
    schools s ON s.school_id=e.school_id WHERE r.student_name=? ORDER BY r.reg_id DESC');
    $s->execute([$username]); return $s->fetchAll(); 
    }
    public function create(array $d): void { 
    $s=$this->pdo->prepare('INSERT INTO registrations(event_id,student_name,class_name,race_category,status)
    VALUES(?,?,?,?,?)');
    $s->execute([$d['event_id'],$d['student_name'],$d['class_name'],$d['race_category'],'pending']);
     }
    public function updateStatus(int $id,string $status): void {
    $s=$this->pdo->prepare('UPDATE registrations SET status=? WHERE reg_id=?');
    $s->execute([$status,$id]);
     }
    public function delete(int $id): void {
    $s=$this->pdo->prepare('DELETE FROM registrations WHERE reg_id=?');
    $s->execute([$id]); 
    }
}

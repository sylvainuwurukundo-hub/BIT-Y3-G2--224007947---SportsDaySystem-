<?php
declare(strict_types=1);
class Event {
    public function __construct(private PDO $pdo) {}
    public function all(string $q=''): array {
        $s=$this->pdo->prepare('SELECT e.*,s.name AS school_name,
        (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.event_id) AS 
        registration_count FROM events e JOIN schools s ON
        s.school_id=e.school_id WHERE e.title LIKE
        :title OR e.venue LIKE :venue OR s.name LIKE :school ORDER BY e.event_date');
        $term="%$q%";
        $s->execute(['title'=>$term,'venue'=>$term,'school'=>$term]);
        return $s->fetchAll();
    }
    public function find(int $id): ?array {
    $s=$this->pdo->prepare('SELECT * FROM events WHERE event_id=?');
    $s->execute([$id]); 
    return $s->fetch() ?: null; 
    }
    public function create(array $d): void {
    $s=$this->pdo->prepare('INSERT INTO events(school_id,title,event_date,venue) VALUES(?,?,?,?)');
    $s->execute([$d['school_id'],$d['title'],$d['event_date'],$d['venue']]);
     }
    public function update(int $id,array $d): void {
    $s=$this->pdo->prepare('UPDATE events SET school_id=?,title=?,event_date=?,venue=? WHERE event_id=?');
    $s->execute([$d['school_id'],$d['title'],$d['event_date'],$d['venue'],$id]);
    }
    public function delete(int $id): void {
    $s=$this->pdo->prepare('DELETE FROM events WHERE event_id=?');
    $s->execute([$id]); }
}

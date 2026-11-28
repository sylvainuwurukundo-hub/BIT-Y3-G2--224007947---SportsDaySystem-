<?php
declare(strict_types=1);
class DashboardController {
    public function __construct(private PDO $pdo) {}
    public function index(): void {
        require_login(); 
        $user=current_user();
        $stats=['schools'=>
        (int)$this->pdo->query('SELECT COUNT(*) FROM schools')->fetchColumn(),
        'events'=>(int)$this->pdo->query('SELECT COUNT(*) FROM events')->fetchColumn()];
        if ($user['role']==='admin') {
        $stats['registrations']=(int)$this->pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn();
        $stats['pending']=(int)$this->pdo->query("SELECT COUNT(*) FROM registrations WHERE status='pending'")
        ->fetchColumn();
         }
        else {
        $s=$this->pdo->prepare('SELECT COUNT(*) FROM registrations WHERE student_name=?');
        $s->execute([$user['username']]);
        $stats['registrations']=(int)$s->fetchColumn();
        $stats['pending']=0; }
        require __DIR__.'/../Views/dashboard/index.php';
    }
}

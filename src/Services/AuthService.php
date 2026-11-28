<?php
declare(strict_types=1);
class AuthService {
    public function __construct(private User $users) {}
    public function login(string $login,string $password): bool {
        $user=$this->users->findByLogin($login);
        if (!$user || !password_verify($password,$user['password_hash'])) return false;
        session_regenerate_id(true);
        $_SESSION['user']=['user_id'=>
        (int)$user['user_id'],'username'=>$user['username'],'email'=>$user['email'],'role'=>$user['role']];
        return true;
    }
    public function logout(): void {
    $_SESSION=[]; 
    if (ini_get('session.use_cookies')) { $p=session_get_cookie_params();
    setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);
     }
    session_destroy(); 
    }
}

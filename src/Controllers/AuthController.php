<?php
declare(strict_types=1);
class AuthController {
    public function __construct(private AuthService $auth, private User $users) {}
    public function login(): void {
        if (current_user()) redirect('dashboard');
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf(); $login=trim($_POST['login']??''); $password=$_POST['password']??'';
            if ($this->auth->login($login,$password)) redirect('dashboard');
            flash('error','Invalid username/email or password.');
        }
        require __DIR__.'/../Views/auth/login.php';
    }
    public function register(): void {
        if (current_user()) redirect('dashboard');
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf(); $u=trim($_POST['username']??''); 
            $email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL); 
            $p=$_POST['password']??''; $confirm=$_POST['confirm_password']??'';
            if ($u==='' || strlen($u)>100 || !$email || strlen($p)<8 || $p!==$confirm)
            flash('error','Enter a username, valid email, matching passwords and a password of at least 8 characters.');
            else { try
             { $this->users->create($u,$email,$p,'student'); 
             flash('success','Student account created. You can now log in.');
              redirect('login'); 
              } 
              catch(PDOException $e) 
              { flash('error','That username or email is already registered.'); } }
        }
        require __DIR__.'/../Views/auth/register.php';
    }
    public function logout(): void { 
        verify_csrf(); 
        $this->auth->logout();
        header('Location: '.BASE_URL.'/index.php');
        exit; }
    public function setup(): void {
        if ($this->users->adminExists()) {
             flash('error','An administrator account has already been created.'); 
             redirect('login'); 
             }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf();
            $u=trim($_POST['username']??'');
            $email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);
            $p=$_POST['password']??'';
            if ($u==='' || !$email || strlen($p)<8) 
            flash('error','Enter a username, valid email and password of at least 8 characters.');
            else { try {
                $this->users->create($u,$email,$p,'admin');
                flash('success','Administrator created. Please log in.');
                redirect('login');
                } catch(PDOException $e){
                    flash('error','Username or email is already in use.');} }
        }
        require __DIR__.'/../Views/auth/setup.php';
    }
}

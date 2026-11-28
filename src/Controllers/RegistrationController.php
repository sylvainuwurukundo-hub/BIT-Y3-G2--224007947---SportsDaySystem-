<?php
declare(strict_types=1);
class RegistrationController {
    public function __construct(private Registration $model,private Event $events) {}
    public function index(): void {
    require_login();
    $user=current_user();
    $registrations=$user['role']==='admin'?$this->model->all():$this->model->forStudent($user['username']);
    $events=$this->events->all();
    require __DIR__.'/../Views/registrations/index.php';
     }
    public function save(): void {
    require_role(['student']);
    verify_csrf();
    $user=current_user();
    $d=['event_id'=>(int)($_POST['event_id']??0),'student_name'=>
    $user['username'],'class_name'=>trim($_POST['class_name']??''),
    'race_category'=>trim($_POST['race_category']??'')];
    if(!$d['event_id']||!$d['class_name']||!$d['race_category']){
    flash('error','Choose an event and complete your class and race category.');
    redirect('registrations');
    }
    try{
    $this->model->create($d);
    flash('success','Your race application was submitted.');
    }
    catch(PDOException $e){
    flash('error','Could not submit registration.');
    }
    redirect('registrations'); 
    }
    public function status(): void {
    require_role(['admin']);
    verify_csrf();
    $status=$_POST['status']??'';
    if(!in_array($status,['pending','approved','rejected'],true)){
    flash('error','Invalid status.');redirect('registrations');
    }
    $this->model->updateStatus((int)($_POST['id']??0),$status);
    flash('success','Registration status updated.');
    redirect('registrations'); 
    }
    public function delete(): void {
    require_role(['admin']);
    verify_csrf();
    $this->model->delete((int)($_POST['id']??0));
    flash('success','Registration deleted.');redirect('registrations'); 
    }
}

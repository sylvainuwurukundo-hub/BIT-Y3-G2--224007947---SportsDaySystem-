<?php
declare(strict_types=1);
class SchoolController {
    public function __construct(private School $model) {}
    public function index(): void {
    require_login();
    $schools=$this->model->all(trim($_GET['q']??''));
    require __DIR__.'/../Views/schools/index.php'; }
    public function save(): void {
    require_role(['admin']);
    verify_csrf();
    $id=(int)($_POST['id']??0);
    $d=['name'=>trim($_POST['name']??''),
    'location'=>trim($_POST['location']??''),
    'contact_email'=>trim($_POST['contact_email']??'')];
    if(!$d['name']||!$d['location']||!filter_var($d['contact_email'],FILTER_VALIDATE_EMAIL)){
    flash('error','Complete all fields and enter a valid email.');
    redirect('schools');
    }
     try{
    $id?$this->model->update($id,$d):$this->model->create($d);
    flash('success','School saved successfully.');
    }
    catch(PDOException $e){
    flash('error','Could not save the school.');
    }
    redirect('schools'); 
    }
    public function delete(): void {
    require_role(['admin']);
    verify_csrf();
    try{$this->model->delete((int)($_POST['id']??0));
    flash('success','School deleted.');
    }
    catch(PDOException $e){
    flash('error','This school has events and cannot be deleted.');
    }
    redirect('schools'); 
    }
}

<?php
declare(strict_types=1);
class EventController {
    public function __construct(private Event $model,private School $schools) {}
    public function index(): void {
    require_login();
    $events=$this->model->all(trim($_GET['q']??''));
    $schools=$this->schools->all();
    require __DIR__.'/../Views/events/index.php'; 
    }
    public function save(): void {
    require_role(['admin']);
    verify_csrf();
    $id=(int)($_POST['id']??0);
    $d=['school_id'=>(int)($_POST['school_id']??0),
    'title'=>trim($_POST['title']??''),
    'event_date'=>$_POST['event_date']??'',
    'venue'=>trim($_POST['venue']??'')];
    if(!$d['school_id']||!$d['title']||!$d['venue']||!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/',$d['event_date'])){
    flash('error','Complete all event fields correctly.');
    redirect('events');
    }
     try{
    $id?$this->model->update($id,$d):$this->model->create($d);
    flash('success','Event saved.');
    }
    catch(PDOException $e){
    flash('error','Could not save event. Check the selected school.');
    }
    redirect('events');
    }
    public function delete(): void {
    require_role(['admin']);
    verify_csrf();
    try{$this->model->delete((int)($_POST['id']??0));
    flash('success','Event deleted.');
    }
    catch(PDOException $e){
    flash('error','Event has registrations and cannot be deleted.');
    }
    redirect('events'); 
    }
}

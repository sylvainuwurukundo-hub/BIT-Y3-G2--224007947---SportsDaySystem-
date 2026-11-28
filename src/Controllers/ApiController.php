<?php
declare(strict_types=1);
class ApiController {
    public function __construct(private Event $events) {}
    public function events(): void {
        require_login();
        $q=trim($_GET['q']??'');
        json_response(['success'=>true,'data'=>$this->events->all($q)]);
    }
}

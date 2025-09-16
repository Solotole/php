#!/usr/bin/env php
<?php include 'filestorage.php';
class User extends FileStorage {
    public $companyname;
    public $email;
    public $password;
    public $status;
    public $id = "";

    function __construct($name, $companyname, $email, $password, $teamMember = "none", $status = "client") {
        $this->id = uniqid();
        $this->name = $name;
        $this->companyname = $companyname;
        $this->password = $password;
        $this->email = $email;
        $this->teamMember = $teamMember;
        $this->status = $status;
        $storage = new FileStorage($this);
    }

    public function deleteUser() {
        FileStorage::deleteData($this);
    }

    public function updateUser($key, $value) {
        parent::updateData($this, $key, $value);
    }
    
    public function updateUserStatus($usr_id, $status) {
        parent::updateData($this, "status", $status);
    }

    // public function putMembership($usr_id, $membership) {
        // $data = parent::getData($usr_id);
        // $data["member"] = $membership;
        // $FileStorage::deleteData($this);
    // }

    function __destruct() {
        $data = $this->getClass();
        echo json_encode($data);
    }
}
?>
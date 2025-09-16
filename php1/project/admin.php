#!/usr/bin/env php
<?php include "filestorage.php";

class Admin extends FileStorage {
    public $title;
    public $milestones = [];
    public $descriprion;
    public $client;
    public $team;
    public $status;
    public $id = "";

    // use operation;
    public function __construct($title, $milestones, $description, $client, $status, $team) {
        $this->id = uniqid();
        $this->title = $title;
        $this->milestones = $milestones;
        $this->description = $description;
        $this->client = $client;
        $this->team = $team;
        $this->status = $status;
        $storage = new FileStorage($this);
    }

    public function deleteAdmin() {
        FileStorage::deleteData($this);
    }

    public function updateAdmin($key, $value) {
        parent::updateData($this, $key, $value);
    }

    // public function updateReviewStatus($id, $status) {
    // }
    public function updateUsrClient($usr_id, $team_member) {
        $data = $this->getAllData();
        parent::deleteData($this, "User", $usr_id);
    }

    public function __destruct() {
        $data = $this->getClass();
        echo json_encode($data);
        // echo "Client {$this->client} is created";
    }
}
?>
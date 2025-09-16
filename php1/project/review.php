<?php include "filestorage.php";
class review extends FileStorage {
    public $project_id;
    public $client_id;
    public $testimonial;
    public $rating;
    public $status;

    public function __construct($client_id, $project_id, $testimonial, $rating, $status="Pending") {
        $this->id = uniqid();
        $this->client_id = $client_id;
        $this->project_id = $project_id;
        $this->testimonial = $testimonial;
        $this->rating = $rating;
        $this->status  = $status;
        $storage = new FileStorage($this);
    }

    public function deleteReview() {
        FileStorage::deleteData($this);
    }

    public function updateReview($key, $value) {
        parent::updateData($this, $key, $value);
    }

    public function __destruct() {
        // echo "Client {$this->id} is created";
        $data = $this->getClass();
        echo json_encode($data);
    }
}
?>
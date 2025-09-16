#!/usr/bin/env php
<?php
trait operations {
    public function important($object) {
        if ($object instanceof User) {
            self::$key = "User" . "|" . $object->id;
        } else if ($object instanceof Review) {
            self::$key = "Review" . "|" . $object->id;
        } else if($object instanceof Admin) {
            self::$key = "Admin" . "|" . $object->id;
        }
    }

    public function writeFile($filepath, $data) {
        file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function appendFile($filepath, $key, $object) {
        $dataFile = [];
        
        if (file_exists($filepath) && filesize($filepath) > 0) {
            $content = file_get_contents($filepath);
            $dataFile = json_decode($content, true) ?? [];
        }

        if ($object instanceof JsonSerializable) {
            $dataFile[$key] = $object->jsonSerialize();
        } else {
            $dataFile[$key] = (array)$object;
        }

        $this->writeFile($filepath, $dataFile);
    }

    static function delete($object, $key, $filepath) {
        if (file_exists($filepath) && filesize($filepath) > 0) {
            $content = file_get_contents($filepath);
            $dataFile = json_decode($content, true) ?? [];
        }

        unset($dataFile[$key]);

        file_put_contents($filepath, json_encode($dataFile, JSON_PRETTY_PRINT));
    }
    
    function getAllData() {
        if (file_exists(self::$filepath) && filesize(self::$filepath) > 0) {
            $content = file_get_contents(self::$filepath);
            $dataFile = json_decode($content, true) ?? [];
        }

        return $dataFile;
    }

    static function update($key, $key_, $value, $filepath) {
        if (file_exists($filepath) && filesize($filepath) > 0) {
            $content = file_get_contents($filepath);
            $dataFile = json_decode($content, true) ?? [];
        }

        $dataFile[$key][$key_] = $value;
        file_put_contents($filepath, json_encode($dataFile, JSON_PRETTY_PRINT));
    }
}

class FileStorage {
    static $filepath = "companydata.txt";
    static $key = "";
    use operations;

    function __construct($object) {
        $this->important($object);
        $this->addData($object);
    }

    public function addData($object) {
        $this->appendFile(self::$filepath, self::$key, $object);
    }

    static function deleteData($object, $class = "none", $id = "none") {
        if ($id == "none" && $class == "none") {
            self::delete($object, self::$key, self::$filepath);
        } else if ($id != "none" && $class != "none") {
            self::$key = $class . "|" . $id;
            self::delete($object, self::$key, self::$filepath);
        }
    }

    static function updateData($object, $key_, $value) {
        self::update(self::$key, $key_, $value, self::$filepath);
    }

    public function getData($id) {
        $data = $this->getAllData();
        return $data[self::$key . "|" . $id];
    }

    public function getClass() {
        $classObj = [];
        $data = $this->getAllData();
        foreach ($data as $key => $value) {
            if (strtolower(explode('|', $key)[0])== get_class($this)) {
                $classObj[$key] = $value;
            }
        }
        return $classObj;
    }

    public function __destruct() {
        if (file_exists(self::$filepath)) {
            echo "**";
        }
    }
}
?>
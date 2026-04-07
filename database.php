<?php
// Protect dari redeclaration
if (!class_exists('Database')) {
    class Database {
        private $host = "localhost";
        private $user = "root";
        private $pass = "";
        private $db = "laundry_n25";
        public $conn;

        public function connect() {
            $this->conn = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
            return $this->conn;
        }
    }
}
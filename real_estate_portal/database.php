<?php

require_once 'config.php';

class Database {

    private $connection;

    public function connect() {

        if ($this->connection == null) {

            $this->connection = new mysqli(
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME
            );

            if ($this->connection->connect_error) {
                die("Connection Failed: " . $this->connection->connect_error);
            }
        }

        return $this->connection;
    }
}

?>
<?php
require_once "config/Database.php";

class Room
{
    private $conn;
    private $table = "rooms";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($room_name)
    {
        $query = "INSERT INTO " . $this->table . " (room_name) VALUES (:room_name)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':room_name', $room_name);
        return $stmt->execute();
    }

    public function update($id, $room_name)
    {
        $query = "UPDATE " . $this->table . " SET room_name = :room_name WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':room_name', $room_name);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
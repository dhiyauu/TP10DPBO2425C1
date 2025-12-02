<?php
require_once "config/Database.php";

class Item
{
    private $conn;
    private $table = "items";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT i.*, r.room_name, c.category_name
                  FROM items i
                  JOIN rooms r ON i.room_id = r.id
                  JOIN categories c ON i.category_id = c.id";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM items WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($item_name, $room_id, $category_id)
    {
        $query = "INSERT INTO items (item_name, room_id, category_id) 
                  VALUES (:item_name, :room_id, :category_id)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':item_name', $item_name);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->bindParam(':category_id', $category_id);

        return $stmt->execute();
    }

    public function update($id, $item_name, $room_id, $category_id)
    {
        $query = "UPDATE items SET 
                    item_name = :item_name,
                    room_id = :room_id,
                    category_id = :category_id
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':item_name', $item_name);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM items WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
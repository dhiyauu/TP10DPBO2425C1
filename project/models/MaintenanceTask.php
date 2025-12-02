<?php
require_once "config/Database.php";

class MaintenanceTask
{
    private $conn;
    private $table = "maintenance_tasks";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT mt.*, i.item_name
                  FROM maintenance_tasks mt
                  JOIN items i ON mt.item_id = i.id";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM maintenance_tasks WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($task_name, $item_id)
    {
        $query = "INSERT INTO maintenance_tasks (task_name, item_id) 
                  VALUES (:task_name, :item_id)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':task_name', $task_name);
        $stmt->bindParam(':item_id', $item_id);

        return $stmt->execute();
    }

    public function update($id, $task_name, $item_id)
    {
        $query = "UPDATE maintenance_tasks SET 
                    task_name = :task_name,
                    item_id = :item_id
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':task_name', $task_name);
        $stmt->bindParam(':item_id', $item_id);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM maintenance_tasks WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
<?php
require_once "config/Database.php";

class MaintenanceLog
{
    private $conn;
    private $table = "maintenance_logs";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT ml.*, mt.task_name 
                  FROM maintenance_logs ml
                  JOIN maintenance_tasks mt ON ml.task_id = mt.id";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM maintenance_logs WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($task_id, $date_done)
    {
        $query = "INSERT INTO maintenance_logs (task_id, date_done) 
                  VALUES (:task_id, :date_done)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':task_id', $task_id);
        $stmt->bindParam(':date_done', $date_done);

        return $stmt->execute();
    }

    public function update($id, $task_id, $date_done)
    {
        $query = "UPDATE maintenance_logs SET 
                    task_id = :task_id,
                    date_done = :date_done
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':task_id', $task_id);
        $stmt->bindParam(':date_done', $date_done);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM maintenance_logs WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
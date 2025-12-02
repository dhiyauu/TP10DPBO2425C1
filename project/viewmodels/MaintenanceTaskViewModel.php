<?php
require_once 'models/MaintenanceTask.php';

class MaintenanceTaskViewModel
{
    private $task;

    public function __construct()
    {
        $this->task = new MaintenanceTask();
    }

    public function getTaskList()
    {
        return $this->task->getAll();
    }

    public function getTaskById($id)
    {
        return $this->task->getById($id);
    }

    public function addTask($task_name, $item_id)
    {
        return $this->task->create($task_name, $item_id);
    }

    public function updateTask($id, $task_name, $item_id)
    {
        return $this->task->update($id, $task_name, $item_id);
    }

    public function deleteTask($id)
    {

        return $this->task->delete($id);
    }
}
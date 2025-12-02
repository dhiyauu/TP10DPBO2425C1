<?php
require_once 'models/MaintenanceLog.php';

class MaintenanceLogViewModel
{
    private $log;

    public function __construct()
    {
        $this->log = new MaintenanceLog();
    }

    public function getLogList()
    {
        return $this->log->getAll();
    }

    public function getLogById($id)
    {
        return $this->log->getById($id);
    }

    public function addLog($task_id, $date_done)
    {
        return $this->log->create($task_id, $date_done);
    }

    public function updateLog($id, $task_id, $date_done)
    {
        return $this->log->update($id, $task_id, $date_done);
    }

    public function deleteLog($id)
    {
        return $this->log->delete($id);
    }
}
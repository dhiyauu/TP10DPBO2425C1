<?php
require_once 'models/Room.php';

class RoomViewModel
{
    private $room;

    public function __construct()
    {
        $this->room = new Room();
    }

    public function getRoomList()
    {
        return $this->room->getAll();
    }

    public function getRoomById($id)
    {
        return $this->room->getById($id);
    }

    public function addRoom($room_name)
    {
        return $this->room->create($room_name);
    }

    public function updateRoom($id, $room_name)
    {
        return $this->room->update($id, $room_name);
    }

    public function deleteRoom($id)
    {
        return $this->room->delete($id);
    }
}
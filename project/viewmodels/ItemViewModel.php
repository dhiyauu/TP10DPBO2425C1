<?php
require_once 'models/Item.php';

class ItemViewModel
{
    private $item;

    public function __construct()
    {
        $this->item = new Item();
    }

    public function getItemList()
    {
        return $this->item->getAll();
    }

    public function getItemById($id)
    {
        return $this->item->getById($id);
    }

    public function addItem($item_name, $room_id, $category_id)
    {
        return $this->item->create($item_name, $room_id, $category_id);
    }

    public function updateItem($id, $item_name, $room_id, $category_id)
    {
        return $this->item->update($id, $item_name, $room_id, $category_id);
    }

    public function deleteItem($id)
    {
        return $this->item->delete($id);
    }
}
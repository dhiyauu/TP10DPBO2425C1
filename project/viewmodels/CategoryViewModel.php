<?php
require_once 'models/Category.php';

class CategoryViewModel
{
    private $category;

    public function __construct()
    {
        $this->category = new Category();
    }

    public function getCategoryList()
    {
        return $this->category->getAll();
    }

    public function getCategoryById($id)
    {
        return $this->category->getById($id);
    }

    public function addCategory($category_name)
    {
        return $this->category->create($category_name);
    }

    public function updateCategory($id, $category_name)
    {
        return $this->category->update($id, $category_name);
    }

    public function deleteCategory($id)
    {
        return $this->category->delete($id);
    }
}
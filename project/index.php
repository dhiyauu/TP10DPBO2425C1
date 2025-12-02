<?php
require_once 'viewmodels/RoomViewModel.php';
require_once 'viewmodels/CategoryViewModel.php';
require_once 'viewmodels/ItemViewModel.php';
require_once 'viewmodels/MaintenanceTaskViewModel.php';
require_once 'viewmodels/MaintenanceLogViewModel.php';

$entity = isset($_GET['entity']) ? $_GET['entity'] : 'rooms';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';


/* ============================
   ENTITY: ROOMS
============================= */
if ($entity === 'rooms') {
    $roomVM = new RoomViewModel();

    switch ($action) {

        case 'list':
            $roomList = $roomVM->getRoomList();
            require_once 'views/rooms_list.php';
            break;

        case 'add':
            require_once 'views/rooms_form.php';
            break;

        case 'edit':
            $id = $_GET['id'];
            $room = $roomVM->getRoomById($id);
            require_once 'views/rooms_form.php';
            break;

        case 'save':
            $room_name = $_POST['room_name'];
            $roomVM->addRoom($room_name);
            header('Location: index.php?entity=rooms&action=list');
            break;

        case 'update':
            $id = $_GET['id'];
            $room_name = $_POST['room_name'];
            $roomVM->updateRoom($id, $room_name);
            header('Location: index.php?entity=rooms&action=list');
            break;

        case 'delete':
            $id = $_GET['id'];
            $roomVM->deleteRoom($id);
            header('Location: index.php?entity=rooms&action=list');
            break;

        default:
            echo "Invalid action.";
            break;
    }


/* ============================
   ENTITY: CATEGORIES
============================= */
} elseif ($entity === 'categories') {

    $categoryVM = new CategoryViewModel();

    switch ($action) {

        case 'list':
            $categoryList = $categoryVM->getCategoryList();
            require_once 'views/categories_list.php';
            break;

        case 'add':
            require_once 'views/categories_form.php';
            break;

        case 'edit':
            $id = $_GET['id'];
            $category = $categoryVM->getCategoryById($id);
            require_once 'views/categories_form.php';
            break;

        case 'save':
            $category_name = $_POST['category_name'];
            $categoryVM->addCategory($category_name);
            header('Location: index.php?entity=categories&action=list');
            break;

        case 'update':
            $id = $_GET['id'];
            $category_name = $_POST['category_name'];
            $categoryVM->updateCategory($id, $category_name);
            header('Location: index.php?entity=categories&action=list');
            break;

        case 'delete':
            $id = $_GET['id'];
            $categoryVM->deleteCategory($id);
            header('Location: index.php?entity=categories&action=list');
            break;

        default:
            echo "Invalid action.";
            break;
    }


/* ============================
   ENTITY: ITEMS
============================= */
} elseif ($entity === 'items') {

    $itemVM = new ItemViewModel();
    $roomVM = new RoomViewModel();
    $categoryVM = new CategoryViewModel();

    switch ($action) {

        case 'list':
            $itemList = $itemVM->getItemList();
            require_once 'views/items_list.php';
            break;

        case 'add':
            $roomList = $roomVM->getRoomList();
            $categoryList = $categoryVM->getCategoryList();
            require_once 'views/items_form.php';
            break;

        case 'edit':
            $id = $_GET['id'];
            $item = $itemVM->getItemById($id);
            $roomList = $roomVM->getRoomList();
            $categoryList = $categoryVM->getCategoryList();
            require_once 'views/items_form.php';
            break;

        case 'save':
            $item_name = $_POST['item_name'];
            $room_id = $_POST['room_id'];
            $category_id = $_POST['category_id'];

            $itemVM->addItem($item_name, $room_id, $category_id);
            header('Location: index.php?entity=items&action=list');
            break;

        case 'update':
            $id = $_GET['id'];
            $item_name = $_POST['item_name'];
            $room_id = $_POST['room_id'];
            $category_id = $_POST['category_id'];

            $itemVM->updateItem($id, $item_name, $room_id, $category_id);
            header('Location: index.php?entity=items&action=list');
            break;

        case 'delete':
            $id = $_GET['id'];
            $itemVM->deleteItem($id);
            header('Location: index.php?entity=items&action=list');
            break;

        default:
            echo "Invalid action.";
            break;
    }



/* ============================
   ENTITY: MAINTENANCE TASKS
============================= */
} elseif ($entity === 'tasks') {

    $taskVM = new MaintenanceTaskViewModel();
    $itemVM = new ItemViewModel();

    switch ($action) {

        case 'list':
            $taskList = $taskVM->getTaskList();
            require_once 'views/maintenance_tasks_list.php';
            break;

        case 'add':
            $itemList = $itemVM->getItemList();
            require_once 'views/maintenance_tasks_form.php';
            break;

        case 'edit':
            $id = $_GET['id'];
            $task = $taskVM->getTaskById($id);
            $itemList = $itemVM->getItemList();
            require_once 'views/maintenance_tasks_form.php';
            break;

        case 'save':
            $task_name = $_POST['task_name'];
            $item_id = $_POST['item_id'];

            $taskVM->addTask($task_name, $item_id);
            header('Location: index.php?entity=tasks&action=list');
            break;

        case 'update':
            $id = $_GET['id'];
            $task_name = $_POST['task_name'];
            $item_id = $_POST['item_id'];

            $taskVM->updateTask($id, $task_name, $item_id);
            header('Location: index.php?entity=tasks&action=list');
            break;

        case 'delete':
            $id = $_GET['id'];
            $taskVM->deleteTask($id);
            header('Location: index.php?entity=tasks&action=list');
            break;

        default:
            echo "Invalid action.";
            break;
    }



/* ============================
   ENTITY: MAINTENANCE LOGS
============================= */
} elseif ($entity === 'logs') {

    $logVM = new MaintenanceLogViewModel();
    $taskVM = new MaintenanceTaskViewModel();

    switch ($action) {

        case 'list':
            $logList = $logVM->getLogList();
            require_once 'views/maintenance_logs_list.php';
            break;

        case 'add':
            $taskList = $taskVM->getTaskList();
            require_once 'views/maintenance_logs_form.php';
            break;

        case 'edit':
            $id = $_GET['id'];
            $log = $logVM->getLogById($id);
            $taskList = $taskVM->getTaskList();
            require_once 'views/maintenance_logs_form.php';
            break;

        case 'save':
            $task_id = $_POST['task_id'];
            $date_done = $_POST['date_done'];

            $logVM->addLog($task_id, $date_done);
            header('Location: index.php?entity=logs&action=list');
            break;

        case 'update':
            $id = $_GET['id'];
            $task_id = $_POST['task_id'];
            $date_done = $_POST['date_done'];

            $logVM->updateLog($id, $task_id, $date_done);
            header('Location: index.php?entity=logs&action=list');
            break;

        case 'delete':
            $id = $_GET['id'];
            $logVM->deleteLog($id);
            header('Location: index.php?entity=logs&action=list');
            break;

        default:
            echo "Invalid action.";
            break;
    }

} else {
    echo "Invalid entity.";
}
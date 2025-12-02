<?php require_once 'views/template/header.php'; ?>

<div style="
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    max-width: 1000px;
    margin: auto;
">

    <h2 style="margin-bottom: 10px;">
        <i class="fi fi-ss-task-checklist" style="margin-right:8px;"></i>
        Daftar Tugas Perawatan
    </h2>

    <a href="index.php?entity=tasks&action=add" 
       class="btn btn-primary"
       style="display: inline-block; margin-bottom: 15px;">
       <i class="fi fi-ss-add" style="margin-right:6px;"></i>
        Add Task
    </a>

    <table>
        <tr>
            <th>Task Name</th>
            <th>Item</th>
            <th style="text-align: center;">Actions</th>
        </tr>

        <?php foreach ($taskList as $task): ?>
            <tr>
                <td><?= htmlspecialchars($task['task_name']) ?></td>
                <td><?= htmlspecialchars($task['item_name']) ?></td>

                <td style="text-align: center;">
                    <a href="index.php?entity=tasks&action=edit&id=<?= $task['id'] ?>" 
                       class="btn btn-primary"
                       style="padding: 5px 10px; font-size: 13px;">
                        Edit
                    </a>

                    <a href="index.php?entity=tasks&action=delete&id=<?= $task['id'] ?>" 
                       class="btn btn-danger"
                       style="padding: 5px 10px; font-size: 13px; margin-left: 5px;"
                       onclick="return confirm('Delete this task?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

<?php require_once 'views/template/footer.php'; ?>
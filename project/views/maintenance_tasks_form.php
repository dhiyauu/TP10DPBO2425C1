<?php require_once 'views/template/header.php'; ?>

<div style="
    display: flex;
    justify-content: center;
    margin-top: 20px;
">

    <div style="
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        width: 430px;
    ">

        <h2 style="text-align: center; margin-bottom: 20px;">
            <?php echo isset($task) ? 'Edit Task' : 'Add Task'; ?>
        </h2>

        <form action="index.php?entity=tasks&action=<?php echo isset($task) ? 'update&id=' . $task['id'] : 'save'; ?>" 
              method="POST">

            <label>Task Name:</label>
            <input type="text" name="task_name"
                   value="<?php echo isset($task) ? $task['task_name'] : ''; ?>"
                   required>

            <label>Item:</label>
            <select name="item_id" required>
                <option value="">-- Select Item --</option>
                <?php foreach ($itemList as $item): ?>
                    <option value="<?= $item['id'] ?>"
                        <?= isset($task) && $task['item_id'] == $item['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['item_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" style="margin-top: 15px;">Save</button>
        </form>

    </div>

</div>

<?php require_once 'views/template/footer.php'; ?>
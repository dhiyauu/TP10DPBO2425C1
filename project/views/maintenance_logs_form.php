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
            <?php echo isset($log) ? 'Edit Log' : 'Add Log'; ?>
        </h2>

        <form action="index.php?entity=logs&action=<?php echo isset($log) ? 'update&id=' . $log['id'] : 'save'; ?>" 
              method="POST">

            <label>Task:</label>
            <select name="task_id" required>
                <option value="">-- Select Task --</option>
                <?php foreach ($taskList as $task): ?>
                    <option value="<?= $task['id'] ?>"
                        <?= isset($log) && $log['task_id'] == $task['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($task['task_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Date Done:</label>
            <input type="date" name="date_done"
                   value="<?php echo isset($log) ? $log['date_done'] : ''; ?>"
                   required>

            <button type="submit" style="margin-top: 15px;">Save</button>
        </form>

    </div>

</div>

<?php require_once 'views/template/footer.php'; ?>
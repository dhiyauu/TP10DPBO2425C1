<?php require_once 'views/template/header.php'; ?>

<div style="
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    max-width: 900px;
    margin: auto;
">

    <h2 style="margin-bottom: 10px;">
        <i class="ffi fi-ss-calendar" style="margin-right:8px;"></i>
        Daftar Log Perawatan
    </h2>

    <a href="index.php?entity=logs&action=add" 
       class="btn btn-primary"
       style="display: inline-block; margin-bottom: 15px;">
       <i class="fi fi-ss-add" style="margin-right:6px;"></i>
        Add Log
    </a>

    <table>
        <tr>
            <th>Task</th>
            <th>Date Done</th>
            <th style="text-align: center;">Actions</th>
        </tr>

        <?php foreach ($logList as $log): ?>
            <tr>
                <td><?= htmlspecialchars($log['task_name']) ?></td>
                <td><?= htmlspecialchars($log['date_done']) ?></td>

                <td style="text-align: center;">
                    <a href="index.php?entity=logs&action=edit&id=<?= $log['id'] ?>" 
                       class="btn btn-primary"
                       style="padding: 5px 10px; font-size: 13px;">
                        Edit
                    </a>

                    <a href="index.php?entity=logs&action=delete&id=<?= $log['id'] ?>" 
                       class="btn btn-danger"
                       style="padding: 5px 10px; font-size: 13px; margin-left: 5px;"
                       onclick="return confirm('Delete this log?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

<?php require_once 'views/template/footer.php'; ?>
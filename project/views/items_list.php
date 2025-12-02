<?php require_once 'views/template/header.php'; ?>

<div style="
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    max-width: 1100px;
    margin: auto;
">

    <h2 style="margin-bottom: 10px;">
        <i class="fi fi-ss-box" style="margin-right:8px;"></i>
        Daftar Barang
    </h2>

    <a href="index.php?entity=items&action=add" 
       class="btn btn-primary"
       style="display: inline-block; margin-bottom: 15px;">
       <i class="fi fi-ss-add" style="margin-right:6px;"></i>
        Add Item
    </a>

    <table>
        <tr>
            <th>Item Name</th>
            <th>Room</th>
            <th>Category</th>
            <th style="text-align: center;">Actions</th>
        </tr>

        <?php foreach ($itemList as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['item_name']) ?></td>
                <td><?= htmlspecialchars($item['room_name']) ?></td>
                <td><?= htmlspecialchars($item['category_name']) ?></td>

                <td style="text-align: center;">
                    <a href="index.php?entity=items&action=edit&id=<?= $item['id'] ?>" 
                       class="btn btn-primary"
                       style="padding: 5px 10px; font-size: 13px;">
                        Edit
                    </a>

                    <a href="index.php?entity=items&action=delete&id=<?= $item['id'] ?>" 
                       class="btn btn-danger"
                       style="padding: 5px 10px; font-size: 13px; margin-left: 5px;"
                       onclick="return confirm('Delete this item?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

<?php require_once 'views/template/footer.php'; ?>
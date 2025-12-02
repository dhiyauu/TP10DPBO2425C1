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
        width: 450px;
    ">

        <h2 style="text-align: center; margin-bottom: 20px;">
            <?php echo isset($item) ? 'Edit Item' : 'Add Item'; ?>
        </h2>

        <form action="index.php?entity=items&action=<?php echo isset($item) ? 'update&id=' . $item['id'] : 'save'; ?>" 
              method="POST">

            <label>Item Name:</label>
            <input type="text" name="item_name"
                   value="<?php echo isset($item) ? $item['item_name'] : ''; ?>"
                   required>

            <label>Room:</label>
            <select name="room_id" required>
                <option value="">-- Select Room --</option>
                <?php foreach ($roomList as $room): ?>
                    <option value="<?= $room['id'] ?>"
                        <?= isset($item) && $item['room_id'] == $room['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($room['room_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Category:</label>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categoryList as $category): ?>
                    <option value="<?= $category['id'] ?>"
                        <?= isset($item) && $item['category_id'] == $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" style="margin-top: 15px;">Save</button>
        </form>

    </div>

</div>

<?php require_once 'views/template/footer.php'; ?>
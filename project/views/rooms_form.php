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
        width: 420px;
    ">

        <h2 style="text-align: center; margin-bottom: 20px;">
            <?php echo isset($room) ? 'Edit Room' : 'Add Room'; ?>
        </h2>

        <form action="index.php?entity=rooms&action=<?php echo isset($room) ? 'update&id=' . $room['id'] : 'save'; ?>" 
              method="POST">

            <label>Room Name:</label>
            <input type="text" name="room_name" 
                   value="<?php echo isset($room) ? $room['room_name'] : ''; ?>" 
                   required>

            <button type="submit" style="margin-top: 15px;">Save</button>
        </form>

    </div>

</div>

<?php require_once 'views/template/footer.php'; ?>
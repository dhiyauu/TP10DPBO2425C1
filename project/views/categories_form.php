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
            <?php echo isset($category) ? 'Edit Category' : 'Add Category'; ?>
        </h2>

        <form action="index.php?entity=categories&action=<?php echo isset($category) ? 'update&id=' . $category['id'] : 'save'; ?>" 
              method="POST">

            <label>Category Name:</label>
            <input type="text" name="category_name"
                value="<?php echo isset($category) ? $category['category_name'] : ''; ?>"
                required>

            <button type="submit">Save</button>
        </form>

    </div>

</div>

<?php require_once 'views/template/footer.php'; ?>
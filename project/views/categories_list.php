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
        <i class="fi fi-ss-category-alt" style="margin-right:8px;"></i>
        Daftar Kategori
    </h2>

    <a href="index.php?entity=categories&action=add" 
       class="btn btn-primary"
       style="display: inline-block; margin-bottom: 15px;">
       <i class="fi fi-ss-add" style="margin-right:6px;"></i>
        Add Category
    </a>

    <table>
        <tr>
            <th style="width: 70%;">Category Name</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($categoryList as $category): ?>
            <tr>
                <td><?= htmlspecialchars($category['category_name']) ?></td>

                <td>
                    <a href="index.php?entity=categories&action=edit&id=<?= $category['id'] ?>" 
                       class="btn btn-primary"
                       style="padding: 5px 10px; font-size: 13px;">
                        Edit
                    </a>

                    <a href="index.php?entity=categories&action=delete&id=<?= $category['id'] ?>" 
                       class="btn btn-danger"
                       style="padding: 5px 10px; font-size: 13px;"
                       onclick="return confirm('Delete this category?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

<?php require_once 'views/template/footer.php'; ?>
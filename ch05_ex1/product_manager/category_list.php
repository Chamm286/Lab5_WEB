<?php include '../view/header.php'; ?>
<main>
    <h1>Category List</h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Delete</th>
            <th>Update</th>
        </tr>
        <?php foreach ($categories as $category) : ?>
        <tr>
            <td><?php echo $category['categoryName']; ?></td>
            <td>
                <form action="." method="post">
                    <input type="hidden" name="action" value="delete_category">
                    <input type="hidden" name="category_id" value="<?php echo $category['categoryID']; ?>">
                    <input type="submit" value="Delete">
                </form>
            </td>
            <td>
                <form action="." method="post">
                    <input type="hidden" name="action" value="update_category">
                    <input type="hidden" name="category_id" value="<?php echo $category['categoryID']; ?>">
                    <input type="text" name="name" value="<?php echo $category['categoryName']; ?>">
                    <input type="submit" value="Update">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Add Category</h2>
    <form action="." method="post">
        <input type="hidden" name="action" value="add_category">
        <input type="text" name="name">
        <input type="submit" value="Add">
    </form>
    <p><a href="index.php?action=list_products">List Products</a></p>
</main>
<?php include '../view/footer.php'; ?>

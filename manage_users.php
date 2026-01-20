<?php


if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    $sql_delete = "DELETE FROM customers WHERE id = $delete_id";
    mysqli_query($conn, $sql_delete);


}

$sql = "SELECT id, name, email FROM customers";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "<h4>Database Error: " . mysqli_error($conn) . "</h4>";
    exit();
}
?>


<div class="container">
    <h3 class="mb">Manage Users</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <a href="?page=manage_users&delete=<?= $user['id'] ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure you want to delete this user?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

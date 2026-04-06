
<?php
require_once "db_connection.php";
include "layout.php";

// ADD MEMBER
if (isset($_POST['add_member'])) {
    $stmt = $pdo->prepare("INSERT INTO Member (full_name, email, phone, address, date_joined)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        date('Y-m-d')
    ]);
}

$members = $pdo->query("SELECT * FROM Member")->fetchAll();
?>

<h1>Members</h1>

<form method="POST" class="mb-4">
    <div class="row">
        <div class="col"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
        <div class="col"><input type="email" name="email" class="form-control" placeholder="Email"></div>
        <div class="col"><input type="text" name="phone" class="form-control" placeholder="Phone"></div>
        <div class="col"><input type="text" name="address" class="form-control" placeholder="Address"></div>
        <div class="col">
            <button type="submit" name="add_member" class="btn btn-success">Add</button>
        </div>
    </div>
</form>

<table class="table table-bordered">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th>
    </tr>

    <?php foreach ($members as $m): ?>
    <tr>
        <td><?= $m['member_id'] ?></td>
        <td><?= $m['full_name'] ?></td>
        <td><?= $m['email'] ?></td>
        <td><?= $m['phone'] ?></td>
        <td><?= $m['date_joined'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include "layout_footer.php"; ?>


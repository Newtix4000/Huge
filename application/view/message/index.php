<?php
$users = array(
    array('id' => 1, 'name' => 'Alim', 'alter' => 19),
    array('id' => 2, 'name' => 'Mago', 'alter' => 18)
);
?>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Alter</th>
    </tr>
    <?php foreach ($users as $user) { ?>
        <tr>
            <td><?= $user['id']; ?></td>
            <td><?= $user['name']; ?></td>
            <td><?= $user['alter']; ?></td>
        </tr>
    <?php } ?>
</table>
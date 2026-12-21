<!-- jQuery and DataTables from CDN -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<div class="container">
    <h1>Userlist</h1>
    <div class="box">

        <h3>All users and groups</h3>
        <div>
            This list shows all users and their group. You can only look at it, you can not change anything here.
        </div>
        <br>
        <div>
            <table id="userlist" class="display">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>Activated ?</th>
                    <th>Group</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($this->users as $user) { ?>
                    <tr>
                        <td><?= $user->user_id; ?></td>
                        <td>
                            <?php if (isset($user->user_avatar_link)) { ?>
                                <img src="<?= $user->user_avatar_link; ?>" width="44" />
                            <?php } ?>
                        </td>
                        <td><?= $user->user_name; ?></td>
                        <td><?= ($user->user_active == 0 ? 'No' : 'Yes'); ?></td>
                        <td><?= $user->group_name; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // make the table a DataTable (search, sort, pages)
    $(document).ready(function () {
        $('#userlist').DataTable();
    });
</script>

<?php include 'connection.php';

if (isset($_POST['action']) && $_POST['action'] === 'show') {

    $stmt = $pdo->prepare("SELECT 
    u.user_id, u.user_name, u.user_email, u.user_phone, r.role_name as user_role
    FROM users u
    JOIN roles r on r.role_id = u.role_id");
    $stmt->execute();
    $supervisors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="table-responsive">
        <table id="supervisors_table" class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th style="width: 10px">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($supervisors as $supervisor){ ?>
                    <tr>
                        <td><?= htmlspecialchars($supervisor['user_id']) ?></td>
                        <td><?= htmlspecialchars($supervisor['user_name']) ?></td>
                        <td><?= htmlspecialchars($supervisor['user_email']) ?></td>
                        <td><?= htmlspecialchars($supervisor['user_phone']) ?></td>
                        <td><?= htmlspecialchars($supervisor['user_role']) ?></td>
                        <td style="white-space: nowrap;">
                            <button class="btn btn-icon btn-warning btn-sm open-modal edit-password" data-action="edit_password"
                                value="<?= htmlspecialchars($supervisor['user_id']) ?>">
                                <i class="fas fa-key"></i>
                            </button>
                            <button class="btn btn-icon btn-success btn-sm open-modal edit" data-action="add"
                                value="<?= htmlspecialchars($supervisor['user_id']) ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-icon btn-danger btn-sm delete" 
                            value="<?= htmlspecialchars($supervisor['user_id']) ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>

            </tbody>
        </table>
    </div>

<?php } ?>

<script>


</script>
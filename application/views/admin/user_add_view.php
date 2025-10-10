<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header("Content-Security-Policy: default-src 'self'; script-src 'self';");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<?php include 'admin_header_view.php'; ?>
<!--<!DOCTYPE html>-->
<!--<html>-->

<head>
    <!--  <meta charset="UTF-8">-->
    <!--  <title>Data User</title>-->

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <!-- Optional Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">


</head>
<div class="container mt-4 mb-2">
    <div class="card shadow" style="margin-left:80px; margin-right:80px">
        <div class="card-header text-primary">
            <h6>Tambah User</h6>
        </div>
        <div class="card-body m-3" style="font-size:14px">
            <form method="post" action="<?= site_url('admin/user/insert') ?>">
                <!-- <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"> -->
                <input type="hidden" name="id_user" id="id_user" value="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option value="user">User Balai</option>
                                <option value="admin">Admin Balai</option>
                                <!--<option value="administrator">Administrator Pusat</option>-->
                                <!--<option value="binamarga">Binamarga</option>-->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group" id="balai-group" style="display: none;">
                            <label>Balai</label>
                            <select name="balai" id="balai" class="form-control">
                                <option value="">-- Pilih Balai --</option>
                                <?php foreach ($balai_list as $b): ?>
                                    <option value="<?= $b->balai ?>" data-id_user="<?= $b->id_user ?>">
                                        <?= $b->balai ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                    <a href="<?= site_url('admin/user') ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const balaiGroup = document.getElementById('balai-group');
        const balaiSelect = document.getElementById('balai');
        const idUserInput = document.getElementById('id_user');

        function updateBalaiVisibility() {
            const selectedStatus = statusSelect.value;
            if (selectedStatus === 'user' || selectedStatus === 'admin') {
                balaiGroup.style.display = 'block';
            } else {
                balaiGroup.style.display = 'none';
                balaiSelect.value = '';
                idUserInput.value = '';
            }
        }

        statusSelect.addEventListener('change', updateBalaiVisibility);
        updateBalaiVisibility();

        balaiSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const idUser = selectedOption.getAttribute('data-id_user');
            idUserInput.value = idUser ?? '';
        });
    });
</script>

<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php'; ?>
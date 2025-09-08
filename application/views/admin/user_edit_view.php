<?php include 'admin_header_view.php';?>
<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
    <!--<title>Edit User</title>-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
<!--</head>-->
<!--<body class="p-4">-->
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-primary">
            <h6>Tambah User</h6>
        </div>
        <div class="card-body m-3" style="font-size:14px">
            <form method="post" action="<?= site_url('2025/user/update/'.$user->id) ?>">
                <input type="hidden" name="id_user" id="id_user" value="<?= $user->id_user ?>">
            
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" value="<?= $user->nama ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $user->email ?>">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option value="user" <?= $user->status == 'user' ? 'selected' : '' ?>>User Balai</option>
                                <option value="admin" <?= $user->status == 'admin' ? 'selected' : '' ?>>Admin Balai</option>
                                <option value="administrator" <?= $user->status == 'administrator' ? 'selected' : '' ?>>Administrator Pusat</option>
                                <option value="binamarga" <?= $user->status == 'binamarga' ? 'selected' : '' ?>>Binamarga</option>
                            </select>
                        </div>
            
                        <div class="form-group" id="balai-group" style="display: none;">
                            <label>Balai</label>
                            <select name="balai" id="balai" class="form-control">
                                <option value="">-- Pilih Balai --</option>
                                <?php foreach ($balai_list as $b): ?>
                                    <option value="<?= $b->balai ?>" data-id_user="<?= $b->id_user ?>"
                                        <?= $user->balai == $b->balai ? 'selected' : '' ?>>
                                        <?= $b->balai ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
            
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?= $user->username ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Password (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                    </div>
                </div>
            
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= site_url('2025/user') ?>" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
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
        balaiSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const idUser = selectedOption.getAttribute('data-id_user');
            idUserInput.value = idUser ?? '';
        });
    
        // Jalankan saat pertama kali buka halaman
        updateBalaiVisibility();
    });
</script>

<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php';?>
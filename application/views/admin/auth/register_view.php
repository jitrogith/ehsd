<!--<!DOCTYPE html>-->
<!--<html lang="id">-->
<!--<head>-->
<!--  <meta charset="UTF-8">-->
<!--  <title>Login eHSD</title>-->
<!--  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">-->
<!--</head>-->
<body class="bg-light">
  <div class="col d-flex justify-content-center">
    <div class="card shadow-sm">
      <div class="card-header text-center">Register eHSD</div>
      <div class="card-body px-5">
        <?php if ($this->session->flashdata('error')): ?>
          <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>
        <form method="post" action="<?= site_url('2025/auth/register_submit') ?>">
          <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-5">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary w-100 mb-4">Daftar</button>
        </form>
        <!--<a href="<?= site_url('2025/auth') ?>">Kembali ke Login</a>-->
      </div>
    </div>
  </div>
</body>
</html>

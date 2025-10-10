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
<!--<html lang="en">-->

<!--<head>-->

<!--<meta charset="utf-8">-->
<!--<meta http-equiv="X-UA-Compatible" content="IE=edge">-->
<!--<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">-->
<!--<meta name="description" content="">-->
<!--<meta name="author" content="">-->

<!--    <title>SB Admin 2 - Tables</title>-->

<!-- Custom fonts for this template -->
<link href="<?= base_url('') ?>sbadmin2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

<!-- Custom styles for this template -->
<link href="<?= base_url('') ?>sbadmin2/css/sb-admin-2.min.css" rel="stylesheet">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<div class="container mt-4 mb-2">
	<div class="card shadow mb-4" style="margin-left:80px; margin-right:80px">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Profile User</h6>
		</div>
		<div class="card-body">
			<div class="container p-0">
				<?php if ($this->session->flashdata('successprofile')): ?>
					<div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
				<?php elseif ($this->session->flashdata('errorprofile')): ?>
					<div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
				<?php endif; ?>

				<div class="card rounded-4 p-4 mb-4 border-secondary">
					<div class="row mb-3">
						<div class="col-md-5">
							<label class="form-label">Nama</label>
							<input type="text" class="form-control" value="<?= htmlspecialchars($user->nama, ENT_QUOTES, 'UTF-8') ?>" readonly>
						</div>
						<div class="col-md-7">
							<label class="form-label">Username</label>
							<input type="text" class="form-control" value="<?= htmlspecialchars($user->username, ENT_QUOTES, 'UTF-8') ?>" readonly>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-md-5">
							<label class="form-label">Balai</label>
							<input type="text" class="form-control" value="<?= htmlspecialchars($user->balai, ENT_QUOTES, 'UTF-8') ?>" readonly>
						</div>
						<div class="col-md-4">
							<label class="form-label">Email</label>
							<input type="text" class="form-control" value="<?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?>" readonly>
						</div>
						<div class="col-md-3">
							<label class="form-label">Status</label>
							<input type="text" class="form-control" value="<?= htmlspecialchars($user->status, ENT_QUOTES, 'UTF-8') ?>" readonly>
						</div>
					</div>
				</div>

				<h6 class="mb-3 text-primary pt-3 font-weight-bold" style="font-size:16px">Ubah Password</h6>
				<div class="card rounded-4 p-4 border-secondary">
					<form id="passwordForm" method="post" action="<?= base_url('admin/profile/update_password') ?>">
						<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
						<div class="mb-3">
							<label class="form-label">Password Lama</label>
							<input type="password" name="old_password" class="form-control" required>
						</div>
						<div class="mb-3">
							<label class="form-label">Password Baru</label>
							<input type="password" name="new_password" class="form-control" required minlength="6">
						</div>
						<button type="button" id="submitPassword" class="btn btn-primary">Simpan</button>
					</form>
				</div>
			</div>
		</div>

	</div>


</div>

<!-- Bootstrap core JavaScript-->
<script src="<?= base_url('') ?>sbadmin2/vendor/jquery/jquery.min.js"></script>
<script src="<?= base_url('') ?>sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('') ?>sbadmin2/vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('') ?>sbadmin2/js/sb-admin-2.min.js"></script>

<script>
	document.getElementById('submitPassword').addEventListener('click', function(e) {
		const form = document.getElementById('passwordForm');

		Swal.fire({
			title: 'Konfirmasi Ubah Password',
			text: 'Apakah Anda yakin ingin mengubah password?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Ya, ubah!',
			cancelButtonText: 'Batal'
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			}
		});
	});
</script>

<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php'; ?>
<?php include 'admin_header_view.php';?>
<!--<!DOCTYPE html>-->
<!--<html lang="id">-->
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
<!--<body>-->
  <div class="container mt-4 mb-2">
    <div class="card shadow" style="margin-left:80px; margin-right:80px">
      <div class="card-header text-primary">
        <h6>Aktivasi Tahun</h6>
      </div>
      <div class="card-body mx-3 mb-3">
		<!-- 
        <?php if ($this->session->flashdata('message')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('message') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
            <?php $this->session->unset_userdata('message'); ?>
        <?php endif; ?>
        -->
            <form method="post" action="<?= base_url('admin/tahun/update_status') ?>">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <!--<th style="width: 80px; text-align:center;">No</th>-->
                                <th style="width: 150px; text-align:center;">Tahun</th>
                                <th style="width: 150px; text-align:center;">Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($tahun as $t): ?>
                                <tr>
                                    <!--<td class="text-center"><?= $no++; ?></td>-->
                                    <td style="text-align:center;"><?= $t->tahun ?></td>
                                    <td class="text-center">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" 
                                                   id="tahun<?= $t->tahun ?>" 
                                                   name="tahun[]" 
                                                   value="<?= $t->tahun ?>"
                                                   <?= ($t->status == 'aktif' ? 'checked' : '') ?>>
                                            <label class="custom-control-label" for="tahun<?= $t->tahun ?>"></label>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
					<button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
      </div>
    </div>
  </div>


<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php';?>
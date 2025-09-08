</div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; eHSD Binamarga 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Logout</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Klik "Logout" untuk keluar dari Admin, atau "Cancel" jika masih tetap akses di halaman Admin.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="<?= base_url('') ?>auth/logout">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <!--<script src="<?= base_url('') ?>sbadmin2/vendor/jquery/jquery.min.js"></script>-->
    <script src="<?= base_url('') ?>sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url('') ?>sbadmin2/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url('') ?>sbadmin2/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <!--<script src="<?= base_url('') ?>sbadmin2/vendor/chart.js/Chart.min.js"></script>-->

    <!-- Page level custom scripts -->
    <script src="<?= base_url('') ?>sbadmin2/js/demo/chart-area-demo.js"></script>
    <script src="<?= base_url('') ?>sbadmin2/js/demo/chart-pie-demo.js"></script>
    <script src="<?= base_url('') ?>sbadmin2/js/demo/chart-bar-demo.js"></script>
    
    <!-- html2canvas library -->
      <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    
      <script>
        document.getElementById("screenshotBtn").addEventListener("click", function () {
          html2canvas(document.body).then(function (canvas) {
            // Konversi canvas ke data URL (base64 PNG)
            const imageData = canvas.toDataURL("image/png");
    
            // Buat elemen link untuk download
            const link = document.createElement("a");
            link.href = imageData;
            link.download = "ss-dashboard-eHSD.png";
    
            // Simulasikan klik link
            link.click();
          });
        });
      </script>
      
    <script>
        
        document.addEventListener("DOMContentLoaded", function() {
          const currentUrl = window.location.href;
          
          // Cek saat pertama kali halaman dimuat
            if (sidebar.classList.contains("toggled")) {
                logo.setAttribute("src", logoCollapsed);
            }
        
          // Cek semua .collapse-item
          document.querySelectorAll('.collapse-item').forEach(function(link) {
            if (currentUrl === link.href) {
              // Tambahkan class 'active' ke link yang cocok
              link.classList.add('active');
        
              // Buka parent collapse-nya
              const collapseContainer = link.closest('.collapse');
              if (collapseContainer) {
                collapseContainer.classList.add('show');
        
                // Update tombol menu: hilangkan collapsed
                const toggleBtn = document.querySelector('[data-target="#' + collapseContainer.id + '"]');
                if (toggleBtn) {
                  toggleBtn.classList.remove('collapsed');
                  toggleBtn.setAttribute('aria-expanded', 'true');
                }
              }
            }
          });
        });
        </script>
        
    <!--Untuk ganti logo saat klik sidebarToggle-->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggleButton = document.getElementById('sidebarToggle');
        const logo = document.getElementById('sidebar-logo');
        const sidebar = document.querySelector("body #accordionSidebar");
    
        // Path ke logo
        const logoDefault = "<?= base_url() ?>assets/pic/logo-bm.png";
        const logoCollapsed = "<?= base_url() ?>assets/pic/logo-pu.jpg";
    
        if (toggleButton && logo && sidebar) {
            toggleButton.addEventListener('click', function () {
                // Delay sejenak agar toggle class selesai
                setTimeout(function () {
                    if (sidebar.classList.contains("toggled")) {
                        logo.setAttribute("src", logoCollapsed);
                    } else {
                        logo.setAttribute("src", logoDefault);
                    }
                }, 100); // Delay 100ms agar class toggled sudah berubah
            });
        }
    });
    </script>




</body>

</html>
            </div> <!-- /#page-content-wrapper -->
        </div> <!-- /#wrapper -->
  
        <!-- ajax data -->
        <script src="<?=base_url('asset/vendor/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
        <script src="<?=base_url('asset/dashboard/ajax-dashboard.js')?>"></script>
        <!-- Menu Toggle Script -->
        <script>
            $("#menu-toggle").click(function(e) {
                e.preventDefault();
                $("#wrapper").toggleClass("toggled");
            });
        </script>

        <!-- Custom scripts for all pages-->
        <script src="<?=base_url('asset/js/sb-admin-2.min.js')?>"></script>

        <!-- Page level plugins -->
        <script src="<?=base_url('asset/vendor/chart.js/Chart.min.js')?>"></script>
    </body>
</html>
            </div> <!-- /#page-content-wrapper -->
        </div> <!-- /#wrapper -->
  
        <!-- ajax data -->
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

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>

    </body>
</html>
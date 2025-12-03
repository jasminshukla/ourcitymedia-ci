<!-- footer start-->
<footer class="footer">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12 footer-copyright text-center">
        <p class="mb-0">Copyright <?= date('Y'); ?> © Our City | Developed & Maintained by, Techicom.  </p>
      </div>
    </div>
  </div>
  <input type="hidden" id="usertype" value="<?= $this->session->userdata('usertype'); ?>">
</footer>
        <!-- <script async="" defer="" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDGCQvcXUsXwCdYArPXo72dLZ31WS3WQRw&amp;callback=initMap"></script> -->
      </div>
    </div>
    <script src="<?= base_url('assets/js/countrystatecity.js');?>"></script>
    <!-- latest jquery-->
    <script src="<?= base_url('assets/js/jquery-3.5.1.min.js');?>"></script>
    <!-- Bootstrap js-->
    <script src="<?= base_url('assets/js/bootstrap/bootstrap.bundle.min.js');?>"></script>
    <!-- feather icon js-->
    <script src="<?= base_url('assets/js/icons/feather-icon/feather.min.js');?>"></script>
    <script src="<?= base_url('assets/js/icons/feather-icon/feather-icon.js');?>"></script>
    <!-- scrollbar js-->
    <script src="<?= base_url('assets/js/scrollbar/simplebar.js');?>"></script>
    <script src="<?= base_url('assets/js/scrollbar/custom.js');?>"></script>
    <!-- Sidebar jquery-->
    <script src="<?= base_url('assets/js/config.js');?>"></script>
    <!-- Plugins JS start-->
    <script src="<?= base_url('assets/js/sidebar-menu.js');?>"></script>
    <script src="<?= base_url('assets/js/chart/chartist/chartist.js');?>"></script>
    <script src="<?= base_url('assets/js/chart/chartist/chartist-plugin-tooltip.js');?>"></script>
    <!-- <script src="<?= base_url('assets/js/chart/apex-chart/apex-chart.js');?>"></script> -->
    <script src="<?= base_url('assets/js/chart/apex-chart/stock-prices.js');?>"></script>
    <script src="<?= base_url('assets/js/prism/prism.min.js');?>"></script>
    <script src="<?= base_url('assets/js/clipboard/clipboard.min.js');?>"></script>
    <script src="<?= base_url('assets/js/counter/jquery.waypoints.min.js');?>"></script>
    <script src="<?= base_url('assets/js/counter/jquery.counterup.min.js');?>"></script>
    <script src="<?= base_url('assets/js/counter/counter-custom.js');?>"></script>
    <script src="<?= base_url('assets/js/custom-card/custom-card.js');?>"></script>
    <script src="<?= base_url('assets/js/owlcarousel/owl.carousel.js');?>"></script>
    
    <script src="<?= base_url('assets/js/custom.js');?>"></script>
    <script src="<?= base_url('assets/js/select2/select2.full.min.js');?>"></script>
    <script src="<?= base_url('assets/js/select2/select2-custom.js');?>"></script>
    <!-- <script src="<?= base_url('assets/js/dashboard/dashboard_2.js');?>"></script> -->
    <script src="<?= base_url('assets/js/tooltip-init.js');?>"></script>
    <!-- <script src="<?= base_url('assets/js/datatable/datatables/datatable.custom.js');?>"></script> -->
    <script src="<?= base_url('assets/js/datatable/datatables/jquery.dataTables.min.js');?>"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="<?= base_url('assets/js/script.js');?>"></script>
    <!-- <script src="<?= base_url('assets/js/theme-customizer/customizer.js');?>"></script> -->
    <script type="text/javascript" src="<?= base_url('assets/plugins/jq-toast/jquery.toast.js') ?>"></script>
    <script>
      // Set the options that I want
      toastr.options = {
        "closeButton": true,
        "newestOnTop": false,
        "progressBar": true,
        // "positionClass": "toast-bottom-center",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
      }
    </script>
    <script src="https://cdn.ckeditor.com/ckeditor5/35.3.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
        .create( document.querySelector( '#editor2' ) )
        .then( editor => {
          UpdateEditor = editor;
                console.log( editor );
        } )
        .catch( error => {
                // console.error( error );
        } );
        ClassicEditor
        .create( document.querySelector( '#editor' ) )
        .then( editor => {
          ClassicEditor = editor;
                console.log( editor );
        } )
        .catch( error => {
                // console.error( error );
        } );
//         $('button[type=submit]').click(function() {
//     $(this).attr('disabled', 'disabled');
//     $(this).html('<i class="fa fa-circle-o-notch fa-spin"></i> Saving...');
//     $('form#add-staff-form').submit();
//     // $(this).parents('form').submit()
//     // $(this).parents('form').submit();
//     // $('#add-staff-form').submit();
    
// });
function disableButton(){
  $('button[type=submit]').attr('disabled', 'disabled');
  $('button[type=submit]').html('<i class="fa fa-circle-o-notch fa-spin"></i> Saving...');
}
function enableButton(){
  $('button[type=submit]').removeAttr('disabled');
  $('button[type=submit]').html('Save');
}
    </script>
    
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <!-- login js-->
    
    <!-- Plugin used-->
  </body>
</html>

    <!--====== FOOTER PART START ======-->

    <div class="footer-copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="copyright-item d-block d-md-flex justify-content-between align-items-center">
                        <p>© Copyright <?= date('Y'); ?> Our City, Developed & Maintained by, Techicom.</p>
                        <ul>
                            <li><a href="<?= base_url();?>">Home</a></li>
                            <?php if($term_condition['is_hidden'] == 0){ ?>
                            <li><a href="<?= base_url('terms-conditions');?>">Terms & Conditions</a></li>
                            <?php } if($privacy_policy['is_hidden'] == 0){ ?>
                            <li><a href="<?= base_url('privacy-policy');?>">Privacy & Policy</a></li>
                            <?php } ?>
                            <li><a href="<?= base_url('contact-us');?>">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--====== FOOTER PART ENDS ======-->

    <!--====== GO TO TOP PART START ======-->

    <div class="go-top-area">
        <div class="go-top-wrap">
            <div class="go-top-btn-wrap">
                <div class="go-top go-top-btn">
                    <i class="fa fa-angle-double-up"></i>
                    <i class="fa fa-angle-double-up"></i>
                </div>
            </div>
        </div>
    </div>

    <!--====== GO TO TOP PART ENDS ======-->








    <!--====== PART START ======-->

    <section class="">
        <div class="container">
            <div class="row">
                <div class="col-lg-">

                </div>
            </div>
        </div>
    </section>

    <!--====== PART ENDS ======-->


    <!--====== jquery js ======-->
    <script src="<?= base_url('website_assets/js/vendor/modernizr-3.6.0.min.js');?>"></script>
     <script type="text/javascript" src="<?= base_url('website_assets/js/vendor/jquery-1.12.4.min.js');?>"></script> 


    <!--====== Bootstrap js ======-->
    <script src="<?= base_url('website_assets/js/bootstrap.min.js');?>"></script>
    <script src="<?= base_url('website_assets/js/popper.min.js');?>"></script>

    <!--====== Slick js ======-->
    <script src="<?= base_url('website_assets/js/slick.min.js');?>"></script>

    <!--====== nice select js ======-->
    <script src="<?= base_url('website_assets/js/jquery.nice-select.min.js');?>"></script>

    <!--====== stellarnav js ======-->
    <script src="<?= base_url('website_assets/js/stellarnav.min.js');?>"></script>

    <!--====== circle progress js ======-->
    <script src="<?= base_url('website_assets/js/circle-progress.min.js');?>"></script>

    <!--====== Magnific Popup js ======-->
    <script src="<?= base_url('website_assets/js/jquery.magnific-popup.min.js');?>"></script>

    <!--====== Main js ======-->
    <script src="<?= base_url('website_assets/js/main.js');?>"></script>
    <script src="<?= base_url('assets/js/countrystatecity.js');?>"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.14/dist/sweetalert2.all.min.js"></script>
    <!-- <script src="<?= base_url('assets/js/custom.js');?>"></script> -->
<script>
    function setCitySession(city_id)
    {
        $.ajax({
            url: "<?= base_url('Website/setCitySession'); ?>",
            method: "POST",
            data: {
                city_id:city_id
            },
            success:function(res){
                location.reload();
            }
        });        
    }
    function removeCitySession(city_id)
    {
        $.ajax({
            url: "<?= base_url('Website/removeCitySession'); ?>",
            method: "POST",
            data: {
                city_id:city_id
            },
            success:function(res){
                location.reload();
            }
        });        
    }
    function removeCityLanguageSession()
    {
        $.ajax({
            url: "<?= base_url('Website/removeCityLanguageSession'); ?>",
            method: "POST",
            data: '',
            success:function(res){
                location.reload();
            }
        });        
    }
    function setLanguageSession(language_id)
    {
        $.ajax({
            url: "<?= base_url('Website/setLanguageSession'); ?>",
            method: "POST",
            data: {
                language_id:language_id
            },
            success:function(res){
                location.reload();
            }
        });        
    }
    function removeLanguageSession(language_id)
    {
        $.ajax({
            url: "<?= base_url('Website/removeLanguageSession'); ?>",
            method: "POST",
            data: {
                language_id:language_id
            },
            success:function(res){
                location.reload();
            }
        });        
    }
</script>
<script>
    $(document).ready(function(){
        
        $('#recentNewsModal').modal('toggle'); 
        // setLanguageSession(4);
        $("img").each( function () {
            var element = $(this);
            $.ajax({
                url:$(this).attr('src'),
                type:'get',
                async: false,
                error:function(response){
                
                    var replace_src = "<?= base_url('assets/images/noimage.png') ?>";
                    // Again check the default image
                    $.ajax({
                        url: replace_src,
                        type:'get',
                        async: false,
                        success: function(){
                            $(element).attr('src', replace_src);
                        },
                        error:function(response){
                            $(element).hide();
                        }
                    });
                }
            });
        });
    });
    function logoutConfirmation(){
        Swal.fire({
            text : 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: 'rgba(0, 0, 0, 0.7)',
            confirmButtonText: 'Yes',
            cancelButtonText: "No",
            dangerMode: true,
        }).then((result) => {
            if (result.isConfirmed) {
                logout();
            }else{
                
            }
            
        })
    }
    function logout(){
        $.ajax({
            url: "<?= base_url('Website/logout'); ?>",
            method: "POST",
            data: '',
            success:function(res){
                location.reload();
            }
        });    
    }
    function deleteAccountConfirmation(){
        Swal.fire({
            text : 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: 'rgba(0, 0, 0, 0.7)',
            confirmButtonText: 'Yes',
            cancelButtonText: "No",
            dangerMode: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $('#accountDeleteReasonModal').modal('toggle'); 
                // deleteAccount();
            }else{
                
            }
            
        })
    }
$("#delete-account-form").submit(function(e){
  e.preventDefault();
  disableButton();

  var formData = new FormData(this);
  formData.append('user_id', '<?= $this->session->userdata('user_id'); ?>');
  $.ajax({
        url: "<?= base_url('api/login/deleteUser'); ?>",
        method: "POST",
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success:function(res){
            window.location.href = '<?= base_url(); ?>';
        }
    }); 
});
function disableButton(){
  $('button[type=submit]').attr('disabled', 'disabled');
  $('button[type=submit]').html('<i class="fa fa-circle-o-notch fa-spin"></i> Please wait...');
}
function enableButton(){
  $('button[type=submit]').removeAttr('disabled');
  $('button[type=submit]').html('Submit');
}
</script>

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
</body>

</html>

<!-- footer start-->
<footer class="footer">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 footer-copyright text-center">
                <p class="mb-0">Copyright 2021 © RECRM | Developed & Maintained by, Techicom.  </p>
              </div>
            </div>
          </div>
        </footer>
        <link rel="stylesheet" href="https://harvesthq.github.io/chosen/chosen.css">

<script src="//harvesthq.github.io/chosen/chosen.jquery.js" ></script>
 
<script>
window.WDS_Chosen_Multiple_Dropdown = {};
( function( window, $, that ) {

	// Constructor.
	that.init = function() {
		that.cache();

		if ( that.meetsRequirements ) {
			that.bindEvents();
		}
	};

	// Cache all the things.
	that.cache = function() {
		that.$c = {
			window: $(window),
			theDropdown: $( '.dropdown' ),
		};
	};

	// Combine all events.
	that.bindEvents = function() {
		that.$c.window.on( 'load', that.applyChosen );
	};

	// Do we meet the requirements?
	that.meetsRequirements = function() {
		return that.$c.theDropdown.length;
	};

	// Apply the Chosen.js library to a dropdown.
	// https://harvesthq.github.io/chosen/options.html
	that.applyChosen = function() {
		that.$c.theDropdown.chosen({
			inherit_select_classes: true,
			width: '300px',
		});
	};

	// Engage!
	$( that.init );

})( window, jQuery, window.WDS_Chosen_Multiple_Dropdown );


          var map;
          function initMap() {
            map = new google.maps.Map(
              document.getElementById('map'),
              {center: new google.maps.LatLng(-33.91700, 151.233), zoom: 18});
          
            var iconBase =
              '<?= base_url('assets/images/dashboard-2/');?>';
          
            var icons = {
              userbig: {
                icon: iconBase + '1.png'
              },
              library: {
                icon: iconBase + '3.png'
              },
              info: {
                icon: iconBase + '2.png'
              }
            };
          
            var features = [
              {
                position: new google.maps.LatLng(-33.91752, 151.23270),
                type: 'info'
              }, {
                position: new google.maps.LatLng(-33.91700, 151.23280),
                type: 'userbig'
              },  {
                position: new google.maps.LatLng(-33.91727341958453, 151.23348314155578),
                type: 'library'
              }
            ];
          
            // Create markers.
            for (var i = 0; i < features.length; i++) {
              var marker = new google.maps.Marker({
                position: features[i].position,
                icon: icons[features[i].type].icon,
                map: map
              });
            };
          }
        </script>
        <script async="" defer="" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDGCQvcXUsXwCdYArPXo72dLZ31WS3WQRw&amp;callback=initMap"></script>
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
    <script src="<?= base_url('assets/js/chart/apex-chart/apex-chart.js');?>"></script>
    <script src="<?= base_url('assets/js/chart/apex-chart/stock-prices.js');?>"></script>
    <script src="<?= base_url('assets/js/prism/prism.min.js');?>"></script>
    <script src="<?= base_url('assets/js/clipboard/clipboard.min.js');?>"></script>
    <script src="<?= base_url('assets/js/counter/jquery.waypoints.min.js');?>"></script>
    <script src="<?= base_url('assets/js/counter/jquery.counterup.min.js');?>"></script>
    <script src="<?= base_url('assets/js/counter/counter-custom.js');?>"></script>
    <script src="<?= base_url('assets/js/custom-card/custom-card.js');?>"></script>
    <script src="<?= base_url('assets/js/owlcarousel/owl.carousel.js');?>"></script>
    <script src="<?= base_url('assets/js/dashboard/dashboard_2.js');?>"></script>
    <script src="<?= base_url('assets/js/tooltip-init.js');?>"></script>
    <!-- <script src="<?= base_url('assets/js/datatable/datatables/datatable.custom.js');?>"></script> -->
    <script src="<?= base_url('assets/js/datatable/datatables/jquery.dataTables.min.js');?>"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="<?= base_url('assets/js/script.js');?>"></script>
    <script src="<?= base_url('assets/js/theme-customizer/customizer.js');?>"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/35.3.0/classic/ckeditor.js"></script>
    
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/additional-methods.min.js"></script>
    <script>
        ClassicEditor
        .create( document.querySelector( '#editor' ) )
        .then( editor => {
          ClassicEditor = editor;
                console.log( editor );
        } )
        .catch( error => {
                console.error( error );
        } );
    </script>
    <!-- login js-->
    
    <!-- Plugin used-->
  </body>
</html>
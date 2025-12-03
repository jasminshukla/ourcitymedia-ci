
<div class="modal-dialog modal-lg" role="document">
     
     <div class="modal-content">
       <div class="modal-header">
         <h5 class="modal-title" id="exampleModalLabel">Edit News</h5>
         <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
       </div>
       <div class="modal-body">
       <form class="form-bookmark" id="edit-news-form">
                     <div class="row g-2">
                       <div class="mt-0 col-md-12">
                         <p id="error"></p>
                       </div>
                      <div class="mb-3 mt-0 col-md-6">
                           <label for="foo_select" >Category</label><br>
                   <select id="foo_select" class="dropdown" name="category_id[]"  multiple data-placeholder="Click to select an option...">
                     <option value="">Select</option>
                                       <?php foreach($categories as $category){ ?>
                                       <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                                       <?php } ?>
                                     </select>
                       </div>
                       <div class="mb-3 mt-0 col-md-6">
                         <label for="bm-title">Language</label>
                         <select name="language_id" class="form-control">
                           <option value="">Select</option>
                           <?php foreach($languages as $language){ ?>
                           <option value="<?= $language['id']; ?>" <?= ($data['language_id'] == $language['id']) ? "selected" : ""; ?>><?= $language['name']; ?></option>
                           <?php } ?>
                         </select>
                       </div>
                       <div class="mb-3 mt-0 col-md-6">
                         <label for="bm-title">City</label>
                         <select name="city_id" class="form-control">
                           <option value="">Select</option>
                           <?php foreach($cities as $city){ ?>
                           <option value="<?= $city['id']; ?>" <?= ($data['city_id'] == $city['id']) ? "selected" : ""; ?>><?= $city['name']; ?></option>
                           <?php } ?>
                         </select>
                       </div>
                       <div class="mb-3 mt-0 col-md-6">
                         <label for="bm-title">Title</label>
                         <input class="form-control" name="title" type="text" required="" value="<?= $data['title']; ?>">
                       </div>
                       <div class="mb-3 mt-0 col-md-12">
                           <label for="bm-title">Media type</label>
                         <select name="media_type" class="form-control" id="mediatype" onchange="mediaType();">
                           <option value="">Select</option>
                           <option value="image">Image</option>
                         <option value="video">Video</option>
                         </select>
                         <br>
                         <input class="form-control" name="media_url" type="file" required="" id="imagefile" value="<?= $data['media'] ?>">
                         <input class="form-control" name="media_url" type="text" required="" id="videofile" value="<?= $data['media'] ?>">
                         <?php if(!empty($data['media'])) { ?>
                             <img src="<?= base_url('assets/uploads/'.$data['media'].'');?>" alt="<?= $data['media']; ?>" height="50">
                         <?php } ?> 
                       </div>
                       <div class="mb-3 mt-0 col-md-12">
                         <label for="bm-title">Description</label>
                         <textarea class="form-control" name="description" id="editor"><?= $data['description']; ?></textarea>
                       </div>
                     </div>
                     <input class="form-control" name="id" type="hidden" value="<?= $data['id']; ?>">
                     <button class="btn btn-secondary" type="submit">Save</button>
                     <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                   </form>
       </div>
     </div>
   </div>
   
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
    <link rel="stylesheet" href="https://harvesthq.github.io/chosen/chosen.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.5.1/chosen.min.css">
   
   
   <script src="https://code.jquery.com/jquery-2.2.4.min.js" ></script>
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
   
    ClassicEditor
           .create( document.querySelector( '#editor' ) )
           .then( editor => {
             ClassicEditor = editor;
                   console.log( editor );
           } )
           .catch( error => {
                   console.error( error );
           } );
       
     $("#edit-news-form").submit(function(e){
     e.preventDefault();
     $.ajax({
         url: "<?php echo base_url('news/updateNews'); ?>",
         method: "POST",
         data:  new FormData(this),
         cache: false,
         contentType: false,
         processData: false,
         success:function(res){
           $('#editNewsModal').modal('toggle'); 
           $('#tb').html(res);
         }
     });
   });
   $('#editNewsModal').modal({
           backdrop: 'static',
           keyboard: false
    })
   </script>
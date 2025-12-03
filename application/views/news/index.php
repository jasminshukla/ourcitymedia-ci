
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>News</h3>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header">
                  <div class="row">
                  <div class="col-sm-6">
                    <h5>News</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                  <!-- <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#importModal" data-bs-original-title="Import Excel"><i class="fa fa-arrow-up"></i> Import Excel</button> -->
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addNews()"><i class="fa fa-plus"></i> Add News</button>
                    <!-- <button class="btn btn-success rounded mt-3" type="button" data-bs-toggle="modal" data-bs-target="#importGujaratiModal" data-bs-original-title="Import Excel"><i class="fa fa-arrow-up"></i> Import Gujarati Excel</button> -->
                   </div>
                 </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive" id="tb">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="addNewsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add News</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-news-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      	<label for="foo_select" >Category</label><br>
                          <select class="js-example-placeholder-multiple col-sm-12" name="category_id[]" multiple="multiple" required>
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
                        <option value="<?= $language['id']; ?>"><?= $language['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
                      <select name="city_id" class="form-control">
                        <option value="">Select</option>
                        <option value="0">All</option>
                        <?php foreach($cities as $city){ ?>
                        <option value="<?= $city['id']; ?>"><?= $city['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Title</label>
                      <input class="form-control" name="title" type="text" required="">
                    </div>
                    <?php if($this->session->userdata('usertype') !== 'author'){ ?>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Author</label>
                      <select name="author_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($authors as $author){ ?>
                        <option value="<?= $author['id']; ?>"><?= $author['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <?php } ?>
                    <div class="mb-3 mt-0 col-md-12">
                        
                      
                      <label for="bm-title">Media type <span id="img-size"></span></label>
                      <select name="media_type" class="form-control" id="mediatype" onchange="mediaType();" required>
                        <option value="">Select</option>
                        <option value="image">Image</option>
                      <option value="video">Video</option>
                      </select>
                      <br>
                      <span>(700x500)</span>
                      <input class="form-control" name="media_url" type="file" required="" id="imagefile">
                      <br>
                      <input class="form-control" name="videofile" type="text" required="" id="videofile" placeholder="Enter video url">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Is Breaking News? <span class="text-danger">*</span></label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="is_breaking" value="1" required> Yes
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="is_breaking" value="0"> No
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control editor" id="editor"></textarea>
                    </div>
                  </div>
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade modal-bookmark" id="editNewsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                          <!-- <select id="foo_select" class="dropdown mulcat" name="e_category_id[]"  multiple data-placeholder="Click to select an option...">
                            <option value="">Select</option>
                                <?php foreach($categories as $category){ ?>
                                <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                                <?php } ?>
                          </select> -->
                          <select class="js-example-placeholder-multiple col-sm-12" name="e_category_id[]" multiple="multiple" required>
                            <?php foreach($categories as $category){ ?>
                            <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                            <?php } ?>
                          </select>
                              </div>
                              <div class="mb-3 mt-0 col-md-6">
                                <label for="bm-title">Language</label>
                                <select name="e_language_id" class="form-control" id="language_id">
                                  <option value="">Select</option>
                                  <?php foreach($languages as $language){ ?>
                                  <option value="<?= $language['id']; ?>"><?= $language['name']; ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                              <div class="mb-3 mt-0 col-md-6">
                                <label for="bm-title">City</label>
                                <select name="e_city_id" class="form-control" id="city_id">
                                  <option value="">Select</option>
                                  <option value="0">All</option>
                                  <?php foreach($cities as $city){ ?>
                                  <option value="<?= $city['id']; ?>"><?= $city['name']; ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                              <div class="mb-3 mt-0 col-md-6">
                                <label for="bm-title">Title</label>
                                <input class="form-control" name="e_title" type="text" id="etitle" required="" >
                              </div>
                              <?php if($this->session->userdata('usertype') !== 'author'){ ?>
                              <div class="mb-3 mt-0 col-md-12">
                                <label for="bm-title">Author</label>
                                <select name="author_id" id="author_id" class="form-control">
                                  <option value="">Select</option>
                                  <?php foreach($authors as $author){ ?>
                                  <option value="<?= $author['id']; ?>"><?= $author['name']; ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                              <?php } ?>
                              <div class="mb-3 mt-0 col-md-12">
                                  <label for="bm-title">Media type <span id="e-img-size"></span></label>
                                <select name="e_media_type" class="form-control" id="e_mediatype" onchange="mediaType();" required>
                                  <option value="">Select</option>
                                  <option value="image">Image</option>
                                <option value="video">Video</option>
                                </select>
                                <br>
                                <span>(700x500)</span>
                                <input class="form-control" name="e_media_url" type="file" id="e_imagefile"><br>
                                <img id="imageview" height="70" style="margin-top:20px">
                                
                                <input class="form-control" name="e_videofile" type="text" required="" id="e_videofile">
                              </div>
                              <div class="mb-3 mt-0 col-md-12">
                                <label class="col col-form-label">Is Breaking News? <span class="text-danger">*</span></label>
                                <div class="col-lg-12">
                                  <div class="element-type grp-btns" data-bs-toggle="buttons">
                                    <label class="btn btn-light">
                                      <input type="radio" name="e_is_breaking" value="1" required> Yes
                                    </label>
                                    <label class="btn btn-light">
                                      <input type="radio" name="e_is_breaking" value="0"> No
                                    </label>
                                  </div>
                                </div>
                              </div>
                              <div class="mb-3 mt-0 col-md-12">
                                <label for="bm-title">Description</label>
                                <textarea class="form-control editor" name="e_description" id="editor2" ></textarea>
                              </div>
                            </div>
                            <input class="form-control" name="id" id="eid" type="hidden" >
                            <button class="btn btn-secondary" type="submit">Save</button>
                            <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                          </form>
              </div>
            </div>
          </div>
        </div>
        <!-- End Edit Modal -->


    
<input type="hidden" class="imagefile-flag" value="1">
<input type="hidden" class="e-imagefile-flag" value="1">
<!-- Import Modal -->
<div class="modal fade modal-bookmark" id="importModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Import Excel</h5>
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="form-bookmark" id="import-form">
          <div class="row g-2">
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Select excel file</label>
              <input class="form-control" name="file" id="file" type="file"required="" accept=".xls, .xlsx">
            </div>
          </div>
          <button class="btn btn-secondary import-btn" type="submit">Import</button>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Import Guajarati Modal -->
<div class="modal fade modal-bookmark" id="importGujaratiModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Import Excel</h5>
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="form-bookmark" id="import-gujarati-form">
          <div class="row g-2">
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Select excel file</label>
              <input class="form-control" name="file" id="file" type="file"required="" accept=".xls, .xlsx">
            </div>
          </div>
          <button class="btn btn-secondary import-gujarati-btn" type="submit">Import</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>

function addNews()
{
    $("#addNewsModal").on("shown.bs.modal", function () { 
      $(".js-example-placeholder-multiple").select2({
        dropdownParent: $('#addNewsModal'),
        placeholder: "Select Category"
              });
    $('.js-example-placeholder-multiple').val('').trigger('change');
  }).modal('show');
}
  function mediaType()
  {
    if($('#mediatype').val() == "image"){
        //  $("#img-size").html(' (700x500)');
         $("#imagefile").css('display','block');
         $("#videofile").css('display','none');
        //  $('#videofile').removeAttr('required');
         $("#videofile").attr("required", false);
         $("#imagefile").attr("required", true);
        //  $('#imagefile').attr('required');
    }else{
      $("#img-size").html('');
          $("#videofile").css('display','block');
        //  $("#imagefile").css('display','none');
        //  $('#imagefile').removeAttr('required');
         $("#imagefile").attr("required", false);
         $("#videofile").attr("required", true);
    }
    if($('#e_mediatype').val() == "image"){
        //  $("#e-img-size").html(' (700x500)');
        //  $("#e_imagefile").css('display','block');
         $("#e_videofile").css('display','none');
         $("#e_videofile").attr("required", false);
         $("#e_imagefile").attr("required", true);
        //  $("#imageview").css('display','block');
    }else{
         $("#e-img-size").html('');
         $("#e_videofile").css('display','block');
        //  $("#e_imagefile").css('display','none');         
         $("#e_imagefile").attr("required", false);
         $("#e_videofile").attr("required", true);
        //  $("#imageview").css('display','none');
    }
  }

  
$(document).ready(function(){
  $('#addNewsModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    // $("#imagefile").css('display','none');
    $("#videofile").css('display','none');
    
    viewNews();

});
function viewNews(page=null){
  if(page!==null){
    var page_no = page;
  }else{
    var page_no = 1;
  }
  $("#tb").html('<div class="text-center"><img src="loader.gif"></div>');
  $.ajax({
      url: "<?= base_url('news/viewNews'); ?>",
      method: "POST",
      data: {
        'page':page_no
      },
      success:function(res){
          $('#tb').html(res);
      }
  });
}
$("#add-news-form").submit(function(e){
  e.preventDefault();
  if(checkImageSize() == false){
      return false;
     }
  disableButton();
  // if($('#mediatype').val() == 'image'){
  //     if($('.imagefile-flag').val() == '1'){
  //     toastr.error('Image dimension should be 700x500');
  //     return false;
  //    }
  // }
  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  formData.append('is_breaking', $("input[name='is_breaking']:checked").val());
  $.ajax({
      url: "<?php echo base_url('News/addNews'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#addNewsModal').modal('toggle'); 
        $('#add-news-form')[0].reset();
        ClassicEditor.setData('');
        viewNews();
      }
  });
});
function editNews(id)
{
  $.ajax({
      url: "<?= base_url('news/editNews'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
        $("#editNewsModal").on("shown.bs.modal", function () { 
              $(".js-example-placeholder-multiple").select2({
                dropdownParent: $('#editNewsModal'),
                placeholder: "Select Category"
                      });
          }).modal('show');
          
        var categoryArr = [];
        var cids = res.category.split(",");
        for (var i in cids){
          categoryArr.push(cids[i]); 
        }
        $('.js-example-placeholder-multiple').val(categoryArr).trigger('change');
      $("#eid").val(res.eid);
      $(".ck-editor__editable").val(res.description);
      $("#etitle").val(res.title);
      $("#city_id option[value='"+res.city+"']").attr("selected", "selected");
      $("#language_id option[value='"+res.language+"']").attr("selected", "selected");
      $('#author_id').val(res.author_id);
      $("#e_mediatype option[value='"+res.media_type+"']").attr("selected", "selected");
      if(res.media_type == "image"){
        //  $("#e_imagefile").css('display','block');
        //  $("#imageview").css('display','block');
         $("#imageview").attr("src", ""+res.media+"");
         $("#imageview").val(res.media);
         $("#e_videofile").css('display','none');
         $('#e_videofile').removeAttr('required');
         $('#e_imagefile').attr('required');
         $("#e_videofile").val('');
    }else{
          $("#e_videofile").css('display','block');
        //  $("#e_imagefile").css('display','none');
         $('#e_imagefile').removeAttr('required');
         $('#e_videofile').attr('required');
         $("#e_videofile").val(res.media);
        //  $("#imageview").css('display','none');
         $("#imageview").attr("src", "");
         $("#imageview").val('');
    }
      UpdateEditor.setData(''+res.description+'');
      $("input[name=e_is_breaking][value=" + res.is_breaking + "]").prop('checked', true);
      }
  });
};
$("#edit-news-form").submit(function(e){
     e.preventDefault();
     if(checkEditImageSize()== false){
      return false;
     }
     
     disableButton();
  //    if($('#e_mediatype').val() == 'image'){
  //     if($('.e-imagefile-flag').val() == '1'){
  //     toastr.error('Image dimension should be 700x500');
  //     return false;
  //    }
  // }
     
    var formData = new FormData(this);
    formData.append('description', UpdateEditor.getData());
  formData.append('is_breaking', $("input[name='e_is_breaking']:checked").val());
     $.ajax({
         url: "<?php echo base_url('news/updateNews'); ?>",
         method: "POST",
         data:  formData,
         cache: false,
         contentType: false,
         processData: false,
         success:function(res){
          enableButton();
           $('#editNewsModal').modal('toggle'); 
           viewNews();
         }
     });
   });
//    var _URL = window.URL || window.webkitURL;
// $("#imagefile").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==700 || this.height!==500 )
//             {
//               $('.imagefile-flag').val('1');
//               toastr.error('Image dimension should be 700x500');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//                     $('.imagefile-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });
// $("#e_imagefile").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==700 || this.height!==500 )
//             {
//               $('.e-imagefile-flag').val('1');
//               toastr.error('Image dimension should be 700x500');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//                     $('.e-imagefile-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });
$('#imagefile').bind('change', function() {
  checkImageSize();
 
});
function checkImageSize(){
  var sizeInKB = $('#imagefile').get(0).files[0].size/1024; //Normally files are in bytes but for KB divide by 1024 and so on
  if(sizeInKB > 500){
      toastr.error('Max upload size is 500kb');
      return false;
  }
}
$('#e_imagefile').bind('change', function() {
  checkEditImageSize();
 
});
function checkEditImageSize(){
  if($('#e_imagefile').val()){
    var sizeInKB = $('#e_imagefile').get(0).files[0].size/1024; //Normally files are in bytes but for KB divide by 1024 and so on
    if(sizeInKB > 500){
        toastr.error('Max upload size is 500kb');
        return false;
    }
  }else{
    return true;
  }

}
$("#import-form").submit(function(e){
    e.preventDefault();
    $(".import-btn").attr("disabled",true);       
    $(".import-btn").html('<i class="fa fa-circle-o-notch fa-spin"></i> Please wait...');
    $.ajax({
        url: "<?php echo base_url('news/importVadodaraNews'); ?>",
        method: "POST",
        data: new FormData(this),
        contentType:false,
        cache:false,
        processData:false,
        success:function(res){
          $(".import-btn").attr("disabled",false);       
          $(".import-btn").html('Import');
          $('#importModal').modal('toggle'); 
          $('#file').val('');
          viewNews();
          toastr.success("Imported Successfully");
        }
    });
  });

  $("#import-gujarati-form").submit(function(e){
    e.preventDefault();
    $(".import-gujarati-btn").attr("disabled",true);       
    $(".import-gujarati-btn").html('<i class="fa fa-circle-o-notch fa-spin"></i> Please wait...');
    $.ajax({
        url: "<?php echo base_url('news/importGujaratiNews'); ?>",
        method: "POST",
        data: new FormData(this),
        contentType:false,
        cache:false,
        processData:false,
        success:function(res){
          $(".import-gujarati-btn").attr("disabled",false);       
          $(".import-gujarati-btn").html('Import');
          $('#importGujaratiModal').modal('toggle'); 
          $('#file').val('');
          viewNews();
          toastr.success("Imported Successfully");
        }
    });
  });
</script>
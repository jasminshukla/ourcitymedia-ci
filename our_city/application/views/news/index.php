        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>News</h3>
                </div>
                <!-- <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       <i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Bootstrap Border Table</li>
                  </ol>
                </div> -->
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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addNewsModal" data-bs-original-title="Add News"><i class="fa fa-plus"></i> Add News</button>
                    <button id="delete_all" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i> Delete Selected</button>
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
                        <option value="<?= $language['id']; ?>"><?= $language['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
                      <select name="city_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($cities as $city){ ?>
                        <option value="<?= $city['id']; ?>"><?= $city['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Title</label>
                      <input class="form-control" name="title" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                        
                      
                      <label for="bm-title">Media type</label>
                      <select name="media_type" class="form-control" id="mediatype" onchange="mediaType();">
                        <option value="">Select</option>
                        <option value="image">Image</option>
                      <option value="video">Video</option>
                      </select>
                      <br>
                      <input class="form-control" name="media_url" type="file" required="" id="imagefile">
                      <input class="form-control" name="media_url" type="text" required="" id="videofile">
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

        <!-- Modal -->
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
            		<select id="foo_select" class="dropdown mulcat" name="category_id[]"  multiple data-placeholder="Click to select an option...">
            		  <option value="">Select</option>
                                    <?php foreach($categories as $category){ ?>
                                    <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                                    <?php } ?>
                                  </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Language</label>
                      <select name="language_id" class="form-control" id="language_id">
                        <option value="">Select</option>
                        <?php foreach($languages as $language){ ?>
                        <option value="<?= $language['id']; ?>" <?= ($data['language_id'] == $language['id']) ? "selected" : ""; ?>><?= $language['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
                      <select name="city_id" class="form-control" id="city_id">
                        <option value="">Select</option>
                        <?php foreach($cities as $city){ ?>
                        <option value="<?= $city['id']; ?>" <?= ($data['city_id'] == $city['id']) ? "selected" : ""; ?>><?= $city['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Title</label>
                      <input class="form-control" name="title" type="text" id="etitle" required="" >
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
                      <textarea class="form-control editor" name="description" id="editor2" ><?= $data['description']; ?></textarea>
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

 <script src="https://cdn.ckeditor.com/ckeditor5/35.3.0/classic/ckeditor.js"></script>
 <script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>

    <script>
        ClassicEditor
        .create( document.querySelector( '#editor2' ) )
        .then( editor => {
          ClassicEditor = editor;
                console.log( editor );
        } )
        .catch( error => {
                console.error( error );
        } );
          ClassicEditor
        .create( document.querySelector( '#editor' ) )
        .then( editor => {
          ClassicEditor = editor;
                console.log( editor );
        } )
        .catch( error => {
                console.error( error );
        } );
      


  function mediaType()
  {
    if($('#mediatype').val() == "image"){
         $("#imagefile").css('display','block');
         $("#videofile").css('display','none');
         $('#videofile').removeAttr('required');
         $('#imagefile').attr('required');
    }else{
          $("#videofile").css('display','block');
         $("#imagefile").css('display','none');
         $('#imagefile').removeAttr('required');
         $('#videofile').attr('required');
    }
  }
$(document).ready(function(){
    $("#imagefile").css('display','none');
    $("#videofile").css('display','none');
    
    
  $.ajax({
      url: "<?= base_url('news/viewNews'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-news-form").submit(function(e){
  e.preventDefault();
  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('News/addNews'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#addNewsModal').modal('toggle'); 
        $('#add-news-form')[0].reset();
        $('#tb').html(res);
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
      $("#eid").val(res.eid);

      $("#etitle").val(res.title);
      $("#city_id option[value='"+res.city+"']").attr("selected", "selected");
    $("#language_id option[value='1']").attr("selected", "selected");
    $("#mulcat option[value='"+res.category+"']").attr("selected", "selected");
       CKEDITOR.instances['editor2'].setData('<p>k</p>');

    //   $("#editNewsModal #eid").val(res.eid);
    //   $("#editNewsModal #eid").val(res.eid);
    //   $("#editNewsModal #eid").val(res.eid);
    //   $("#editNewsModal #eid").val(res.eid);
      }
  });
};
function deleteNews(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('news/deleteNews'); ?>",
        method: "POST",
        data: {
            id:id
        },
        success:function(res){
          $('#tb').html(res);
        }
    });
  }
};

</script>
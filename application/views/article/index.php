<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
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
                    <h5><?= $title; ?></h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addArticle()"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addArticleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Article</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-article-form">
                  <div class="row g-2">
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
                      <label for="bm-title">Author</label>
                      <select name="author_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($authors as $author){ ?>
                        <option value="<?= $author['id']; ?>"><?= $author['name']; ?></option>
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
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon (1500x800)</label>
                      <input class="form-control" name="icon" id="icon" type="file" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" id="editor"></textarea>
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
         <div class="modal fade modal-bookmark" id="editArticleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
              
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Article</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="edit-article-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Language</label>
                      <select name="language_id" class="form-control" id="language_id">
                        <option value="">Select</option>
                        <?php foreach($languages as $language){ ?>
                        <option value="<?= $language['id']; ?>"><?= $language['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Author</label>
                      <select name="author_id" id="author_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($authors as $author){ ?>
                        <option value="<?= $author['id']; ?>"><?= $author['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
                      <select name="city_id" class="form-control" id="city_id">
                        <option value="">Select</option>
                        <option value="0">All</option>
                        <?php foreach($cities as $city){ ?>
                        <option value="<?= $city['id']; ?>"><?= $city['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Title</label>
                      <input class="form-control" name="title" type="text" id="etitle" required="" >
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon(1500x800)</label>
                      <input class="form-control" name="icon" id="e_icon" type="file">
                      <img id="iconview" height="70" style="margin-top:20px">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control editor" name="description" id="editor2" ></textarea>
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
 
<script>
  function addArticle()
  {
      $("#addArticleModal").modal('show');
  }

$(document).ready(function(){
  $('#addArticleModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('article/viewArticle'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-article-form").submit(function(e){
  e.preventDefault();
  disableButton();

  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('article/addArticle'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#addArticleModal').modal('toggle'); 
        $('#add-article-form')[0].reset();
        $('#tb').html(res);
        ClassicEditor.setData('');
      }
  });
});
function editArticle(id)
{
  $.ajax({
      url: "<?= base_url('article/editArticle'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
        $("#editArticleModal").modal('show');
      $("#eid").val(res.id);
      $("#etitle").val(res.title);
      $("#city_id").val(res.city_id);
      $("#language_id").val(res.language_id);
      $("#author_id").val(res.author_id);
      UpdateEditor.setData(''+res.description+'');
      $("#iconview").attr("src", ""+res.icon+"");
         $("#iconview").val(res.icon);
      }
  });
};
$("#edit-article-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
  formData.append('description', UpdateEditor.getData());
  $.ajax({
      url: "<?php echo base_url('article/updateArticle'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#editArticleModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>
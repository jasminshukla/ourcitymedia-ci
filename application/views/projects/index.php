        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Projects</h3>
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
                        <h5>Projects</h5>
                      </div>
                      <div class="col-sm-6 text-right">
                        <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addProjectModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
                        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
                        <button id="delete_all" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i> Delete Selected</button>
                        <?php } ?>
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
        <div class="modal fade modal-bookmark" id="addProjectModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Project</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-project-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Name</label>
                      <input class="form-control" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label>Description</label>
                      <textarea class="form-control" id="description" required=""></textarea>
                    </div>
                    <div class="form-group row">
                      <label class="col col-form-label">Disabled</label>
                      <div class="col-lg-9">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="is_disabled" value="1"> yes
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="is_disabled" value="0"> no
                          </label>
                        </div>
                      </div>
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
        <div class="modal fade modal-bookmark" id="editProjectModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('project/viewProject'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-project-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('project/addProject'); ?>",
      method: "POST",
      data: {
          name:$('#name').val(),
          description:$('#description').val(),
          is_disabled:$("input[name='is_disabled']:checked").val()
      },
      success:function(res){
        $('#addProjectModal').modal('toggle'); 
        $('#add-project-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editProject(id)
{
  $.ajax({
      url: "<?php echo base_url('project/editProject'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editProjectModal').html(res); 
        $('#editProjectModal').modal('toggle'); 
      }
  });
};
function deleteProject(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('project/deleteProject'); ?>",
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

        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Membership</h3>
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
                    <h5>Membership</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addMembershipModal" data-bs-original-title="Add Membership"><i class="fa fa-plus"></i> Add Membership</button>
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
        <div class="modal fade modal-bookmark" id="addMembershipModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Membership</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-Membership-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Package Name</label>
                      <input class="form-control" id="package_name" type="text" name="package_name">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Package Price</label>
                      <input class="form-control" id="package_price" type="text" name="package_price">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Duration</label>
                      <input class="form-control" id="duration" type="time" name="duration">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Package Description</label>
                      <input class="form-control" id="package_description" type="text" name="package_description" >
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
        <div class="modal fade modal-bookmark" id="editMembershipModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/additional-methods.min.js"></script>
  
<script>

$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('Membership/viewMembership'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});


if ($("#add-Membership-form").length > 0) {
    $("#add-Membership-form").validate({
      
    rules: {
            package_name: {
                 required: true,
            },
            package_price: {
                 required: true,
            },
        duration: {
                 required: true,
            },
             package_description: {
                 required: true,
            },
    },
   
    messages: {
        package_name: {
        required: "Please enter Package name",
      },
      package_price: {
        required: "Please select Package Price",
      },
        duration: {
        required: "Please select Duration",
      },
      package_description: {
        required: "Please select Package description",
      },
    
    },
    submitHandler: function(form) {
    $.ajax({
      url: "<?php echo base_url('Membership/addMembership'); ?>",
      method: "POST",
      data: {
          
          package_name:$('#package_name').val(),
          package_price:$('#package_price').val(),
          duration:$('#duration').val(),
          package_description:$('#package_description').val(),
      },
      success:function(res){
        $('#addMembershipModal').modal('toggle'); 
        $('#add-Membership-form')[0].reset();
        $('#tb').html(res);
      }
  });
    }
  })
}

$("#add-Membership-form").submit(function(e){
  e.preventDefault();
  if ($('#package_name').val().indexOf("bhai") >= 0 || $('#package_name').val().indexOf("ben") >= 0){
    $('#package_name').focus();
    $('#error').html('<span class="text-danger">"bhai" and "ben" words are restricted!!</span>');
    return false;
  }
  $.ajax({
      url: "<?php echo base_url('Membership/addMembership'); ?>",
      method: "POST",
      data: {
          
          package_name:$('#package_name').val(),
          package_price:$('#package_price').val(),
          duration:$('#duration').val(),
          package_description:$('#package_description').val(),
      },
      success:function(res){
        $('#addMembershipModal').modal('toggle'); 
        $('#add-Membership-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
$("#firstname").on("keyup", function(){
   var text = $("#firstname").val();
   if(text.includes("bhai")){
     $("#firstname").val().replace("Phone", "");
    }
 });
function editMembership(id)
{
  $.ajax({
      url: "<?= base_url('Membership/editMembership'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editMembershipModal').html(res); 
        $('#editMembershipModal').modal('toggle'); 
      }
  });
};
function deleteMembership(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('Membership/deleteMembership'); ?>",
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
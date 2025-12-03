<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th>
          <div class="checkbox-fade fade-in-primary d-">
              <label>
                  <input type="checkbox" value="" id="checkedAll" class="">
              </label>
          </div>
      </th>
      <th scope="col">S.No.</th>
      <th scope="col">Package Name</th>
      <th scope="col">Package Price</th>
      <th scope="col">Description</th>
      <th scope="col">Date</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $i=1; 
    foreach($list as $val) { 
        ?>
    <tr>
      <td>
          <div class="checkbox-fade fade-in-primary d-">
              <label>
                  <input type="checkbox" name="pro[]" value="<?= $val['id'] ?>" class="delete_checkbox checkSingle" id="multiple_delete<?=  $val['id']; ?>">
              </label>
          </div>
      </td> 
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['package_name']; ?></td>
      <td><?= $val['package_price']; ?></td>
      <td><?= $val['package_description']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
                  <a href="membership-detail/<?= $val['id']; ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  

        <a href="javascript:void(0)" class="btn btn-info btn-sm" onclick="editMembership(<?= $val['id']; ?>)">Edit</a>
        
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
       <?php if($val['is_suspended'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="suspend(<?= $val['id']; ?>)">Enable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="unsuspend(<?= $val['id']; ?>)">Disable</a>
        <?php } ?>
        <?php } ?>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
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
//multiple delete
$("#checkedAll").change(function() {
    if (this.checked) {
        $(".checkSingle").each(function() {
          $(this).closest('tr').addClass('removeRow');
          this.checked=true;
        });
    } else {
        $(".checkSingle").each(function() {
            this.checked=false;
        });
    }
});
$('.delete_checkbox').click(function(){
    if($(this).is(':checked'))
    {
    $(this).closest('tr').addClass('removeRow');
    }
    else
    {
    $(this).closest('tr').removeClass('removeRow');
    }
});
$('#delete_all').click(function(){
    var checkbox = $('.delete_checkbox:checked');
    var table = 'users';
        if(checkbox.length > 0)
        {
          if (confirm('Are you sure?') == true) {
            var checkbox_value = [];
            $(checkbox).each(function(){
                checkbox_value.push($(this).val());
            });
            $.ajax({
                url:"<?= base_url('dashboard/multipleDel'); ?>",
                method:"POST",
                data:{checkbox_value:checkbox_value,table:table},
                success:function(res)
                {
                  $('.removeRow').fadeOut(1500);
                }
            })
          }
        }
        else
        {
        alert('Select atleast one record');
        }
})
function suspend(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('membership/suspend'); ?>",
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
function unsuspend(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('membership/unsuspend'); ?>",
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
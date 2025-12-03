<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
    if($('#usertype').val() == 'staff')
    {
        $('.edit-btn').remove();
        // $('.add-btn').remove();
    }
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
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
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['package_name']; ?></td>
      <td>₹ <?= $val['package_price']; ?></td>
      <td><?= $val['package_description']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="membership-detail/<?= $val['id']; ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  

        <a href="javascript:void(0)" class="btn btn-info btn-sm edit-btn" onclick="editMembership(<?= $val['id']; ?>)">Edit</a>
        
       <?php if($val['is_disable'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="suspend(<?= $val['id']; ?>)">Disable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="unsuspend(<?= $val['id']; ?>)">Enable</a>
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
}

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
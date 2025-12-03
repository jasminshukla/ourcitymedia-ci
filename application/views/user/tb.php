<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Fullname</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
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
      <td><?= $val['fullname']; ?></td>
      <td><?= $val['emailid']; ?></td>
      <td><?= $val['mobile']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
                  <a href="user-detail/<?= $val['id']; ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  

        <a href="javascript:void(0)" class="btn btn-info btn-sm" onclick="editUser(<?= $val['id']; ?>)">Edit</a>
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
       <?php if($val['is_suspended'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="suspend(<?= $val['id']; ?>)">Suspend</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="unsuspend(<?= $val['id']; ?>)">Unsuspend</a>
        <?php } ?>
        <?php } ?>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
function suspend(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('User/suspend'); ?>",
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
        url: "<?= base_url('User/unsuspend'); ?>",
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
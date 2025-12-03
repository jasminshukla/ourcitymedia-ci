<script>
    $(document).ready(function() {
        $('#mytable').DataTable({
          dom: 'Bfrtip',          
          order: [],
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
        ]});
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
      <th scope="col">Ticket Id</th>
      <th scope="col">Username</th>
      <th scope="col">Subject</th>
      <th scope="col">Problem</th>
      <th scope="col">Category</th>
      <th scope="col">Status</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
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
      <td><?= $val['ticket_id']; ?></td>
      <td><?= $val['fullname']; ?></td>
      <td><?= $val['subject']; ?></td>
      <td><?= read_more_less($val['problem'],20,$val['id']); ?></td>
      <td><?= $val['category']; ?></td>
      <td>
        <?php if($val['status'] == '1'){ echo 'Open';} else if($val['status'] == '0'){ echo 'Close';} else if($val['status'] == '2'){ echo 'In progress';} ?>
      </td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="<?= base_url('manage-support-ticket-chat/'.$val['id'].'') ?>" class="btn btn-success btn-sm" target="_blank">View</a>
         <!-- <?php if($val['is_disable'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="suspend(<?= $val['id']; ?>)">Disable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="unsuspend(<?= $val['id']; ?>)">Enable</a>
        <?php } ?> -->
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
        url: "<?= base_url('Master/suspendNewsCity'); ?>",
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
        url: "<?= base_url('Master/unsuspendNewsCity'); ?>",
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
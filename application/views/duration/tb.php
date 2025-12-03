<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
        $('#mytable').DataTable({
          dom: 'Bfrtip',
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3]}, },
        ]});
      }else{
        $('#mytable').DataTable();
      }
        if($('#usertype').val() == 'staff')
        {
            $('.edit-btn').remove();
            $('.add-btn').remove();
        }
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead No.</th>
      <th scope="col">Duration</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['name']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm edit-btn edit-btn" onclick="editDuration(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editDurationModal">Edit</a>
        <?php if($val['is_disable'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Disable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Enable</a>
        <?php } ?>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
function changeStatus(id,type)
{
  if (confirm('Are you sure?') == true) {
    var table = 'duration';
    var column = 'is_disable';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'duration'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $("#tb").load("<?= base_url('subscription/viewDuration/') ?>")
            toastr.success(res.msg);
          }
          else
          {          
            toastr.error(res.msg);
          }
        }
    });
  }
};
</script>
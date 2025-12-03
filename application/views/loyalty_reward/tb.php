<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
    $('#mytable').DataTable({
          dom: 'Bfrtip',
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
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
      <th scope="col">Lead.No.</th>
      <th scope="col">User Name</th>
      <th scope="col">User Email</th>
      <th scope="col">Reward point</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['fullname']; ?></td>
      <td><?= $val['emailid']; ?></td>
      <td><?= $val['reward_point']; ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Name</th>
      <th scope="col">Mobile</th>
      <th scope="col">Reason</th>
      <th scope="col">Date</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $i=1; 
    foreach($list as $val) { 
        ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['name']; ?></td>
      <td><?= $val['mobile']; ?></td>
      <td><?= $val['reason']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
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
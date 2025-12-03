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
      <th scope="col">Email</th>
      <th scope="col">Subject</th>
      <th scope="col">Comments</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; 
    foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['name']; ?></td>
      <td><?= $val['email']; ?></td>
      <td><?= $val['subject']; ?></td>
      <td><?= $val['comment']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <?php if($val['is_hidden'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="hide(<?= $val['id']; ?>)">Hide</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="unhide(<?= $val['id']; ?>)">Unhide</a>
        <?php } ?>  
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
  function hide(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('Site/hideContact'); ?>",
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
function unhide(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('Site/unhideContact'); ?>",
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
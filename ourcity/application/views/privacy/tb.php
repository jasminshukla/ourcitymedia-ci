<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Privacy and Policy</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; 
    foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['privacy']; ?></td>
      <td>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#editprivacyModal" data-bs-original-title="Edit Privacy" onclick="editPrivacy(<?= $val['id']; ?>)">Edit</a>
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
        url: "<?= base_url('Site/hidePrivacy'); ?>",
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
        url: "<?= base_url('Site/unhidePrivacy'); ?>",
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
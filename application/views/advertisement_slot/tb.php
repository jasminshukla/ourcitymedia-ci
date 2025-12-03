<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
        if($('#usertype').val() == 'staff')
    {
        $('.edit-btn').remove();
        // $('.add-btn').remove();
    }
    } );
</script>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Slot name</th>
      <th scope="col">Slot place</th>
      <th scope="col">No. of slot</th>
      <th scope="col">Banner size</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){  ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['slot_name']; ?></td>
      <td><?= $val['slot_place']; ?></td>
      <td><?= $val['no_of_slot']; ?></td>
      <td><?= $val['banner_size']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class="btn  btn-primary btn-sm edit-btn" onclick="editAdvertisementSlot(<?= $val['id']; ?>)">Edit</a>  
 <?php if($val['is_hidden'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="suspend(<?= $val['id']; ?>)">Hide</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="unsuspend(<?= $val['id']; ?>)">Unhide</a>
        <?php } ?>      </td>
    </tr>
      <?php } ?>
  </tbody>
</table>

<script>

function suspend(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('Advertisement/suspendadvertisement_slot'); ?>",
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
        url: "<?= base_url('Advertisement/unsuspendadvertisement_slot'); ?>",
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
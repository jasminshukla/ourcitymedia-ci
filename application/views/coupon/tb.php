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
      <th scope="col">Vendor Name</th>
      <th scope="col">Coupon Code</th>
      <th scope="col">Banner</th>
      <th scope="col">Start Date</th>
      <th scope="col">End Date</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['vendor_name']; ?></td>
      <td><?= $val['coupon_code']; ?></td>
      <td>
        <?php if(!empty($val['banner'])) { ?>
            <img src="<?= base_url('assets/uploads/'.$val['banner'].'');?>" alt="<?= $val['banner'];?>" height="50" width="50">
        <?php } ?> 
      </td>
      <td><?= date('d-m-Y',strtotime($val['startdate']));?></td>
      <td><?= date('d-m-Y',strtotime($val['enddate']));?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm edit-btn"  onclick="editCoupon(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editCouponModal" data-bs-original-title="Edit Coupon">Edit</a>
        <?php if($val['is_suspended'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="suspend(<?= $val['id']; ?>)">Suspend</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="unsuspend(<?= $val['id']; ?>)">Unsuspend</a>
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
        url: "<?= base_url('Coupon/suspendcoupon'); ?>",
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
        url: "<?= base_url('Coupon/unsuspendcoupon'); ?>",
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
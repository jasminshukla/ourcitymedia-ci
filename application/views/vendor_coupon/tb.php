<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
        $('#mytable').DataTable({
          "order": [[0, "desc"]],
          dom: 'Bfrtip',
          buttons: [
            { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
            { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
            { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          ]
        });
        }else{
          $('#mytable').DataTable();
        }
        if($('#usertype').val() == 'staff')
        {
            $('.edit-btn').remove();
        }
        if($('#usertype').val() == 'vendor')
        {
            $('.disable-btn').remove();
        }
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead.No.</th>
      <th scope="col">Coupon code</th>
      <th scope="col">Coupon type</th>
      <th scope="col">Vendor Name</th>
      <th scope="col">Plan</th>
      <th scope="col">Coupon Title</th>
      <th scope="col">Priority</th>
      <th scope="col">Approved</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $i=1; 
    foreach($list as $val) { 
        ?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['coupon_code']; ?></td>
      <td><?= $val['coupon_type']; ?></td>
      <td><?= $val['vendor_name']; ?></td>
      <td><?= $val['plan_name']; ?></td>
      <td><?= $val['title']; ?></td>
      <td>
        <?php
          if($val['priority'] == 'today_special'){
            echo "Today special";
          }else if($val['priority'] == 'bestseller'){
            echo "Bestseller";
          }
        ?>
      </td>
      <td><?= ($val['is_approve'] == '1')?'Yes':'No'; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="<?= base_url('coupon-detail/'.$val['id'].'') ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  
        <a href="javascript:void(0)" class="btn btn-info btn-sm edit-btn" onclick="editVendorCoupon(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editVendorCouponModal">Edit</a>
       <?php if($val['is_approve'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Approve</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Reject</a>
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
    var table = 'coupon';
    var column = 'is_approve';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'coupon'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $("#tb").load("<?= base_url('vendor_c/viewVendorCoupon/') ?>")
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
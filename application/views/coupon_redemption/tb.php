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
      <th scope="col">Lead.No.</th>
      <th scope="col">Vendor</th>
      <th scope="col">User Name</th>
      <th scope="col">Coupon code</th>
      <th scope="col">Datetime</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['vendor_name']; ?></td>
      <td><?= $val['username']; ?></td>
      <td>
        <a href="<?= base_url('coupon-detail/'.$val['coupon_id'].'') ?>" target="_blank">
        <?= $val['coupon_code']; ?>
        </a>
      </td>
      <td><?= date('d-m-Y h:i a',strtotime($val['created']));?></td>
      <td>
        <?php if($val['is_redeem'] == 0){ ?>
          <a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="redeemCoupon(<?= $val['id']; ?>)">Redeem</a>
        <?php } else{ ?>
          <p class="text-success">Redeemed</p>
        <?php } ?>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
        $('#mytable').DataTable({
          dom: 'Bfrtip',
          ordering: false,
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
        ]});
        
      }else{
        $('#mytable').DataTable({
          ordering: false,
        });
      }
      if($this->userdata->usertype('staff_type') == 'Management')
        {
            $('.edit-btn').remove();
            $('.add-btn').remove();
        }
    } );
</script>
<?php if(isset($flag)){ ?>
<div class="row">
  <div class="col-sm-6 mt-0 mb-3">
    <h3><?= ucfirst($type); ?></h3>
  </div>
  <div class="col-sm-6 mt-0 mb-3 text-right">
    <a href="<?= base_url('report/exportToExcel/'.$from_date.'/'.$to_date.'/'.$type.'/'.$vendor.'/'.$staff); ?>" class="btn btn-secondary btn-sm mb-3"><i class="fa fa-arrow-down"></i> Export to Excel</a>
  </div>
</div>
<?php } ?>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead.No.</th>
      <th scope="col">Order Id</th>
      <th scope="col">User</th>
      <th scope="col">Plan</th>
      <th scope="col">Expiry date</th>
      <th scope="col">Staff</th>
      <th scope="col">Vendor</th>
      <th scope="col">Payment</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      $payment = $this->model->getRowData('payment',['order_id'=>$val['id']]);
      $is_expired = isExpired($val['expiry_date']);
      ?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['order_id']; ?></td>
      <td><?= $val['user_name']; ?></td>
      <td><?= $val['plan_name']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['expiry_date']));?><?= ($is_expired == 'expired' || $is_expired == '') ? "<span class='text-danger'>(Expired)</span>" : "";?></td>
      <td><?= $val['staff_name']; ?></td>
      <td><?= $val['vendor_name']; ?></td>
      <td><?= (isset($payment))?'<a href="payment-detail/'.$val['payment_id'].'" target="_blank" title="click for detail">Paid( On- '.date('d-m-Y',strtotime($val['payment_date'])).')</a>':'Not Paid <br> <a href="payment/'.$val['id'].'" class="btn btn-primary btn-sm" target="_blank">Pay</a>'; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="subscription-detail/<?= $val['id']; ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  
        <?php if($is_expired == 'expired'){  ?>
          <a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="renewSubscription('<?= $val['id']; ?>')">Renew</a>  
        <?php } ?>
        <?php if(!isset($flag)){ ?>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm edit-btn edit-btn" onclick="editSubscription(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editSubscriptionModal">Edit</a>
        <?php if($val['is_disable'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Disable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Enable</a>
        <?php } ?>
        <?php } ?>  <!--end report flag condition-->
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
function changeStatus(id,type)
{
  if (confirm('Are you sure?') == true) {
    var table = 'subscription';
    var column = 'is_disable';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'subscription/order management'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $("#tb").load("<?= base_url('subscription/viewSubscription/') ?>")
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
function renewSubscription(subscription_id){
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('Subscription/renewSubscription'); ?>",
        method: "POST",
        data: {
          subscription_id:subscription_id,
        },
        dataType: 'json',
        success:function(res){
          if(res.return)
          {
            $("#tb").load("<?= base_url('subscription/viewSubscription/') ?>");
            toastr.success(res.msg);
          }
          else
          {
            toastr.error(res.msg);
          }
        }
    });
  }
}
</script>
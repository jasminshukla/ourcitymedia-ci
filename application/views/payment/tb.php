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
    <a href="<?= base_url('report/exportToExcel/'.$from_date.'/'.$to_date.'/'.$type); ?>" class="btn btn-secondary btn-sm mb-3"><i class="fa fa-arrow-down"></i> Export to Excel</a>
  </div>
</div>
<?php } ?>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead.No.</th>
      <th scope="col">Order</th>
      <th scope="col">Staff</th>
      <th scope="col">Amount</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td>
        <a target="_blank" href="<?= base_url('subscription-detail/'.$val['order_primary_id'].'') ?>">
          #<?= $val['order_id']; ?>
        </a>
      </td>
      <td><?= $val['staff_name']; ?></td>
      <td><?= $val['amount']; ?></td>
      <td>
        <a href="<?= base_url('payment-detail/'.$val['id'].'') ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  
        <?php if(!isset($flag)){ ?>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm edit-btn edit-btn" onclick="editPayment(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editPaymentModal">Edit</a>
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
    var table = 'payment';
    var column = 'is_disable';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'payment'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $("#tb").load("<?= base_url('payment/viewPayment/') ?>")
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
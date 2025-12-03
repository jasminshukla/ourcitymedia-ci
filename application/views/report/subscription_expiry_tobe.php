<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
        $('#mytable').DataTable({
          dom: 'Bfrtip',
          ordering: false,
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7,8]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7,8]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7,8]}, },
        ]});
        
      }else{
        $('#mytable').DataTable({
          ordering: false,
        });
      }
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead.No.</th>
      <th scope="col">Order Id</th>
      <th scope="col">User</th>
      <th scope="col">Plan</th>
      <th scope="col">Staff</th>
      <th scope="col">Vendor</th>
      <th scope="col">Payment</th>
      <th scope="col">Expiry</th>
      <th scope="col">Date</th>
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
      <td><?= $val['staff_name']; ?></td>
      <td><?= $val['vendor_name']; ?></td>
      <td><?= (isset($payment))?'<a href="payment-detail/'.$val['payment_id'].'" target="_blank" title="click for detail">Paid( On- '.date('d-m-Y',strtotime($val['payment_date'])).')</a>':'Not Paid'; ?></td>
      <td><?= date('d-m-Y',strtotime($val['expiry_date']));?><?= ($is_expired == 'expired' || $is_expired == '') ? "<span class='text-danger'>(Expired)</span>" : "";?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      
    </tr>
    <?php } ?>
  </tbody>
</table>
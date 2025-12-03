

<div class="row">
  <div class="col-sm-6 mt-0 mb-3">
    <h3>Redeemed coupons</h3>
  </div>
  <?php if(count($list) > 0){ ?>
  <div class="col-sm-6 mt-0 mb-3 text-right">
    <a href="<?= base_url('v_report/exportToExcel/'.$from_date.'/'.$to_date); ?>" class="btn btn-secondary btn-sm mb-3"><i class="fa fa-arrow-down"></i> Export to Excel</a>
  </div>
  <?php } ?>
</div>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead.No.</th>
      <th scope="col">User Name</th>
      <th scope="col">Coupon code</th>
      <th scope="col">Revenue</th>
      <th scope="col">Datetime</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1;$total_revenue = 0; foreach($list as $val){
      $total_revenue+= $val['vendor_revenue'];
        ?>
    <tr>
    <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['username']; ?></td>
      <td><?= $val['coupon_code']; ?></td>
      <td><?= $val['vendor_revenue']; ?></td>
      <td><?= date('d-m-Y h:i a',strtotime($val['created']));?></td>
      <!-- <td>
        <a href="subscription-detail/" class="btn btn-primary btn-sm" target="_blank">View</a>  
      </td> -->
    </tr>
    <tr>
    <?php } ?>
    <tr>
      <td></td>
      <td></td>
      <td>Total</td>
      <td><?= $total_revenue; ?></td>
    </tr>
  </tbody>
</table>

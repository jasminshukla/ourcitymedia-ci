
<?php if(isset($flag)){ ?>
<div class="row">
  <div class="col-sm-6 mt-0 mb-3">
  <h3><?= ucfirst(str_replace("_"," ",$type)); ?></h3>
  </div>
  <div class="col-sm-6 mt-0 mb-3 text-right">
    <a href="<?= base_url('report/exportToExcel/'.$from_date.'/'.$to_date.'/'.$type); ?>" class="btn btn-secondary btn-sm mb-3"><i class="fa fa-arrow-down"></i> Export to Excel</a>
  </div>
</div>
<?php } ?>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Staff</th>
      <th scope="col">Total orders</th>
      <!-- <th scope="col">Action</th> -->
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
        $staff = $this->model->getRowData('staff',['id'=>$val['staff_id']]);
        ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $staff['fullname']; ?></td>
      <td><?= $val['order_count']; ?></td>
      <!-- <td>
        <a href="subscription-detail/" class="btn btn-primary btn-sm" target="_blank">View</a>  
      </td> -->
    </tr>
    <?php } ?>
  </tbody>
</table>

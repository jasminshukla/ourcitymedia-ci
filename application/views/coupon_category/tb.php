<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
        $('#mytable').DataTable({
          dom: 'Bfrtip',
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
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
      <th scope="col">Lead No.</th>
      <th scope="col">Name</th>
      <th scope="col">Icon</th>
      <th scope="col">Description</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['name']; ?></td>
      <td>
        <?php if(!empty($val['icon'])) { ?>
            <img src="<?= base_url('assets/uploads/'.$val['icon'].'');?>" alt="<?= $val['icon'];?>" height="50" width="50">
        <?php } ?> 
      </td>
      <td><?= $val['description']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm edit-btn"  onclick="editCouponCategory(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editCouponCategoryModal" data-bs-original-title="Edit Coupon">Edit</a>
        <?php if($val['is_disable'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Disable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Enable</a>
        <?php } ?>      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>

function changeStatus(id,type)
{
  if (confirm('Are you sure?') == true) {
    var table = 'coupon_category';
    var column = 'is_disable';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'coupon category'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $('#tb').load('<?= base_url('vendor_c/viewCouponCategory'); ?>');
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
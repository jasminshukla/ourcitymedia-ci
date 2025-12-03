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
      <th scope="col">Vendor name</th>
      <th scope="col">Branch name</th>
      <th scope="col">Branch address</th>
      <th scope="col">Date</th>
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
      <td><?= $val['vendor_name']; ?></td>
      <td><?= $val['name']; ?></td>
      <td><?= $val['address']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="<?= base_url('vendor-branch-detail/'.$val['id'].'') ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  
        <a href="javascript:void(0)" class="btn btn-info btn-sm edit-btn" onclick="editVendorBranch(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editVendorBranchModal">Edit</a>
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
       <?php if($val['is_disable'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Disable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Enable</a>
        <?php } ?>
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
    var table = 'vendor_branch';
    var column = 'is_disable';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'vendor branch'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $('#tb').load('<?= base_url('vendor_c/viewVendorBranch'); ?>');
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
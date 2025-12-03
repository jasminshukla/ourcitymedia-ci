<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
        $('#mytable').DataTable({
          dom: 'Bfrtip',
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,6]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,6]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,6]}, },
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
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Contact name</th>
      <th scope="col">Contact number</th>
      <th scope="col">QR code</th>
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
      <td><?= $val['name']; ?></td>
      <td><?= $val['email']; ?></td>
      <td><?= $val['contact_name']; ?></td>
      <td><?= $val['contact_mobile']; ?></td>
      <td>
        <img src="<?= base_url('assets/uploads/'.$val['qr_file'].''); ?>" alt="qrcode">
      </td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="<?= base_url('vendor-detail/'.$val['id'].'') ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  
        <a href="javascript:void(0)" class="btn btn-info btn-sm edit-btn" onclick="editVendor(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editVendorModal">Edit</a>
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
       <?php if($val['is_disable'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Disable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Enable</a>
        <?php } ?>
        <a href="javascript:void(0)" class="text-primary forgot-password" onclick="changePassword(<?= $val['id']; ?>)">Forgot Password</a>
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
    var table = 'vendor';
    var column = 'is_disable';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'vendor detail'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $('#tb').load('<?= base_url('vendor/viewVendor'); ?>');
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
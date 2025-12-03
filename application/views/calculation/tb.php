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
      <th scope="col">Lead No.</th>
      <th scope="col">Fullname</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
      <th scope="col">IP Address</th>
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
      <td><?= $val['fullname']; ?></td>
      <td><?= $val['emailid']; ?></td>
      <td><?= $val['mobile']; ?></td>
      <td><?= $val['ip_address']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="<?= base_url('user-detail/'.$val['id'].'') ?>" class="btn btn-primary btn-sm" target="_blank">View</a>  
        <?php if(!isset($flag)){ ?>
        <a href="javascript:void(0)" class="btn btn-info btn-sm edit-btn" onclick="editUser(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editUserModal">Edit</a>
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
       <?php if($val['is_suspended'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Suspend</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Unsuspend</a>
        <?php } ?>
        <a href="<?= base_url('user-documents/'.$val['id'].'') ?>" class="btn btn-success btn-sm disable-btn">Add Document</a>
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
    var table = 'user';
    var column = 'is_suspended';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'user detail'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $("#tb").load("<?= base_url('user/viewUser/') ?>")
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
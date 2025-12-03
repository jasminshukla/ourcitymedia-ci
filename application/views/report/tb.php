<script>
    $(document).ready(function() {
        $('#mytable').DataTable({
          dom: 'Bfrtip',
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
        ]});
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead No.</th>
      <th scope="col">Name</th>
      <th scope="col">Residential Address</th>
      <th scope="col">Company/Work/Office Address</th>
      <th scope="col">Contact</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      if($val['is_suspended'] == '1'){
        $suspended = '<span>Yes</span>';
      }else{
        $suspended = '<span>No</span>';
      }
      ?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['name']; ?></td>
      <td><?= $val['residential_address']; ?></td>
      <td><?= $val['work_address']; ?></td>
      <td><?= $val['contact']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="inquiry-detail/<?= $val['id']; ?>" class="text-primary"><i class="fa fa-eye"></i></a>  
        <a href="javascript:void(0)" class="text-primary" onclick="editInquiry(<?= $val['id']; ?>)"><i class="fa fa-pencil"></i></a>
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
        <a href="javascript:void(0)" class="text-danger" onclick="deleteInquiry(<?= $val['id']; ?>)"><i class="fa fa-trash"></i></a>
        <?php } ?>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
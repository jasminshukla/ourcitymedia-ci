<script>
    $(document).ready(function() {
        $('#mytable').DataTable({
          dom: 'Bfrtip',          
          order: [],
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7]}, },
        ]});
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Ticket Id</th>
      <th scope="col">Username</th>
      <th scope="col">Subject</th>
      <th scope="col">Problem</th>
      <th scope="col">Category</th>
      <th scope="col">Status</th>
      <th scope="col">Date</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['ticket_id']; ?></td>
      <td><?= $val['fullname']; ?></td>
      <td><?= $val['subject']; ?></td>
      <td><?= read_more_less($val['problem'],20,$val['id']); ?></td>
      <td><?= $val['category']; ?></td>
      <td>
        <?php if($val['status'] == '1'){ echo 'Open';} else if($val['status'] == '0'){ echo 'Close';} else if($val['status'] == '2'){ echo 'In progress';} ?>
      </td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
        $('#mytable').DataTable({
          "order": [[0, "desc"]],
          dom: 'Bfrtip',
          buttons: [
            { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7,9]}, },
            { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7,9]}, },
            { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7,9]}, },
          ]
        });
        }else{
          $('#mytable').DataTable();
        }
    } );
</script>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Username</th>
      <th scope="col">User Email</th>
      <th scope="col">User Mobile</th>
      <th scope="col">Event</th>
      <th scope="col">Event type</th>
      <th scope="col">Quantity</th>
      <th scope="col">Scanned</th>
      <th scope="col">QR</th>
      <th scope="col">Created</th>
      <?php if(isset($flag) && $flag!=='report'){ ?>
      <th scope="col">Action</th>
      <?php } ?>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){ ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td>
        <?= $val['user_name']; ?>
      </td>
      <td><?= $val['user_email']; ?></td>
      <td><?= $val['user_mobile']; ?></td>
      <td><?= $val['event_title']; ?></td>
      <td><?= $val['event_type']; ?></td>
      <td><?= $val['qty']; ?></td>
      <td><?= ($val['is_scanned'] == '1')?'Yes':'No'; ?></td>
      <td>
        <img src="<?= base_url('assets/uploads/'.$val['qr_file'].'') ?>" alt="">
      </td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <?php if(isset($flag) && $flag!=='report'){ ?>
      <td>
        <?php if($val['is_suspended'] == 0){ ?>
        <a href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="suspendEventAttendee(<?= $val['id']; ?>)">Suspend</a>
        <?php } else{ ?>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="unsuspendEventAttendee(<?= $val['id']; ?>)">Unsuspend</a>
        <?php } ?>
      </td>
      <?php } ?>
    </tr>
      <?php } ?>
  </tbody>
</table>

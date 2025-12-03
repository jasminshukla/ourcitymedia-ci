<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Username</th>
      <th scope="col">User Email</th>
      <th scope="col">Event</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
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
      <td>
        <?= $val['event_title']; ?>
      </td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <?php if($val['is_suspended'] == 0){ ?>
        <a href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="suspendEventAttendee(<?= $val['id']; ?>)">Suspend</a>
        <?php } else{ ?>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="unsuspendEventAttendee(<?= $val['id']; ?>)">Unsuspend</a>
        <?php } ?>
      </td>
    </tr>
      <?php } ?>
  </tbody>
</table>

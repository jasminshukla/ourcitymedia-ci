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
      <th scope="col">User Mobile</th>
      <th scope="col">Event</th>
      <th scope="col">Amount</th>
      <th scope="col">Created</th>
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
      <td>
        <?= $val['event_title']; ?>
      </td>
      <td>
        ₹<?= $val['amount']; ?>
      </td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
    </tr>
      <?php } ?>
  </tbody>
</table>

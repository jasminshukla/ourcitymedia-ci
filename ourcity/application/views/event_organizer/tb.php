<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
        if($('#usertype').val() == 'staff')
    {
        $('.edit-btn').remove();
        // $('.add-btn').remove();
    }
    } );
</script>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Name</th>
      <th scope="col">Detail</th>
      <th scope="col">Company Name</th>
      <th scope="col">Company Address</th>
      <th scope="col">Mobile</th>
      <th scope="col">Email</th>
      <th scope="col">GST</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){ ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['name']; ?></td>
      <td><?= $val['detail']; ?></td>
      <td><?= $val['company_name']; ?></td>
      <td><?= $val['company_address']; ?></td>
      <td><?= $val['mobile']; ?></td>
      <td><?= $val['email']; ?></td>
      <td><?= $val['gst']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm edit-btn" onclick="editEventOrganizer(<?= $val['id']; ?>)">Edit</a>  
        <?php if($val['is_disabled'] == 0){ ?>
        <a href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="disableEventOrganizer(<?= $val['id']; ?>)">Disable</a>
        <?php } else{ ?>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="enableEventOrganizer(<?= $val['id']; ?>)">Enable</a>
        <?php } ?>
      </td>
    </tr>
      <?php } ?>
  </tbody>
</table>

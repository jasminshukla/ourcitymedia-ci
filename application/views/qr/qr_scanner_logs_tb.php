<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
        if($('#usertype').val() == 'staff')
        {
            $('.edit-btn').remove();
        }
        if($('#usertype').val() == 'attendee')
        {
            $('.edit-btn').remove();
            $('.add-btn').remove();
            $('.disable-btn').remove();
        }
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead No.</th>
      <th scope="col">Organizer name</th>
      <th scope="col">Event</th>
      <th scope="col">Username</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
      <th scope="col">Scanned Datetime</th>
      <th scope="col">QR code</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['organizer_name']; ?></td>
      <td><?= $val['event_title']; ?></td>
      <td><?= $val['fullname']; ?></td>
      <td><?= $val['email']; ?></td>
      <td><?= $val['mobile']; ?></td>
      <td><?= date('d-m-Y h:i A',strtotime($val['scanned_datetime']));?></td>
      <td>
        <img src="<?= base_url('assets/uploads/'.$val['qr_file'].''); ?>" alt="qrcode">
      </td>
    <?php } ?>
  </tbody>
</table>
<script>

function changeStatus(id,type)
{
  if (confirm('Are you sure?') == true) {
    var table = 'attendee';
    var column = 'is_disable';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'attendee'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $('#tb').load('<?= base_url('attendee/viewAttendee'); ?>');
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
<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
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
      <th scope="col">Staff</th>
      <th scope="col">Pancard</th>
      <th scope="col">Aadhar card</th>
      <th scope="col">Photo</th>
      <th scope="col">Other1</th>
      <th scope="col">Other2</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['fullname']; ?></td>
      <td>
        <?php if(!empty($val['document1'])) { ?>
            <img src="<?= base_url('assets/uploads/'.$val['document1'].'');?>" alt="<?= $val['document1'];?>" height="50" width="50">
        <?php } ?> 
      </td>
      <td>
        <?php if(!empty($val['document2'])) { ?>
            <img src="<?= base_url('assets/uploads/'.$val['document2'].'');?>" alt="<?= $val['document2'];?>" height="50" width="50">
        <?php } ?> 
      </td>
      <td>
        <?php if(!empty($val['document3'])) { ?>
            <img src="<?= base_url('assets/uploads/'.$val['document3'].'');?>" alt="<?= $val['document3'];?>" height="50" width="50">
        <?php } ?> 
      </td>
      <td>
        <?php if(!empty($val['document4'])) { ?>
            <img src="<?= base_url('assets/uploads/'.$val['document4'].'');?>" alt="<?= $val['document4'];?>" height="50" width="50">
        <?php } ?> 
      </td>
      <td>
        <?php if(!empty($val['document5'])) { ?>
            <img src="<?= base_url('assets/uploads/'.$val['document5'].'');?>" alt="<?= $val['document5'];?>" height="50" width="50">
        <?php } ?> 
      </td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm edit-btn" onclick="editDocument(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editDocumentModal">Edit</a>
        <?php if($val['is_disable'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Disable</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Enable</a>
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
    var table = 'staff_docs';
    var column = 'is_disable';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'staff document'
        },
        success:function(res){
          // $('#tb').html(res);
          $("#tb").load("<?= base_url('staff/viewDocument/') ?>")
        }
    });
  }
};
</script>
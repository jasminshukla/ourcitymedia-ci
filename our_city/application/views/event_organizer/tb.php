<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th>
          <div class="checkbox-fade fade-in-primary d-">
              <label>
                  <input type="checkbox" value="" id="checkedAll" class="">
              </label>
          </div>
      </th>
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
      <td>
          <div class="checkbox-fade fade-in-primary d-">
              <label>
                  <input type="checkbox" name="pro[]" value="<?= $val['id'] ?>" class="delete_checkbox checkSingle" id="multiple_delete<?=  $val['id']; ?>">
              </label>
          </div>
      </td>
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
        <a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="editEventOrganizer(<?= $val['id']; ?>)">Edit</a>  
        <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="deleteEventOrganizer(<?= $val['id']; ?>)">Delete</a>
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

<script>
//multiple delete
$("#checkedAll").change(function() {
    if (this.checked) {
        $(".checkSingle").each(function() {
          $(this).closest('tr').addClass('removeRow');
          this.checked=true;
        });
    } else {
        $(".checkSingle").each(function() {
            this.checked=false;
        });
    }
});
$('.delete_checkbox').click(function(){
    if($(this).is(':checked'))
    {
    $(this).closest('tr').addClass('removeRow');
    }
    else
    {
    $(this).closest('tr').removeClass('removeRow');
    }
});
$('#delete_all').click(function(){
    var checkbox = $('.delete_checkbox:checked');
    var table = 'event_organizer';
        if(checkbox.length > 0)
        {
          if (confirm('Are you sure?') == true) {
            var checkbox_value = [];
            $(checkbox).each(function(){
                checkbox_value.push($(this).val());
            });
            $.ajax({
                url:"<?= base_url('dashboard/multipleDel'); ?>",
                method:"POST",
                data:{checkbox_value:checkbox_value,table:table},
                success:function(res)
                {
                  $('.removeRow').fadeOut(1500);
                }
            })
          }
        }
        else
        {
        alert('Select atleast one record');
        }
})
</script>
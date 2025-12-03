<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
    <?php if($this->session->userdata('usertype') == 'admin'){ ?>
      <th>
          <div class="checkbox-fade fade-in-primary d-">
              <label>
                  <input type="checkbox" value="" id="checkedAll" class="">
              </label>
          </div>
      </th>
      <?php } ?>
      <th scope="col">S.No.</th>
      <th scope="col">Project Name</th>
      <th scope="col">Description</th>
      <th scope="col">Disabled</th>
      <th scope="col">Date</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      if($val['is_disabled'] == '1'){
        $disabled = '<span>Yes</span>';
      }else{
        $disabled = '<span>No</span>';
      }
      ?>
    <tr>
    <?php if($this->session->userdata('usertype') == 'admin'){ ?>
      <td>
          <div class="checkbox-fade fade-in-primary d-">
              <label>
                  <input type="checkbox" name="pro[]" value="<?= $val['id'] ?>" class="delete_checkbox checkSingle" id="multiple_delete<?=  $val['id']; ?>">
              </label>
          </div>
      </td> 
      <?php } ?>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['name']; ?></td>
      <td><?= read_more_less($val['description'],20,$val['id']); ?></td>
      <td><?= $disabled; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="editProject(<?= $val['id']; ?>)"><i class="fa fa-pencil"></i></a>
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
        <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="deleteProject(<?= $val['id']; ?>)"><i class="fa fa-trash"></i></a>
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
    var table = 'projects';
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
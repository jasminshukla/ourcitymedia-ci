<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>

<?php if($flag == 'report'){ ?>
<div class="row">
  <div class="col-sm-6 mt-0 mb-3">
    <h3><?= ucfirst($type); ?></h3>
  </div>
  <div class="col-sm-6 mt-0 mb-3 text-right">
    <a href="<?= base_url('reporting/exportToExcel/'.$from_date.'/'.$to_date.'/'.$type); ?>" class="btn btn-secondary btn-sm mb-3"><i class="fa fa-arrow-down"></i> Export to Excel</a>
  </div>
</div>
<?php } ?>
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
      <th scope="col">Name</th>
      <th scope="col">Project</th>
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
      <td><?= $val['project_name']; ?></td>
      <td><?= $val['work_address']; ?></td>
      <td><?= $val['contact']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="inquiry-detail/<?= $val['id']; ?>" class="btn btn-primary btn-sm" target="_blank"><i class="fa fa-eye"></i></a>
        <?php if($flag!=='report'){ ?>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="editInquiry(<?= $val['id']; ?>)"><i class="fa fa-pencil"></i></a>  
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
        <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="deleteInquiry(<?= $val['id']; ?>)"><i class="fa fa-trash"></i></a>
        <?php } ?>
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
    var table = 'inquiry';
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
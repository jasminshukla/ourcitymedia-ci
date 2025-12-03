<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>


<table class="table table-bordered" id="mytable tb">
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
      <th scope="col">Terms and Condition</th>
      <th scope="col">Date</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; 
    foreach($list as $val){
      ?>
    <tr>
      <td>
          <div class="checkbox-fade fade-in-primary d-">
              <label>
                  <input type="checkbox" name="pro[]" value="<?= $val['id'] ?>" class="delete_checkbox checkSingle" id="multiple_delete<?=  $val['id']; ?>">
              </label>
          </div>
      </td> 
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['terms']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
        <td>
        <a href="javascript:void(0)" class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#editsiteModal" data-bs-original-title="Edit Terms" onclick="editSite(<?= $val['id']; ?>)">Edit</a>
        <?php if($val['is_hidden'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="hide(<?= $val['id']; ?>)">Hide</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="unhide(<?= $val['id']; ?>)">Unhide</a>
        <?php } ?>    
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
function hide(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('Site/hideTerms'); ?>",
        method: "POST",
        data: {
            id:id
        },
        success:function(res){
          $('#tb').html(res);
        }
    });
  }
};
function unhide(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('Site/unhideTerms'); ?>",
        method: "POST",
        data: {
            id:id
        },
        success:function(res){
          $('#tb').html(res);
        }
    });
  }
};
</script>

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
      <th scope="col">Title</th>
      <th scope="col">Category</th>
      <th scope="col">Language</th>
      <th scope="col">City</th>
      <th scope="col">Description</th>
      <th scope="col">Media</th>
      <th scope="col">Date</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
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
      <td><?= $val['title']; ?></td>
      <td><?= $val['category_name']; ?></td>
      <td><?= $val['language_name']; ?></td>
      <td><?= $val['city_name']; ?></td>
      <td><?= $val['description']; ?></td>
      <td>
        <?php if($val['media_type'] == 'image'){ ?>
            <img src="<?= base_url('assets/uploads/'.$val['media_url'].''); ?>" height="50" width="100">
        <?php }else{ ?>
          <iframe width="100" height="100" src="<?= $val['media_url']; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        <?php } ?>
      </td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <!--<a href="javascript:void(0)" class=" btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#editNewsModal" data-bs-original-title="Edit News">Edit</a>-->

        <a href="javascript:void(0)" class=" btn btn-info btn-sm" onclick="editNews(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editNewsModal" data-bs-original-title="Edit News">Edit</a>
        <?php if($this->session->userdata('usertype') == 'admin'){ ?>
        <?php if($val['is_hidden'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="suspend(<?= $val['id']; ?>)">Hide</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="unsuspend(<?= $val['id']; ?>)">Show</a>
        <?php } ?>        <?php } ?>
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
    var table = 'news';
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

function suspend(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('News/suspendnews'); ?>",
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
function unsuspend(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('News/unsuspendnews'); ?>",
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
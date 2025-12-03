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
      <th scope="col">Title</th>
      <th scope="col">Language</th>
      <th scope="col">Author</th>
      <th scope="col">City</th>
      <th scope="col">Icon</th>
      <th scope="col">Description</th>
      <th scope="col">Date</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['title']; ?></td>
      <td><?= $val['language_name']; ?></td>
      <td><?= $val['author_name']; ?></td>
      <td><?= (isset($val['city_name'])?$val['city_name']:'All'); ?></td>
      <td>
        <img src="<?= base_url('assets/uploads/'.$val['icon'].''); ?>" alt="" height="50">
      </td>
      <td><?= read_more_less($val['description'],20,$val['id']); ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class=" btn btn-info btn-sm edit-btn" onclick="editArticle(<?= $val['id']; ?>)">Edit</a>
         <?php if($val['is_hidden'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="changeStatus(<?= $val['id']; ?>,'1')">Hide</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="changeStatus(<?= $val['id']; ?>,'0')">Show</a>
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
    var table = 'article';
    var column = 'is_hidden';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $("#tb").load("<?= base_url('article/viewArticle/') ?>")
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
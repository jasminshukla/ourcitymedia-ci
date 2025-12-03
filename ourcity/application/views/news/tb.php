<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
    if($('#usertype').val() == 'staff')
    {
        $('.edit-btn').remove();
        // $('.add-btn').remove();
    }
</script>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Title</th>
      <th scope="col">Category</th>
      <th scope="col">Language</th>
      <th scope="col">City</th>
      <th scope="col">Description</th>
      <th scope="col">Media</th>
      <th scope="col">Breaking</th>
      <th scope="col">Date</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      $cids = explode(",",$val['category_id']);
      $category_name = '';
      foreach($cids as $cid){
        $category_data = $this->model->getRowData('news_category',['id'=>$cid]);
        $category_name .= ','.$category_data['name'];
      }
      ?>


    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['title']; ?></td>
      <td><?= substr($category_name, 1); ?></td>
      <td><?= $val['language_name']; ?></td>
      <td><?= $val['city_name']; ?></td>
      <td><?= read_more_less($val['description'],20,$val['id']); ?></td>
      <td>
        <?php if($val['media_type'] == 'image'){ ?>
            <img src="<?= base_url('assets/uploads/'.$val['media_url'].''); ?>" height="50" width="100">
        <?php }else{ ?>
          <a href="<?= $val['video_url'] ?>" target="_blank">
          <img src="<?= base_url('assets/uploads/'.$val['media_url'].''); ?>" height="50" width="100" onerror="this.src='<?= base_url('website_assets/images/video.png'); ?>'">
          </a>
          <!-- <iframe width="100" height="100" src="<?= $val['media_url']; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->
        <?php } ?>
      </td>
      <td><?= ($val['is_breaking'] == '1')?'Yes':'No';?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <!--<a href="javascript:void(0)" class=" btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#editNewsModal" data-bs-original-title="Edit News">Edit</a>-->

        <a href="javascript:void(0)" class=" btn btn-info btn-sm edit-btn" onclick="editNews(<?= $val['id']; ?>)">Edit</a>

        <?php if($val['is_hidden'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="suspend(<?= $val['id']; ?>)">Hide</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="unsuspend(<?= $val['id']; ?>)">Show</a>
        <?php } ?>        
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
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
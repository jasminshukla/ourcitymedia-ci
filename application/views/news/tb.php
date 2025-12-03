<script>
    $(document).ready(function() {
      // if($('#usertype').val() == 'admin'){
        // $('#mytable').DataTable({
        //   "order": [[0, "desc"]],
        //   dom: 'Bfrtip',
        //   buttons: [
        //     { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,8,9,10]}, },
        //     { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,8,9,10]}, },
        //     { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,8,9,10]}, },
        //   ],
        //   scrollToTop: true
        // });
        // }else{
        // }
          // $('#mytable').DataTable({
          //   scrollToTop: true
          // });
          // $('#mytable').DataTable();
        // }
       
    } );
    if($('#usertype').val() == 'staff')
    {
        $('.edit-btn').remove();
        // $('.add-btn').remove();
    }
    if($('#usertype').val() == 'author')
        {
            // $('.disable-btn').remove();
            $('.approve-btn').remove();
        }
</script>

<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Title</th>
      <th scope="col">Category</th>
      <th scope="col">Language</th>
      <th scope="col">Author</th>
      <th scope="col">City</th>
      <th scope="col">Description</th>
      <th scope="col">Media</th>
      <th scope="col">Breaking</th>
      <th scope="col">Is Approved</th>
      <th scope="col">Date</th>
      <?php if(isset($flag) && $flag!=='report'){ ?>
      <th scope="col">Action</th>
      <?php } ?>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
      $cids = explode(",",$val['category_id']);
      $category_name = '';
      foreach($cids as $cid){
        $category_data = $this->model->getRowData('news_category',['id'=>$cid]);
        if($category_data){
          $category_name .= ','.$category_data['name'];
        }else{
          $category_name .= '';
        }
        
      }
      ?>


    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['title']; ?></td>
      <td><?= substr($category_name, 1); ?></td>
      <td><?= $val['language_name']; ?></td>
      <td><?= $val['author_name']; ?></td>
      <td><?= (isset($val['city_name'])?$val['city_name']:'All'); ?></td>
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
      <td><?= ($val['is_approve'] == '1')?'Yes':'No';?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <?php if(isset($flag) && $flag!=='report'){ ?>
      <td>
        <!--<a href="javascript:void(0)" class=" btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#editNewsModal" data-bs-original-title="Edit News">Edit</a>-->

        <a href="javascript:void(0)" class=" btn btn-info btn-sm edit-btn" onclick="editNews(<?= $val['id']; ?>)">Edit</a>

        <?php if($val['is_hidden'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm disable-btn" onclick="suspend(<?= $val['id']; ?>)">Hide</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm disable-btn" onclick="unsuspend(<?= $val['id']; ?>)">Show</a>
        <?php } ?>     
        <?php if($val['is_approve'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm approve-btn" onclick="changeStatus(<?= $val['id']; ?>,'1')">Approve</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm approve-btn" onclick="changeStatus(<?= $val['id']; ?>,'0')">Reject</a>
        <?php } ?>   
      </td>
      <?php } ?>
    </tr>
    <?php } ?>
  </tbody>
</table>

<nav aria-label="Page navigation example" style="float: right;">
  <ul class="pagination mt-2 mb-2">
  <?php if($page>=2){   ?>
            <li class="page-item"><a class="page-link" onclick="viewNews('<?=$page-1?>')">Previous</a></li>
            <?php   }  $start=  ($page<=2)? 1:$page-2;   ?> 
   
    <?php for ($i = $start; $i <= ($page+3); $i++) { ?>
    <li class="page-item <?= ($page == $i)?'active':''; ?>"><a class="page-link" onclick="viewNews('<?=$i?>')"><?=$i?></a></li>
    <?php } ?>
    <?php if($page<$totalPages){    ?>
      <!-- <li class="page-item"><a class="page-link" href="?page=<?=$page+1?>">Next</a></li> -->
      <li class="page-item"><a class="page-link" onclick="viewNews('<?=$page+1?>')">Next</a></li>
    <?php    }  ?>
  </ul>
</nav>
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
function changeStatus(id,type)
{
  if (confirm('Are you sure?') == true) {
    var table = 'news';
    var column = 'is_approve';
    $.ajax({
        url: "<?= base_url('Dashboard/Status'); ?>",
        method: "POST",
        data: {
            id:id,
            type:type,
            table:table,
            column:column,
            module:'news'
        },
        dataType:'json',
        success:function(res){
          if(res.return)
          {
            $("#tb").load("<?= base_url('news/viewNews/') ?>")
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
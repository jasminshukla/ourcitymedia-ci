<script>
    $(document).ready(function() {
      // if($('#usertype').val() == 'admin'){
      //   $('#mytable').DataTable({
      //     "order": [[0, "desc"]],
      //     dom: 'Bfrtip',
      //     buttons: [
      //       { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7,9]}, },
      //       { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [0, 1, 2, 3, 4,5,6,7,9]}, },
      //       { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4,5,6,7,9]}, },
      //     ]
      //   });
      //   }else{
          $('#mytable').DataTable();
        // }
        if($('#usertype').val() == 'staff')
        {
            $('.edit-btn').remove();
            // $('.add-btn').remove();
        }
    } );
</script>
<?php 
if(!isset($flag)){
  $flag='';
}
?>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <?php if($flag!=='report'){ ?>
      <th scope="col">Action</th>
      <?php } ?>
      <th scope="col">Title</th>
      <th scope="col">Category</th>
      <th scope="col">Language</th>
      <th scope="col">City</th>
      <th scope="col">Is Paid</th>
      <th scope="col">Amount</th>
      <th scope="col">Description</th>
      <th scope="col">Media</th>
      <th scope="col">Date</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){
        $cids = explode(",",$val['category_id']);
        $category_name = '';
        foreach($cids as $cid){
          $category_data = $this->model->getRowData('event_category',['id'=>$cid]);
          $category_name .= ','.$category_data['name'];
        }

      ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <?php if($flag!=='report'){ ?>
      <td>
        <a href="javascript:void(0)" class=" btn btn-info btn-sm edit-btn" onclick="editEvent(<?= $val['id']; ?>)">Edit</a>
        <a href="javascript:void(0)" class=" btn btn-primary btn-sm edit-btn" onclick="addType(<?= $val['id']; ?>)">Type</a>
         <?php if($val['is_hidden'] == '0'){ ?>
            <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="changeStatus(<?= $val['id']; ?>,'1')">Hide</a>
        <?php } else{ ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="changeStatus(<?= $val['id']; ?>,'0')">Show</a>
        <?php } ?>
      </td>
      <?php } ?>
      <td><?= $val['title']; ?></td>
      <td><?= substr($category_name, 1); ?></td>
      <td><?= $val['language_name']; ?></td>
      <td><?= $val['city_name']; ?></td>
      <td><?= ($val['is_paid'] == 'Yes') ? 'Yes' : 'No'; ?></td>
      <td><?= ($val['is_paid'] == 'Yes') ? $val['amount'] : ''; ?></td>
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
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
     
    </tr>
    <?php } ?>
  </tbody>
</table>
<script>
function changeStatus(id,type)
{
  if (confirm('Are you sure?') == true) {
    var table = 'events';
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
            $("#tb").load("<?= base_url('events/viewEvent/') ?>")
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
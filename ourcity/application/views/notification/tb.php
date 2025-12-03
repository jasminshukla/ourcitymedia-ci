<script>
    $(document).ready(function() {
        $('#mytable').DataTable();
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">S.No.</th>
      <th scope="col">Title</th>
      <th scope="col">Description</th>
      <th scope="col">Date</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($list as $val){  ?>
    <tr>
      <th scope="row"><?= $i++; ?></th>
      <td><?= $val['title']; ?></td>
      <td><?= read_more_less($val['description'],20,$val['id']); ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>
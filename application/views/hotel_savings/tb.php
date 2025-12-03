<script>
    $(document).ready(function() {
      if($('#usertype').val() == 'admin'){
        $('#mytable').DataTable({
          dom: 'Bfrtip',
        buttons: [
          { extend: 'pdf', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'excel', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
          { extend: 'csv', className: 'btn-primary',exportOptions: {columns: [ 0, 1, 2, 3, 4]}, },
        ]});
      }else{
        $('#mytable').DataTable();
      }
        
        if($('#usertype').val() == 'staff')
        {
            $('.edit-btn').remove();
            $('.add-btn').remove();
        }
    } );
</script>
<table class="table table-bordered" id="mytable">
  <thead>
    <tr>
      <th scope="col">Lead No.</th>
      <th scope="col">Total Number of Rooms</th>
      <th scope="col">Overall Membership /Coupon Pricing for Cutomer</th>
      <th scope="col">Initial share</th>
      <th scope="col">Additional room @ 50%</th>
      <th scope="col">Food discount of 300 on food bill of 1000</th>
      <th scope="col">Food discount of 600 on food bill of 2000</th>
      <th scope="col">No of coupons to be sold in the market</th>
      <th scope="col">No of food Coupon availed by the Traveller of 1000</th>
      <th scope="col">No of food Coupon availed by the Traveller of 2000</th>
      <th scope="col">Total Propable Revnue for Hotel</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $i=1; 
    foreach($list as $val) { 
        ?>
    <tr>
      <th scope="row"><?= $val['id']; ?></th>
      <td><?= $val['no_of_room']; ?></td>
      <td><?= $val['overall_coupon_pricing']; ?></td>
      <td><?= $val['food_discount1']; ?></td>
      <td><?= $val['food_discount2']; ?></td>
      <td><?= $val['no_of_sold_coupon']; ?></td>
      <td><?= $val['no_of_food_coupon1']; ?></td>
      <td><?= $val['no_of_food_coupon2']; ?></td>
      <td><?= $val['initial_share_received_by_property_owner']; ?></td>
      <td><?= $val['additional_room_charge']; ?></td>
      <td><?= $val['total_propable_revenue']; ?></td>
      <td><?= date('d-m-Y',strtotime($val['created']));?></td>
      <td>
        <a href="javascript:void(0)" class="btn btn-info btn-sm edit-btn" onclick="editHotelSavings(<?= $val['id']; ?>)" data-bs-toggle="modal" data-bs-target="#editModal">Edit</a>
        
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
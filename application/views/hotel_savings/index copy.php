<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header">
                  <div class="row">
                  <div class="col-sm-6">
                    <h5><?= $title; ?></h5>
                  </div>
                  <div class="col-sm-6 text-right">
                   </div>
                 </div>
                  </div>
                  <div class="card-body">
                  <form class="form-bookmark" id="add-form" method="POST" action="<?= base_url('savings/pdfDownload') ?>">
                    <h6 class="text-center"><u>Conceptulisation for Membership/Coupons</u></h6>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title"> Total Number of Rooms (Given by the Property Owner)<span class="text-danger">*</span></label>
                        <input class="form-control" id="no_of_room" type="number" min="1" name="no_of_room">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">  Overall Membership /Coupon Pricing for Cutomer (Price decided mutually )<span class="text-danger">*</span></label>
                        <input class="form-control" id="overall_coupon_pricing" type="number" min="1" name="overall_coupon_pricing" oninput="inputInitialShareAndAdditionalRoomChange('add')" required>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Initial share (To be received by property owner when Coupon sold) [overall_coupon_pricing*0.3%] <span class="text-danger">*</span></label>
                        <input class="form-control" id="initial_share_received_by_property_owner" type="number" min="1" name="initial_share_received_by_property_owner">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Additional room @ 50% (if traveller come & availed the coupons) [overall_coupon_pricing*0.25%] <span class="text-danger">*</span></label>
                        <input class="form-control" id="additional_room_charge" type="number" min="1" name="additional_room_charge" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">  Food discount of 300 on food bill of 1000  (bill 1000 - Discount 300= 700 )<span class="text-danger">*</span></label>
                        <input class="form-control" id="food_discount1" type="number" min="1" name="food_discount1" oninput="inputRevenueAnalysis();">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">  Food discount of 600 on food bill of 2000(bill 2000 - Discount 700=1300) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_discount2" type="number" min="1" name="food_discount2" oninput="inputRevenueAnalysis();">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title"> No of coupons to be sold in the market (Mutually agreed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="no_of_sold_coupon" type="number" min="1" name="no_of_sold_coupon" oninput="inputMembershipAnalysis()">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title"> No of food Coupon availed by the Traveller of 1000 -Sr no 5<span class="text-danger">*</span></label>
                        <input class="form-control" id="no_of_food_coupon1" type="number" min="1" name="no_of_food_coupon1" oninput="inputRevenueAnalysis();">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">  No of food Coupon availed by the Traveller of 2000 Sr No 6 <span class="text-danger">*</span></label>
                        <input class="form-control" id="no_of_food_coupon2" type="number" min="1" name="no_of_food_coupon2" oninput="inputRevenueAnalysis();">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Total Propable Revnue for Hotel  [initial share + 2xadditional room charge] <span class="text-danger">*</span></label>
                        <input class="form-control" id="total_propable_revenue" type="number" min="1" name="total_propable_revenue" readonly>
                      </div>

                    </div>
                    <!--Scenario 1-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 1- 10%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.10) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed1" type="number" min="1" name="coupon_availed1" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed1" type="number" min="1" name="coupon_not_availed1" readonly>
                      </div>
                    </div>
                    <!--Scenario 2-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 2- 20%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.20) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed2" type="number" min="1" name="coupon_availed2" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed2" type="number" min="1" name="coupon_not_availed2" readonly>
                      </div>
                    </div>
                    <!--Scenario 3-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 3- 30%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.30) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed3" type="number" min="1" name="coupon_availed3" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed3" type="number" min="1" name="coupon_not_availed3" readonly>
                      </div>
                    </div>
                    <!-- Revenue Analysis - Basic calculation-->
                    <h6 class="mt-3 text-center"><u> Revenue Analysis (Basic calculation)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed1" type="number" min="1" name="revenue_coupon_not_availed1" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [Initial share+(additional room*2)] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed1" type="number" min="1" name="revenue_coupon_availed1" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_1" type="number" min="1" name="food_coupon_bill_1000_1" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_1" type="number" min="1" name="food_coupon_bill_2000_1" readonly>
                      </div>
                    </div>
                    <!--Scenario 1-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 1)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed2" type="number" min="1" name="revenue_coupon_not_availed2" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed2" type="number" min="1" name="revenue_coupon_availed2" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_2" type="number" min="1" name="food_coupon_bill_1000_2" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_2" type="number" min="1" name="food_coupon_bill_2000_2" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue2" type="number" min="1" name="probable_total_revenue2" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied2" type="number" min="1" name="probable_room_occupied2" readonly>
                      </div>
                    </div>
                    <!--Scenario 2-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 2)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed3" type="number" min="1" name="revenue_coupon_not_availed3" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed3" type="number" min="1" name="revenue_coupon_availed3" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_3" type="number" min="1" name="food_coupon_bill_1000_3" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_3" type="number" min="1" name="food_coupon_bill_2000_3" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue3" type="number" min="1" name="probable_total_revenue3" readonly>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied3" type="number" min="1" name="probable_room_occupied3" readonly>
                      </div>
                    </div>
                    <button class="btn btn-secondary" type="submit">Generate PDF</button>
                    <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                  </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>

<script>

function inputInitialShareAndAdditionalRoomChange(type){
    if(type == 'add')
    {
      var overall_coupon_pricing = $('#overall_coupon_pricing').val();
      var initial_share_received_by_property_owner = (overall_coupon_pricing*30)/100;
      var additional_room_charge = (overall_coupon_pricing*25)/100;
      var total_propable_revenue = initial_share_received_by_property_owner + additional_room_charge + additional_room_charge;
      $('#initial_share_received_by_property_owner').val(initial_share_received_by_property_owner);
      $('#revenue_coupon_not_availed1').val(initial_share_received_by_property_owner);
      $('#additional_room_charge').val(additional_room_charge);
      $('#total_propable_revenue').val(total_propable_revenue);
    }else if(type == 'edit')
    {
      var overall_coupon_pricing = $('#e_overall_coupon_pricing').val();
      var initial_share_received_by_property_owner = (overall_coupon_pricing*30)/100;
      var additional_room_charge = (overall_coupon_pricing*25)/100;
      var total_propable_revenue = initial_share_received_by_property_owner + additional_room_charge + additional_room_charge;
      $('#e_initial_share_received_by_property_owner').val(initial_share_received_by_property_owner);
      $('#e_additional_room_charge').val(additional_room_charge);
      $('#e_total_propable_revenue').val(total_propable_revenue);
    }

}
function inputMembershipAnalysis(){
  var no_of_sold_coupon = $('#no_of_sold_coupon').val();
  //scenario 1 : 10 %
  var coupon_availed1 = (no_of_sold_coupon*10)/100;
  var coupon_not_availed1 = no_of_sold_coupon - coupon_availed1;
  $('#coupon_availed1').val(coupon_availed1);
  $('#coupon_not_availed1').val(coupon_not_availed1);

  //scenario 2 : 20 %
  var coupon_availed2 = (no_of_sold_coupon*20)/100;
  var coupon_not_availed2 = no_of_sold_coupon - coupon_availed2;
  $('#coupon_availed2').val(coupon_availed2);
  $('#coupon_not_availed2').val(coupon_not_availed2);
  //scenario 3 : 30 %
  var coupon_availed3 = (no_of_sold_coupon*30)/100;
  var coupon_not_availed3 = no_of_sold_coupon - coupon_availed3;
  $('#coupon_availed3').val(coupon_availed3);
  $('#coupon_not_availed3').val(coupon_not_availed3);

  //Input revenue analysis
  var initial_share_received_by_property_owner =  $('#initial_share_received_by_property_owner').val();
  var additional_room_charge = $('#additional_room_charge').val();
  var revenue_coupon_availed1 = parseInt(initial_share_received_by_property_owner)+parseInt((additional_room_charge*2));
  $('#revenue_coupon_availed1').val(revenue_coupon_availed1);

  var revenue_coupon_not_availed2 = coupon_not_availed1 * initial_share_received_by_property_owner;
  $('#revenue_coupon_not_availed2').val(revenue_coupon_not_availed2);

  var revenue_coupon_availed2 = coupon_availed1*revenue_coupon_availed1;
  $('#revenue_coupon_availed2').val(revenue_coupon_availed2);

  //revenue scenario 3
  var revenue_coupon_not_availed3 = coupon_not_availed2 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed3').val(revenue_coupon_not_availed3);

  var revenue_coupon_availed3 = coupon_availed2*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed3').val(revenue_coupon_availed3);
  //end revenue scenario 3

  var probable_room_occupied2 = coupon_availed1*4;
  $('#probable_room_occupied2').val(probable_room_occupied2);

  var probable_room_occupied3 = coupon_availed2*4;
  $('#probable_room_occupied3').val(probable_room_occupied3);


}
function inputRevenueAnalysis(){
  var food_discount1 = $('#food_discount1').val();
  var no_of_food_coupon1  = $('#no_of_food_coupon1').val();
  var food_coupon_bill_1000_1 = food_discount1 * no_of_food_coupon1;
  $('#food_coupon_bill_1000_1').val(food_coupon_bill_1000_1);

  var food_discount2 = $('#food_discount2').val();
  var no_of_food_coupon2  = $('#no_of_food_coupon2').val();
  var food_coupon_bill_2000_1 = food_discount2 * no_of_food_coupon2;
  $('#food_coupon_bill_2000_1').val(food_coupon_bill_2000_1);

  var coupon_availed1 = $('#coupon_availed1').val();
  var food_coupon_bill_1000_2 = coupon_availed1*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_2').val(food_coupon_bill_1000_2);

  var food_coupon_bill_2000_2 = coupon_availed1 * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_2').val(food_coupon_bill_2000_2);

  //revenue scenario 3 start
  var food_coupon_bill_1000_3 = $('#coupon_availed2').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_3').val(food_coupon_bill_1000_3);

  var food_coupon_bill_2000_3 = $('#coupon_availed2').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_3').val(food_coupon_bill_2000_3);
   //revenue scenario 2 end

  var revenue_coupon_not_availed2 = $('#revenue_coupon_not_availed2').val();
  var revenue_coupon_availed2 = $('#revenue_coupon_availed2').val();
  var food_coupon_bill_1000_2 = $('#food_coupon_bill_1000_2').val();
  var food_coupon_bill_2000_2 = $('#food_coupon_bill_2000_2').val();

  var probable_total_revenue2 = parseInt(revenue_coupon_not_availed2)+parseInt(revenue_coupon_availed2)+parseInt(food_coupon_bill_1000_2)+parseInt(food_coupon_bill_2000_2);
  $('#probable_total_revenue2').val(probable_total_revenue2);

  //revenue scenario 3
  var revenue_coupon_not_availed3 = $('#revenue_coupon_not_availed3').val();
  var revenue_coupon_availed3 = $('#revenue_coupon_availed3').val();
  var food_coupon_bill_1000_3 = $('#food_coupon_bill_1000_3').val();
  var food_coupon_bill_2000_3 = $('#food_coupon_bill_2000_3').val();
  var probable_total_revenue3 = parseInt(revenue_coupon_not_availed3)+parseInt(revenue_coupon_availed3)+parseInt(food_coupon_bill_1000_3)+parseInt(food_coupon_bill_2000_3);
  $('#probable_total_revenue3').val(probable_total_revenue3);
}
</script>
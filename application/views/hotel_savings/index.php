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
                        <label for="bm-title"  class="text-success"> Total Number of Rooms<span class="text-danger">*</span></label>
                        <input class="form-control" id="no_of_room" type="number" min="1"  name="no_of_room">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title"  class="text-success">  Overall Membership /Coupon Pricing for Cutomer<span class="text-danger">*</span></label>
                        <input class="form-control" id="overall_coupon_pricing"  type="number" min="1"  name="overall_coupon_pricing" oninput="inputInitialShareAndAdditionalRoomChange('add')" required>
                      </div>
                      <div class="mb-3 mt-0 col-md-6" style="display:none">
                        <label for="bm-title"> Initial share<span class="text-danger">*</span></label>
                        <input class="form-control" id="initial_share_received_by_property_owner" type="text" name="initial_share_received_by_property_owner">
                      </div>
                      <div class="mb-3 mt-0 col-md-6" style="display:none">
                        <label for="bm-title" >  Additional room @ 50%<span class="text-danger">*</span></label>
                        <input class="form-control" id="additional_room_charge" type="text"  name="additional_room_charge" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title"  class="text-success">  Food discount of 300 on food bill of 1000<span class="text-danger">*</span></label>
                        <input class="form-control" id="food_discount1"  type="number" min="1"  name="food_discount1" oninput="inputRevenueAnalysis();">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title"  class="text-success">  Food discount of 600 on food bill of 2000<span class="text-danger">*</span></label>
                        <input class="form-control" id="food_discount2"  type="number" min="1"  name="food_discount2" oninput="inputRevenueAnalysis();">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title"  class="text-success"> No of coupons to be sold<span class="text-danger">*</span></label>
                        <input class="form-control" id="no_of_sold_coupon"  type="number" min="1"  name="no_of_sold_coupon" oninput="inputMembershipAnalysis()">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of food Coupon availed by the Traveller of 1000<span class="text-danger">*</span></label>
                        <input class="form-control" id="no_of_food_coupon1"  type="number" min="1"  name="no_of_food_coupon1" oninput="inputRevenueAnalysis();">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  No of food Coupon availed by the Traveller of 2000<span class="text-danger">*</span></label>
                        <input class="form-control" id="no_of_food_coupon2"  type="number" min="1"  name="no_of_food_coupon2" oninput="inputRevenueAnalysis();">
                      </div>
                      <div class="mb-3 mt-0 col-md-6" style="display:none">
                        <label for="bm-title">Total Propable Revnue for Hotel  [initial share + 2xadditional room charge] <span class="text-danger">*</span></label>
                        <input class="form-control" id="total_propable_revenue" type="text"  name="total_propable_revenue" >
                      </div>

                    </div>
                    <!--Start membership analysis-->
                    <div style="display:none">
                    <!--Scenario 1-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 1- 10%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.10) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed1" type="text"  name="coupon_availed1" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed1" type="text" name="coupon_not_availed1" >
                      </div>
                    </div>
                    <!--Scenario 2-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 2- 20%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.20) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed2" type="text"  name="coupon_availed2" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed2" type="text" name="coupon_not_availed2" >
                      </div>
                    </div>
                    <!--Scenario 3-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 3- 30%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.30) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed3" type="text"  name="coupon_availed3" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed3" type="text" name="coupon_not_availed3" >
                      </div>
                    </div>
                    <!--Scenario 4-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 4- 40%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.40) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed4" type="text"  name="coupon_availed4" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed4" type="text" name="coupon_not_availed4" >
                      </div>
                    </div>
                    <!--Scenario 5-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 5- 50%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.50) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed5" type="text"  name="coupon_availed5" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed5" type="text" name="coupon_not_availed5" >
                      </div>
                    </div>
                    <!--Scenario 6-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 6- 60%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.60) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed6" type="text"  name="coupon_availed6" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed6" type="text"name="coupon_not_availed6" >
                      </div>
                    </div>
                    <!--Scenario 7-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 7- 70%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.70) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed7" type="text"  name="coupon_availed7" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed7" type="text" name="coupon_not_availed7" >
                      </div>
                    </div>
                    <!--Scenario 8-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 8- 80%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.80) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed8" type="text"  name="coupon_availed8" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed8" type="text" name="coupon_not_availed8" >
                      </div>
                    </div>
                    <!--Scenario 9-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 9- 90%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*0.90) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed9" type="text" name="coupon_availed9" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed9" type="text" name="coupon_not_availed9" >
                      </div>
                    </div>
                    <!--Scenario 10-->
                    <h6 class="mt-3 text-center"><u>Membership/Coupon Analysis (Senario 10- 100%)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> No of Coupon availed as per the above probabity (No of coupons to be sold*1.00) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_availed10" type="text"  name="coupon_availed10" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon Not availed (No of coupons to be sold - No of Coupon availed) <span class="text-danger">*</span></label>
                        <input class="form-control" id="coupon_not_availed10" type="text" name="coupon_not_availed10" >
                      </div>
                    </div>
                    </div>  <!--End membership analysis-->
                    <!--Start membership analysis-->
                    <div style="display:none">
                    <!-- Revenue Analysis - Basic calculation-->
                    <h6 class="mt-3 text-center"><u> Revenue Analysis (Basic calculation)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed1" type="text" name="revenue_coupon_not_availed1" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [Initial share+(additional room*2)] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed1" type="text"  name="revenue_coupon_availed1" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_1" type="text"  name="food_coupon_bill_1000_1" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_1" type="text"  name="food_coupon_bill_2000_1" >
                      </div>
                    </div>
                    <!--Scenario 1-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 1)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed2" type="text"  name="revenue_coupon_not_availed2" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed2" type="text"  name="revenue_coupon_availed2" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_2" type="text"  name="food_coupon_bill_1000_2" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_2" type="text"  name="food_coupon_bill_2000_2" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue2" type="text"  name="probable_total_revenue2" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied2" type="text"  name="probable_room_occupied2" >
                      </div>
                    </div>
                    <!--Scenario 2-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 2)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed3" type="text"  name="revenue_coupon_not_availed3" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed3" type="text"  name="revenue_coupon_availed3" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_3" type="text"  name="food_coupon_bill_1000_3" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_3" type="text"  name="food_coupon_bill_2000_3" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue3" type="text"  name="probable_total_revenue3" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied3" type="text"  name="probable_room_occupied3" >
                      </div>
                    </div>
                    <!--Scenario 3-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 3)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed4" type="text"  name="revenue_coupon_not_availed4" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed4" type="text"  name="revenue_coupon_availed4" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_4" type="text"  name="food_coupon_bill_1000_4" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_4" type="text"  name="food_coupon_bill_2000_4" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue4" type="text"  name="probable_total_revenue4" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied4" type="text"  name="probable_room_occupied4" >
                      </div>
                    </div>
                    <!--Scenario 4-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 4)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed5" type="text"  name="revenue_coupon_not_availed5" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed5" type="text"  name="revenue_coupon_availed5" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_5" type="text"  name="food_coupon_bill_1000_5" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_5" type="text"  name="food_coupon_bill_2000_5" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue5" type="text"  name="probable_total_revenue5" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied5" type="text"  name="probable_room_occupied5" >
                      </div>
                    </div>
                    <!--Scenario 5-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 5)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed6" type="text"  name="revenue_coupon_not_availed6" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed6" type="text"  name="revenue_coupon_availed6" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_6" type="text"  name="food_coupon_bill_1000_6" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_6" type="text"  name="food_coupon_bill_2000_6" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue6" type="text"  name="probable_total_revenue6" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied6" type="text"  name="probable_room_occupied6" >
                      </div>
                    </div>
                    <!--Scenario 6-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 6)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed7" type="text"  name="revenue_coupon_not_availed7" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed7" type="text"  name="revenue_coupon_availed7" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_7" type="text"  name="food_coupon_bill_1000_7" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_7" type="text"  name="food_coupon_bill_2000_7" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue7" type="text"  name="probable_total_revenue7" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied7" type="text"  name="probable_room_occupied7" >
                      </div>
                    </div>
                    <!--Scenario 7-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 7)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed8" type="text"  name="revenue_coupon_not_availed8" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed8" type="text"  name="revenue_coupon_availed8" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_8" type="text"  name="food_coupon_bill_1000_8" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_8" type="text"  name="food_coupon_bill_2000_8" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue8" type="text"  name="probable_total_revenue8" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied8" type="text"  name="probable_room_occupied8" >
                      </div>
                    </div>
                    <!--Scenario 8-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 8)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed9" type="text"  name="revenue_coupon_not_availed9" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed9" type="text"  name="revenue_coupon_availed9" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_9" type="text"  name="food_coupon_bill_1000_9" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_9" type="text"  name="food_coupon_bill_2000_9" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue9" type="text"  name="probable_total_revenue9" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied9" type="text"  name="probable_room_occupied9" >
                      </div>
                    </div>
                    <!--Scenario 9-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 9)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed10" type="text"  name="revenue_coupon_not_availed10" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed10" type="text"  name="revenue_coupon_availed10" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_10" type="text"  name="food_coupon_bill_1000_10" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_10" type="text"  name="food_coupon_bill_2000_10" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue10" type="text"  name="probable_total_revenue10" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied10" type="text"  name="probable_room_occupied10" >
                      </div>
                    </div>
                    <!--Scenario 10-->
                    <h6 class="mt-3 text-center"><u> Revnue Analysis (Scenario 10)</u> </h4>
                    <div class="row g-2 mt-4">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Coupon Not availed (value same as initial share) <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_not_availed11" type="text" name="revenue_coupon_not_availed11" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Coupon availed [membership coupon availed* revenue coupon availed] <span class="text-danger">*</span></label>
                        <input class="form-control" id="revenue_coupon_availed11" type="text"  name="revenue_coupon_availed11" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 1000(discount on 1000 bill * coupon availed by traveller of 1000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_1000_11" type="text"  name="food_coupon_bill_1000_11" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">Food coupon bill 2000(discount on 2000 bill * coupon availed by traveller of 2000) <span class="text-danger">*</span></label>
                        <input class="form-control" id="food_coupon_bill_2000_11" type="text"  name="food_coupon_bill_2000_11" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success"> Probable Total revnue (coupon not availed + food coupon bill 2000)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_total_revenue11" type="text"  name="probable_total_revenue11" >
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title" class="text-success">  Probable Room Occupied if above Coupons are reddemed (membership coupon availed1 * 4 Rooms)<span class="text-danger">*</span></label>
                        <input class="form-control" id="probable_room_occupied11" type="text"  name="probable_room_occupied11" >
                      </div>
                    </div>
                    </div>
                    <!--End revenue analysis-->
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
  //scenario 4 : 40 %
  var coupon_availed4 = (no_of_sold_coupon*40)/100;
  var coupon_not_availed4 = no_of_sold_coupon - coupon_availed4;
  $('#coupon_availed4').val(coupon_availed4);
  $('#coupon_not_availed4').val(coupon_not_availed4);
  //scenario 5 : 50 %
  var coupon_availed5 = (no_of_sold_coupon*50)/100;
  var coupon_not_availed5 = no_of_sold_coupon - coupon_availed5;
  $('#coupon_availed5').val(coupon_availed5);
  $('#coupon_not_availed5').val(coupon_not_availed5);
  //scenario 6 : 60 %
  var coupon_availed6 = (no_of_sold_coupon*60)/100;
  var coupon_not_availed6 = no_of_sold_coupon - coupon_availed6;
  $('#coupon_availed6').val(coupon_availed6);
  $('#coupon_not_availed6').val(coupon_not_availed6);
  //scenario 7 : 70 %
  var coupon_availed7 = (no_of_sold_coupon*70)/100;
  var coupon_not_availed7 = no_of_sold_coupon - coupon_availed7;
  $('#coupon_availed7').val(coupon_availed7);
  $('#coupon_not_availed7').val(coupon_not_availed7);
  //scenario 8 : 80 %
  var coupon_availed8 = (no_of_sold_coupon*80)/100;
  var coupon_not_availed8 = no_of_sold_coupon - coupon_availed8;
  $('#coupon_availed8').val(coupon_availed8);
  $('#coupon_not_availed8').val(coupon_not_availed8);
  //scenario 9 : 90 %
  var coupon_availed9 = (no_of_sold_coupon*90)/100;
  var coupon_not_availed9 = no_of_sold_coupon - coupon_availed9;
  $('#coupon_availed9').val(coupon_availed9);
  $('#coupon_not_availed9').val(coupon_not_availed9);
  //scenario 10 : 100 %
  var coupon_availed10 = (no_of_sold_coupon*100)/100;
  var coupon_not_availed10 = no_of_sold_coupon - coupon_availed10;
  $('#coupon_availed10').val(coupon_availed10);
  $('#coupon_not_availed10').val(coupon_not_availed10);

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

  //revenue scenario 4
  var revenue_coupon_not_availed4 = coupon_not_availed3 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed4').val(revenue_coupon_not_availed4);

  var revenue_coupon_availed4 = coupon_availed3*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed4').val(revenue_coupon_availed4);
  //end revenue scenario 4

    //revenue scenario 5
    var revenue_coupon_not_availed5 = coupon_not_availed4 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed5').val(revenue_coupon_not_availed5);

  var revenue_coupon_availed5 = coupon_availed4*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed5').val(revenue_coupon_availed5);
  //end revenue scenario 5

    //revenue scenario 6
    var revenue_coupon_not_availed6 = coupon_not_availed5 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed6').val(revenue_coupon_not_availed6);

  var revenue_coupon_availed6 = coupon_availed5*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed6').val(revenue_coupon_availed6);
  //end revenue scenario 6

      //revenue scenario 7
      var revenue_coupon_not_availed7 = coupon_not_availed6 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed7').val(revenue_coupon_not_availed7);

  var revenue_coupon_availed7 = coupon_availed6*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed7').val(revenue_coupon_availed7);
  //end revenue scenario 7
  
  //revenue scenario 8
  var revenue_coupon_not_availed8 = coupon_not_availed7 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed8').val(revenue_coupon_not_availed8);

  var revenue_coupon_availed8 = coupon_availed7*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed8').val(revenue_coupon_availed8);
  //end revenue scenario 8

  //revenue scenario 9
  var revenue_coupon_not_availed9 = coupon_not_availed8 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed9').val(revenue_coupon_not_availed9);

  var revenue_coupon_availed9 = coupon_availed8*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed9').val(revenue_coupon_availed9);
  //end revenue scenario 9
  
    //revenue scenario 10
    var revenue_coupon_not_availed10 = coupon_not_availed9 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed10').val(revenue_coupon_not_availed10);

  var revenue_coupon_availed10 = coupon_availed9*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed10').val(revenue_coupon_availed10);
  //end revenue scenario 10

      //revenue scenario 11
      var revenue_coupon_not_availed11 = coupon_not_availed10 * $('#revenue_coupon_not_availed1').val();
  $('#revenue_coupon_not_availed11').val(revenue_coupon_not_availed11);

  var revenue_coupon_availed11 = coupon_availed10*$('#revenue_coupon_availed1').val();
  $('#revenue_coupon_availed11').val(revenue_coupon_availed11);
  //end revenue scenario 11
  

  var probable_room_occupied2 = coupon_availed1*4;
  $('#probable_room_occupied2').val(probable_room_occupied2);

  var probable_room_occupied3 = coupon_availed2*4;
  $('#probable_room_occupied3').val(probable_room_occupied3);

  var probable_room_occupied4 = coupon_availed3*4;
  $('#probable_room_occupied4').val(probable_room_occupied4);

  var probable_room_occupied5 = coupon_availed4*4;
  $('#probable_room_occupied5').val(probable_room_occupied5);
  
  var probable_room_occupied6 = coupon_availed5*4;
  $('#probable_room_occupied6').val(probable_room_occupied6);
  
  var probable_room_occupied7 = coupon_availed6*4;
  $('#probable_room_occupied7').val(probable_room_occupied7);
  
  var probable_room_occupied8 = coupon_availed7*4;
  $('#probable_room_occupied8').val(probable_room_occupied8);
  
  var probable_room_occupied9 = coupon_availed8*4;
  $('#probable_room_occupied9').val(probable_room_occupied9);
  
  var probable_room_occupied10 = coupon_availed9*4;
  $('#probable_room_occupied10').val(probable_room_occupied10);
  
  var probable_room_occupied11 = coupon_availed10*4;
  $('#probable_room_occupied11').val(probable_room_occupied11);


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
   //revenue scenario 3 end

  //revenue scenario 4 start
  var food_coupon_bill_1000_4 = $('#coupon_availed3').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_4').val(food_coupon_bill_1000_4);

  var food_coupon_bill_2000_4 = $('#coupon_availed3').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_4').val(food_coupon_bill_2000_4);
   //revenue scenario 4 end

  //revenue scenario 5 start
  var food_coupon_bill_1000_5 = $('#coupon_availed4').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_5').val(food_coupon_bill_1000_5);

  var food_coupon_bill_2000_5 = $('#coupon_availed4').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_5').val(food_coupon_bill_2000_5);
   //revenue scenario 5 end

  //revenue scenario 6 start
  var food_coupon_bill_1000_6 = $('#coupon_availed5').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_6').val(food_coupon_bill_1000_6);

  var food_coupon_bill_2000_6 = $('#coupon_availed5').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_6').val(food_coupon_bill_2000_6);
   //revenue scenario 6 end

  //revenue scenario 7 start
  var food_coupon_bill_1000_7 = $('#coupon_availed6').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_7').val(food_coupon_bill_1000_7);

  var food_coupon_bill_2000_7 = $('#coupon_availed6').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_7').val(food_coupon_bill_2000_7);
   //revenue scenario 7 end
   
  //revenue scenario 8 start
  var food_coupon_bill_1000_8 = $('#coupon_availed7').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_8').val(food_coupon_bill_1000_8);

  var food_coupon_bill_2000_8 = $('#coupon_availed7').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_8').val(food_coupon_bill_2000_8);
   //revenue scenario 8 end
   
  //revenue scenario 9 start
  var food_coupon_bill_1000_9 = $('#coupon_availed8').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_9').val(food_coupon_bill_1000_9);

  var food_coupon_bill_2000_9 = $('#coupon_availed8').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_9').val(food_coupon_bill_2000_9);
   //revenue scenario 9 end

  //revenue scenario 10 start
  var food_coupon_bill_1000_10 = $('#coupon_availed9').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_10').val(food_coupon_bill_1000_10);

  var food_coupon_bill_2000_10 = $('#coupon_availed9').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_10').val(food_coupon_bill_2000_10);
  //revenue scenario 10 end

  //revenue scenario 11 start
  var food_coupon_bill_1000_11 = $('#coupon_availed10').val()*food_coupon_bill_1000_1;
  $('#food_coupon_bill_1000_11').val(food_coupon_bill_1000_11);

  var food_coupon_bill_2000_11 = $('#coupon_availed10').val() * food_coupon_bill_2000_1;
  $('#food_coupon_bill_2000_11').val(food_coupon_bill_2000_11);
  //revenue scenario 11 end

     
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

  //revenue scenario 4
  var revenue_coupon_not_availed4 = $('#revenue_coupon_not_availed4').val();
  var revenue_coupon_availed4 = $('#revenue_coupon_availed4').val();
  var food_coupon_bill_1000_4 = $('#food_coupon_bill_1000_4').val();
  var food_coupon_bill_2000_4 = $('#food_coupon_bill_2000_4').val();
  var probable_total_revenue4 = parseInt(revenue_coupon_not_availed4)+parseInt(revenue_coupon_availed4)+parseInt(food_coupon_bill_1000_4)+parseInt(food_coupon_bill_2000_4);
  $('#probable_total_revenue4').val(probable_total_revenue4);

  //revenue scenario 5
  var revenue_coupon_not_availed5 = $('#revenue_coupon_not_availed5').val();
  var revenue_coupon_availed5 = $('#revenue_coupon_availed5').val();
  var food_coupon_bill_1000_5 = $('#food_coupon_bill_1000_5').val();
  var food_coupon_bill_2000_5 = $('#food_coupon_bill_2000_5').val();
  var probable_total_revenue5 = parseInt(revenue_coupon_not_availed5)+parseInt(revenue_coupon_availed5)+parseInt(food_coupon_bill_1000_5)+parseInt(food_coupon_bill_2000_5);
  $('#probable_total_revenue5').val(probable_total_revenue5);

  //revenue scenario 6
  var revenue_coupon_not_availed6 = $('#revenue_coupon_not_availed6').val();
  var revenue_coupon_availed6 = $('#revenue_coupon_availed6').val();
  var food_coupon_bill_1000_6 = $('#food_coupon_bill_1000_6').val();
  var food_coupon_bill_2000_6 = $('#food_coupon_bill_2000_6').val();
  var probable_total_revenue6 = parseInt(revenue_coupon_not_availed6)+parseInt(revenue_coupon_availed6)+parseInt(food_coupon_bill_1000_6)+parseInt(food_coupon_bill_2000_6);
  $('#probable_total_revenue6').val(probable_total_revenue6);

  //revenue scenario 7
  var revenue_coupon_not_availed7 = $('#revenue_coupon_not_availed7').val();
  var revenue_coupon_availed7 = $('#revenue_coupon_availed7').val();
  var food_coupon_bill_1000_7 = $('#food_coupon_bill_1000_7').val();
  var food_coupon_bill_2000_7 = $('#food_coupon_bill_2000_7').val();
  var probable_total_revenue7 = parseInt(revenue_coupon_not_availed7)+parseInt(revenue_coupon_availed7)+parseInt(food_coupon_bill_1000_7)+parseInt(food_coupon_bill_2000_7);
  $('#probable_total_revenue7').val(probable_total_revenue7);

  //revenue scenario 8
  var revenue_coupon_not_availed8 = $('#revenue_coupon_not_availed8').val();
  var revenue_coupon_availed8 = $('#revenue_coupon_availed8').val();
  var food_coupon_bill_1000_8 = $('#food_coupon_bill_1000_8').val();
  var food_coupon_bill_2000_8 = $('#food_coupon_bill_2000_8').val();
  var probable_total_revenue8 = parseInt(revenue_coupon_not_availed8)+parseInt(revenue_coupon_availed8)+parseInt(food_coupon_bill_1000_8)+parseInt(food_coupon_bill_2000_8);
  $('#probable_total_revenue8').val(probable_total_revenue8);

  //revenue scenario 9
  var revenue_coupon_not_availed9 = $('#revenue_coupon_not_availed9').val();
  var revenue_coupon_availed9 = $('#revenue_coupon_availed9').val();
  var food_coupon_bill_1000_9 = $('#food_coupon_bill_1000_9').val();
  var food_coupon_bill_2000_9 = $('#food_coupon_bill_2000_9').val();
  var probable_total_revenue9 = parseInt(revenue_coupon_not_availed9)+parseInt(revenue_coupon_availed9)+parseInt(food_coupon_bill_1000_9)+parseInt(food_coupon_bill_2000_9);
  $('#probable_total_revenue9').val(probable_total_revenue9);

  //revenue scenario 10
  var revenue_coupon_not_availed10 = $('#revenue_coupon_not_availed10').val();
  var revenue_coupon_availed10 = $('#revenue_coupon_availed10').val();
  var food_coupon_bill_1000_10 = $('#food_coupon_bill_1000_10').val();
  var food_coupon_bill_2000_10 = $('#food_coupon_bill_2000_10').val();
  var probable_total_revenue10 = parseInt(revenue_coupon_not_availed10)+parseInt(revenue_coupon_availed10)+parseInt(food_coupon_bill_1000_10)+parseInt(food_coupon_bill_2000_10);
  $('#probable_total_revenue10').val(probable_total_revenue10);

  //revenue scenario 11
  var revenue_coupon_not_availed11 = $('#revenue_coupon_not_availed11').val();
  var revenue_coupon_availed11 = $('#revenue_coupon_availed11').val();
  var food_coupon_bill_1000_11 = $('#food_coupon_bill_1000_11').val();
  var food_coupon_bill_2000_11 = $('#food_coupon_bill_2000_11').val();
  var probable_total_revenue11 = parseInt(revenue_coupon_not_availed11)+parseInt(revenue_coupon_availed11)+parseInt(food_coupon_bill_1000_11)+parseInt(food_coupon_bill_2000_11);
  $('#probable_total_revenue11').val(probable_total_revenue11);
}
</script>
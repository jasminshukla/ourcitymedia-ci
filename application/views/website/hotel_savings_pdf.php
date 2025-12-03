<link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/bootstrap.css');?>">
<div class="page-body">
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header">
                  <div class="row">
                  <div class="col-sm-6">
                    <h5>Hotel Savings</h5>
                  </div>
                 </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive" id="tb">
                      <table class="table table-bordered" id="mytable">
                        <thead>
                          <tr style="background: yellow;">
                            <th scope="col">S. No.</th>
                            <th scope="col">Conceptulisation for Membership/Coupons</th>
                            <th scope="col">Calculation</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td> 1</td>
                            <td> Total Number of Rooms (Given by the Property Owner)</td>
                            <td> <?= $_POST['no_of_room']; ?></td>
                          </tr> 
                          <tr>
                            <td> 2</td>
                            <td>  Overall Membership /Coupon Pricing for Cutomer (Price decided mutually )</td>
                            <td> <?= $_POST['overall_coupon_pricing']; ?></td>
                          </tr> 
                          <tr>
                            <td> 3</td>
                            <td>  Initial share (To be received by property owner when Coupon sold)</td>
                            <td> <?= to_decimal($_POST['initial_share_received_by_property_owner']); ?></td>
                          </tr> 
                          <tr>
                            <td> 4</td>
                            <td>  Additional room @ 50% (if traveller come & availed the coupons) </td>
                            <td> <?= to_decimal($_POST['additional_room_charge']); ?></td>
                          </tr> 
                          <tr>
                            <td> 5</td>
                            <td>  Food discount of 300 on food bill of 1000  (bill 1000 - Discount 300= 700 )</td>
                            <td> <?= $_POST['food_discount1']; ?></td>
                          </tr>
                          <tr>
                            <td> 6</td>
                            <td>   No of coupons to be sold in the market (Mutually agreed) </td>
                            <td> <?= $_POST['no_of_sold_coupon']; ?></td>
                          </tr> 
                          <tr>
                            <td> 7</td>
                            <td>  Food discount of 600 on food bill of 2000(bill 2000 - Discount 700=1300)</td>
                            <td> <?= $_POST['food_discount2']; ?></td>
                          </tr> 
                          <tr>
                            <td> 8</td>
                            <td>  No of food Coupon availed by the Traveller of 1000 -Sr no 5 </td>
                            <td> <?= $_POST['no_of_food_coupon1']; ?></td>
                          </tr> 
                          <tr>
                            <td> 9</td>
                            <td>  No of food Coupon availed by the Traveller of 2000 Sr No 6 </td>
                            <td> <?= $_POST['no_of_food_coupon2']; ?></td>
                          </tr> 
                          <tr>
                            <td> 10</td>
                            <td>  Total Propable Revnue for Hotel </td>
                            <td> <?= to_decimal($_POST['total_propable_revenue']); ?></td>
                          </tr>                          
                        </tbody>
                      </table>
                    </div>
                    <!--Membership/Coupon Analysis-->
                    <div class="table-responsive" id="tb">
                      <table class="table table-bordered" id="mytable">
                        <thead>
                          <tr style="background: orange;">
                            <th scope="col">S. No.</th>
                            <th scope="col"> Membership/Coupon Analysis</th>
                            <th scope="col"> Senario I </th>
                            <th scope="col"> Senario II </th>
                            <th scope="col"> Senario III </th>
                            <th scope="col"> Senario IV </th>
                            <th scope="col"> Senario V </th>
                            <th scope="col"> Senario VI </th>
                            <th scope="col"> Senario VII </th>
                            <th scope="col"> Senario VIII </th>
                            <th scope="col"> Senario IX </th>
                            <th scope="col"> Senario X </th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td> 11</td>
                            <td>  Assued Probability of Traveller availing coupons (probability of availment) </td>
                            <td> 0.10</td>
                            <td> 0.20</td>
                            <td> 0.30</td>
                            <td> 0.40</td>
                            <td> 0.50</td>
                            <td> 0.60</td>
                            <td> 0.70</td>
                            <td> 0.80</td>
                            <td> 0.90</td>
                            <td> 1.00</td>
                          </tr> 
                          <tr>
                            <td> 12</td>
                            <td>   No of Coupon availed as per the above probabity (Sr no 7C * Sr no 8D/E/F….) </td>
                            <td> <?= to_decimal($_POST['coupon_availed1']); ?></</td>
                            <td> <?= to_decimal($_POST['coupon_availed2']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_availed3']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_availed4']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_availed5']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_availed6']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_availed7']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_availed8']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_availed9']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_availed10']); ?></td>
                          </tr> 
                          <tr>
                            <td> 13</td>
                            <td>   Coupon Not availed (Sr no 7C- Sr no 9D/E/F….) </td>
                            <td> <?= to_decimal($_POST['coupon_not_availed1']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed2']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed3']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed4']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed5']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed6']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed7']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed8']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed9']); ?></td>
                            <td> <?= to_decimal($_POST['coupon_not_availed10']); ?></td>
                          </tr>            
                        </tbody>
                      </table>
                    </div>
                    <!--Revenue Analysis-->
                    <div class="table-responsive" id="tb">
                      <table class="table table-bordered" id="mytable">
                        <thead>
                          <tr style="background: lightblue;">
                            <th scope="col">S. No.</th>
                            <th scope="col"> Revenue Analysis</th>
                            <th scope="col">  Basic Calculation</th>
                            <th scope="col">  Revenue Senario I </th>
                            <th scope="col">  Revenue Senario II </th>
                            <th scope="col">  Revenue Senario III </th>
                            <th scope="col">  Revenue Senario IV </th>
                            <th scope="col">  Revenue Senario V </th>
                            <th scope="col">  Revenue Senario VI </th>
                            <th scope="col">  Revenue Senario VII </th>
                            <th scope="col">  Revenue Senario VIII </th>
                            <th scope="col">  Revenue Senario IX </th>
                            <th scope="col">  Revenue Senario X </th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td> 14</td>
                            <td>   Coupon Not availed</td>
                            <td> <?= to_decimal($_POST['revenue_coupon_not_availed1']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed2']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed3']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed4']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed5']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed6']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed7']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed8']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed9']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed10']); ?></td>
                            <td><?= to_decimal($_POST['revenue_coupon_not_availed11']); ?></td>
                          </tr> 
                          <tr>
                            <td> 15</td>
                            <td>  Coupon availed </td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed1']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed2']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed3']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed4']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed5']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed6']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed7']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed8']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed9']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed10']); ?></td>
                            <td> <?= to_decimal($_POST['revenue_coupon_availed11']); ?></td>
                          </tr> 
                          <tr>
                            <td> 16</td>
                            <td>  Food Coupon -bill 1000 </td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_1']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_2']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_3']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_4']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_5']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_6']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_7']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_8']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_9']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_10']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_1000_11']); ?></td>
                          </tr>  
                          <tr>
                            <td> 17</td>
                            <td>  Food Coupon -bill 2000 </td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_1']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_2']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_3']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_4']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_5']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_6']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_7']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_8']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_9']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_10']); ?></td>
                            <td> <?= to_decimal($_POST['food_coupon_bill_2000_11']); ?></td>
                          </tr>   
                          <tr>
                            <td> 18</td>
                            <td>  Probable Total revnue (Rooms + Food)</td>
                            <td> </td>
                            <td> <?= to_decimal($_POST['probable_total_revenue2']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue3']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue4']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue5']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue6']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue7']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue8']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue9']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue10']); ?></td>
                            <td> <?= to_decimal($_POST['probable_total_revenue11']); ?></td>
                          </tr>  
                          <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                          </tr>    
                          <tr>
                            <td> 19</td>
                            <td>  Probable Room Occupied if above Coupons are reddemed </td>
                            <td> </td>
                            <td> <?= to_decimal($_POST['probable_room_occupied2']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied3']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied4']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied5']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied6']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied7']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied8']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied9']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied10']); ?></td>
                            <td> <?= to_decimal($_POST['probable_room_occupied11']); ?></td>
                          </tr>           
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>

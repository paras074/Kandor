<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8">
      <title>Reports</title>
      <style>
         body{font-family:'helvetica';}
         table {font-family: 'helvetica';border-collapse: collapse;width: 100%;}
         td, th {font-family: 'helvetica'; text-align: center;padding: 18px;}
         span {font-family: 'helvetica';}
      </style>
   </head>
   <body>
      <?php
         if(isset($err)){ 
           echo "<h1>No Record Found !</h1>";
         }
         else{ ?>
      <div style="margin: 30px auto;display: block;max-width: 800px;">
      <div style="text-align: center;">
    <h2 style="font-family: 'helvetica'; font-weight: bold;font-size: 20px;margin-top: 12px; margin:20px;"><span>Report</span> </h2>
    </div>
      <fieldset style="margin: 30px auto;border: 1px solid #F6B712; box-shadow:0 0 15px 0 rgba(236, 189, 70, 0.3);border-radius: 9px;" >
<div style="padding: 4px 20px;color: #000;display: table;font-family: 'helvetica';text-align: center;font-weight: normal;width: auto;font-size: 22px;margin: -30px auto;background: #fff;"><?= $user_data->business_name ?></div>          
<table style="margin: 40px 0px 10px 0;">
  <tr>
    <th style="font-family: 'helvetica';padding: 0px;font-size: 30px; font-weight:bold; color:#F6B712; width:200px;"><?= $total_order ?></th>
    <th style="font-family: 'helvetica';padding: 0px;font-size: 30px; font-weight:bold; color:#F6B712; width:200px;"><?= $completed_order ?></th> 
    <th style="font-family: 'helvetica';padding: 0px;font-size: 30px; font-weight:bold; color:#F6B712; width:200px;"><?= $cancelled_order ?></th> 
  </tr>
  <tr>
    <td style="font-family: 'helvetica';font-weight: normal;font-size: 15px;padding: 10px 0px;">Total Order</td>
    <td style="font-family: 'helvetica';font-weight: normal;font-size: 15px;padding: 10px 0px;">Completed Orders</td>
    <td style="font-family: 'helvetica';font-weight: normal;font-size: 15px;padding: 10px 0px;">Cancelled Orders</td>
  </tr>
</table>
  </fieldset>

         <div style="text-align:center;">
            <h1 style="font-family: 'helvetica';margin: 30px 0px;font-size: 30px; color: #FF284B;">Order Summary</h1>
         </div>
         <?php
            $grouped_orders = [];
            foreach ($order_users_list as $order) {
               $key = $order->year . '-' . $order->month;
               if (!isset($grouped_orders[$key])) {
                  $grouped_orders[$key] = [];
               }
               $grouped_orders[$key][] = $order;
            }
         ?>
         <table style="margin: 30px 0px;">
            <tr style="color: #fff;background: #ECBD46;">
               <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">S.No</th>
               <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">User Detail</th>
               <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Service / Product</th>
               <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Date</th>
               <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Order Cost</th>
               <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Partner Cost</th>
            </tr>
            <?php foreach ($grouped_orders as $month_year => $orders): ?>
               <tr class="month-header">
                  <td colspan="6" style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px; background: #9146FA;"><?= date("F Y", strtotime($month_year . '-01')) ?></td>
               </tr>
               <?php
                  if(isset($orders) && count($orders) > 0){
                     foreach ($orders as $key => $value) { 
                        $amount = $value->bookingtable->amt_to_be_paid;
                        $cus_amt = $value->bookingtable->partner_amount != '' ? $value->bookingtable->partner_amount : '--';
                        $shipping_cost = $value->bookingtable->shipping_cost != '' ? $value->bookingtable->shipping_cost : '';
                        $partner_id = $value->profile_id;
                        $partner_detail  = \App\Models\User::where('id', $partner_id)->first();
                  ?>
                  <tr>
                     <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;">ORD-<?= $value->order_id ?></td>

                     <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"><?= $value->user_name ?><br><?= $value->user_email ?></td>

                     <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"><?= $value->service_name ?></td>

                     <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"><?= date("d M, Y" , strtotime($value->booking_date)) ?></td>
                     
                     <?php if($value->bookingtable->is_cancelled == 1) : ?>
                        
                        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;">
                           <span style="background: #bb2124;color: #fff;border-radius: 23px;padding: 8px;display: inline-block;">
                              <span>£<?= $value->price ?></span> <br> 
                              Cancelled
                           </span>
                        </td>

                        <?php if($value->bookingtable->partner_amount != '') : ?>
                           <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;">
                              <span style="background: #bb2124;color: #fff;border-radius: 23px;padding: 8px;display: inline-block;">
                                 <span style="text-decoration: line-through;">£<?= $cus_amt ?></span> <br>
                                 Cancelled
                              </span>
                           </td>
                        <?php else : ?>
                           --
                        <?php endif; ?> 

                     <?php else: ?>

                        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;">
                           £<?=$value->price ?>
                        </td>

                        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;">

                           <?php if($value->bookingtable->partner_amount != '') : ?>

                              <span style="display: inline-block;<?php if ($value->payment_status == 'completed') { ?>background: #5f8670;color: #fff;border-radius: 23px;padding: 8px;<?php } else { ?>background: #FAD200;color: #fff;border-radius: 23px; padding: 8px;
                              <?php } ?>">
                                 £<?= $cus_amt ?> <?php if($shipping_cost != '') : ?> + £<?= $shipping_cost ?> <?php endif; ?>
                                 <br>
                                 <?= $value->payment_status == 'completed' ? 'Completed' : 'Pending' ?>
                              </span>

                           <?php else : ?>
                              --
                           <?php endif; ?> 

                        </td>

                     <?php endif; ?>

                  </tr>
               <?php } } ?>
            <?php endforeach; ?>
         </table>
      </div>
      <?php  } ?>
   </body>
</html>
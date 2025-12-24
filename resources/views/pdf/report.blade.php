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
}else{ ?>
<div style="margin: 30px auto;display: block;max-width: 800px;">
<div style="text-align: center;">

<span style="font-size: 15px;margin: 10px 0px;">Report</span>
<h2 style="font-family: 'helvetica'; font-weight: bold;font-size: 20px;margin-top: 12px; margin:20px;"><span><?= date_format(date_create($startDate),"d F Y"); ?></span> - <span style="color: #F6B712;"><?= date_format(date_create($endDate),"d F Y"); ?></span> </h2>
</div>
<fieldset style="margin: 30px auto;border: 1px solid #F6B712; box-shadow:0 0 15px 0 rgba(236, 189, 70, 0.3);border-radius: 9px;" >
<div style="padding: 4px 20px;color: #000;display: table;font-family: 'helvetica';text-align: center;font-weight: normal;width: auto;font-size: 22px;margin: -30px auto;background: #fff;"><?= $user_data->business_name ?></div>          
<table style="margin: 40px 0px 10px 0;">
  <tr>
    <th style="font-family: 'helvetica';padding: 0px;font-size: 30px; font-weight:bold; color:#F6B712; width:200px;">£<?= $price_total ?></th>
    <th style="font-family: 'helvetica';padding: 0px;font-size: 30px; font-weight:bold; color:#F6B712; width:200px;"><?= $total_orders ?></th> 
    <!-- <th style="font-family: 'helvetica';padding: 0px;font-size: 30px; font-weight:bold; color:#F6B712; width:200px;"><?php // echo $assignpayment ?>%</th>  -->
  </tr>
  <tr>
    <td style="font-family: 'helvetica';font-weight: normal;font-size: 15px;padding: 10px 0px;">Revenue</td>
    <td style="font-family: 'helvetica';font-weight: normal;font-size: 15px;padding: 10px 0px;">Total Orders</td>
    <!-- <td style="font-family: 'helvetica';font-weight: normal;font-size: 15px;padding: 10px 0px;">Assign Payment</td> -->
  </tr>
</table>
  </fieldset>
  



<div style="text-align:center;">
<h1 style="font-family: 'helvetica';margin: 30px 0px;font-size: 30px; color: #FF284B;">Order Summary</h1>	
</div>
<table style="margin: 30px 0px;">
  <tr style="color: #fff;background: #FF284B;">
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">S.No</th>
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">User Name</th>
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">User Email</th>
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Order Description</th>
	<th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Order Cost</th>
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Order Take Home</th>
	 
  </tr>
  <?php
    if(isset($order_users_list) && count($order_users_list) > 0){
      foreach ($order_users_list as $key => $value) { ?>
      <tr>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;">
          <?php // echo $key+1 ?> 
          ORD-<?= $value->order_id ?>
        </td>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"><?= $value->user_name ?></td>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"><?= $value->user_email ?></td>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"><?= $value->service_name ?></td>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;">£<?=$value->price ?></td>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px; background:#F6B712">
          <?php
            $cus_amt = $value->bookingtable->partner_amount != '' ? $value->bookingtable->partner_amount : '--';
            $shipping_cost = $value->bookingtable->shipping_cost != '' ? $value->bookingtable->shipping_cost : '';
          ?>
          <!-- £<?php // echo $value->price * ($assignpayment/100); ?> -->
           £<?= $cus_amt ?> <?php if($shipping_cost != '') : ?> + £<?= $shipping_cost ?> <?php endif; ?>
        </td>
       </td>
      </tr>
      <?php } } ?>
</table>
<?php 
					$total_ratings = 0;
					$total_count = 0;
					$average_rating = 0;
					foreach ($reviews_count as $key1 => $value1) {
						$total_ratings += $value1->rating * $value1->count;
						$total_count += $value1->count;
						if ($total_count > 0) {
							$average_rating = $total_ratings / $total_count;
							$average_rating = round($average_rating, 1);
						}else{$average_rating = 0; }		
					}
        ?>
<div style="text-align:center; display: none;">
<h1 style="font-family: 'helvetica';margin: 40px 0px 0px;font-size: 30px; color: #FF284B;">Ratings Breakdown</h1>	
</div>


<div style="font-family: 'helvetica';margin: auto;width: 100%;display: block; display:none;">
<table style="margin: 20px 0px 10px 0px;">
<tbody>
<tr>
  <td  style="width: 50%;border-right: 1px solid #808080;">
    <div style="margin: 10px auto;padding: 20px 0px;">
      <span style="font-family: 'helvetica';font-weight: bold;font-size: 50px; color: #FF284B;"><?= $average_rating ?></span>
	  <span style="font-family: 'helvetica';display: block;margin-top: -60px;margin-left: 86px;font-size: 25px;font-weight: bold;">/5</span>
    </div>
    <div >
    <!-- <i data-star="<?php //$average_rating ?>"></i> -->


    <!-- <img src="{{ url('image/star-like.png') }}" alt="Image Description" style="width: 15px; height: auto; margin-right: 10px;"> -->

    <?php 
      if($average_rating == 0){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star0.png')."' alt='star 0' />";
      }
      if($average_rating == 1){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star1.png')."' alt='star 1' />";
      }
      if($average_rating == 2){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star2.png')."' alt='star 2' />";
      }
      if($average_rating == 3){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star3.png')."' alt='star 3' />";
      }
      if($average_rating == 4){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star4.png')."' alt='star 4' />";
      }
      if($average_rating == 5){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star5.png')."' alt='star 5' />";
      }
      if($average_rating > 0 && $average_rating < 1 ){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star0_5.png')."' alt='star 0.5' />";
      }
      if($average_rating > 1 && $average_rating < 2 ){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star1_5.png')."' alt='star 1.5' />";
      }
      if($average_rating > 2 && $average_rating < 3 ){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star2_5.png')."' alt='star 2.5' />";
      }
      if($average_rating > 3 && $average_rating < 4 ){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star3_5.png')."' alt='star 3.5' />";
      }
      if($average_rating > 4 && $average_rating < 5 ){
          echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star4_5.png')."' alt='star 4.5' />";
      }
    ?>



    </div>
  </td>
  
<td  style="width: 50%;">
<table style="width: 100%;border-collapse: collapse;">

<?php $jkey = 5;
foreach ($reviews_count as $key1 => $value1) { ?>
    <tr>
        <td style="padding: 5px;text-align: center;width: 15%;vertical-align: middle; ">
		<span><?= $jkey; ?></span>
            <img src="{{ url('image/star-like.png') }}" alt="Image Description" style="width: 15px; height: auto;">
        </td>

        <td style="padding: 5px;text-align: center;vertical-align: middle;width: 60%;">
            <div style="width: 100%;background-color: #C1C1C1;border-radius: 20px;">
                <div style="height: 7px;background-color: #F6B712;width: <?= $total_count != 0 ? ($value1->count/$total_count) * 100 : 0 ?>%;text-align: center;line-height: 20px;color: white;border-radius: 20px;">
                </div>
            </div>
        </td>

        <td style="padding: 5px;text-align: center;vertical-align: middle;width: 15%; ">
        <?= $total_count != 0 ? ($value1->count/$total_count) * 100 : 0 ?>%
        </td>
    </tr>
    <?php $jkey = $jkey -1; } ?>
</table>
  
  </td>
</tr>
</tbody>
</table>
</div>



<div style="text-align:center;">
<h1 style="font-family: 'helvetica'; margin: 40px 0px;font-size: 30px; color: #FF284B;">Popular Services</h1>	
</div>
<table>
  <tr style="color: #fff;background: #ECBD46;">
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">S.No</th>
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Service Name	</th>
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Price (£) </th>
    <th style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 8px;">Total Sales</th>
  </tr>
  <?php
  if(isset($order_users_list_count) && count($order_users_list_count) > 0){
    foreach ($order_users_list_count as $key7 => $value7) { ?>
      <tr>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"> <?= $key7+1 ?></td>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"> <?= $value7->service_name ?> </td>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"> <?= $value7->price ?> GBP</td>
        <td style="font-family: 'helvetica';font-size: 12px;border: 1px solid #dddddd;text-align: center;padding: 10px;"> <?= $value7->count ?> </td>
      </tr>
      <?php } } ?>
</table>
<div style="text-align:center; display: none;">
<h1 style="font-family: 'helvetica';margin: 40px 0px;font-size: 30px; color: #FF284B;">Top Rated Reviews</h1>	
</div>

<table style="width: 80%; margin: 0 auto; text-align: center; display: none;">
  <tr style="color: #fff; background: #FF284B;">
    <th style="font-family: 'Helvetica Neue', sans-serif; font-size: 12px; border: 1px solid #dddddd; text-align: center; padding: 8px;">Rating</th>
    <th style="font-family: 'Helvetica Neue', sans-serif; font-size: 12px; border: 1px solid #dddddd; text-align: center; padding: 8px;">Customer Name</th>
    <th style="font-family: 'Helvetica Neue', sans-serif; font-size: 12px; border: 1px solid #dddddd; text-align: center; padding: 8px;">Service Name</th>
  </tr>

  <?php if(count($reviews) > 0): ?>	

      <?php foreach ($reviews as $key6 => $value6) {

      // Example usage:
      $starRating = $value6->rating; 

      $maxRating = 5; 
      $percentage = ($starRating / $maxRating) * 100;
      $ppr_ = $percentage . "%"; 

      ?>

      <tr>
        <td style="font-family: 'helvetica'; font-size: 12px; border: 1px solid #dddddd; text-align: center; width: 33%;">
          <div style="position: relative; width: 100%;  height: 10px;">
          <?php 
              if($starRating == 0){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star0.png')."' alt='star 0' />";
              }
              if($starRating == 1){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star1.png')."' alt='star 1' />";
              }
              if($starRating == 2){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star2.png')."' alt='star 2' />";
              }
              if($starRating == 3){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star3.png')."' alt='star 3' />";
              }
              if($starRating == 4){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star4.png')."' alt='star 4' />";
              }
              if($starRating == 5){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star5.png')."' alt='star 5' />";
              }
              if($starRating > 0 && $starRating < 1 ){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star0_5.png')."' alt='star 0.5' />";
              }
              if($starRating > 1 && $starRating < 2 ){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star1_5.png')."' alt='star 1.5' />";
              }
              if($starRating > 2 && $starRating < 3 ){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star2_5.png')."' alt='star 2.5' />";
              }
              if($starRating > 3 && $starRating < 4 ){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star3_5.png')."' alt='star 3.5' />";
              }
              if($starRating > 4 && $starRating < 5 ){
                  echo "<img style='width: 74px; margin: 0 auto; display: table' src='".url('image/star4_5.png')."' alt='star 4.5' />";
              }
          ?>


          </div>
        </td>
        <td style="font-family: 'helvetica'; font-size: 12px; border: 1px solid #dddddd; text-align: center; padding: 10px; width: 33%;"><?= $value6->customer_name ?></td>
        <td style="font-family: 'helvetica'; font-size: 12px; border: 1px solid #dddddd; text-align: center; padding: 10px; width: 33%;"><?= $value6->service_name ?></td>
      </tr>
      <?php } ?>

    <?php else: ?>
                  
      <tr><td colspan = 3 style="font-size: 14px; font-weight: normal;"> Reviews Not Found!</td></tr>
      
    <?php endif; ?>

</table>


<table style="margin:10px 0px">
  <tbody>
  <tr>
<td style="margin: 0px;text-align: left;width:60%;padding: 0px;">
</td>
<td style="margin: 0px;text-align: left;width:40%;padding: 0px;">
<p style="font-family: 'helvetica';color: #bebdc0;font-size: 14px;">
For any additional questions about your</br> Monthly Report please reach out via:
</p>
<p style="margin-bottom: 5px;">
<img src="{{ url('image/phone.png') }}" style="width: 14px;">
<span style="font-family: 'helvetica';vertical-align: top;color: #FF284B;font-size: 14px;font-weight: normal;margin-left: 10px;">+442039665819</span>
</p>
<p style="margin: 0px;">
<img src="{{ url('image/mail.png') }}" style="width: 14px;">
<span style="font-family: 'helvetica';vertical-align: top;color: #FF284B;font-size: 14px;font-weight: normal;margin-left: 10px;">hello@k.works</span>
</p>
</td>
</tr>
</tbody>
</table>
</div>
<?php  } ?>
</body>
</html>


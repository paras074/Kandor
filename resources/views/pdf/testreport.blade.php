<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Reports</title>
</head>

<body>

<?php $avg_rating = 3.7; ?>
<span>
<?php 
    if($avg_rating == 0){
        echo "<img src=".url('image/star0.png')." alt='star 0' />";
    }
    if($avg_rating == 1){
        echo "<img src=".url('image/star1.png')." alt='star 1' />";
    }
    if($avg_rating == 2){
        echo "<img src=".url('image/star2.png')." alt='star 2' />";
    }
    if($avg_rating == 3){
        echo "<img src=".url('image/star3.png')." alt='star 3' />";
    }
    if($avg_rating == 4){
        echo "<img src=".url('image/star4.png')." alt='star 4' />";
    }
    if($avg_rating == 5){
        echo "<img src=".url('image/star5.png')." alt='star 5' />";
    }
    if($avg_rating > 0 && $avg_rating < 1 ){
        echo "<img src=".url('image/star0_5.png')." alt='star 0.5' />";
    }
    if($avg_rating > 1 && $avg_rating < 2 ){
        echo "<img src=".url('image/star1_5.png')." alt='star 1.5' />";
    }
    if($avg_rating > 2 && $avg_rating < 3 ){
        echo "<img src=".url('image/star2_5.png')." alt='star 2.5' />";
    }
    if($avg_rating > 3 && $avg_rating < 4 ){
        echo "<img src=".url('image/star3_5.png')." alt='star 3.5' />";
    }
    if($avg_rating > 4 && $avg_rating < 5 ){
        echo "<img src=".url('image/star4_5.png')." alt='star 4.5' />";
    }
?>
</span>
</body>
</html>


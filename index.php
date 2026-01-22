<?php
include "includes/header.php";

$flights = [
    ["flightNo"=>"PR 101","airline"=>"Philippine Airlines","from"=>"MNL","to"=>"CEB","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Manila","departure"=>"2026-01-25 08:00","duration"=>90,"image"=>"ceb.jpg","type"=>"domestic"],
    ["flightNo"=>"5J 210","airline"=>"Cebu Pacific","from"=>"MNL","to"=>"DVO","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Manila","departure"=>"2026-01-25 09:30","duration"=>120,"image"=>"dvo.jpg","type"=>"domestic"],
    ["flightNo"=>"Z2 330","airline"=>"AirAsia","from"=>"CRK","to"=>"ILO","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Manila","departure"=>"2026-01-25 11:00","duration"=>75,"image"=>"ilo.jpg","type"=>"domestic"],
    ["flightNo"=>"PR 420","airline"=>"Philippine Airlines","from"=>"MNL","to"=>"PPS","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Manila","departure"=>"2026-01-25 13:00","duration"=>80,"image"=>"pps.jpg","type"=>"domestic"],
    ["flightNo"=>"5J 555","airline"=>"Cebu Pacific","from"=>"CEB","to"=>"BCD","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Manila","departure"=>"2026-01-25 15:00","duration"=>50,"image"=>"bcd.jpg","type"=>"domestic"],

    ["flightNo"=>"PR 202","airline"=>"Philippine Airlines","from"=>"MNL","to"=>"HND","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Tokyo","departure"=>"2026-01-25 10:00","duration"=>240,"image"=>"tokyo.jpg","type"=>"international"],
    ["flightNo"=>"5J 820","airline"=>"Cebu Pacific","from"=>"MNL","to"=>"SIN","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Singapore","departure"=>"2026-01-25 12:00","duration"=>220,"image"=>"singapore.jpg","type"=>"international"],
    ["flightNo"=>"PR 510","airline"=>"Philippine Airlines","from"=>"MNL","to"=>"ICN","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Seoul","departure"=>"2026-01-25 14:00","duration"=>260,"image"=>"seoul.jpg","type"=>"international"],
    ["flightNo"=>"Z2 700","airline"=>"AirAsia","from"=>"MNL","to"=>"BKK","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Bangkok","departure"=>"2026-01-25 16:00","duration"=>210,"image"=>"bangkok.jpg","type"=>"international"],
    ["flightNo"=>"PR 610","airline"=>"Philippine Airlines","from"=>"MNL","to"=>"DXB","originTZ"=>"Asia/Manila","destTZ"=>"Asia/Dubai","departure"=>"2026-01-25 18:00","duration"=>540,"image"=>"dubai.jpg","type"=>"international"]
];
?>

<h2>Domestic Flights</h2>
<div class="grid">

<?php
for($i=0;$i<count($flights);$i++){

    if($flights[$i]['type'] != "domestic") continue;

    $depTime = new DateTime($flights[$i]['departure'], new DateTimeZone($flights[$i]['originTZ']));
    $arrTime = clone $depTime;
    $arrTime->add(new DateInterval("PT".$flights[$i]['duration']."M"));

    $statuses = ["On Time","Boarding","Departed"];
    $flightStatus = $statuses[array_rand($statuses)];

    $imgPath = "img/".$flights[$i]['image'];
    if(!file_exists($imgPath)){
        $imgPath = "img/default.jpg";
    }

    echo '<div class="card" style="margin-bottom: 18px;">';
?>

<img src="<?php echo $imgPath; ?>" style="border-bottom:1px solid #ccc;">

<div class="card-content" style="padding: 18px 14px;">
    <h3><?php echo $flights[$i]['flightNo']; ?></h3>
    <div class="route"><?php echo $flights[$i]['from']; ?> → <?php echo $flights[$i]['to']; ?></div>

    <div class="meta" style="margin-top:6px;">
        Departure: <?php echo $depTime->format("M d, Y h:i A"); ?> (<?php echo $flights[$i]['originTZ']; ?>)<br>
        Arrival: <?php echo $arrTime->format("M d, Y h:i A"); ?> (<?php echo $flights[$i]['destTZ']; ?>)<br>
        Duration: <?php echo $depTime->diff($arrTime)->h; ?>h <?php echo $depTime->diff($arrTime)->i; ?>m
    </div>

    <span class="badge"><?php echo $flightStatus; ?></span>
</div>

<?php
    echo '</div>';

}
?>

</div>

<h2>International Flights</h2>
<div class="grid">

<?php
for($i=0;$i<count($flights);$i++){
    if($flights[$i]['type'] != "international") continue;

    $depTime = new DateTime($flights[$i]['departure'], new DateTimeZone($flights[$i]['originTZ']));
    $arrTime = clone $depTime;
    $arrTime->add(new DateInterval("PT".$flights[$i]['duration']."M"));
    $arrTime->setTimezone(new DateTimeZone($flights[$i]['destTZ']));

    $statuses = ["On Time","Boarding","Departed"];
    $flightStatus = $statuses[array_rand($statuses)];

    $imgPath = "img/".$flights[$i]['image'];
    if(!file_exists($imgPath)){
        $imgPath = "img/default.jpg";
    }

    echo '<div class="card" style="margin-bottom: 18px;">';
?>

<img src="<?php echo $imgPath; ?>" style="border-bottom:1px solid #ccc;">

<div class="card-content" style="padding: 18px 14px;">
    <h3><?php echo $flights[$i]['flightNo']; ?></h3>
    <div class="route"><?php echo $flights[$i]['from']; ?> → <?php echo $flights[$i]['to']; ?></div>

    <div class="meta" style="margin-top:6px;">
        Departure: <?php echo $depTime->format("M d, Y h:i A"); ?> (<?php echo $flights[$i]['originTZ']; ?>)<br>
        Arrival: <?php echo $arrTime->format("M d, Y h:i A"); ?> (<?php echo $flights[$i]['destTZ']; ?>)<br>
        Duration: <?php echo $depTime->diff($arrTime)->h; ?>h <?php echo $depTime->diff($arrTime)->i; ?>m
    </div>

    <span class="badge"><?php echo $flightStatus; ?></span>
</div>

<?php
    echo '</div>';

}
?>

</div>

<?php include "includes/footer.php"; ?>

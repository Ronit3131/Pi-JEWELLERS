<?php

/* =========================
GOLD LIVE PRICE
========================= */

function getGoldLivePrice($conn, $grams, $karat) {

$stmt = $conn->prepare("
SELECT rate_per_gram 
FROM metal_rates 
WHERE metal_type='gold'
LIMIT 1
");

$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
$stmt->close();
return 0;
}

$row = $res->fetch_assoc();
$rate = (float)$row['rate_per_gram'];

$stmt->close();

/* PURE GOLD WEIGHT */

$pureWeight = $grams * ($karat / 24);

/* FINAL PRICE */

return $pureWeight * $rate;

}



/* =========================
PLATINUM LIVE PRICE
========================= */

function getPlatinumLivePrice($conn, $grams, $purity){

$stmt = $conn->prepare("
SELECT rate_per_gram
FROM metal_rates
WHERE metal_type='platinum'
LIMIT 1
");

$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
$stmt->close();
return 0;
}

$row = $res->fetch_assoc();
$rate = (float)$row['rate_per_gram'];

$stmt->close();

/* PURE PLATINUM WEIGHT */

$pureWeight = $grams * ($purity / 1000);

/* FINAL PRICE */

return $pureWeight * $rate;

}



/* =========================
DIAMOND LIVE PRICE
========================= */

function getDiamondLivePrice($conn, $carat, $cut, $color, $clarity){

$stmt = $conn->prepare("
SELECT price_per_carat
FROM diamond_rates
WHERE cut=? AND color=? AND clarity=?
LIMIT 1
");

$stmt->bind_param("sss", $cut, $color, $clarity);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    $stmt->close();
    return 0;
}

$row = $res->fetch_assoc();
$rate = (float)$row['price_per_carat'];

$stmt->close();

/* FINAL PRICE */
return $carat * $rate;

}

?>

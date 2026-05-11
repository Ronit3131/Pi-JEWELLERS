<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

include("../includes/db.php");

/* ========================= CONFIG ========================= */
$apiKey = "goldapi-agk42f19mm0pjhd0-io"; // 🔴 Put your GoldAPI key here

/* ========================= FUNCTION: UPDATE METAL ========================= */
function updateMetal($conn, $apiKey, $metalCode, $metalType)
{

    echo "<h3>Checking $metalType...</h3>";

    /* =========================
     CHECK LAST UPDATE
     ========================= */
    $stmt = $conn->prepare("SELECT last_api_update FROM metal_rates WHERE metal_type=?");
    $stmt->bind_param("s", $metalType);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    // Skip if updated recently (60 sec for testing)
    if ($row && $row['last_api_update'] != NULL) {
        $last = strtotime($row['last_api_update']);
        $now = time();

        if (($now - $last) < 60) {
            echo strtoupper($metalType) . " skipped (recently updated)<br>";
            return;
        }
    }

    /* =========================
     API CALL
     ========================= */
    $url = "https://www.goldapi.io/api/$metalCode/INR";

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_HTTPHEADER => [
            "x-access-token: $apiKey", // ✅ FIXED HEADER
            "Content-Type: application/json"
        ]
    ]);

    $response = curl_exec($ch);

    if (!$response) {
        echo "CURL ERROR: " . curl_error($ch) . "<br>";
        curl_close($ch);
        return;
    }

    curl_close($ch);

    $data = json_decode($response, true);

    /* =========================
     DEBUG (REMOVE IN PRODUCTION)
     ========================= */
    echo "<pre>";
    print_r($data);
    echo "</pre>";

    /* =========================
     SUCCESS CASE
     ========================= */
    // if(isset($data['price']) && is_numeric($data['price'])){

    //     // Convert ounce → gram
    //     $pricePerGram = $data['price'] / 31.1035;
    if (isset($data['price_gram_24k'])) {

        $pricePerGram = $data['price_gram_24k'];

        $stmt = $conn->prepare("
            UPDATE metal_rates 
            SET rate_per_gram=?, source='goldapi', last_api_update=NOW()
            WHERE metal_type=?
        ");

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ds", $pricePerGram, $metalType);

        if ($stmt->execute()) {
            echo strtoupper($metalType) . " UPDATED ✅ ₹" . round($pricePerGram, 2) . "/g<br>";
        }
        else {
            echo "UPDATE FAILED: " . $stmt->error . "<br>";
        }

        $stmt->close();

    }
    else {
        echo strtoupper($metalType) . " API FAILED ❌<br>";
    }
}

/* ========================= RUN BOTH METALS ========================= */

updateMetal($conn, $apiKey, "XAU", "gold");
updateMetal($conn, $apiKey, "XPT", "platinum");

echo "<br><b>Script executed successfully</b>";

// 
// echo "Old value: " . $row['last_api_update'] . "<br>";
// echo "New price: " . $pricePerGram . "<br>";

?>
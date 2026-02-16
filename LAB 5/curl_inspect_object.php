<?php


$ch = curl_init();

$url = "https://api.restful-api.dev/objects";

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true); // Include headers in output

$response = curl_exec($ch);


if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    echo "HTTP Status Code: " . $httpCode . "\n\n";
    echo "Full Response (Headers + Body):\n";
    echo $response;
}

curl_close($ch);

?>
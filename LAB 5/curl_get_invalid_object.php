<?php


$url = "https://api.restful-api.dev/objects/99999999";


$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPGET, true);


$response = curl_exec($ch);


if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    // Get HTTP status code
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    echo "HTTP Status Code: " . $httpCode . "\n\n";

    // Handle error response properly
    if ($httpCode !== 200) {
        echo "Error: Resource not found or invalid request.\n";
    }

    echo "Response:\n";
    echo $response;
}


curl_close($ch);

?>
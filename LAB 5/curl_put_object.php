<?php

$id = "YOUR_ID_HERE";

$url = "https://api.restful-api.dev/objects/" . $id;


$data = [
    "name" => "Updated Student Laptop",
    "data" => [
        "brand" => "Dell",
        "ram" => "32GB",
        "storage" => "1TB SSD"
    ]
];

$jsonData = json_encode($data);


$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Content-Length: " . strlen($jsonData)
]);

$response = curl_exec($ch);


if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "HTTP Status Code: " . $httpCode . "\n\n";
    echo "Response:\n";
    echo $response;
}

curl_close($ch);

?>

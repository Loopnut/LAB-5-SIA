<?php


$ch = curl_init();


$url = "https://api.restful-api.dev/objects";


$data = [
    "name" => "AUF Student Laptop",
    "data" => [
        "brand" => "Apple",
        "ram" => "32GB",
        "storage" => "1TB SSD"
    ]
];


$jsonData = json_encode($data);


curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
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
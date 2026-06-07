<?php
$allowedHosts = [
	'ecommerce-assets.ext.gm.com',
	'cld.partsimg.com',
	'images.carid.com'
];

if (!isset($_GET['url'])) {
	http_response_code(400);
	exit('Missing url');
}

$url = $_GET['url'];
$parts = parse_url($url);

if (
	!$parts ||
	!isset($parts['scheme']) ||
	!isset($parts['host']) ||
	$parts['scheme'] !== 'https' ||
	!in_array($parts['host'], $allowedHosts, true)
) {
	http_response_code(403);
	exit('Blocked URL');
}

$ch = curl_init($url);
curl_setopt_array($ch, [
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_TIMEOUT => 30,
	CURLOPT_USERAGENT => 'Mozilla/5.0'
]);

$data = curl_exec($ch);
$curlError = curl_error($ch);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($data === false || $httpCode < 200 || $httpCode >= 300) {
	http_response_code(502);
	exit('Failed to fetch image');
}

header('Access-Control-Allow-Origin: *');
header('Content-Type: ' . ($contentType ?: 'image/jpeg'));
header('Cache-Control: public, max-age=86400');

echo $data;
?>
<?php
header('Content-Type: application/json; charset-utf-8');
header('Access-Control-Allow-Origin: http://localhost:3000');

echo json_encode([
	'ok' => true,
	'message' => 'flower backend'
]);


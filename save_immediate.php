<?php
// save_immediate.php
header('Content-Type: application/json; charset=utf-8');

// Buffer input
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if(!$data){
  http_response_code(400);
  echo json_encode(['error'=>'Invalid JSON']);
  exit;
}

$seq = isset($data['seq']) ? intval($data['seq']) : null;
$text = isset($data['text']) ? $data['text'] : '';
$clientTime = isset($data['clientTime']) ? $data['clientTime'] : null;

// server time in ISO, use UTC to avoid timezone mismatch
$serverTime = gmdate('c'); // ISO 8601 in UTC

// create record
$record = [
  'seq' => $seq,
  'text' => $text,
  'clientTime' => $clientTime,
  'serverTime' => $serverTime
];

// write to immediate_log.json (append)
$fn = __DIR__ . '/immediate_log.json';
$list = [];
if(file_exists($fn)){
  $content = file_get_contents($fn);
  $list = json_decode($content, true) ?: [];
}
$list[] = $record;
file_put_contents($fn, json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// return serverTime and savedId
echo json_encode(['ok' => true, 'serverTime' => $serverTime, 'savedId' => count($list)]);

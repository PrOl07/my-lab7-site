<?php
// save_bulk.php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if(!$data || !isset($data['events']) || !is_array($data['events'])){
  http_response_code(400);
  echo json_encode(['error'=>'Invalid payload']);
  exit;
}

$events = $data['events'];

// ensure bulk_log.json exists and read current
$fn = __DIR__ . '/bulk_log.json';
$list = [];
if(file_exists($fn)){
  $content = file_get_contents($fn);
  $list = json_decode($content, true) ?: [];
}

// append all events
foreach($events as $ev){
  // do minimal sanitization
  $rec = [
    'seq' => isset($ev['seq']) ? intval($ev['seq']) : null,
    'text' => isset($ev['text']) ? $ev['text'] : '',
    'clientTime' => isset($ev['clientTime']) ? $ev['clientTime'] : null,
    'storedAtLocal' => isset($ev['storedAtLocal']) ? $ev['storedAtLocal'] : gmdate('c')
  ];
  $list[] = $rec;
}

file_put_contents($fn, json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['ok'=>true, 'savedCount'=>count($events)]);

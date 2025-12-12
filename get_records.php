<?php
// get_records.php
header('Content-Type: application/json; charset=utf-8');

$immediateFn = __DIR__ . '/immediate_log.json';
$bulkFn = __DIR__ . '/bulk_log.json';

$immediate = [];
$bulk = [];

if(file_exists($immediateFn)){
  $c = file_get_contents($immediateFn);
  $immediate = json_decode($c, true) ?: [];
}
if(file_exists($bulkFn)){
  $c = file_get_contents($bulkFn);
  $bulk = json_decode($c, true) ?: [];
}

echo json_encode(['immediate'=>$immediate, 'bulk'=>$bulk]);

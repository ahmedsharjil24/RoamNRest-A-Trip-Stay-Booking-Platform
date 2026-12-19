<?php
// Sharjil's endpoint (STUB wrapper): logic lives in model/overviewModel.php (Rakib). JSON numbers are real numbers.
require_once __DIR__ . '/../controller/common.php';
require_once __DIR__ . '/../model/overviewModel.php';
$u = current_user();
if (!$u) api_json(['error' => 'Please log in again.'], 401);
if (!in_array($u['role'], ['provider', 'admin'], true)) api_json(['error' => 'Not allowed.'], 403);
api_json(overview_summary($u));

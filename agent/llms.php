<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/agent.php';

header('Content-Type: text/plain; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('X-Robots-Tag: noindex');
echo tc_agent_llms();

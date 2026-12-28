<?php

$dictionary = array(
	'LAGARTO_NO_DEVICES' => 'No devices found. Exit.',
	'LAGARTO_LOG_RUNNING' => 'running %s',
	'LAGARTO_LOG_ZMQ_SERVER' => 'ZMQ server %s:%s',
	'LAGARTO_LOG_CONNECTED' => 'Connected',
	'LAGARTO_LOG_CONNECT_FAIL' => 'Could not connect',
	'LAGARTO_LOG_RECEIVED' => 'Received: %s',
	'LAGARTO_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

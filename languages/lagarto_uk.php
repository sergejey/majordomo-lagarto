<?php

$dictionary = array(
	'LAGARTO_NO_DEVICES' => 'Пристрої не знайдено. Вихід.',
	'LAGARTO_LOG_RUNNING' => 'запущено %s',
	'LAGARTO_LOG_ZMQ_SERVER' => 'ZMQ-сервер %s:%s',
	'LAGARTO_LOG_CONNECTED' => 'Підключено',
	'LAGARTO_LOG_CONNECT_FAIL' => 'Не вдалося підключитися',
	'LAGARTO_LOG_RECEIVED' => 'Отримано: %s',
	'LAGARTO_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

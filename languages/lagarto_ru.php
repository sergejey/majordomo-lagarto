<?php

$dictionary = array(
	'LAGARTO_NO_DEVICES' => 'Устройства не найдены. Выход.',
	'LAGARTO_LOG_RUNNING' => 'запущен %s',
	'LAGARTO_LOG_ZMQ_SERVER' => 'ZMQ-сервер %s:%s',
	'LAGARTO_LOG_CONNECTED' => 'Подключено',
	'LAGARTO_LOG_CONNECT_FAIL' => 'Не удалось подключиться',
	'LAGARTO_LOG_RECEIVED' => 'Получено: %s',
	'LAGARTO_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

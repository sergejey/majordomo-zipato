<?php

$dictionary = array(
	'ZIPATO_SYNC_DEVICES' => 'Синхронизировать устройства',
	'ZIPATO_API_STATUS' => 'Статус API',
	'ZIPATO_API_USERNAME' => 'Пользователь API',
	'ZIPATO_API_PASSWORD' => 'Пароль API',
	'ZIPATO_STATUS' => 'Статус',
	'ZIPATO_BATTERY' => 'Батарея',
	'ZIPATO_MAINS_POWER' => 'Питание от сети',
	'ZIPATO_LOG_FAILED_LOGIN' => 'Не удалось войти',
	'ZIPATO_LOG_RUNNING' => 'запущен %s',
	'ZIPATO_LOG_POLLING' => 'Опрос устройств...',
	'ZIPATO_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

<?php

$dictionary = array(
	'ZIPATO_SYNC_DEVICES' => 'Синхронізувати пристрої',
	'ZIPATO_API_STATUS' => 'Статус API',
	'ZIPATO_API_USERNAME' => 'Користувач API',
	'ZIPATO_API_PASSWORD' => 'Пароль API',
	'ZIPATO_STATUS' => 'Статус',
	'ZIPATO_BATTERY' => 'Батарея',
	'ZIPATO_MAINS_POWER' => 'Живлення від мережі',
	'ZIPATO_LOG_FAILED_LOGIN' => 'Не вдалося увійти',
	'ZIPATO_LOG_RUNNING' => 'запущено %s',
	'ZIPATO_LOG_POLLING' => 'Опитування пристроїв...',
	'ZIPATO_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

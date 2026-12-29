<?php

$dictionary = array(
	'ZIPATO_SYNC_DEVICES' => 'Synchronize devices',
	'ZIPATO_API_STATUS' => 'API Status',
	'ZIPATO_API_USERNAME' => 'API Username',
	'ZIPATO_API_PASSWORD' => 'API Password',
	'ZIPATO_STATUS' => 'Status',
	'ZIPATO_BATTERY' => 'Battery',
	'ZIPATO_MAINS_POWER' => 'Mains power',
	'ZIPATO_LOG_FAILED_LOGIN' => 'Failed to login',
	'ZIPATO_LOG_RUNNING' => 'running %s',
	'ZIPATO_LOG_POLLING' => 'Polling devices...',
	'ZIPATO_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

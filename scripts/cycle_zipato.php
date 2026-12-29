<?php
chdir(dirname(__FILE__) . '/../');
include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");
set_time_limit(0);
// connecting to database
$db = new mysql(DB_HOST, '', DB_USER, DB_PASSWORD, DB_NAME);
include_once("./load_settings.php");
include_once(DIR_MODULES . "control_modules/control_modules.class.php");
$ctl = new control_modules();
include_once(DIR_MODULES . 'zipato/zipato.class.php');
$zipato_module = new zipato();
$zipato_module->getConfig();
$tmp = SQLSelectOne("SELECT ID FROM zipatodevices LIMIT 1");
if (!$tmp['ID'])
   exit; // no devices added -- no need to run this cycle
echo date("H:i:s") . ' ' . sprintf($zipato_module->t('ZIPATO_LOG_RUNNING', 'running %s'), basename(__FILE__)) . PHP_EOL;
$latest_check=0;
$checkEvery=5; // poll every 5 seconds
while (1)
{
   setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);
   if ((time()-$latest_check)>$checkEvery) {
    $latest_check=time();
    echo date('Y-m-d H:i:s').' '.$zipato_module->t('ZIPATO_LOG_POLLING', 'Polling devices...');
    $zipato_module->processCycle();
   }
   if (file_exists('./reboot') || IsSet($_GET['onetime']))
   {
      $db->Disconnect();
      exit;
   }
   sleep(1);
}
DebMes(sprintf($zipato_module->t('ZIPATO_LOG_UNEXPECTED_CLOSE', 'Unexpected close of cycle: %s'), basename(__FILE__)));

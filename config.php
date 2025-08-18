<?php  // Moodle configuration file

unset($CFG);
global $CFG;
$CFG = new stdClass();

$CFG->dbtype    = 'mariadb';
$CFG->dblibrary = 'native';
$CFG->dbhost    = '10.26.157.84';
$CFG->dbname    = 'ca747afc_248a_4724_a40d_3fbc96801a79';
$CFG->dbuser    = 'root';
$CFG->dbpass    = 'aNlGWf7tkTFRcpXEFnSM';
$CFG->prefix    = 'mdl_';

$CFG->dboptions = array (
  'dbport' => '3306',
  'dbcollation' => 'utf8mb4_general_ci',
  'dbpersist' => true,
  'readonly' => ['instance' => ['dbhost' => '10.26.157.84']],
);

$CFG->wwwroot = 'https://lms.atoha.com';


$CFG->dataroot  = '/var/www/nfs/ca747afc-248a-4724-a40d-3fbc96801a79-moodle-pvc-pvc-ff43366e-0e90-4b9d-896d-b86c876e97ac/moodledata';
$CFG->dirroot   = '/var/www/nfs/ca747afc-248a-4724-a40d-3fbc96801a79-moodle-pvc-pvc-ff43366e-0e90-4b9d-896d-b86c876e97ac/moodle';



$CFG->localcachedir = '/var/www/atoha/localcachedir';
$CFG->cachedir = '/var/www/atoha/cachedir';
$CFG->tempdir = '/var/www/atoha/tempdir';
$CFG->admin     = 'admin';
$CFG->debugsmtp = false;
//$CFG->theme = 'boost'; 
//$CFG->session_handler_class = '\core\session\redis';
//$CFG->session_redis_host = getenv('REDIS_HOST');
//$CFG->session_redis_port = getenv('REDIS_PORT');
//$CFG->session_redis_auth = getenv('REDIS_PASS');
//$CFG->session_redis_acquire_lock_timeout = getenv('REDIS_LOCK_TIMEOUT');
//$CFG->session_redis_lock_expire = getenv('REDIS_LOCK_EXPIRE');
//$CFG->session_redis_lock_retry = getenv('REDIS_LOCK_RETRY');

//@error_reporting(E_ALL | E_STRICT);   // NOT FOR PRODUCTION SERVERS!
//@ini_set('display_errors', '1');         // NOT FOR PRODUCTION SERVERS!
//$CFG->debug = (E_ALL | E_STRICT);   // === DEBUG_DEVELOPER - NOT FOR PRODUCTION SERVERS!
//$CFG->debugdisplay = 1;              // NOT FOR PRODUCTION SERVERS!

$CFG->directorypermissions = 0777;
require_once(__DIR__ . '/lib/setup.php');

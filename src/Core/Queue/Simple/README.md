````

class SendMail extends \Dzion\Core\Queue\Simple\Job
{

    public function handle() : mixed
    {
        $status = 'completed';

        echo 'письмо отправлено на адрес: ' . $this->data['email'] . " \n ";

        return  $status;
    }

}

$config = new stdClass();
$config->driver   = 'mysql';
$config->host     = 'localhost';
$config->database = 'slim_mini';
$config->username = 'root';
$config->password = '1234';
$config->charset  = 'utf8';

use \Dzion\Core\Queue\Simple\QueueServiceFactory;

// ------ добавить новую задачу ------
(new QueueServiceFactory((array)$config))->createJob(SendMail::class, [
    'email' => "user@example1.com",
    'name' => "Maikl привет!",
]);

// ----- запустить worker ------
(new QueueServiceFactory((array)$config))->workerStart();

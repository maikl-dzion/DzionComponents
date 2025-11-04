<?php

namespace Dzion\Core\Queue\Simple\Repository;

use PDO;
use Dzion\Core\Queue\Simple\Interfaces\RepositoryInterface;

class PdoRepository implements RepositoryInterface{

    protected PDO $pdo;

    protected string $table = 'queue_jobs';

    public function __construct(
        protected array $config
    ) {
        $this->connect();
    }

    protected  function connect(){

        $HOST     = $this->config['host'];
        $DRIVER   = $this->config['driver'];
        $DBNAME   = $this->config['database'];
        $USER     = $this->config['username'];
        $PASSWORD = $this->config['password'];

        $option = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => true,
        ];

        $dsn = $DRIVER . ':host='.$HOST.';dbname='.$DBNAME.';charset=utf8';
        $this->pdo = new PDO($dsn, $USER, $PASSWORD, $option);
    }

    public function make(string $query, array $params = []) : mixed {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt;
    }

    public function select(string $query, array $params = []) : mixed {
        $stmt = $this->make($query, $params);
        return $stmt->fetchAll();
    }

    public function fetch(string $query, array $params = []) : mixed {
        $stmt = $this->make($query, $params);
        return $stmt->fetch();
    }

    public function __call(string $method, array $args): mixed
    {
        return $this->pdo->{$method}(...$args);
    }

    public function pdo() : PDO
    {
        return $this->pdo;
    }

    public function addJob(array $data) : mixed
    {
        $query = "INSERT INTO {$this->table} 
                  (type, data, status, channal) 
                  VALUES (:type, :data, :status, :channal)";
        return $this->make($query, $data);
    }

    public function getJob() : mixed
    {
        $query = "SELECT * FROM {$this->table} WHERE status = 'pending' LIMIT 1";
        return $this->fetch($query);
    }

    public function updateJobStatus($data) : mixed
    {
        $query = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        return $this->make($query, $data);
    }

}

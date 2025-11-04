<?php

namespace Dzion\Core\DatabaseManager\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Capsule\Manager as Capsule;

use Dzion\Core\DatabaseManager\DatabaseManagerInterface;

class DatabaseManager implements DatabaseManagerInterface
{

    protected Model $model;
    protected mixed $schema;
    protected array $config;
    protected string $driver;

    public function __construct()
    {

        $this->init(new Capsule);

    }

    public function getResources(): array
    {
        return [
            'databases' => $this->getDatabases(),
            'users'     => $this->getUsers(),
            'tables'    => $this->getTables(),
        ];
    }

    protected function init(Capsule $manager) {

        $this->schema = $manager->schema();
        $this->config = $this->schema->getConnection()->getConfig();
        $this->driver = $this->config['driver'] ?? '';

    }


    public function getTables(bool $columns = true) : mixed
    {

        $tables = $this->schema->getTables();

        $result = [];

        if($columns) {
            foreach ($tables as $key => $table) {
                $name = $table['name'];
                $result[$name] = $table;
                $result[$name]['columns'] = $this->getColumns($name);
            }
        } else {
            foreach ($tables as $key => $table) {
                $name = $table['name'];
                $result[$name] = $table;
            }
        }

        return $result;
    }

    public function getDatabases() : mixed
    {

        $items = [];

        switch ($this->driver) {
            case 'mysql' :
                  $result = $this->makeQuery("SHOW DATABASES");
                  foreach ($result as $key => $item) {
                      $items[] = [
                         'name' => $item->Database
                      ];
                  }
                  break;

            case 'pgsql' :
                  $result = $this->makeQuery("SELECT * FROM pg_database");
                  foreach ($result as $key => $item) {
                      $items[] = $item;
                  }
                  break;
        }

        return $items;
    }

    public function getUsers() : mixed
    {

        $items = [];

        switch ($this->driver) {
            case 'mysql' :
                $result = $this->makeQuery("SELECT * FROM mysql.user");
                foreach ($result as $values) {

                    $item = [];

                    foreach ($values as $fname => $value)  {
                        $item[strtolower($fname)] = $value;
                    }

                    $item['name'] = $item['user'];
                    $items[] = $item;
                }
                break;

            case 'pgsql' :
                $result = $this->makeQuery("SELECT * FROM pg_user");
                foreach ($result as $key => $item) {
                    $items[] = $item;
                }
                break;
        }

        return $items;
    }

    public function getColumns(string $table) : mixed
    {
        return $this->schema->getColumns($table);
    }

    public function createTable(string $table, string $id = 'id') : mixed
    {
        if ($this->schema->hasTable($table)) return false;

        return $this->schema->create($table, function ($table) use ($id) {
            $table->bigIncrements($id);
            $table->timestamps();
        });
    }

    public function createColumn(string $table, string $name, string $type = 'string') : mixed
    {
         if ($this->schema->hasTable($table) && !$this->schema->hasColumn($table, $name)) {
             return $this->schema->table($table, function (Blueprint $table) use ($name, $type) {
                 $table->$type($name)->nullable();
             });
         }
         return false;
    }

    public function renameColumn(string $table, string $name, string $newName) : mixed
    {
        if (!$this->schema->hasTable($table) && !$this->schema->hasColumn($table, $name)) return false;

        return $this->schema->table($table, function (Blueprint $table) use ($name, $newName) {
            $table->renameColumn($name, $newName);
        });
    }

    public function renameTable(string $table, string $newName) : mixed
    {
        if (!$this->schema->hasTable($table)) return false;

        return $this->schema->table($table, function (Blueprint $table) use ($newName) {
            $table->rename($newName);
        });
    }

    public function dropTable(string $table) : mixed
    {
        return $this->schema->dropIfExists($table);
    }

    public function dropColumn(string $table, string $name) : mixed
    {
        if (!$this->schema->hasTable($table) && !$this->schema->hasColumn($table, $name)) return false;

        return $this->schema->table($table, function (Blueprint $table) use ($name) {
            $table->dropColumn($name);
        });
    }

    public function connection(array $data) : self
    {

        $capsule = new Capsule;

        $capsule->addConnection([
            'driver'    => $data['driver'],
            'host'      => $data['host'],
            'database'  => $data['database'],
            'username'  => $data['username'],
            'password'  => $data['password'],
            'port'      => $data['port'] ?? 3306,
            'charset'   => $data['charset'] ?? 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix'    => '',
        ]);

        $capsule->bootEloquent();

        $capsule->setAsGlobal();

        $this->init($capsule);

        return $this;
    }

    protected function makeQuery(string $query, array $data = []) : mixed
    {
        return Capsule::select($query, $data);
    }

    protected function getBuilder(string $table) : mixed
    {
        return Capsule::table($table);
    }

    protected function setModel(Model $model) : self
    {
        $this->model = $model;
        return $this;
    }

    public function createDatabase(string $dbname, array $params = []) : mixed
    {
        $result = $this->makeQuery("CREATE DATABASE {$dbname}");
        return $result;
    }

    public function createUser(string $name, string $password) : mixed
    {
        $config = [
            'mysql' => "CREATE USER '{$name}'@'%' IDENTIFIED BY '{$password}'",
            'pgsql' => "CREATE USER {$name} WITH PASSWORD '{$password}'",
        ];

        $query = $config[$this->driver];

        $result = $this->makeQuery($query);

        return $result;
    }

    public function getConfig(): array
    {
        return $this->config;
    }

}

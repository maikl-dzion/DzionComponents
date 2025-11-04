<?php

namespace Dzion\Core\DatabaseManager;

use Dzion\Core\DatabaseManager\Eloquent\DatabaseManager;

class DatabaseManagerFactory
{

    protected static function reloadDbConnection(DatabaseManager $manager, string $dbname) : DatabaseManager  {
        $config = $manager->getConfig();
        $config['database'] = $dbname;
        $manager->connection($config);
        return $manager;
    }

    public static function handle(string $action, array $params = [], array $post = []) : mixed {

        $manager = new DatabaseManager();

        $result = null;

        $dbname = $params['dbname'] ?? '';
        if($dbname) {
            $manager = self::reloadDbConnection($manager, $dbname);
        }

        switch ($action) {

            case 'get-resources' :
                $result = $manager->getResources();
                break;

            case 'create-table'  :
                $id = $params['id'] ?? 'id';
                $table = $params['name'] ?? '';
                $result = $manager->createTable(table: $table, id: $id);
                break;

            case 'drop-table'  :
                $table = $params['name'] ?? '';
                $result = $manager->dropTable(table: $table);
                break;

            case 'create-column'  :
                $table = $params['table'] ?? '';
                $name = $params['name'] ?? '';
                $type = $params['type'] ?? '';
                $result = $manager->createColumn(table: $table, name: $name, type: $type);
                break;

            case 'drop-column'  :
                $table = $params['table'] ?? '';
                $name = $params['name'] ?? '';
                $result = $manager->dropColumn(table: $table, name: $name);
                break;

            case 'get-columns'  :
                $table = $params['table'] ?? '';
                $result = $manager->getColumns($table);
                break;

            case 'create-database'  :
                $dbname = $params['dbname'] ?? '';
                $result = $manager->createDatabase(dbname: $dbname, params: []);
                break;

            case 'create-user'  :
                $name = $params['name'] ?? '';
                $password = $params['password'] ?? '';
                $result = $manager->createUser(name: $name, password: $password);
                break;

        }

        return $result;

    }

}

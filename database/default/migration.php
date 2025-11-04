<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Capsule\Manager as Capsule;

class EloquentMigration extends Migration
{

    public function up(): self
    {

        if (!Capsule::schema()->hasTable('failed_jobs')) {
            Capsule::schema()->create('failed_jobs', function (Blueprint $table) {

                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();

            });
        }

        if (!Capsule::schema()->hasTable('users')) {
            Capsule::schema()->create('users', function (Blueprint $table) {

                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();

                $table->integer('active')->default(1);
                $table->string('avatar')->nullable();
                $table->string('password_reset_code')->nullable();
                $table->string('phone')->nullable();

            });
        }

        if (!Capsule::schema()->hasTable('queue_jobs')) {
            Capsule::schema()->create('queue_jobs', function (Blueprint $table) {

                $table->id();
                $table->string('type')->nullable();
                $table->string('data')->nullable();
                $table->string('status')->nullable();
                $table->timestamps();

            });
        }

        if (!Capsule::schema()->hasTable('roles')) {
            Capsule::schema()->create('roles', function (Blueprint $table) {

                $table->id();
                $table->string('name')->nullable();
                $table->string('title')->nullable();
                $table->string('guard_name')->nullable();
                $table->string('type')->nullable();
                $table->integer('active')->default(1);
                $table->timestamps();

            });
        }

        if (!Capsule::schema()->hasTable('permissions')) {
            Capsule::schema()->create('permissions', function (Blueprint $table) {

                $table->id();
                $table->string('name')->nullable();
                $table->string('guard_name')->nullable();
                $table->string('title')->nullable();
                $table->string('type')->nullable();
                $table->integer('active')->default(1);
                $table->timestamps();

            });
        }

        if (!Capsule::schema()->hasTable('role_permission')) {
            Capsule::schema()->create('role_permission', function (Blueprint $table) {

                $table->id();
                $table->integer('role_id');
                $table->integer('permission_id');
                $table->timestamps();

            });
        }

        if (!Capsule::schema()->hasTable('personal_access_tokens')) {
            Capsule::schema()->create('personal_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->morphs('tokenable');
                $table->string('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Capsule::schema()->hasTable('user_role')) {
            Capsule::schema()->create('user_role', function (Blueprint $table) {

                $table->id();
                $table->integer('user_id');
                $table->integer('role_id');
                $table->timestamps();

            });
        }

        return $this;

    }

    public function seederStart(): self
    {
        \Dzion\Models\Eloquent\User::create([
            'name' => 'Maikl Abasov',
            'email' => 'dzion67@mail.ru',
            'password' => password_hash('12345678', PASSWORD_DEFAULT),
        ]);

        \Dzion\Models\Eloquent\User::create([
            'name' => 'Иван Петров',
            'email' => 'user2@mail.ru',
            'password' => password_hash('12345678', PASSWORD_DEFAULT),
        ]);

        \Dzion\Models\Eloquent\Role::create([
            'name' => 'admin',
            'title' => 'Admin',
        ]);

        \Dzion\Models\Eloquent\Role::create([
            'name' => 'manager',
            'title' => 'Manager',
        ]);

        \Dzion\Models\Eloquent\Role::create([
            'name' => 'user',
            'title' => 'User',
        ]);

        \Dzion\Models\Eloquent\Role::create([
            'name' => 'guest',
            'title' => 'Quest',
        ]);

        \Dzion\Models\Eloquent\Permission::create([
            'name' => 'created',
            'title' => 'Created',
        ]);

        \Dzion\Models\Eloquent\Permission::create([
            'name' => 'updated',
            'title' => 'Update',
        ]);

        \Dzion\Models\Eloquent\Permission::create([
            'name' => 'deleted',
            'title' => 'Deleted',
        ]);

        return $this;
    }

    public function down(): self
    {
        Capsule::schema()->dropIfExists('failed_jobs');
        Capsule::schema()->dropIfExists('users');
        Capsule::schema()->dropIfExists('queue_jobs');
        Capsule::schema()->dropIfExists('roles');
        Capsule::schema()->dropIfExists('permissions');
        Capsule::schema()->dropIfExists('personal_access_tokens');
        Capsule::schema()->dropIfExists('role_permission');
        Capsule::schema()->dropIfExists('user_role');

        return $this;
    }

};


//if (!Capsule::schema()->hasTable('posts')) {
//    Capsule::schema()->create('posts', function ($table) {
//        $table->bigIncrements('id');
//        $table->string('state')->nullable();
//        $table->string('title');
//        $table->text('body');
//        $table->bigInteger('creator_id');
//        // $table->foreign('creator_id')->references('id')->on('users');
//        $table->timestamps();
//    });
//}
//
//if (!Capsule::schema()->hasTable('post_comments')) {
//    Capsule::schema()->create('post_comments', function ($table) {
//        $table->bigIncrements('id');
//        $table->string('body');
//        $table->bigInteger('post_id');
//        //$table->foreign('post_id')->references('id')->on('posts');
//        $table->bigInteger('creator_id');
//        //$table->foreign('creator_id')->references('id')->on('users');
//        $table->timestamps();
//    });
//}



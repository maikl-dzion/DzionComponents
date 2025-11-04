<?php

namespace Dzion\DDD\UserProfile\Presentation;

use Psr\Http\Message\ServerRequestInterface;

use Dzion\Core\Hydrator\ReflectionHydrator;
use Dzion\DDD\UserProfile\Application\UseCase\UserProfileUseCase;
use Dzion\DDD\UserProfile\Infrastructure\Repository\Eloquent\EloquentRepository;
use Dzion\DDD\UserProfile\Application\Dto\UpdateUserDto;

class UserProfileFactory
{

    const FILE_NAME = 'file';

    public static function factory()  {
        return  new UserProfileUseCase(
            repository: new EloquentRepository()
        );
    }

    public static function update(int $id, array $data) : mixed {

        $dto = (new ReflectionHydrator())->hydrate($data, UpdateUserDto::class);

        return self::factory()->update(id: $id, dto: $dto);

    }

    public static function uploadAvatar(int $id, ServerRequestInterface $request, string $storage) : mixed {

        $user = self::factory()->show($id);

        $avatar  = (!empty($user->avatar)) ? $user->avatar : '';

        $result = self::uploadFile($request, $storage, $avatar);

        return self::factory()->updateAvatar($id, $result['filename']);

    }

    public static function uploadFile(ServerRequestInterface $request, string $storage, string $oldAvatar = '') : mixed {

        if(file_exists($storage . DIRECTORY_SEPARATOR . $oldAvatar)) {
            unlink($storage . DIRECTORY_SEPARATOR . $oldAvatar);
        }

        $uploadedFiles = $request->getUploadedFiles();
        $uploadFile    = $uploadedFiles[self::FILE_NAME];
        $extension = pathinfo($uploadFile->getClientFilename(), PATHINFO_EXTENSION);
        $basename = bin2hex(random_bytes(8));
        $filename = sprintf('%s.%0.8s', $basename, $extension);
        $realPath = $storage . DIRECTORY_SEPARATOR . $filename;
        $uploadFile->moveTo($realPath);

        return [
            'path' => $realPath,
            'filename' => $filename,
        ];
    }

}

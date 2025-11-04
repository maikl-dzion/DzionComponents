<?php

namespace Dzion\Core\FileSystem\V1\Tools;

use InvalidArgumentException;
use RuntimeException;

final class TempFile
{

    public static function fromBase64(string $base64Data, ?string $filename = null): FileInfo
    {
        if (strncmp($base64Data, 'data:', 5) === 0) {
            $decodedData = file_get_contents($base64Data);
        } else {
            $decodedData = base64_decode($base64Data, true);
        }

        if ($decodedData === false) {
            throw new RuntimeException('Unable to decode base64 data.');
        }

        return self::createTempFileWithContent($decodedData, $filename);
    }


    public static function fromBinary(string $data, ?string $filename = null): FileInfo
    {
        return self::createTempFileWithContent($data, $filename);
    }

    public static function fromResource($resource): FileInfo
    {
        if (!is_resource($resource)) {
            throw new InvalidArgumentException(sprintf('Argument 1 passed to %s must be a resource, %s given.', __METHOD__, gettype($resource)));
        }

        $file = self::createTempFile();
        $tmpFile = fopen($file->getRealPath(), 'w');
        if (stream_copy_to_stream($resource, $tmpFile) === false) {
            throw new RuntimeException('Unable to write data to temporary file.');
        }

        fflush($tmpFile);
        fclose($tmpFile);

        return $file;
    }

    public static function createTempFile(?string $filename = null): FileInfo
    {
        if ($filename === null) {
            $filename = tempnam(sys_get_temp_dir(), 'tmp_');
        } else {

            if ($filename[0] !== '/') {
                $filename = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $filename;
            }
            if (!file_exists($filename)) {
                touch($filename);
            }
        }

        $tmpFilePath = $filename;
        if ($tmpFilePath === false) {
            throw new RuntimeException('Unable to create temporary file.');
        }
        register_shutdown_function(function () use ($tmpFilePath) {
            if (file_exists($tmpFilePath)) {
                unlink($tmpFilePath);
            }
        });

        return new FileInfo($tmpFilePath);
    }

    private static function createTempFileWithContent(string $content, ?string $filename = null): FileInfo
    {
        $file = self::createTempFile($filename);
        if (file_put_contents($file->getRealPath(), $content) === false) {
            throw new RuntimeException('Unable to write data to temporary file.');
        }
        return $file;
    }
}

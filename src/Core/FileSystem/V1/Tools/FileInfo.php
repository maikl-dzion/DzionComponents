<?php

namespace Dzion\Core\FileSystem\V1\Tools;

use RuntimeException;
use SplFileInfo;
use SplFileObject;

use Dzion\Core\FileSystem\V1\Mime\MimeType;

class FileInfo
{
    private SplFileInfo $fileInfo;

    public function __construct(string $filePath)
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException("File not found at path: $filePath");
        }

        if (!is_file($filePath)) {
            throw new RuntimeException("The path provided is not a valid file: $filePath");
        }

        $this->fileInfo = new SplFileInfo($filePath);
    }

    public function getSplFileInfo() : SplFileInfo
    {
        return $this->fileInfo;
    }

    public function getRealPath(): string
    {
        return $this->fileInfo->getRealPath() ?: $this->fileInfo->getPathname();
    }

    public function getFilename(): string
    {
        return $this->fileInfo->getFilename();
    }

    public function getSize(): int
    {
        return $this->fileInfo->getSize();
    }

    public function openFile(string $mode = 'r') : SplFileObject
    {
        return $this->fileInfo->openFile($mode);
    }

    public function getMimeType(): ?string
    {
        if (function_exists('mime_content_type')) {
            return mime_content_type($this->fileInfo->getRealPath()) ?: null;
        }

        return null;
    }

    public function getExtension(): string
    {
        return $this->fileInfo->getExtension();
    }

    public function getExtensionByMimeType():?string
    {
        return MimeType::getExtensionByMimeType($this->getMimeType());
    }

    public function toBase64(): string
    {
        return base64_encode($this->toBinary());
    }

    public function toDataUrl(): string
    {
        return sprintf('data:%s;base64,%s', $this->getMimeType(), $this->toBase64());
    }

    public function toBinary(): string
    {
        return file_get_contents($this->fileInfo->getRealPath());
    }

    public function getMetadata(): array
    {
        return [
            'path' => $this->getRealPath(),
            'size' => $this->getSize(),
            'size_kb' => round($this->getSize() / 1024, 2) ,
            'size_mb' => round($this->getSize() / 1024 / 1024, 2),
            'mime_type' => $this->getMimeType(),
            'extension' => $this->getExtension(),
            'basename' => $this->getSplFileInfo()->getBasename(),
            'last_modified' => date('Y-m-d H:i:s', $this->fileInfo->getMTime()),
            'creation_date' => date('Y-m-d H:i:s', $this->fileInfo->getCTime())
        ];
    }

    public function compareWith(FileInfo $fileInfo): bool
    {
        return hash_file('sha256', $this->fileInfo->getRealPath()) === hash_file('sha256', $fileInfo->getRealPath());
    }

    public function delete(): bool
    {
        return unlink($this->fileInfo->getRealPath());
    }
}

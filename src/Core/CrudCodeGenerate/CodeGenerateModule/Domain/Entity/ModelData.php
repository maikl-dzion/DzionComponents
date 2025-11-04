<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Domain\Entity;

use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Application\Dto\NamespaceDto;
use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Services\StringUtils;

class ModelData
{

    protected array $replaceData;

    public function __construct(
        public string    $name,
        protected string $pageUrl,
        protected string $path,
        protected string $image,
        protected array  $labels,
        protected FieldsParser $fieldsParser,
        public Paths $paths,
        protected NamespaceDto $namespaceDto
    )
    {
        $paths->create($this->getPaths());
    }

    public function create(): self
    {

        $this->createReplaceData();

        return $this;
    }

    protected function setVueSpaFields() : string {

        $vueSpaFields = $this->fieldsParser->getVueFields();

        return  json_encode([
            'api_url'   => $this->getKebabName(),
            'front_url' => $this->getKebabName(),
            'labels' => $this->labels,
            ...$vueSpaFields
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    protected function createReplaceData()
    {

        $relationships = $dtoFields = '';
        $namespace =  $this->setAppNamespace();
        $fields    = $this->fieldsParser->getData();

        $this->replaceData = [
            'DEPENDENCY_NAMESPACE' => $this->namespaceDto->baseNamespace,
            'API_PREFIX'        => '/api',
            'MODEL_NAME'        => $this->name,
            'TABLE_NAME'        => $this->getTableName(),
            'RELATIONSHIPS'     => $relationships ?? '',
            'NAMESPACE'         => $namespace,
            'API_URL'           => $this->pageUrl,
            'URL'               => $this->pageUrl,
            'DTO_FIELDS'        => $dtoFields,
            'SEEDER_FACTORY'    => "{$namespace}{$this->name}\\Models\\{$this->name}::factory(40)->create();",
            'VALIDATE_MESSAGES' => $this->fromArrayToString($fields['messages'] ?? []),
            'VALIDATE_FIELDS'   => $this->fromArrayToString($fields['validate']),
            'MIGRATION_FIELDS'  => $this->fromArrayToString($fields['migrate'], "\n"),
            'MODEL_FIELDS'      => $this->fromArrayToString($fields['model']),
            'FACTORY_FIELDS'    => $this->fromArrayToString($fields['factory']),
            'VUE_FIELDS'        => $this->setVueSpaFields(),
            'KEBAB_NAME'        => $this->getKebabName(), // my-name
            'SNAKE_NAME'        => $this->getSnakeName(), // my_name
        ];

        return $this->replaceData;

    }

    protected function setAppNamespace(): string
    {
        $appNamespace = $this->namespaceDto->appNamespace . "\\";
        $namespace =  str_replace("/", "\\", $this->path);
        return ($namespace) ?  $appNamespace . $namespace . "\\" : $appNamespace;
    }

    protected function fromArrayToString(array $fields, $separator = ", \n"): string
    {
        return ltrim(
            rtrim(implode($separator, $fields))
        );
    }

    public function getTableName(): string
    {
        return StringUtils::pluralize(
            StringUtils::toSnakeCase($this->name)
        );
    }

    public function getLabels(string $name = ''): array | string
    {
        return $this->labels[$name] ?? $this->labels;
    }

    public function getKebabName(): string
    {
        return StringUtils::toKebabCase($this->name);
    }

    public function getSnakeName(): string
    {
        return StringUtils::toSnakeCase($this->name);
    }

    public function getReplaceData(): array
    {
        return $this->replaceData;
    }

    public function getModelName(): string
    {
        return $this->name;
    }

    public function getPaths(): array
    {
        $paths = (!empty($this->path)) ? explode('/', $this->path) : [];
        $paths[] = $this->name;
        return $paths;
    }
}

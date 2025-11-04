<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Domain\Entity;

class FieldsParser
{

    protected array $data;

    public function __construct(
        protected array $fields = [],
    )
    {
        $this->parse();
    }


    protected function parse(): void
    {

        $data = [];

        foreach ($this->fields as $item) {

            $field = new Field(
                name: $item->name,
                type: $item->type,
                title: $item->title,
                table: $item->table,
                form: $item->form,
                rules: $item->rules ?? null,
                messages: $item->messages ?? [],
            );

            $data['model'][]   = $field->model();
            $data['factory'][] = $field->factory();
            $data['migrate'][] = $field->migrate();

            $validate = $field->validate();
            if ($validate) {
                $data['validate'][] = $validate;
                $messages = $field->messages();
                if ($messages) $data['messages'] = $messages;
            }

            $data['vue_fields']['headers'][$field->name] = $field->getVueTableHeaders();
            $data['vue_fields']['form'][$field->name] = $field->getVueFormFields();

        }

        $this->data = $data;

    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getVueFields(): array
    {
        return $this->data['vue_fields'];
    }
}

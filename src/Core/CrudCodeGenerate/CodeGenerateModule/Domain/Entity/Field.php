<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Domain\Entity;

class Field
{

    public function __construct(
        public string $name,
        public string $type,
        public string $title,
        public string $table,
        public string $form,
        public string | null $rules,
        public array $messages = []
    )
    {
    }

    public function model() : string {
        return str_repeat("\t", 2) . "'{$this->name}'";
    }

    public function factory() : string {
        $faker = "fake()->word()";
        return str_repeat("\t", 3) . "'{$this->name}' => {$faker}";
    }

    public function migrate() : string {
        $action = $this->type ?? 'string';
        return str_repeat("\t", 3) . '$table' . "->{$action}('{$this->name}')->nullable();";
    }

    public function validate() : string | null {
        return ($this->rules) ? str_repeat("\t", 3) . "'{$this->name}' => '{$this->rules}'" : null;
    }

    public function getVueTableHeaders() : array {
        $result = [];
        if(!empty($this->table)) {
            $result = $this->vueFieldConvertStringToArray($this->table);
        }
        return $result;
    }

    public function getVueFormFields() : array {
        $result = [];
        if(!empty($this->form)) {
            $result = $this->vueFieldConvertStringToArray($this->form);
        }
        return $result;
    }

    public function messages() : array {

        $messages = [];
        foreach ($this->messages as $value) {
            $item = explode(':', $value);
            $result = "'{$this->name}.{$item[0]}' => '{$item[1]}'";
            $messages[] = str_repeat("\t", 3) . $result;
        }

        return $messages;
    }

    protected function vueFieldConvertStringToArray(string $data) : array {

        $items = explode(',', $data);
        $result = [];

        foreach ($items as $row) {
            list($key, $value) = explode(':', $row);
            $key   = trim($key);
            $value = trim($value);
            $result[$key] = $value;
        }

        $result['title'] = $this->title;

        return $result;
    }



//        if (! empty($item['form'])) {
//            $vList = explode(',', $item['form']);
//
//            if (str_contains($item['form'], 'select')) {
//
//                foreach ($vList as $value) {
//                    $values = explode(':', $value);
//                    $fKey = trim($values[0]);
//                    $fValue = trim($values[1]);
//                    if ($fKey == 'names') {
//                        $fValue = explode('|', $fValue);
//                    }
//                    $formList[$fKey] = $fValue;
//                }

}

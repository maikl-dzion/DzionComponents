<?php

// changeFiles();

function changeFiles() {

    $path = APP_ROOT . '/src/Helpers';
    $files = globTreeFiles($path, $path);
    lg($files);

}

function globTreeFiles($path, $_base_path = null)
{
    if (is_null($_base_path)) $_base_path = '';
    else $_base_path .= basename($path) . '/';

    $out = array();
    foreach(glob($path . '/*') as $file) {
        if (is_dir($file)) {
            $out = array_merge($out,  globTreeFiles($file, $_base_path));
        } else {
            $filePath = $_base_path . basename($file);
            $out[] = $filePath;
            changeFileContent($file);
        }
    }

    return $out;
}

function lg(mixed $value) {
    if (is_string($value)) echo $value;
    else {
        echo '<pre>';
        print_r($value);
        echo '</pre>';
    }
    die();
}

function changeFileContent($file_path) {
    $old_value = 'Devamirul\PhpMicro\core\Foundation'; // искомая подстрока
    $new_value = 'Dzion\Core'; // новое значение
    $file_content = file_get_contents($file_path); // получаем содержимое файла
    $file_content = str_replace($old_value, $new_value, $file_content); // заменяем искомую подстроку на новое значение
    return file_put_contents($file_path, $file_content); // записываем измененное содержимое обратно в файл
}


<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); 

// https://icons.getbootstrap.com/
// use.bootstrap-icons-head: +

// здесь же проверяем и обычное lazy-подключение и если есть это поле, то делаем ТОЛЬКО preconnect
if (checkStr(getPageData('use.bootstrap-icons', false)) === true) {
    echo '<link rel="preconnect" href="' . RESOURCES_URL . 'bootstrap-icons/bootstrap-icons.woff2">';
    echo '<link rel="preconnect" href="' . RESOURCES_URL . 'bootstrap-icons/bootstrap-icons.min.css">';
}

// это уже обычное подключение в HEAD
if (checkStr(getPageData('use.bootstrap-icons-head', false)) === true) {
    echo '<link rel="preconnect" href="' . RESOURCES_URL . 'bootstrap-icons/bootstrap-icons.woff2">';
    echo '<link rel="stylesheet" href="' . RESOURCES_URL . 'bootstrap-icons/bootstrap-icons.min.css">';
}

# end of file

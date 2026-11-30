<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); 

/*
Вывод навигации nav-top-category: +
Записи выводятся с типом type: blog
Сортировка по рубрике + дата публикации
*/

// если тип записи особенный то не выводить
if (getPageData('type') == 'system') return;

// если опция явно не включена, то выходим
if (checkStr(getPageData('nav-top-category', false)) !== true) return;

$np = nextPrevCategory();

if (!$np) return;

echo tpl(data: $np, tpl: findFile('nav-top.php', [SERVICE_MY_DIR_TPL, TPL_DIR]));

# end of file

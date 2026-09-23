<?php if (!defined('BASE_DIR')) exit('No direct script access allowed');

// вывод шаблона с фиксированным сайдбаром
// layout: sidebar-left-fixed.php
// css.style[]: .container-content-fixed {}
// css.style[]: .container-sidebar-fixed {}

if (noUserAccessFull()) return;

require __DIR__ . '/_start.php';

?>
<div class="container-content-fixed mar0-tablet pad30-rl" style="margin-left: 300px;"><?php
    templateModules('headers'); // шапки
    require __DIR__ . '/_content.php';
    templateModules('footers'); // подвалы
?></div>
<aside class="container-sidebar-fixed pos-fixed pos-sticky-tablet-none pos0-t pos0-l pad20 h100 overflow-x-auto w300px w100-tablet" style="scrollbar-width: thin; scrollbar-color: light-dark(var(--primary150), var(--primary700)) light-dark(var(--primary50), var(--primary800));"><?=
    implodeWrap(
        data: widgets(),
        before: getConfig('widget-before'),
        after: getConfig('widget-after')
        ) ?></aside>
<?php

require __DIR__ . '/_end.php';

# end of file

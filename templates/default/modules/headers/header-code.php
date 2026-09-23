<?php if (!defined('BASE_DIR')) exit('No direct script access allowed');

/*
# Шапка для вывода произвольного html-кода

headers: headers/header-code.php

header-code: |
  <div class="t-bold t250"><a href="[SITE_URL]"><?= getConfig('siteTitle') ?></a></div>
  <div class="t120 t-italic"><?= getConfig('siteDescription') ?></div>
  <hr>

*/

echo getPageData('header-code', '<div class="t-bold t250"><a href="' . SITE_URL . '">' . getConfig('siteTitle') . '</a></div><div class="t120 t-italic">' . getConfig('siteDescription') . '</div><hr>');

# end of file
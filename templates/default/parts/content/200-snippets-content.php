<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); 

// указывается спиппет, который выводится сразу после контента
// snippet.content[share]: +

if ($snippets = getKeysPageData('snippet.content', '')) {
    foreach ($snippets as $s => $on) {
        if (checkStr($on) === true) {
            snippet($s);
        }
    }
}

# end of file

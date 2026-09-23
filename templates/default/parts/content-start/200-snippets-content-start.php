<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); 

// указывается спиппет, который выводится перед контентом
// snippet.content-start[share]: +

if ($snippets = getKeysPageData('snippet.content-start', '')) {
    foreach ($snippets as $s => $on) {
        if (checkStr($on) === true) {
            snippet($s);
        }
    }
}

# end of file

<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); 

// код счетчика, который будет выводиться в HEAD

// если это локальный сайт, то счетчик не нужен
if (LOCALHOST) return;

// GDPR кука
// allow - разрешено | deny - запрещено | none - нет значения
// Eсли нет явного разрешения, то счетчик выводить нельзя
// Диалог согласия включается в page-data.php: 'snippet.lazy[gdpr/cookies1]' => 1,
if (myGetCookie('gdpr', 'none') !== 'allow') return;

// дальше код счетчика
?>


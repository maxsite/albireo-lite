<?php if (!defined('BASE_DIR')) exit('No direct script access allowed');
/*

Вывод «Share via Telegram»

# подключение в page-data.php
'snippet.content[share]' => 1,

# или напрямую на странцие
snippet.content[share]: +

# Принудитеьно отключить
snippet.content[share]: -

# Свой текст для анонса
snippet.share.text: Текст для анонса

# Название ссылки (можно использовать HTML)
snippet.share.linkName: Share via Telegram

# Формат вывода
snippet.share.format: <div class="t-center mar30-t"><a class="bi-telegram button" href="%url%" target="_blank" rel="nofollow">%slinkName%</a></div>


*/

// pr(getPageData());

if (getPageData('type') === 'system') return;
if (!CURRENT_URL['url']) return;
if (getVal('is404', false) === true) return;

$text = getPageDataChoice('snippet.share.text', 'announce', 'description');
$title = getPageDataChoice('header', 'title');

$message = "\n**" . $title . "**\n\n" . strip_tags($text) . "\n";

$shareLinkName = getPageData('snippet.share.linkName', 'Share via Telegram');

$shareUrl = 'https://t.me/share/url?' 
    . http_build_query([
        'url'  => getPageData('page-url'), 
        'text' => $message
    ]);

$format = getPageData('snippet.share.format', '<div class="t-center mar30-t"><a class="bi-telegram button" href="%url%" target="_blank" rel="nofollow">%linkName%</a></div>');

echo strFormat($format, ['url' => $shareUrl, 'linkName' => $shareLinkName]);

# end of file

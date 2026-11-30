<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); 

/*
read-password: 123
...

текст для всех
<?php if (snippet('no-password-read.php')) return; ?>
текст скрытый
*/

// Текст до блока, если пароля нет
$before = $DATA ? $DATA : '<p class="t-bold">Эта запись защищена паролем.</p>';

// текстовая подсказка перед input
$textInput = $DATA1 ? $DATA1 : 'Введите пароль для просмотра текста';

// дополнительные классы для оформления блока
$addClass = $DATA2 ? $DATA2 : 'mar30-b bg-primary50 dark:bg-primary700 pad20 rounded5';

if ($rp = getPageData('read-password')) {
    // могут быть flash-сообщения от обработчика — выводим их здесь
    if ($message = cookieFlashGet('passwordRead_message')) 
        echo '<div class="mar20-t mar10-b">' . alert(htmlspecialchars($message)) . '</div>';
    
    // имя куки привязываем к адресу страницы
    $cookieName = 'read' . crc32(CURRENT_URL['urlFull']);
    
    // кука хранит пароль
    if ($currentCookies = myGetCookie($cookieName)) {
        // пароль шифрован. если расшифровка не сработает, то будет false
        $currentPassword = encryptDecrypt('decrypt', $currentCookies);
    } else {
        $currentPassword = false;
    }
    
    // если нет куки или пароли не равны, выводим обычную форму
    if (!$currentPassword or $rp !== $currentPassword) {
        echo $before;
        
		echo '<form method="post" action="' . REQUEST_AJAX . '">' 
        . CSRF 
        . formHandler('passwordRead_handler') 
        . '<div class="flex flex-wrap-tablet gap10 flex-vcenter ' . $addClass . '"><div>' . $textInput . '</div><div class="flex-grow5"><input class="form-input w100" type="text" name="form[read-password]" placeholder="password..." required></div><div><button class="button bi-check" type="submit">Ok</button></div></div></form>';
		
		// выходим поскольку нет куки пароля
		return true;
	}
}

return false;

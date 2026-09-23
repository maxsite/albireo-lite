<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); 

$dialog = gdprDialog();

// если не нужно показывать диалог, просто выходим
if ($dialog === false) return;

?>
<!-- nosimple -->
<div x-data="{open: false, cookieName: '<?= $dialog['cookieName'] ?>', localhost: <?= LOCALHOST ? 'true' : 'false' ?>}" x-init="$nextTick(() => { open = <?= $dialog['show'] ? 'true' : 'false' ?> })" x-show="open" x-transition.opacity.duration.1000ms.delay.300ms x-cloak class="bg-primary750 bor1 bor-solid bor-primary700 t-primary100 pad20 rounded20 z-index999 pos-fixed pos30-b pos10-l pos10-r w600px-max gr-linear-top" style="margin: 0 auto">
    <div class="mar10-b t-bold"><?= $dialog['header'] ?></div>
    <div class="mar15-b t90"><?= $dialog['text'] ?></div>
    <div class="b-flex gap20">
        <button @click="setCookie(cookieName, 'allow', { 'max-age': <?= $dialog['timeAllow'] ?>, samesite: 'lax', ...(!localhost && { secure: true }) }); location.reload()" class="button w47 bi-check2"><?= $dialog['allow'] ?></button>
        <button @click="setCookie(cookieName, 'allow', { 'max-age': <?= $dialog['timeAllow'] ?>, samesite: 'lax', ...(!localhost && { secure: true }) }); open = false" class="button w47 bi-ban"><?= $dialog['deny'] ?></button>
    </div>
</div>
<!-- /nosimple -->
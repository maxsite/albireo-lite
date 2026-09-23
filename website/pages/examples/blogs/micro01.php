<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); ?><?php
/**

title: Microlanding on Albireo CMS
description: Microlanding on Albireo CMS
announce: Microlanding on Albireo CMS

head-meta[robots]: noindex

type: system
date: 2026-07-01 12:00

image-large: [UPLOADS_URL]default.webp

layout: landing.php
css.layout: nofields.css
nav: [UNSET]
nav-top: [UNSET]
use.scrolltotop: [UNSET]
headers.pursuing: [UNSET]
comments: [UNSET]

# See templates/default/assets/css/themes/...
# blue.css blue-gray.css brown.css cyan.css cyan2.css default.css 
# gray.css gray1.css green.css green2.css indigo.css lime.css orange.css 
# pink.css purple.css red.css red2.css teal.css teal2.css 
# violet.css violet2.css yellow.css
css.theme: red.css

css.root[layout-max-width]: 540px
css.root[body-bg]: var(--primary100)
css.root[body-color]: var(--primary600)
css.root[body-size-base]: 18px

# http://maxsite.org/albireo/build-website/fonts
use.font[gabriela]: +
css.root[body-font-family]: "Gabriela"
    
**/
?>

<div class="layout-center-wrap"><div class="layout-wrap">
    <img class="center circle w200px thumbnail mar30-t" src="<?= imgHolder('200x200') ?>" alt=""> 

    h1(t-center t-bold) Hi! I'm Jane Doe

    _(t-center) My Links:
    
    <div class="t-center t130 flex flex-wrap">
        <a href="<?= SITE_URL ?>" class="button w100 mar10-b">My website</a>
        <a href="#" class="button button-orange w100 mar10-b">My blog</a>
        <a href="#" class="button w100 mar10-b">My work</a>
        <a href="#" class="button button-orange w100 mar10-b">Subscribe</a>
        <a href="#" class="button w100 mar10-b">Connect with my</a>
    </div>
    
    <div class="t200 t-center mar10-t">
        <a href="#" class="bi-facebook"></a>
        <a href="#" class="bi-twitter"></a>
        <a href="#" class="bi-instagram"></a>
        <a href="#" class="bi-tiktok"></a>
    </div>
</div></div>

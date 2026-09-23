<?php if (!defined('BASE_DIR')) exit('No direct script access allowed'); ?><?php
/**
title: Vega on Albireo CMS
header: Vega on Albireo CMS

description: [announce]
announce: Вега (α Лиры) — звезда, которая очень старается быть главной на летнем небе, и у неё это отлично получается. Это пятая по яркости звезда ночного неба и вторая в Северном полушарии.
# llms:

head-meta[robots]: noindex

type: system
date: 2026-06-27 12:00
comments: -

# tags: Lorem, ipsum, dolor
# category: Lorem, ipsum, dolor

images-dir: [UPLOADS_URL]
image-large: [UPLOADS_URL]default.webp

layout: sidebar-left-fixed.php
css.layout: nofields.css
nav-top: -

extras.start[info1-header.php]: +
no-prompts: +
extras.end[footer-info1.php]: +

headers: headers/header-code.php
header-code: |
  <div class="t-bold t250"><a href="[SITE_URL]"><?= getConfig('siteTitle') ?></a></div>
  <div class="t120 t-italic"><?= getConfig('siteDescription') ?></div>
  <hr>

footers: footers/footer8.php

# optional https://maxsite.org/albireo/introduction/fields#вторая-колонка-контента
main-grid: +
main-grid.aside.extras: doc-toc.php
main-grid.aside.class: t90

# optional
# css.style[]: .container-sidebar-fixed {}
# css.style[]: .container-content-fixed {}

# optional
# use.berry.dark.default: +

**/
?>

_(t-italic t-bold t110) Вега (α Лиры) — звезда, которая очень старается быть главной на летнем небе, и у неё это отлично получается. Это пятая по яркости звезда ночного неба и вторая в Северном полушарии. Вот несколько фактов о главной приме Лиры.

<div><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800" width="100%" height="100%"><defs><linearGradient id="skyGradient" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#0a0d1a" /><stop offset="100%" stop-color="#30375D" /></linearGradient></defs><rect width="1200" height="800" fill="url(#skyGradient)"/><g fill="#f6d365" opacity="0.4"><circle cx="45" cy="123" r="2.5"/><circle cx="92" cy="412" r="1.5"/><circle cx="134" cy="78" r="2"/><circle cx="188" cy="290" r="3"/><circle cx="210" cy="150" r="1.5"/><circle cx="288" cy="490" r="2.5"/><circle cx="56" cy="610" r="2"/><circle cx="120" cy="530" r="1.5"/><circle cx="230" cy="680" r="3"/><circle cx="170" cy="750" r="2"/><circle cx="340" cy="110" r="2"/><circle cx="390" cy="250" r="1.5"/><circle cx="420" cy="70" r="2.5"/><circle cx="480" cy="190" r="3"/><circle cx="310" cy="320" r="1.5"/><circle cx="320" cy="580" r="2"/><circle cx="380" cy="710" r="2.5"/><circle cx="460" cy="620" r="1.5"/><circle cx="490" cy="740" r="3"/><circle cx="410" cy="490" r="2"/><circle cx="550" cy="130" r="1.5"/><circle cx="590" cy="60" r="2.5"/><circle cx="620" cy="180" r="2"/><circle cx="680" cy="110" r="3"/><circle cx="710" cy="220" r="1.5"/><circle cx="530" cy="690" r="2.5"/><circle cx="580" cy="760" r="1.5"/><circle cx="660" cy="720" r="3"/><circle cx="720" cy="650" r="2"/><circle cx="690" cy="780" r="2"/><circle cx="780" cy="90" r="2"/><circle cx="830" cy="210" r="2.5"/><circle cx="890" cy="140" r="1.5"/><circle cx="920" cy="70" r="3"/><circle cx="970" cy="180" r="2"/><circle cx="760" cy="600" r="1.5"/><circle cx="840" cy="730" r="3"/><circle cx="880" cy="610" r="2.5"/><circle cx="950" cy="690" r="2"/><circle cx="910" cy="760" r="1.5"/><circle cx="1030" cy="110" r="2.5"/><circle cx="1080" cy="240" r="1.5"/><circle cx="1140" cy="80" r="3"/><circle cx="1160" cy="190" r="2"/><circle cx="1060" cy="310" r="2"/><circle cx="1020" cy="520" r="1.5"/><circle cx="1090" cy="640" r="3"/><circle cx="1150" cy="580" r="2.5"/><circle cx="1110" cy="720" r="2"/><circle cx="1170" cy="700" r="1.5"/><circle cx="80" cy="250" r="2"/><circle cx="140" cy="380" r="2.5"/><circle cx="250" cy="220" r="1.5"/><circle cx="270" cy="50" r="3"/><circle cx="60" cy="750" r="2"/><circle cx="110" cy="660" r="1.5"/><circle cx="190" cy="590" r="2.5"/><circle cx="220" cy="430" r="2"/><circle cx="290" cy="720" r="3"/><circle cx="360" cy="640" r="1.5"/><circle cx="810" cy="300" r="2.5"/><circle cx="860" cy="480" r="1.5"/><circle cx="940" cy="350" r="3"/><circle cx="960" cy="460" r="2"/><circle cx="890" cy="270" r="2"/><circle cx="1040" cy="420" r="1.5"/><circle cx="1120" cy="330" r="2.5"/><circle cx="1180" cy="450" r="2"/><circle cx="1070" cy="490" r="3"/><circle cx="1100" cy="200" r="1.5"/><circle cx="500" cy="290" r="2"/><circle cx="540" cy="240" r="2.5"/><circle cx="670" cy="290" r="1.5"/><circle cx="730" cy="260" r="3"/><circle cx="610" cy="310" r="2"/><circle cx="470" cy="520" r="1.5"/><circle cx="530" cy="560" r="3"/><circle cx="650" cy="540" r="2.5"/><circle cx="710" cy="510" r="2"/><circle cx="620" cy="480" r="1.5"/><circle cx="30" cy="340" r="2.5"/><circle cx="70" cy="490" r="1.5"/><circle cx="120" cy="210" r="3"/><circle cx="150" cy="130" r="2"/><circle cx="160" cy="500" r="2"/><circle cx="1050" cy="90" r="1.5"/><circle cx="1110" cy="140" r="3"/><circle cx="1190" cy="270" r="2.5"/><circle cx="1010" cy="220" r="2"/><circle cx="1160" cy="610" r="1.5"/><circle cx="370" cy="40" r="3"/><circle cx="430" cy="140" r="2"/><circle cx="440" cy="300" r="1.5"/><circle cx="750" cy="50" r="2.5"/><circle cx="790" cy="160" r="2"/><circle cx="400" cy="770" r="2.5"/><circle cx="460" cy="680" r="1.5"/><circle cx="740" cy="740" r="3"/><circle cx="770" cy="690" r="2"/><circle cx="820" cy="770" r="1.5"/></g><g stroke="#f6d365" stroke-width="1.5" opacity="0.5" fill="none"><line x1="600" y1="260" x2="640" y2="340" /><line x1="640" y1="340" x2="690" y2="300" /><line x1="640" y1="340" x2="590" y2="440" /><line x1="590" y1="440" x2="630" y2="560" /><line x1="630" y1="560" x2="730" y2="520" /><line x1="730" y1="520" x2="690" y2="400" /><line x1="690" y1="400" x2="640" y2="340" /></g><g fill="#f6d365"><circle cx="640" cy="340" r="8" /><polygon points="640,323 642,335 654,335 644,342 647,354 640,347 633,354 636,342 626,335 638,335" /><circle cx="690" cy="300" r="7" /><polygon points="690,285 692,296 702,296 694,302 697,313 690,307 683,313 686,302 678,296 688,296" /><circle cx="690" cy="400" r="8" /><polygon points="690,383 692,395 704,395 694,402 697,414 690,407 683,414 686,402 676,395 688,395" /><circle cx="590" cy="440" r="11" /><polygon points="590,418 593,433 608,433 596,442 600,457 590,448 580,457 584,442 572,433 587,433" /><circle cx="630" cy="560" r="12" /><polygon points="630,536 633,552 649,552 636,562 640,578 630,568 620,578 624,562 611,552 627,552" /><circle cx="730" cy="520" r="6" /><polygon points="730,508 732,517 740,517 734,522 736,531 730,526 724,531 726,522 720,517 728,517" /></g><g transform="translate(600, 260)"><circle cx="0" cy="0" r="65" fill="#f6d365" opacity="0.15" /><circle cx="0" cy="0" r="48" fill="#f6d365" opacity="0.35" /><circle cx="0" cy="0" r="33" fill="#f6d365" /><polygon points="0,-45 10,-13 42,-13 17,7 27,38 0,19 -27,38 -17,7 -42,-13 -10,-13" fill="#fff" opacity="0.9" /><circle cx="-9" cy="-9" r="7" fill="#fff" opacity="0.8" /></g></svg></div>


## Идеальный эталон (почти)

Долгое время астрономы использовали Вегу как абсолютный ноль для калибровки шкалы звездных величин. То есть её блеск приняли за ровное 0.0m. Если звезда ярче — у неё минус, если тусклее — плюс. Позже выяснилось, что Вега всё же слегка переменная и её блеск колеблется на пару сотых долей, что немного подпортило её статус идеального эталона. Но старые привычки в астрономии умирают тяжело.

## Звезда-волчок

Вега бешено вращается вокруг своей оси. Скорость на её экваторе достигает **236 км/с**. Для понимания: Солнцу на один оборот требуется около 25 суток, а Вега справляется всего за **12,5 часов**. Из-за центробежной силы её буквально сплющило: экваториальный радиус Веги на 19% больше полярного. Если бы она крутилась ещё на 10% быстрее, её бы просто разорвало на космическую пыль.

## Бывшая и будущая Полярная

Прецессия земной оси — штука медленная, но верная. Около 12 000 лет назад именно Вега указывала на север, работая Полярной звездой для наших предков. Примерно через 12 000 лет (к 14 000 году) Земля снова докрутится до этого положения, и Вега вернёт себе этот титул. Настоящая Полярная звезда сейчас может начинать волноваться.

## Первый фотогеничный объект

Вега — первая звезда после Солнца, которую человечество смогло сфотографировать. Исторический дагерротип был сделан в ночь с 16 на 17 июля 1850 года в Гарвардской обсерватории. Она же стала первой звездой, у которой измерили спектр. В общем, Вега очень любит позировать ученым.

## Пыльный «привет» от планет

Вокруг Веги обнаружен массивный диск из ледяной и каменной пыли. Это остатки бурной молодости звездной системы. Аномалии в этом диске намекают на то, что там, скорее всего, прячется как минимум одна крупная планета размером с Юпитер. Так что фильм «Контакт» и Карл Саган были не так уж далеки от истины, отправляя сигнал именно туда.

## Где искать

Летом и осенью Вега находится практически в зените, возглавляя знаменитый астеризм Летний Треугольник. Промахнуться мимо неё невозможно — она сияет ярким бело-голубым светом.

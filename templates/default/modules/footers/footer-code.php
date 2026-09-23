<?php if (!defined('BASE_DIR')) exit('No direct script access allowed');

/*
# Подвал для вывода произвольного html-кода

footers: footers/footer-code.php

footer-code: |
  <div class="layout-center-wrap mar20-b"><div class="layout-wrap t-bold t-center"><hr>
      <a href="[SITE_URL]"><?= htmlspecialchars(getConfig('siteTitle')) . ' &copy; ' . getConfig('siteYearCreation', date('Y')) . '-' . date('Y') ?> </a>
  </div></div>

*/

echo getPageData('footer-code', '<div class="layout-center-wrap mar20-b"><div class="layout-wrap t-bold t-center"><hr>
<a href="' . SITE_URL . '">' . htmlspecialchars(getConfig('siteTitle')) . ' &copy; ' . getConfig('siteYearCreation', date('Y')) . '-' . date('Y') . '</a></div></div>');

# end of file
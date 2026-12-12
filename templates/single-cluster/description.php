<?php

use KarsaStart\Core\Helpers;
/**
 * Name: Cluster Description
 */

?>

<div class="[&>*:first-child]:mt-0 [&>*:last-child]:mb-0 
[&>h4]:mb-2 
[&>p]:mb-6 
[&>ul]:list-disc [&>ul]:pl-5 [&>ul]:mb-6 [&>ul>*:last-child]:mb-0
[&>ul>li]:mb-2
">
  <?= Helpers::shift_headings(get_the_content(), 2) ?>
</div>
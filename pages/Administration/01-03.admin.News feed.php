<?php
//if(strpos($_SESSION['RIGHTS'],"admin")===FALSE) rss_display_array("$PHP_PATH/news.rss");
require_once "modules/rss.inc";
rss_admin("$PHP_PATH/news.rss");
rss_display_array("$PHP_PATH/news.rss");
?>
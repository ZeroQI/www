<?php

require_once "modules/html.inc";
html_php_modules_display ("modules");
	
article("Files included");
foreach (get_included_files() as $file)
  echo "$file<BR/>\n";
?>
<?php

reset($MENU); 
$FORUM_PATH = "$PHP_PATH/01.Public/forum";
$HANDLE=opendir($FORUM_PATH);
while($FILE=readdir($HANDLE))  if(is_dir("$FORUM_PATH/$FILE") && $FILE!="." && $FILE!=".." and is_file("$FORUM_PATH/$FILE/board.rss"))  $BOX[]="$FORUM_PATH/$FILE/board.rss";
reset($MENU);

if(!empty($_POST['ACTION']))   $_GET['FILE']=$_POST['ACTION'];
if( empty($_GET ['FILE'  ]))   $_GET['FILE']=$BOX[0];

//Drop-down menu
require_once "modules/html.inc";
html_combo_box($BOX,"","",$_GET['FILE']  ); echo "<br />\n";

if(!empty($_GET['FILE']))
{  $SESSION.="&FILE={$_GET['FILE']}";
   require_once"modules/rss.inc";
   rss_admin($_GET['FILE']);
}
?>
<?php 

//Build folder list
$DIRLIST = array();
$DIR_HANDLE  = opendir("modules/templates");
while( $ENTRY = readdir($DIR_HANDLE) )
  if(is_dir ("modules/templates/$ENTRY") and !in_array($ENTRY, array('.', '..')))
    $DIRLIST[]=$ENTRY;
closedir($DIR_HANDLE);
ksort($DIRLIST);

//HTML table
article("Available skins");
echo "\n\n<table>\n";
foreach($DIRLIST as $DIR)
{  echo "<tr> <td> <a href='index.php?page={$_GET['page']}&SKIN=$DIR'>$DIR</a> </td> </tr>\n";
}
echo "</table>\n\n";
?>
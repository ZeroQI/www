<?php
if ( empty($lang) )
{	if ( session_is_registered("current_lang") )	$lang=$current_lang ;
	else						$lang = "french" ;
}
else
{	$current_lang = $lang ;
	session_register("current_lang");
}

require( "modules/languages/$lang.php") ;		
function language_menu ($DIRECTORY)
{	$HANDLE = opendir($DIRECTORY);
	$SECTIONS_NB = 0 ;
	while ($FILENAME = readdir($HANDLE))
	{	list($ITEM, $EXT)= explode(".", $FILENAME) ;
		if ( is_file("$DIRECTORY/$FILENAME") && !strcasecmp($EXT, "png") )
		{	echo "&nbsp;&nbsp;&nbsp;" ;
			echo "<A href='index.php?lang=$ITEM'><img width='30' src='$DIRECTORY/$FILENAME'></A>" ;
		}
	}
	closedir($HANDLE) ;
}
?>
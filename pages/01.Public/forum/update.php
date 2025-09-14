<?php

require_once("filenames.php"            );
require_once("../../../modules/flat.inc"); //array_find
require_once("../../../modules/rss.inc" ); //rss_write_array
require_once("../../../modules/html.inc"); //html_static_generation

/*** load board given in URL ($_GET['BOARD'])or create a blank one in "$rss_board" ***/
$path_parts = pathinfo($_SERVER['SCRIPT_NAME']);
if(file_exists("{$_GET['BOARD']}/$RSS_INDEX")) $rss_board=rss_read_array("{$_GET['BOARD']}/$RSS_INDEX");
else
{  $rss_board=array( array('TITLE'=>"Forum Title",'LINK'=>"http://{$_SERVER['HTTP_HOST']}{$path_parts['dirname']}/{$_GET['BOARD']}/$HTM_INDEX", 'DESCRIPTION'=>"Forum Description"));
   $URL = $HTM_INDEX;
}
/*** modify $rss_thread and $rss_board if needed ***/
if(!empty($_POST['text'])) // somebody pasted a new thread/reply
{  $date=date($DATE_FORMAT);
   $temp=array( 'TITLE'      => $_POST['object'],
                'DESCRIPTION'=> $_POST['text'], /*csv_text_encode()*/
                'PUBDATE'    => $date,
                'AUTHOR'     => "'{$_POST['name']}' {$_POST['mail']}",		/*'LINK'       => $link*/
              );
   if(empty($_GET['THREAD'])) //This is a new thread
   {  $temp['LINK'    ] = "http://{$_SERVER['HTTP_HOST']}{$path_parts['dirname']}/{$_GET['BOARD']}/$HTM_INDEX";
      $temp['GUID'    ] = $date;
      $temp['CATEGORY'] = 1 ;
      $rss_board[]      = $temp;
	  $URL              = $HTM_INDEX;
   }
   else //this is a reply
   {  $rss_thread=rss_read_array("{$_GET['BOARD']}/{$_GET['THREAD']}.rss");
      $temp['LINK']="http://{$_SERVER['HTTP_HOST']}{$path_parts['dirname']}/{$_GET['BOARD']}/{$_GET['THREAD']}.htm";
      $temp['GUID']=$rss_thread[0]['GUID'];
      $rank=array_find($rss_board,$_GET['THREAD']);
      $rss_board[$rank]['CATEGORY']++;
      $rss_board[$rank]['PUBDATE']=$date;
	  $URL="{$rss_thread[0]['GUID']}.htm";
   }
   $rss_thread[]=$temp;
   rss_write_array("{$_GET['BOARD']}/{$rss_thread[0]['GUID']}.rss", $rss_thread);
   html_static_generation($PHP_THREADS, "{$_GET['BOARD']}/{$rss_thread[0]['GUID']}.htm");
}
rss_write_array("{$_GET['BOARD']}/$RSS_INDEX", $rss_board );
html_static_generation($PHP_INDEX, "{$_GET['BOARD']}/{$HTM_INDEX}");
header ("Location: {$_GET['BOARD']}/{$URL}");  //reload thread for thread updates
?>
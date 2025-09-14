<?php
if( empty($_GET['FILE'])) $_GET['FILE']="";
if( empty($_POST['ACTION']) )  $TYPE=""; else list($ACTION, $TYPE, $_GET['FILE'])=explode(";", $_POST['ACTION']);

article ("Hard drive directory List");  
require_once("modules/html.inc");
html_combo_box("download/text/listes_cds", "CSV", "open;anime;", $_GET['FILE']);
article();

function csv_display_anime_list($FILENAME)
{  global $SKIN_PATH; $tags=ini_file("$SKIN_PATH/{$_GET['SKIN']}/tags.ini");
   $LIST=csv_read_array($FILENAME, ";",-1);
   echo "{$tags['header']}\n{$tags['title-line-begin']} {$tags['title-element-begin']}<A HREF='{$_GET['FILE']}'>".basename($_GET['FILE'])."</A> ".(count($LIST)-1)." lines. (Right click -> Save link as){$tags['title-element-end']} <th COLSPAN=6>Movie and Anime Database websites{$tags['title-element-end']} {$tags['title-line-end']}";
   foreach($LIST as $LINE)
   {  echo "{$tags['line-begin']}";
      foreach($LINE as $ELEMENT)
      {  $NAME=basename($ELEMENT); $NAME=substr($NAME, 0, strpos($NAME,'[')-1 ); echo "{$tags['element-begin']}$ELEMENT{$tags['element-end']}"; 
         echo "{$tags['element-begin']}<A TARGET='_blank' HREF='http://www.imdb.com/find?select=Titles&q=$NAME'                                                    >IMDB     </a>{$tags['element-end']}";
         echo "{$tags['element-begin']}<A TARGET='_blank' HREF='http://anidb.info/perl-bin/animedb.pl?show=search&search.anime.name=$NAME&do.search=+Start+Search+'>A.DB     </a>{$tags['element-end']}";
         echo "{$tags['element-begin']}<A TARGET='_blank' HREF='http://www.animenfo.com/search.php?query=$NAME&action=Go&queryin=anime_titles&option=smart'        >A.Nfo    </a>{$tags['element-end']}";
         echo "{$tags['element-begin']}<A TARGET='_blank' HREF='http://www.animenewsnetwork.com/encyclopedia/search.php?searchbox=$NAME'                           >A.N.N.   </a>{$tags['element-end']}";
         echo "{$tags['element-begin']}<A TARGET='_blank' HREF='http://anime.mikomi.org/by-search.html?search=$NAME'                                               >A.M.O    </a>{$tags['element-end']}";
         echo "{$tags['element-begin']}<A TARGET='_blank' HREF='http://www.accessup.org/anime/search.asp?lang=e&kind=anime&key=$NAME'                              >Jap.Works</a>{$tags['element-end']}";
      }
      echo "{$tags['line-end']}\n";
   }
   echo "{$tags['footer']}\n";
}

if(!empty($_GET['FILE']))
{  require_once "modules/flat.inc";
   if(strpos($_SESSION['RIGHTS'],"admin")!==FALSE) { require_once "modules/admin.inc";  admin_csv($_GET['FILE'],1); }
   elseif($TYPE!="anime") csv_display_array(csv_read_array($_GET['FILE'], ";",-1),1);
   else csv_display_anime_list($_GET['FILE']);
}
?>
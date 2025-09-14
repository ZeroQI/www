<?php 

  require_once "modules/image.inc";
  require_once "modules/flat.inc";

   if(!isset($_GET['sort'])) $_GET['sort']=2;
     if($_GET['sort']==0) $COVER=csv_read_array("$PHP_PATH/covers.csv", ';',$_GET['sort'], "ASC");
     if($_GET['sort']==2) $COVER=csv_read_array("$PHP_PATH/covers.csv", ';',$_GET['sort'], "DES");
     if($_GET['sort']==3) $COVER=csv_read_array("$PHP_PATH/covers.csv", ';',$_GET['sort'], "ASC");

     $modified=0;
     if(!empty($_FILES['FILE1']) && $_FILES['FILE1']['size']<265536)
     {  move_uploaded_file($_FILES["FILE1"]["tmp_name"], "download/covers/{$_FILES['FILE1']['name']}");
        $modified++; array_splice($COVER, count($COVER), 0, array(array($_FILES['FILE1']['name'],"Cover", date("Y/m/d H:i:s"), "ZeroQI")));
     }
     if(!empty($_FILES['FILE2']) && $_FILES['FILE2']['size']<265536) 
     {  move_uploaded_file($_FILES["FILE2"]["tmp_name"], "download/covers/{$_FILES['FILE2']['name']}");
        $modified++; array_splice($COVER, count($COVER), 0, array(array($_FILES['FILE2']['name'],"CD/DVD label", date("Y/m/d H:i:s"), "ZeroQI")));
     }
     if($modified) csv_write_array( "download/covers.csv", $COVER, ";" );

   csv_sort_array($COVER, $_GET['sort']);
   csv_display_array($COVER, 1);

   echo "<ul>\n";
   echo"<li><a href='index.php?page={$_GET['page']}&ACTION=$SESSION&sort=0'>Sort by names</a></li>\n";
   echo"<li><a href='index.php?page={$_GET['page']}&ACTION=$SESSION&sort=2'>Sort by date</a></li>\n";
   echo"<li><a href='index.php?page={$_GET['page']}&ACTION=$SESSION&sort=3'>Sort by uploader</a></li>\n";
   echo "</li>\n</ul>\n";

   article( "Upload (limited to 264KB)" );
   echo "name convention: [Company] Creator - Title (performer if different)<br />\n";
   echo "<form method='post' enctype='multipart/form-data' action='index.php?page={$_GET['page']}$SESSION'>";
   echo "<table><tr><td>Cover    </td> <td> <input name='FILE1' type='file' /> </td> </tr>\n";
   echo "       <tr><td>CD label </td> <td> <input name='FILE2' type='file' /> </td> </tr>\n";
   echo "       <tr><td>Title    </td> <td> <input name='TEXT1' type='text' value='From filename'/> </td> </tr>\n";
   echo "       <tr><td>Company  </td> <td> <input name='TEXT2' type='text' /> </td> </tr>\n";
   echo "       <tr><td>Performer</td> <td> <input name='TEXT3' type='text' /> </td> </tr>\n";
   echo "       <tr><td colspan=2 align=center> <input type='submit'>          </td> </tr>\n";
   echo "</table>\n";
   echo "</form>\n";
?>
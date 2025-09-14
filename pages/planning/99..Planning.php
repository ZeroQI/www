<?php

require_once"modules/flat.inc";
$PLANNING = csv_read_array("$SECTION/planning/20040311.csv", ",", 0); //PK=Agent name
$AGENTS   = csv_read_array("$SECTION/planning/agents.csv"  , ",", 0); //PK=Agent name
$STATUS   = csv_read_array("$SECTION/planning/status.csv"  , ",", 0); //PK=Status letter
$GROUPS   = csv_read_array("$SECTION/planning/groups.csv"  , ",", 0); //PK=Group  letter
$HOTLINE  = csv_read_array("$SECTION/planning/hotline.csv" , ",", 0); //PK=Skill number
$SKILLS   = csv_read_array("$SECTION/planning/skills.csv"  , ",", 0); //PK=Skill number

article( "Agents" );
echo "<TABLE border=2 class='csv'>";
foreach($PLANNING as $PK_AGENT => $LINE)
{  echo "<TR>";
   foreach($LINE as $FIELD_NB => $ELEMENT) 
   {  if($PK_AGENT=="Index")  { /*** En-tete de tableau *************************************/
                                 if( $FIELD_NB==1 )   echo "<TH class=csv>Skill nb</TH>";
                                    echo "<TH class='csv'>$ELEMENT</TH>";
                              }
      else                      /*** En-tetes de lignes *************************************/
      {  if($FIELD_NB==0)
         {  /*** Groupes      ***/
            if( $PK_AGENT_OLD=="Index" || $PK_AGENT_OLD!="Index" && $AGENTS[$PK_AGENT][3]!=$AGENTS[$PK_AGENT_OLD][3] )
            {  echo "<TH COLSPAN=".(count($PLANNING['Index'])+1)." class='csv'>{$GROUPS[$AGENTS[$PK_AGENT][3]][1]}</TH></TR>\n<TR>";
               //for($FIELD_NB=0;$FIELD_NB<count($PLANNING['Index']);$FIELD_NB++)
               //   echo "<TH COLSPAN=".(count($PLANNING['Index'])+1)." class='csv'>{$GROUPS[$AGENTS[$PK_AGENT][3]][1]}</TH></TR>\n<TR>";
            }
            /*** Infobox      ***/
            $INFOBOX="Group: {$GROUPS[ $AGENTS[$PK_AGENT][3] ][1]}\nSkills:   {$AGENTS[$PK_AGENT][4]}\n".
                     "Ext:     {$AGENTS[$PK_AGENT][1]}\nMail:     {$AGENTS[$PK_AGENT][2]}";
            /*** Array Skill  ***/
            $AGENTS[$PK_AGENT][5]=explode(";",$AGENTS[$PK_AGENT][4]);
            /*** Array Agent  ***/
            $SELECT="";
            foreach($AGENTS[$PK_AGENT][5] as $PK_SKILL)
            {  $HOTLINE[$PK_SKILL][22][]=$PK_AGENT;
               if( !empty($_GET['SKILL'])&&$PK_SKILL==$_GET['SKILL'] )   $SELECT="bgcolor=RED";
            }
            reset($AGENTS[$PK_AGENT][5]);
            
            echo "<TD $SELECT><A HREF=index.php?page={$_GET['page']}&AGENT=".rawurlencode($PK_AGENT)." TITLE='$INFOBOX'>{$AGENTS[$PK_AGENT][0]}</A></TD>";
            echo "<TD class=csv>".count($AGENTS[$PK_AGENT][5])."</TD>";
         }
         else                   /*** Corps de tableau ***************************************/
         {  echo "<TD bgcolor={$STATUS[$ELEMENT][2]}>$ELEMENT</TD>";
            /*** Array dispo  ***/
            foreach($AGENTS[$PK_AGENT][5] as $PK_SKILL)
            {  if( empty($HOTLINE[$PK_SKILL][23][$FIELD_NB-1]) )   $HOTLINE[$PK_SKILL][23][$FIELD_NB-1]=0;
               if( $ELEMENT=="O"                               )   $HOTLINE[$PK_SKILL][23][$FIELD_NB-1]++;
            }
            reset($AGENTS[$PK_AGENT][5]);
      }  }
      /*** Groupes      ***/ $PK_AGENT_OLD=$PK_AGENT;
   }
   echo "</TR>\n";
}
reset($PLANNING);
echo "</TABLE>";
/********************************************************************************************************************************************************/
article( "Skills" );
echo "\n<TABLE border=2 class='csv'>";
foreach($HOTLINE as $PK_SKILL => $LINE) 
{  echo "<TR>";
   for($FIELD_NB=0;$FIELD_NB<count($PLANNING['Index']);$FIELD_NB++)
   {  if($PK_SKILL=="Line")  {  /*** En-tete de tableau *************************************/
                                 if( $FIELD_NB==1 )   echo "<TH class=csv>Agents</TH>";
                                 echo "<TH class='csv'>{$PLANNING['Index'][$FIELD_NB]}</TH>";
                              }
      elseif($FIELD_NB==0 )  {  /*** En-tetes de lignes *************************************/
                                 
                                 /*** Highlighting ***/
                                 $SELECT="";
                                 foreach($HOTLINE[$PK_SKILL][22] as $PK_AGENT) 
                                 if( !empty($_GET['AGENT'])&&$PK_AGENT==rawurldecode($_GET['AGENT']) )   $SELECT="bgcolor=RED";
                                 
                                 /*** Infobox      ***/ $INFOBOX=implode("\n", $HOTLINE[$PK_SKILL][22]);
                                 
                                 echo "<TD $SELECT><A HREF=index.php?page={$_GET['page']}&SKILL=$PK_SKILL>$PK_SKILL - {$SKILLS[$PK_SKILL][1]}</A></TD>";
                                 echo "<TD><A HREF=# TITLE='$INFOBOX'>".count($HOTLINE[$PK_SKILL][22])."</A></TD>";
                              }
      else                      /*** Corps de tableau ***************************************/
      {  /*** Highlighting ***/ if(    $HOTLINE[$PK_SKILL][23][$FIELD_NB-1]==                           0         )   $COLOR="bgcolor=BLACK";
         /*** Highlighting ***/ elseif($HOTLINE[$PK_SKILL][23][$FIELD_NB-1]==count($HOTLINE[$PK_SKILL][22])       )   $COLOR="bgcolor=GREEN";
         /*** Highlighting ***/ elseif($HOTLINE[$PK_SKILL][23][$FIELD_NB-1] <      $HOTLINE[$PK_SKILL][$FIELD_NB] )   $COLOR="bgcolor=RED";
         /*** Highlighting ***/ else                                                                                  $COLOR="";
         
         /*** Infobox      ***/
         $PRESENT=$MISSING=array();
         foreach($HOTLINE[$PK_SKILL][22] as $PK_AGENT) 
           if($PLANNING[$PK_AGENT][$FIELD_NB]=="O" ) $PRESENT[]="$PK_AGENT"; else $MISSING[]="[{$PLANNING[$PK_AGENT][$FIELD_NB]}] $PK_AGENT";
         reset($HOTLINE[$PK_SKILL][22]);
         $INFOBOX="Presents:\n------------\n".implode("\n", $PRESENT)."\n\nMissings:\n-----------\n".implode("\n", $MISSING);
         
         echo "<TD $COLOR><A HREF=# TITLE='$INFOBOX'>{$HOTLINE[$PK_SKILL][23][$FIELD_NB-1]}</A></TD>";
   }  }
   echo "</TR>\n";
}
echo "</TABLE>";
?>
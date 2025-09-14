<?php   $PLANNING = read_array_csv("sections/planning/20040311.csv", ",", 0); //PK=Agent name
        $AGENTS   = read_array_csv("sections/planning/agents.csv"  , ",", 0); //PK=Agent name
        $STATUS   = read_array_csv("sections/planning/status.csv"  , ",", 0); //PK=Status letter
        $GROUPS   = read_array_csv("sections/planning/groups.csv"  , ",", 0); //PK=Group  letter
        $HOTLINE  = read_array_csv("sections/planning/hotline.csv" , ",", 0); //PK=Skill number
        $SKILLS   = read_array_csv("sections/planning/skills.csv"  , ",", 0); //PK=Skill number

   article( "Agents bbb" );
   echo "<TABLE border=2 class='csv'>";
   while( list($PK_AGENT, $LINE) = each($PLANNING) )
   {  echo "<TR>";
      while (list ($FIELD_NB, $ELEMENT) = each ($LINE))
      {  if($PK_AGENT=="Index")  { /*** En-tete de tableau *************************************/
                                   if( $FIELD_NB==1 )   echo "<TH class=csv>Skill #</TH>";
                                      echo "<TH class='csv'>$ELEMENT</TH>";
                                 }
         else                      /*** En-tetes de lignes *************************************/
         {  if($FIELD_NB==0)
            {  /*** Groupes      ***/ if( $PK_AGENT_OLD=="Index" || $PK_AGENT_OLD!="Index" && $AGENTS[$PK_AGENT][3]!=$AGENTS[$PK_AGENT_OLD][3] )
               /*** Groupes      ***/ {  echo "<TH COLSPAN=".(count($PLANNING['Index'])+1)." class='csv'>{$GROUPS[$AGENTS[$PK_AGENT][3]][1]}</TH></TR>\n<TR>";
               /*** Groupes      ***/    //for($FIELD_NB=0;$FIELD_NB<count($PLANNING['Index']);$FIELD_NB++)
               /*** Groupes      ***/    //   echo "<TH COLSPAN=".(count($PLANNING['Index'])+1)." class='csv'>{$GROUPS[$AGENTS[$PK_AGENT][3]][1]}</TH></TR>\n<TR>";
               /*** Groupes      ***/ }
               
               /*** Infobox      ***/ $INFOBOX="Group: {$GROUPS[ $AGENTS[$PK_AGENT][3] ][1]}\nSkills:   {$AGENTS[$PK_AGENT][4]}\n".
               /*** Infobox      ***/          "Ext:     {$AGENTS[$PK_AGENT][1]}\nMail:     {$AGENTS[$PK_AGENT][2]}";
               
               /*** Array Skill  ***/ $AGENTS[$PK_AGENT][5]=explode(";",$AGENTS[$PK_AGENT][4]);
               
               /*** Array Agent  ***/ $SELECT="";
               /*** Array Agent  ***/ while (list (,$PK_SKILL)=each($AGENTS[$PK_AGENT][5]))
               /*** Array Agent  ***/ {  $HOTLINE[$PK_SKILL][22][]=$PK_AGENT;
               /*** Array Agent  ***/    if( !empty($_GET['SKILL'])&&$PK_SKILL==$_GET['SKILL'] )   $SELECT="bgcolor=RED";
               /*** Array Agent  ***/ }
               /*** Array Agent  ***/ reset($AGENTS[$PK_AGENT][5]);
               
               echo "<TD $SELECT><A HREF=index.php?page={$_GET['page']}&AGENT=".rawurlencode($PK_AGENT)." TITLE='$INFOBOX'>{$AGENTS[$PK_AGENT][0]}</A></TD>";
               echo "<TD class=csv>".count($AGENTS[$PK_AGENT][5])."</TD>";
            }
            else                   /*** Corps de tableau ***************************************/
            {  echo "<TD bgcolor={$STATUS[$ELEMENT][2]}>$ELEMENT</TD>";
               /*** Array dispo  ***/ while( list(,$PK_SKILL)=each($AGENTS[$PK_AGENT][5]) )
               /*** Array dispo  ***/ {  if( empty($HOTLINE[$PK_SKILL][23][$FIELD_NB-1]) )   $HOTLINE[$PK_SKILL][23][$FIELD_NB-1]=0;
               /*** Array dispo  ***/    if( $ELEMENT=="O"                               )   $HOTLINE[$PK_SKILL][23][$FIELD_NB-1]++;
               /*** Array dispo  ***/ }
               /*** Array dispo  ***/ reset($AGENTS[$PK_AGENT][5]);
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
   while( list($PK_SKILL, $LINE) = each($HOTLINE) )
   {  echo "<TR>";
      for($FIELD_NB=0;$FIELD_NB<count($PLANNING['Index']);$FIELD_NB++)
      {  if($PK_SKILL=="Line")  {  /*** En-tete de tableau *************************************/
                                   if( $FIELD_NB==1 )   echo "<TH class=csv>Agents</TH>";
                                   echo "<TH class='csv'>{$PLANNING['Index'][$FIELD_NB]}</TH>";
                                }
         elseif($FIELD_NB==0 )  {  /*** En-tetes de lignes *************************************/
                                   
                                   /*** Highlighting ***/ $SELECT="";
                                   /*** Highlighting ***/ while( list(,$PK_AGENT)=each($HOTLINE[$PK_SKILL][22]) )
                                   /*** Highlighting ***/    if( !empty($_GET['AGENT'])&&$PK_AGENT==rawurldecode($_GET['AGENT']) )   $SELECT="bgcolor=RED";
                                   
                                   /*** Infobox      ***/ $INFOBOX=implode("\n", $HOTLINE[$PK_SKILL][22]);
                                   
                                   echo "<TD $SELECT><A HREF=index.php?page={$_GET['page']}&SKILL=$PK_SKILL>$PK_SKILL - {$SKILLS[$PK_SKILL][1]}</A></TD>";
                                   echo "<TD><A HREF=# TITLE='$INFOBOX'>".count($HOTLINE[$PK_SKILL][22])."</A></TD>";
                                }
         else                      /*** Corps de tableau ***************************************/
         {  /*** Highlighting ***/ if(    $HOTLINE[$PK_SKILL][23][$FIELD_NB-1]==                           0         )   $COLOR="bgcolor=BLACK";
            /*** Highlighting ***/ elseif($HOTLINE[$PK_SKILL][23][$FIELD_NB-1]==count($HOTLINE[$PK_SKILL][22])       )   $COLOR="bgcolor=GREEN";
            /*** Highlighting ***/ elseif($HOTLINE[$PK_SKILL][23][$FIELD_NB-1] <      $HOTLINE[$PK_SKILL][$FIELD_NB] )   $COLOR="bgcolor=RED";
            /*** Highlighting ***/ else                                                                                  $COLOR="";
            
            /*** Infobox      ***/ $PRESENT=$MISSING=array();
            /*** Infobox      ***/ while( list(,$PK_AGENT) = each($HOTLINE[$PK_SKILL][22]) ) if($PLANNING[$PK_AGENT][$FIELD_NB]=="O" ) $PRESENT[]="$PK_AGENT"; else $MISSING[]="[{$PLANNING[$PK_AGENT][$FIELD_NB]}] $PK_AGENT";
            /*** Infobox      ***/ reset($HOTLINE[$PK_SKILL][22]);
            /*** Infobox      ***/ $INFOBOX="Presents:\n------------\n".implode("\n", $PRESENT)."\n\nMissings:\n-----------\n".implode("\n", $MISSING);
            
            echo "<TD $COLOR><A HREF=# TITLE='$INFOBOX'>{$HOTLINE[$PK_SKILL][23][$FIELD_NB-1]}</A></TD>";
      }  }
      echo "</TR>\n";
   }
   echo "</TABLE>";
?>
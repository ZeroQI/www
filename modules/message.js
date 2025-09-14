<script>
<!--
function ShowMess(exp,mess)
{  //Ouvre une fenêtre avec le message, met la fenêtre à jour si elle existe déjà
   fenetre=window.open("",exp,'scrollbars=yes,resizable=yes,status=no,width=250,height=100,dependent=yes,alwaysRaised=yes');  
   fenetre.focus();
   date  = new Date();           // create new date object 'date'   
   Year  = date.getYear();       // years since 1900 (maybe! - see below)
   Month = date.getMonth();      // month-of-year field (0-11)
   DayN  = date.getDay();        // day-of-week field   (0-6)
   DayM  = date.getDate();       // day-of-month field  (1-31)
   Hour  = date.getHours();      // hours field         (0-23)
   Mins  = date.getMinutes();    // minutes field       (0-59)
   Secs  = date.getSeconds();    // seconds field       (0-59)
   if (Hour == 0)  {  Hour = 12;          }
   if (Hour < 10)  {  Hour = "0" + Hour;  }
   if (Mins < 10)  {  Mins = "0" + Mins;  }
   if (Secs < 10)  {  Secs = "0" + Secs;  }
   fenetre.document.write("["+Hour+":"+Mins+":"+Secs+"] "+exp+" > "+mess+"<BR>\n");
}
//-->
</script>

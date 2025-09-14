<?php 
article("NAS Tranquil PC `BBs2`");
?>
<PRE>NAS Tranquil PC "BBs2"
   . Intel D945GCLF2 (82945GC + 82801GB [ICH7]) with Duac Core Atom HT [CPUZ Atom 330 2x1.6Ghz/133Mhz/533Mhz]
   . 2GB Kingston DDR2-5300 2G-UDIMM [CPUZ: 5.0/5/5/15/20/1.80V]
   . Hack: eSata port addition using premade cut 
   . Hack: SPDIF cinch addition
</PRE>

<?php article("Video Settings");?>
<PRE>Video:
   . CoreAVC Professional Edition v2.5.5.0
        - Untick Haali media splitter during install
        - Deblocking set on skip always
   . Media Player Classic x64
        - Options > External Filters: add "CoreAvc Video Decoder"
        - Options > Output: Video set to AVR
</PRE>

<?php article("NAS Tranquil PC `BBs2`");?>
<PRE>External storage:
   . Century CRIBS535EU3 using JMB 393 raid5 chipset and bought in Yodobashi Camera Store in Japan [ask, not always on display]
        - Manufactured OEM by SSI, available in finland/sweden under part number SI-1359RUS3
             . €160.87          http://www.itpaket.se/product_info.php?cPath=9638_9729_10083_10084&products_id=52474
             . €174.93 + €24.90 http://skinflint.co.uk/eu/a629505.html#preishinw
        - Filled with: 5 x Hitachi 723030ALA640 [FW MKAOA390 and MKAOA3B0] on an internal to esata convertor 
          Enclosure is 80% filled, GPT disk mode with one basic partition, NTFS formatted with 64KB cluster size

          CrystalDiskMark 3.01 x64 Size            Read  Write
          ------------------------ ------ -------- ----- ----- 
                                   0050MB Seq test 234.6 204.9 
                                   0100MB Seq test 237.0 207.6 
                                   0500MB Seq test 220.7 205.9 
                                   1000MB Seq test 226.8 199.9
                                   2000MB Seq test 226.5 207.8
                                   4000MB Seq test 222.2 206.1

          Took me the addition of the sata port on the BBS2 to notice speed actually reach the announced rate. beware of sata controllers


   . raid 5 jmb393
        - http://www.amazon.com/I`O-Crest-SY-PEX40016-PCI-Express-Controller/dp/B003AVN6CA/ref=sr_1_1?ie=UTF8&s=electronics&qid=1307627962&sr=1-1
        - http://www.amazon.com/Syba-Internal-Multiplier-Mounting-SY-PCI40037/dp/B0056HNROI/ref=sr_1_2?ie=UTF8&s=electronics&qid=1309078659&sr=1-2
        - http://www.sybausa.com/productInfo.php?iid=1099
        - $119.00 http://www.amazon.com/SATA-multiplier-hardware-RAID5-Controller/dp/B004JPUZWU/ref=sr_1_19?ie=UTF8&qid=1308141531&sr=8-19
        -         http://www.lindy.co.uk/5-port-sata-ii-multiplier-bridge-board-raid-function/51156.html

   . Perc 5 [not NCQ] and Perc 6 [NCQ, SSD] don't support 3TB hdd [seen as 2tb] both use [IOP333] so 300/7000 MB/s max
        - http://www.overclock.net/raid-controllers-software/359025-perc-5-i-raid-card-tips.html
        - http://www.servethehome.com/dell-perc-5i-raid-controller-cheap-raid-5/
        - http://www.lsi.com/obsolete/megaraid_sas_8480e.html
        - http://www.avforums.com/forums/hard-disk-drives-solid-state-drives/849178-dell-perc6-i-raid-5-diy-budget-project.html
</PRE>

<?php article("NAS Tranquil PC `BBs2`");?>
<PRE>Esata and eSataP/Power over eSata/Esata+USB
   . Hot plug enclosure [SATA3] without screws or trays [century 3 in 2 or 5 in 3(only if case doesn't have small flaps when you insert 5.25" devices)]
   . USB 2.0 AHCI Adapter Card with Data Cables (3.0Gbps Speed)
     - http://www.dealextreme.com/p/power-over-esata-usb-2-0-ahci-adapter-card-with-data-cables-3-0gbps-speed-48390
   . UNITEK Y-6115 Dual Power Dual eSATA/USB Expansion Card http://www.dealextreme.com/p/unitek-y-6115-dual-power-dual-esata-usb-expansion-card-37612

</PRE>

<?php article("NAS Tranquil PC `BBs2`");?>
<PRE>Hard drives
============

   . http://forum.hardware.fr/hfr/Hardware/HDD/western-digital-wd20ears-sujet_862384_1.htm

Le WD20EARS existe en *3 versions* : 
_ *1*ère version: WD20EARS-*00S8B1* = 4 plateaux de 500Go (lancé en janvier 
2009). 
_ *2*ème version: WD20EARS-*00J2GB0* = 4 plateaux de 500Go (fabriqué depuis 
début avril 2010 en Thaïlande et sur le marché depuis mai 2010). *Le PCB 
plus est compact que sur les WD20EARS-00S8B1 et le design du disque dur a 
été modifié et se rapproche de celui de la version de 1 To.*<http://www.presence-pc.com/actualite/disque-dur-densite-39453/>
Le firmware du WD20EARS-00S8B1 et du WD20EARS-00J2GB0 est : 80.00A80 (comme bien d'autres modèles de disques dur Western Digital). 

_ *3*ème version: WD20EARS-*00MVWB0* = *3 plateaux de 667Go*<http://www.presence-pc.com/actualite/Caviar-Green-39942/> 
la production de ce nouveau modèle a débuté à la fin du mois de mai 2010).  
Le WD20EARS-00MVWB0 a 2 firmwares : 50.0AB50 et 51.0AB51. 

*00J2GB0  * x 3
*00MVWB0* x 1 667GB/plateau supportes sct tables par defaut a priori
</PRE>

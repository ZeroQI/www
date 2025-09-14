<?php
require_once "modules/image.inc";
image_gallery( "download/images/Teradrive", "Teradrive pics", 1);
article("Storage box and reflections");
?>

Software:
<ul><li><A href="http://www.werkema.com/software/spacemonger.html">SpaceMonger</A>: Explorer that shows graphically space occupied by files and folder
    <li><A href="http://supercopier.sfxteam.org/modules/mydownloads/Supercopier">SuperCopier</A>: Alternate copy program with resume, playlist functions, and much more
</ul>

Speed
<ul> <li> Win2k support UDMA100 starting from sp2. If not at least sp2, see <A href="http://support.microsoft.com/kb/q260233/">q260233</A> or download the patch <A href="<?=$SECTION?>/storage/q260233_W2K_SP2_x86_en.EXE">here</A><BR>
     <li> Check UDMA default speed on My Computer -> Manage -> Device Manager -> IDE ATA/ATAPI controllers item<BR>
          Primary / Secondary IDE Channel Properties -> Advanced Settings tab -> Put "DMA if available" under transfer Mode setting<BR>
</ul>

Disks & Partitions:
<ul> <li>Windows 2000 sp3 and XP sp1 have 48bits LBA support (137GB and more hard drives, see article <A href="http://support.microsoft.com/?kbid=305098">305098</A>), but the following registry key is necessary:<BR>
         HKEY_LOCAL_MACHINE\ SYSTEM\ CurrentControlSet\ Services\ Atapi \Parameters\ "EnableBigLba"=0x1 [REG_DWORD]  
     <li>Windows XP can manage a slow but bullet-proof Raid 5 software <A href="http://www6.tomshardware.com/storage/20041119/raid5-01.html">here</A> and <A href="http://www.pcstats.com/articleview.cfm?articleid=830&page=1">here</A><BR>
     <li>Format through the disk manager allows to put 64KB cluster, good if storing only big files, but you can't defragment natively over 4K cluster
     <li>If using USB or Firewire bridges, like the <A href="http://www.ioi1394.com/products/proddetail.asp?ProdCategory=FireWire800_to_IDE_Bridge_Board&ProdName=FWB-IDE02">FWB-IDE02</A>, and a partition is unreadable after a disk shutdown, execut CHKDSK /F on the partition
</ul>

Sharing and security
<ul> <li>If using mounting points, modify rights in Mounted volume properties security tab and NOT the directory security tab
     <li>Activate guest account if streaming though the network from an Xbox
</ul>

Hardware
<ul> <li>Autostart of ATX power supply: put a paperclip between pin 13 [black] and 14 [green]
</ul>

<?php article() ?>

<table>
<tr><th>Components used</th>
    <th align='right'>price per unit</th></tr>
<tr><td><A HREF='http://eu.shuttle.com/en/DesktopDefault.aspx/tabid-123/241_read-1225/'>Shuttle Silent X 250W Power for XPC-series</A> (ATX, P4, SATA, floppy+Molex, Molex+Molex)<BR>
        Power 8 drives perfectly and works with 12</td>
    <td align='right'> 62 €</td></tr>
<tr><td><A HREF='http://www.seagate.com/cda/products/discsales/marketing/detail/0,1081,597,00.html'>Seagate Barracuda 7200.7 200GB IDE ATA/100 8MB cache 7200RPM [ST3200822A]</A> tested <A HREF='http://www6.tomshardware.com/storage/20040209/'>here</A><BR>
        Seagate 400GB (372GB formatted) x 8 = 3.2TB (2976GB formatted) = 4352 cds of 700MB or 21.76 sets of 200 CDs</td>
    <td align='right'> 250 €</td></tr>
<tr><td><A HREF='http://www.ioi1394.com/products/proddetail.asp?ProdCategory=FireWire800_to_IDE_Bridge_Board&ProdName=FWB-IDE02'>FireWire 800 to IDE bridge board (4 disks) using initio inic-2430L</A>, can be bought direcly from ioi
    <td align='right'> 85 €</td></tr>
<tr><td>6 Drives power cable, 30.5cm (12in), Compaq Spare #250906-001, Assembly #271961-001<BR>
        Used in Compaq Deskpro desktop & professional Workstation 6000 & 8000, Proliant 2500 & 800</td>
    <td align='right'> 15 €</td></tr>
<tr><td>Fans 12CM</td>
    <td align='right'> 10 €</td></tr>
<tr><td><A HREF='http://www.lian-li.com.tw/english/product.php?action=viewPD&prdid=853'>lian li Expansion Mounting Kit for 3 HDDs</A></td>
    <td align='right'>12 €</td></tr>
</table>
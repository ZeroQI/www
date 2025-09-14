<?php 

article("Floppy Enhanced DivX Universal Player [FED-UP] Screen capture");?>
<PRE>
 +----------------------+                +------------------------------------+
 ¦ QuickView Pro v2.54  ¦                ¦ Batch programming by ZeroQI ------ ¦
 ¦ By Wolfgang Hesseler ¦                ¦ -------- An Alien Team (R) release ¦
 +----------------------+                +------------------------------------+

 +----------------------------------+    +----------------------------------+
 ¦ DOS prompt                     1 ¦-+  ¦ quickview prO 2.54         [ NO] ¦ ¦
 ¦------------ Drivers  ------------¦ ¦  ¦ vcd           (W) [    DISABLED] ¦ ¦
 ¦ Keyboard (FR-UK-SP-GR)     [ UK] ¦ ¦  ¦--------- Options  Video ---------¦ ¦
 ¦ Mouse                      [ NO] ¦ ¦  ¦ screen Resolution [ AUTO-SELECT] ¦ ¦
 ¦ Usb storage                [ NO] ¦ ¦  ¦ video scalinG     [     DEFAULT] ¦ ¦
 ¦ Cd-rom                     [ NO] ¦ ¦  ¦ video Quality     [     DEFAULT] ¦ ¦
 ¦--------- Gestionnaires  ---------¦ ¦  ¦ synchronised Video[    DISABLED] ¦ ¦
 ¦ univbe 6.70            (Z) [ NO] ¦ ¦  ¦ linear Framebuffer[    DISABLED] ¦ ¦
 ¦ doslfn (Long filenames)    [ NO] ¦ ¦  ¦--------- Options  Audio ---------¦ ¦
 ¦ Ntfsdos 3.02r              [ NO] ¦ ¦  ¦ sound Driver      [        NONE] ¦ ¦
 ¦ lXpic                      [ NO] ¦ ¦  ¦ sound syncH check [    DISABLED] ¦ ¦
 ¦ volkov commander       (T) [ NO] ¦ ¦  ¦ Preload sound     [    DISABLED] ¦ ¦
 +----------------------------------+ ¦  +----------------------------------+ ¦
   +----------------------------------+    +----------------------------------+

Enter your choice or press '1' :
</PRE>


<?php article("Floppy Enhanced DivX Universal Player [FED-UP] Content");?>
Freedos boot disk with ramdrive and menu with only 3 folders on root:

<UL><LI>CONFIG:  Folder containing files called by config.sys
        <UL><LI>FDXXMS.SYS  - FreeDOS replacement for HIMEM.SYS
            <LI>UMBPCI.SYS  - Upper Memory Area access driver
            <LI>LOWDMA.SYS  - UMBPCI.sys compatibility mode
            <LI>ZENO174.EXE - Extra fast video output accelerator
            <LI>UDMAJR.SYS  - UltraDMA hard-disk drivers
            <LI>BITDISK.EXE - smallest RAM disk device driver
            <LI>ATAPICD.SYS - Generic CD/DVD driver
        </UL>
    </LI>
    <LI>RAMDISK: Folder containing files loaded in ramdisk to avoid disk access during menu
        <UL><LI>ASK.COM: 67 bytes choice
            <LI>LMOD.COM: add space to variables for the menu system
            <LI>MENU.BAT: Menu and intructions to launch embedded applications
            <LI>MENULIST.BAT: Rotate variables for the menu system
            <LI>PKUNZIP.EXE: PKUnzip 2.50 zip decompression program, manage long filenames
        </UL>
    </LI>
    <LI>ZIP: Folder containing unmodified zip archive of tools, _Docs.zip<BR>
        <UL><LI>DOSLFN.ZIP   - DOSLFN v0.32o (removed other codepages)
            <LI>DUSE.ZIP     - DUSE 4.9 uSB 2.0 driver
            <LI>qvpro254.zip - QuickView Pro v2.54 
            <LI>vc49908a.zip - Volkov Commander v4.99 beta (kept codepage 437 and other exe)
            <LI>ntfs30r.zip  - NTFSDOS 3.0r
            <LI>UNIVBE67.ZIP - UniVBE 6.7
      </UL>
    </LI>
    <LI>CTMOUSE</LI>
    <LI>EZEDIT</LI>
    <LI>FIND</LI>
    <LI>KEYB</LI>
    <LI>Lxpic v7.3</LI>
    <LI>MEM</LI>
    <LI>SHSUCDX</LI>
</UL>



Download zipped iso floppy image from <A href="sections/floppy/FED-UP.IMA.ZIP">here</A><BR><BR>

<ul><li>I didn't used umbpci to load fdxxms high because a compatibility problem on one machine, even with lowdma.sys</li>
    <li>Zeno and bitdisk can't be compressed by UPX otherwise they freeze on launch</li>
    <li>The revolutionary menu system is center around menu.bat, calling menulist.bat to rotates variables by using lmod to fix the output width</li>
</li>
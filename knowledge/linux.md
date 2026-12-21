# Linux Quick Guide
It is important to have your bearings when on Linux before using software. This guide is meant to provide the quick diferences between Windows and Linux.

## c drive vs root
On linux, all disk space is more like a single tree. The root is /. When you add additional disks, its under /mnt/diskname which is like saying root/mnt/diskname.

On windows we are used to C:\ D:\ E:\ etc... Names for specific volumes. Thats really just a design difference, but techincally the windows kernal also uses a single tree at the kernal level. They just abstract it from the user. Behind the scenes Windows users \\?\drivename where \\? is the "root" like linux is. <br>
https://learn.microsoft.com/en-us/windows/win32/fileio/naming-a-file

The important part to know is that when you use / at the start of a path, that means root.
- **/** is root
- **/bin** is root/bin
- **/home** is root/home
- **/home/myuser** is root/home/myuser

*(see root.png)*

It is worth mentioning that I believe the linux version is better. When programming on windows, you have to do checks to say "what is the disk label the OS is on" because its not always the C drive! On Linux you never worry about that. It is ALWAYS /.

## users
On windows we are used to having a C:\Users\username. So basically all user specific files go under this C:\Users directory and there is a folder per user under that. On Linux, that is called home.

/home/myuser (aka ~)

so when you do something like ```cd ~``` that actually is saying ```cd /home/myuser```. Its just shorthand for saying go home. You can use either command and it will do the same thing. ~ is just a shortcut.

When you open a new terminal, it always defaults to ~ aka your home folder. It will look something like this 
```username@computername:~$```. 

**(see home.png)**

Again, I think this is better than Windows because there is only a single folder for user files. Where on windows you have one drive nonsense!

## file explorer
Not much to say aobu this, other than to clarify the layout of the typical ubuntu file explorer. On the left you will see thigns like: Home, Desktop, Documents, Downloads, etc... These are shortcuts to ```/home/myuser/Downloads``` etc...
This is like the windows shortcuts they have. If you want to see the raw folder structure, then go to ```+ other locations```. That is like going to C:\ or D:\ on windows. 

When you go to + Other Locations you can choose your disk, and then see all the folders.

Quick tip! You can right click in the file explorer and choose "Open In Terminal" if it is hard to ```cd``` into. But I recommend getting comfortable with ```cd```.

**(see files.png)**

## usr vs home/username
This is very specific to linux. So I will keep it short. Under root there is a /usr/ folder. That is short for "**unix system resources**" not "**user**". You can think of this as "**C:\Windows**" but there are some important differences. But thats not too important atm. I think this was a poor choice name, but it is what it is.

##
- / root
- ~ home
- cd change directory

NOTE :
Website ini dibuat dengan :
Apache 2.4.58, MariaDB 10.4.32, PHP 8.2.12, phpMyAdmin 5.2.1, OpenSSL 3.1.3, XAMPP Control Panel 3.2.4, Webalizer 2.23-04, Mercury Mail Transport System 4.63, FileZilla FTP Server 0.9.41, Tomcat 8.5.96 (with mod_proxy_ajp as connector), Strawberry Perl 5.32.1.1 Portable

download xampp versi : 8.2.12 / PHP 8.2.12



Setup scheduler di windows :
1. Tab General
Name: BTest_Automation
User Account: Pastikan itu nama user kamu (Administrator).
Opsi: Pilih "Run only when user is logged on".
Privileges: Centang "Run with highest privileges".

2. Tab Triggers
Klik New, lalu atur seperti ini:
Begin the task: On a schedule.
Daily: Atur jam mulai (misal: sekarang).
Advanced Settings:
Centang "Repeat task every": Pilih atau ketik 5 minutes.
for a duration of: Pilih Indefinitely (agar jalan selamanya).
Centang "Enabled".

3. Tab Actions
Klik New:
Action: Start a program.
Program/script: D:\CODE\xampp\htdocs\BTWeb\module_btest\run_btest.bat
Start in (optional): D:\CODE\xampp\htdocs\BTWeb\module_btest\ (Penting: Jangan pakai tanda kutip di kolom ini!)
4. Tab Conditions
Power: Hapus centang pada "Start the task only if the computer is on AC power". Ini penyebab paling sering scheduler mati di laptop.

5. Tab Settings
Centang "Run task as soon as possible after a scheduled start is missed". (Jadi kalau laptop mati dan baru dinyalakan, dia langsung lari)
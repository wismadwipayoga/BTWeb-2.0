@echo off
:: Pindah ke Drive D dan folder script
cd /d "D:\CODE\xampp\htdocs\BTWeb\module_btest\"

:: Jalankan PHP (Pastikan path php.exe benar, biasanya di C)
"D:\CODE\xampp\php\php.exe" -f automation_btest.php

:: Catat waktu eksekusi ke log sederhana untuk pengecekan
echo Terakhir dijalankan: %date% %time% >> scheduler_history.log
exit
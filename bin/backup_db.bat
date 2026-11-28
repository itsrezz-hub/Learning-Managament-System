@echo off
REM ========================================================
REM Script Eksekusi Backup Cepat Database SMKN 1 Takalar
REM ========================================================
title Backup Database - SMKN 1 Takalar
echo Menjalankan proses pencadangan database...
C:\xampp\php\php.exe "%~dp0backup_database.php"
pause

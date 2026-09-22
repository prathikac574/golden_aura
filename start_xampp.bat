@echo off
cd /d C:\xampp
call xampp-control.exe
start http://localhost/golden_auraa/index.php
start http://localhost/phpmyadmin
echo Start Apache and MySQL in the panel, then import database/schema.sql in phpMyAdmin.
pause

@echo off
cd /d "%~dp0"
echo Starting Golden Aura Website...
start http://localhost:8000/
"C:\xampp\php\php.exe" -S localhost:8000
pause

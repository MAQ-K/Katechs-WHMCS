@echo off
rem Rebuilds the preview from the theme files and the spreadsheet.
cd /d "%~dp0"
"C:\xampp\php\php.exe" -d extension=zip -d memory_limit=1G build.php
pause

@echo off
rem Opens the preview at http://localhost:8080 using PHP's built-in web server.
rem Close this window to stop it.
cd /d "%~dp0"
echo Preview running at http://localhost:8080   (close this window to stop)
start "" http://localhost:8080/index.php
"C:\xampp\php\php.exe" -S localhost:8080 router.php

@echo off
echo Fixing storage link...
rmdir /S /Q public\storage
php artisan storage:link
echo Done! Please refresh your browser.

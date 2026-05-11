@echo off
echo Moving backend folders...
move backend\app .
move backend\bootstrap .
move backend\config .
move backend\database .
move backend\routes .
move backend\storage .
move backend\tests .
move backend\artisan .

echo Moving frontend folders...
move frontend\resources .
move frontend\vite.config.js .

echo Merging public folders...
xcopy /E /Y frontend\public\* public\

echo Deleting empty folders...
rmdir /S /Q backend
rmdir /S /Q frontend\public
rmdir /S /Q frontend

echo Done! Now you can run: php artisan serve

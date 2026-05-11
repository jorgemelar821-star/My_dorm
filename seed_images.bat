@echo off
echo Copying images to storage...
if not exist storage\app\public\properties mkdir storage\app\public\properties
xcopy /Y resources\images\*.jpg storage\app\public\properties\
xcopy /Y resources\images\*.png storage\app\public\properties\
xcopy /Y resources\images\*.webp storage\app\public\properties\

echo Re-seeding database with images...
php artisan db:seed --class=TestPropertiesSeeder

echo Done! Images should now appear on your website.

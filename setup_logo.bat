@echo off
echo Moving new logo to public directory...
if not exist public\images mkdir public\images
copy "resources\images\Untitled design.svg" "public\images\logo.svg"
echo Done!

@echo off
echo Moving npm configuration files...
move shared\package.json .
move shared\package-lock.json .
echo Done! Now you can run: npm run dev

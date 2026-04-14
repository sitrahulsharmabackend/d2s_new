@echo off
echo Downloading Composer installer...
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"

echo Verifying installer...
php -r "if (hash_file('sha384', 'composer-setup.php') === file_get_contents('https://composer.github.io/installer.sig')) { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); exit(1); } echo PHP_EOL;"

echo Installing Composer globally...
mkdir C:\bin 2>nul
php composer-setup.php --install-dir=C:\bin --filename=composer

echo Cleaning up installer...
php -r "unlink('composer-setup.php');"

echo Adding Composer to PATH...
setx PATH "%PATH%;C:\bin"

echo Composer installation complete!
echo Please close and reopen CMD, then run:
echo composer -V
pause

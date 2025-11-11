# Liberty Bell
A simple time tracking website.

*Note: In vscode, use ctrl+shift+v to view this markdown. Or press the icon in the top right of vscdoe.*

# Development Enviroment
These notes are for a linux debian/ubuntu enviroment.

## Install
To run this project, ensure that php & php-sqlite3 are installed.
Requries PHP 7.4 minimum because we use the type hints from 7.4.

```bash
sudo apt install php php-sqlite3
```

## Run
To run the project, start the php dev server, then go to localhost:8000 in your browser.
The project has to be run as sudo because it stores the db & logs in folders only root can access.

```bash
cd src
sudo php -S localhost:8000
```
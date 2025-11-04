#!/bin/bash
sudo php -S localhost:8000
xdg-open http://localhost:8000 || open http://localhost:8000 || start http://localhost:8000
wait
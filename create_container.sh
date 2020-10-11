#!/bin/bash

sudo docker build -t chikaij/laravel:1.3 .
sudo docker run -it  --name server -v $HOME/wizit_trader:/app chikaij/laravel:1.3

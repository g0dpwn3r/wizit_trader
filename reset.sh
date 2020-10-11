#!/bin/bash

sudo docker image rm $(sudo docker image ls)
sudo docker container rm $(sudo docker container ls -aq)

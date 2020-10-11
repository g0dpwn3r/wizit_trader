FROM mattrayner/lamp:latest-1804

MAINTAINER S@R3N

RUN apt update -y
RUN apt install -y apt-transport-https
RUN apt upgrade -y
RUN apt dist-upgrade -y
RUN apt install composer nodejs npm -y
RUN apt install php-xdebug
WORKDIR "/app"

EXPOSE 80/tcp
EXPOSE 443/tcp
EXPOSE 3306/tcp
EXPOSE 9000/tcp

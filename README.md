
## About Laravel

### Clone the repository
git clone https://github.com/uhuu-client/uhuu-client.git

### Run the docker-compose
docker-compose up -d

### Set the permissions
docker-compose exec laravel.test chown -R sail:sail /var/www/html/storage 
docker-compose exec laravel.test chown -R sail:sail /var/www/html/bootstrap/cache

docker-compose exec laravel.test bash

chmod -R 775 /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage

## About Laravel

### Clone the repository

### Copy the .env file
cp .env.example .env

### Generate the APP_KEY
php artisan key:generate

### Configure reCAPTCHA
[Acesse o Google reCAPTCHA](https://cloud.google.com/security/products/recaptcha)
### Configure reCAPTCHA and hostname in .env file (APP_URL) 
RECAPTCHA_SITE_KEY=
RECAPTCHA_SECRET_KEY=

### Install dependencies
php artisan optimize
composer install
npm install
npm run build

### Run the docker-compose
docker-compose up -d

### Set the permissions and run migrations
docker-compose exec laravel.test bash

chmod -R 775 /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage

php artisan migrate
php artisan db:seed

### Access the application

URL: http://localhost
### Admin: adm@uhuu.com
### Senha: 123456789

### Seed Clientes

Quantidade: 50 clientes
Status: 80% ativos, 20% inativos
Senha padrão: 123456789



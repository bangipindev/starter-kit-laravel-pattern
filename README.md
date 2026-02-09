# Citra Guna Lestari Repo

## Apps :
* EBA
* CGL
* Marketing
* App Central Data / App Citra

## Protected branches
* `ebalive` branch
* `cgllive` branch
* `appsmarketing2025` branch
* `master` branch

### Development

<!-- 1. `git clone git@gitlab.com:cyber-cgl/citragunalestari.git` -->
2. `cd citragunalestari`
3. PHP 8.2 + Laravel 12
4. `composer install`
5. Prepare copy `.env.example` file to `.env`
6. Prepare database and setup `.env`

### NOTES
1. EBA, CGL are application for localserver on produksi. On-premise server.
2. Apps Marketing, App Central Data are application on alibaba cloud.

### RUNNING DOCKER FOR DEV OR PROD (OPSI 1)
## BUILD ONLY
``` 
    DEV :

    docker build -f Dockerfile.dev -t citragunalestari_core:latest . 

    PROD :
    docker build -f Dockerfile.prod -t citragunalestari_core:latest . 


```
## BUILD AND RUNNING COMPOSE
```
    CATATAN : 
    AKAN LEBIH BAIK JIKA DI PRODUCTION namanya hanya Dockerfile dan docker-compose.yml saja
    
    
    
    DEV :
    docker compose -f docker-compose.dev.yml up -d

    PROD:
    docker compose -f docker-compose.prod.yml up -d
```

### BUILD LANGSUNG COMPOSE  (OPSI 2)
```
docker compose build app_core && docker compose up -d

```
#### KONFIGURASI MYSQL DOCKER
```
ALTER USER 'cgldbuserroot'@'%'  IDENTIFIED BY 'cglserver1234';
FLUSH PRIVILEGES;

GRANT ALL PRIVILEGES ON cgl_db.* 
TO 'cgldbuserroot'@'%';

```

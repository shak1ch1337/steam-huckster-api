# steam-huckster-api
"Steam Huckster" is a project for obtaining Steam items at low prices. Server side. 

## About API

This API allows users to interact with the database through mobile and desktop apps. It allows registration, authorization, and tracking of purchase and sales statistics.

## Routes

### GET-requests

- /users - View all users (Only for admin)
- /users/{user} - View one user (Only for admin)
- /users/myinfo - View user's info
- /inventory - View inventory
- /inventory/{item} - View one item in inventory


### POST-requests

- /users/signin - User registration
- /users/login - User authorization
- /users/logout - User logout
- /inventory - View inventory

### PATCH-requests

- /inventory/{item} - Update sell date

### DELETE-requests

- /inventory/{item} - Delete item from inventory

## Frameworks and tools

 - [Laravel](https://laravel.su/docs/12.x/installation)
 - [Docker](https://www.docker.com/)
 - MariaDB
 - phpmyadmin

 ## Telegram channel link

 - [The Millipede's Mind](https://t.me/brainscolopendra)

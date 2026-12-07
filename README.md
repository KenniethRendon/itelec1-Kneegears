# itelec1-Kneegears
IT ELECTIVE 1 - Final Project

Group Name : Kneegears

Members : 
Rendon, Kennieth L.

Tan, Eldrich Kristian E.

Cogo, Matt Kerby D. 

## Setup steps
1. Clone the repository and open the folder:
   ```bash
   git clone https://github.com/<username>/itelec1-kneegears.git
   cd itelec1-kneegears
   ```
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy the environment file and generate the app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. In MySQL (phpMyAdmin or CLI), create an empty database named `canteen`.
5. Open `.env` and set your own MySQL details (never commit `.env`):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=canteen
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Build the tables and load the sample menu:
   ```bash
   php artisan migrate:fresh --seed
   ```
7. Start the app:
   ```bash
   php artisan serve
   ```


News Portal project

Location in this archive: news_portal_project/

Extraction attempt log:
Exception while trying to extract RAR: [Errno 2] No such file or directory: 'unrar'
Proceeding without extraction.


What was created:
- backend/  (procedural PHP API)
  - config/db.php       -> database connection (edit credentials)
  - api/register.php    -> POST JSON {username,email,password}
  - api/login.php       -> POST JSON {identifier,password} (identifier = username or email)
  - api/news.php        -> GET/POST/PUT/DELETE for news items
  - create_db.sql       -> SQL to create database and tables
  - index.php           -> simple API root test

- frontend/ ( Angular CLI )
  - package.json
  - src/index.html
  - src/app/*.ts        -> basic Angular module and components 
  - To turn into a working Angular app:
      1) install Angular CLI globally: npm i -g @angular/cli
      2) move these files into a real Angular workspace or run `ng new` and copy components in
      3) run `npm install` then `ng serve`

How to set up the backend:
1) Copy the `backend` folder into your webserver root (e.g., C:\xampp\htdocs\news_portal\backend or /var/www/html/news_portal/backend).
2) Edit backend/config/db.php and set DB credentials.
3) Import the SQL in backend/create_db.sql into MySQL (e.g., using phpMyAdmin or mysql CLI).
   - Example: mysql -u root -p < backend/create_db.sql
4) Test API: open http://localhost/news_portal/backend/index.php

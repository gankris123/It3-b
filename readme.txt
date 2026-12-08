#Utility Commands
\! cls

mysqldump -u root -p --databases library_dodo > C:\xampp\htdocs\dev\backups1\081826_library_dodo.sql
mysqldump -u root -p --databases tigpaniid_db > "C:\xampp\htdocs\it3-b\backups\%date:~-4%%date:~3,2%%date:~0,2%_%time:~0,2%%time:~3,2%%time:~6,2%_tigpaniid_db.sql"

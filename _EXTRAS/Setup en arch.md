Se instala PostgreSQL con:
```bash
sudo pacman -S postgresql
```

Se ingresa al usuario que este crea y se lo configura
```bash
sudo su postgres -
[postgres]$ initdb -D /var/lib/postgres/data
exit

systemctl enable postgresql.service
systemctl start postgresql.service
systemctl status postgresql.service

[postgres]$ createuser --interactive
			nombre: ADMIN
			admin: si

createdb firulais-panel -O ADMIN
```



Se descomentan las siguientes líneas en el archivo de configuración php.ini.
```ini
extension=pdo_pgsql
extension=pgsql
```
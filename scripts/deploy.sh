#!/bin/bash
cp -r * /var/www/html/
systemctl restart httpd

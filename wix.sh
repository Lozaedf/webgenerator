#!/bin/bash

mkdir -p $1
chmod 777 $1
cd $1
echo $2 | cat > index.php
chmod 777 index.php
mkdir -p proyecto
echo $2 | cat > proyecto/index.php

mkdir -p proyecto/css
mkdir -p proyecto/css/user
echo '' | cat > proyecto/css/user/estilo.css
mkdir -p proyecto/css/admin
echo '' | cat > proyecto/css/admin/estilo.css

mkdir -p proyecto/img
mkdir -p proyecto/img/avatars
mkdir -p proyecto/img/buttons
mkdir -p proyecto/img/products
mkdir -p proyecto/img/pets

mkdir -p proyecto/js
mkdir -p proyecto/js/validations
echo '' | cat > proyecto/js/validations/login.js
echo '' | cat > proyecto/js/validations/register.js
mkdir -p proyecto/js/effects
echo '' | cat > proyecto/js/effects/panels.js

mkdir -p proyecto/tpl
echo '' | cat > proyecto/tpl/main.tpl
echo '' | cat > proyecto/tpl/login.tpl
echo '' | cat > proyecto/tpl/register.tpl
echo '' | cat > proyecto/tpl/panel.tpl
echo '' | cat > proyecto/tpl/profile.tpl
echo '' | cat > proyecto/tpl/crud.tpl

mkdir -p proyecto/php
echo '' | cat > proyecto/php/create.php
echo '' | cat > proyecto/php/read.php
echo '' | cat > proyecto/php/update.php
echo '' | cat > proyecto/php/delete.php
echo '' | cat > proyecto/php/dbconect.php
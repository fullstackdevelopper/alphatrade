#!/bin/bash

AlphaNews="trading-journal"

echo "📁 Création du projet $AlphaNews..."

# Dossier racine
mkdir -p $AlphaNews

# Dossiers principaux
mkdir -p $AlphaNews/public/assets/css
mkdir -p $AlphaNews/public/assets/js
mkdir -p $AlphaNews/api
mkdir -p $AlphaNews/includes
mkdir -p $AlphaNews/sql

# Fichiers PHP publics
touch $AlphaNews/public/index.php
touch $AlphaNews/public/register.php
touch $AlphaNews/public/dashboard.php
touch $AlphaNews/public/logout.php

# API
touch $AlphaNews/api/auth.php
touch $AlphaNews/api/trades.php

# Includes
touch $AlphaNews/includes/db.php
touch $AlphaNews/includes/auth_check.php

# SQL
touch $AlphaNews/sql/database.sql

# htaccess
touch $AlphaNews/.htaccess

echo "✅ Architecture minimale créée avec succès."

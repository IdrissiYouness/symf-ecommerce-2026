# Symfony E-Commerce

A simple e-commerce application built with Symfony 8.

## Features

- Product catalog with categories (Doctrine ORM)
- Session-based shopping cart (Strategy pattern)
- User registration and login (Symfony Security / form_login)

## Stack

- PHP 8 / Symfony 8
- Doctrine ORM
- Twig + Bootstrap 5

## Setup

```bash
composer install
cp .env .env.local  # set DATABASE_URL
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
symfony server:start
```

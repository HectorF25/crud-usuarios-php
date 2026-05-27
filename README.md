# CRUD Usuarios PHP + MySQL + Docker

Proyecto universitario — Entrega 1 Semana 3 — Integración Continua.

Aplicación web CRUD de usuarios construida con PHP 8.2, MySQL 8.0 y Docker (dos contenedores comunicados en red).

## Arquitectura

```
┌─────────────────────┐        ┌─────────────────────┐
│  Contenedor 1: APP  │        │  Contenedor 2: DB   │
│  PHP 8.2 + Apache   │◄──────►│  MySQL 8.0          │
│  Puerto: 8080       │        │  Puerto: 3306       │
│  crud_php_app       │        │  crud_mysql_db      │
└─────────────────────┘        └─────────────────────┘
          └──────────── crud_network (bridge) ──────────┘
```

## Requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado y corriendo
- Git

## Cómo correr el proyecto

### 1. Clonar el repositorio

```bash
git clone <url-de-tu-repo>
cd crud-usuarios-php
```

### 2. Levantar los contenedores

```bash
docker compose up --build
```

> La primera vez tarda un poco mientras descarga las imágenes. MySQL aplica el `init.sql` automáticamente.

### 3. Abrir la aplicación

Ir a: [http://localhost:8080](http://localhost:8080)

### 4. Detener los contenedores

```bash
docker compose down
```

Para borrar también los datos de MySQL:

```bash
docker compose down -v
```

## Estructura del proyecto

```
crud-usuarios-php/
├── Dockerfile              # Imagen del contenedor PHP/Apache
├── docker-compose.yml      # Orquestación de los dos contenedores
├── init.sql                # Script SQL que inicializa la BD y datos de ejemplo
├── .gitignore
├── README.md
└── src/
    ├── db.php              # Conexión PDO a MySQL
    ├── index.php           # Listar usuarios (Read)
    ├── create.php          # Crear usuario (Create)
    ├── edit.php            # Editar usuario (Update)
    └── (delete vía index)  # Eliminar usuario (Delete)
```

## Variables de entorno (Docker Compose)

| Variable  | Valor por defecto |
|-----------|------------------|
| DB_HOST   | db               |
| DB_NAME   | crud_usuarios    |
| DB_USER   | crud_user        |
| DB_PASS   | crud_pass        |

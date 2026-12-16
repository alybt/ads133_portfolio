# ADS133 Portfolio

A PHP web application for the ADS133 Portfolio project.

## Prerequisites

- **PHP** (8.0+ recommended) with PDO MySQL extension enabled
- **Composer**
- **MySQL** or **MariaDB**

## Setup Instructions

### 1. Install Dependencies

Install the PHP dependencies using Composer:

```bash
composer install
```

### 2. Configure Environment Variables

Copy `.env.example` to `.env` and fill in your database credentials:

```bash
cp .env.example .env
```

Update `.env` with your local database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

### 3. Set Up the Database

Create the database and import the schema from `database/01_Database.sql`:

```bash
mysql -u your_database_user -p your_database_name < database/01_Database.sql
```

*(Alternatively, import `database/01_Database.sql` using phpMyAdmin or your preferred database client.)*

### 4. Run the Application

Start the built-in PHP development server from the project root:

```bash
php -S localhost:8000
```

Then open [http://localhost:8000](http://localhost:8000) in your browser.

## Deploy Online (Vercel + hosted MySQL)

This repo includes a `vercel.json` + `api/index.php` entry point so it can run on Vercel using the `vercel-php` runtime.

### Important notes
- **Vercel is serverless:** the filesystem is not persistent. Uploaded images/files (project/certificate photos) will not survive across deployments/cold starts. For a permanent upload solution, use external storage (e.g. Cloudinary/S3) or a PHP host with persistent disk (Render/Railway).
- **You still need a hosted MySQL database.** Vercel does not provide MySQL.

### 1. Create a hosted MySQL database (recommended: TiDB Cloud Serverless)
1. Sign up at https://tidbcloud.com/ and create a **Serverless** cluster (free tier).
2. Create a database user/password and allow connections from anywhere (or from Vercel).
3. Copy the connection details (host, port, database name, user, password).
4. Import the schema into your hosted database using the SQL in `database/01_Database.sql` (via the TiDB SQL editor, or a MySQL client).

> Alternatives that also work: Aiven for MySQL (free plan), Filess.io, or any MySQL host that accepts remote connections.

### 2. Push this project to GitHub
Vercel deploys from a Git repository (GitHub/GitLab/Bitbucket).

### 3. Import the repo in Vercel
1. Go to https://vercel.com/new and import your GitHub repo.
2. Framework preset: **Other** (no build framework needed).
3. Keep the default build/install settings (the repo provides `vercel.json`).

### 4. Add environment variables in Vercel
In your Vercel project settings, add:

```env
APP_ENV=production
APP_URL=https://your-project.vercel.app

DB_CONNECTION=mysql
DB_HOST=<your-db-host>
DB_PORT=<your-db-port>        # usually 3306 (TiDB often uses 4000)
DB_DATABASE=<your-db-name>
DB_USERNAME=<your-db-user>
DB_PASSWORD=<your-db-password>

# If your DB provider requires SSL (common on hosted MySQL), set:
DB_SSL_REQUIRED=true
```

Then redeploy.

### 5. Verify
Open your Vercel URL. If the DB connection fails, double-check the env vars and that your DB allows remote connections/SSL as required by the provider.

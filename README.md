# Internship and Trainee Management System

## Overview

**Internship and Trainee Management System** is a desktop application designed to manage internship applications, trainees, host departments, and internship periods. It is developed using **Laravel**, with **HTML and CSS** interfaces (powered by **Tailwind CSS** and **Vite**), and packaged as a desktop application using **Electron**.

The project combines business logic and data management within a dedicated desktop window, providing a centralized solution for administrative internship management.

Its main goal is to simplify application processing, department organization, trainee monitoring, and the execution of the system in a practical desktop environment.

## Features

- **Administrator Authentication:** Login, logout, and account settings management (name and password).
- **Internship Application Management:** Submit internship applications (with optional CV upload), search by CNE or Massar code, filter by status or department, accept or reject applications, reset their status to pending, hide, and restore applications.
- **Trainee Management:** View and search trainees by CNE or Massar code, filter by status (ongoing or completed) or department, automatically update internship status (`Ongoing` / `Completed`) based on the end date, identify former trainees, edit trainee information, hide and restore records, and access printable views (`print-demande`).
- **Department Management:** Add, edit, delete, and view department details, including associated trainees and pending applications, as well as monitor the number of ongoing trainees.
- **Dashboard:** Display key statistics, including pending applications, ongoing trainees, and departments.
- **Desktop Application:** Run the system in a dedicated desktop window using Electron.

## Technologies and Versions

### Backend and Business Logic
- PHP ^8.2
- Laravel ^12.0
- Database configured through `.env`

### User Interface
- HTML and CSS
- Tailwind CSS ^4.0.0
- Vite ^7.0.7

### Desktop Application
- Electron (`electron.cjs`) ^44.3.0
- Electron Builder ^26.15.3 (Project version: `1.0.0`)

## Prerequisites

Make sure the following tools are installed before running the project:

- PHP ^8.2 and Composer
- Node.js and npm
- A database configured in the `.env` file

## Installation and Setup

### 1. Clone the Repository

Open a terminal and clone the project:

```bash
git clone https://github.com/amine-sidhoum/gestion-stages-app.git
cd gestion-stages-app
```

### 2. Install Dependencies and Configure the Environment

Install PHP and Node.js dependencies:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate
npm install
```

### 3. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

In another terminal, start Vite:

```bash
npm run dev
```

Then launch the Electron desktop application:

```bash
npm run electron
```

## How It Works

- **Laravel** handles authentication, routes, controllers, models, data validation, CV uploads, and HTML/CSS views.
- **Vite and Tailwind CSS** manage and optimize the frontend assets.
- **Electron** (`electron.cjs`) packages the application into a dedicated desktop window for direct use on a computer.

## Author

**Mohammed Amine Sidhoum**

# AI Builds My Website

An AI-powered website builder that helps business owners generate a
website from a description of their business and supporting information.

> **Project status:** In development. The core application structure and
> initial user interface are being built. AI-powered website generation
> and the remaining assignment requirements are not yet complete.

## Overview

The goal of this project is to let a business owner provide details such
as their business name, location, social links, Google Business listing,
and supporting files. The application will use this information as
context to generate a website that the owner can preview and refine.

The intended workflow is:

1.  A business owner creates an account and signs in.
2.  They provide their business information and supporting material.
3.  The application gathers and processes the available information.
4.  An AI model generates website content and page sections using that
    information.
5.  The owner previews the generated website and can request changes to
    individual sections.
6.  The owner can save and publish the finished website.

The application is intended to avoid inventing business details. If the
supplied sources do not provide enough information, the system should
ask the user rather than fabricate an answer.

## Current technology

-   **Backend:** Laravel / PHP
-   **Database:** MySQL
-   **Frontend:** Blade templates and Tailwind CSS
-   **Frontend build tooling:** Vite
-   **Development mock service:** Node.js and Express

The Node.js service currently acts as a mock generation endpoint while
the application is being developed. It is not the final AI integration.

## Current implementation

The project currently includes work on:

-   User registration and login using Laravel's authentication features.
-   A protected dashboard for authenticated users.
-   A conversation-based dashboard structure.
-   MySQL-backed conversation metadata.
-   A design where conversation messages and generated website data are
    stored in JSON files.
-   A three-part dashboard interface consisting of a conversation
    sidebar, chat area, and website preview.
-   A separate Node.js/Express endpoint used to simulate website
    generation during development.
-   An iframe-based website preview with an initial approach for
    selecting page sections.

Some of these features are still being developed and tested. The
complete assignment workflow is not yet implemented.

## Running the project locally

The following assumes PHP, Composer, Node.js, npm, and MySQL are
installed.

### 1. Install PHP dependencies

From the Laravel project root:

``` bash
composer install
```

### 2. Configure the environment

Copy `.env.example` to `.env` if a local `.env` file does not already
exist:

``` bash
copy .env.example .env
```

Configure the database values in `.env` to match your local MySQL setup:

``` dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Generate the application key:

``` bash
php artisan key:generate
```

Run the database migrations:

``` bash
php artisan migrate
```

### 3. Install frontend dependencies

``` bash
npm install
```

### 4. Start the Laravel application

In one terminal:

``` bash
php artisan serve
```

### 5. Start the frontend development server

In another terminal:

``` bash
npm run dev
```

### 6. Start the mock generation service

In a third terminal, open the mock service directory:

``` bash
cd mock-ai-server
npm install
npm start
```

The mock service is expected to listen at:

``` text
http://localhost:3001
```

Keep the Laravel server, Vite development server, and mock service
running while testing the current development workflow.

## Project structure

A simplified view of the relevant project areas:

``` text
.
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── database/
│   └── migrations/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       └── dashboard/
├── routes/
│   └── web.php
├── storage/
│   └── app/
├── mock-ai-server/
│   └── server.js
├── .env.example
└── README.md
```

The exact structure may evolve as development continues.

## Planned work

The remaining work includes:

-   Complete and test the conversation and website-generation workflow.
-   Integrate an AI model for structured website generation.
-   Process business information and uploaded files as generation
    context.
-   Add editing and regeneration of individual website sections.
-   Improve source handling and conflict resolution so unsupported
    business details are not invented.
-   Implement website saving and public publishing.
-   Test the application with two real businesses and record the
    required demonstration.
-   Document design decisions, limitations, and future improvements in
    `DECISIONS.md`.

## Configuration and secrets

Do not commit `.env`, API keys, database passwords, or other secrets to
version control. Use `.env.example` to document the environment
variables required to run the application, without including real
credentials.

## Notes

This README describes the current development direction and
implementation status. It should be updated as features are completed
and verified.

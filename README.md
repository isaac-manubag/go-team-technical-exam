# Technical Exam Application

## Installation

### Backend (Laravel with Sail)

1. Copy the environment file:
   ```bash
   cp .env.example .env
   ```

2. Start the Docker containers:
   ```bash
   sail up
   ```

3. Run database migrations:
   ```bash
   sail artisan migrate
   ```

4. Seed the database:
   ```bash
   sail artisan db:seed
   ```

**Note:** If the `sail` command doesn't work, use the full path `./vendor/bin/sail` instead.


### Test Laravel

1. Run the tests
   ```bash
   sail test
   ```

### Frontend (Nuxt)

1. Install dependencies:
   ```bash
   pnpm install
   ```

2. Start the development server:
   ```bash
   pnpm run dev
   ```

The frontend will be served at `http://localhost:3000`

## Test Users

You can login with the following test users:

- **Demo User One**
  - Email: `demouser1@goteam.com`
  - Password: `password123`

- **Demo User Two**
  - Email: `demouser2@goteam.com`
  - Password: `password123`

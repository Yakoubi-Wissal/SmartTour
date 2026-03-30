# SmartTour - Tunisia Tourism Platform

SmartTour is a web platform designed to promote domestic tourism in Tunisia by providing a digital solution for users to discover local tours, book with guides, and manage reservations.

## 🛠️ Tech Stack

### Backend
- **Symfony 6.4+**
- **API Platform 3**
- **Doctrine ORM** with **SQLite** (configured for portability in this environment)
- **LexikJWTAuthenticationBundle** for secure JWT auth
- **EasyAdmin 4** for the back-office dashboard

### Frontend
- **Next.js 15 (App Router)**
- **React 19**
- **Tailwind CSS**
- **Axios** for API client management

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Node.js 20+
- Composer & npm

### Backend Setup
1.  Navigate to the backend directory:
    ```bash
    cd backend
    ```
2.  Install dependencies:
    ```bash
    composer install
    ```
3.  Configure JWT keys (already present in this environment, but for fresh setup):
    ```bash
    php bin/console lexik:jwt:generate-keypair
    ```
4.  Initialize the database and load fixtures:
    ```bash
    php bin/console doctrine:database:create --if-not-exists
    php bin/console doctrine:migrations:migrate --no-interaction
    php bin/console doctrine:fixtures:load --no-interaction
    ```
5.  Start the Symfony server:
    ```bash
    symfony server:start -d
    ```
    *Dashboard available at `/admin`.*
    *API Documentation at `/api`.*

### Frontend Setup
1.  Navigate to the frontend directory:
    ```bash
    cd frontend
    ```
2.  Install dependencies:
    ```bash
    npm install
    ```
3.  Start the development server:
    ```bash
    npm run dev
    ```
    *Application available at `http://localhost:3000`.*

## 🧪 Testing

### Backend Functional Tests
```bash
cd backend
php vendor/bin/phpunit
```

### Frontend Unit Tests
```bash
cd frontend
npm test
```

## 📝 Key Features Applied
- **Single Table Inheritance (STI):** Unified user architecture for Admin, Guide, and Touriste.
- **JWT Auth:** Secure registration and login flow.
- **API Processors:** Automated password hashing and reservation handling.
- **Next.js Optimization:** Optimized images with fallbacks and state-managed authentication context.
- **Full CRUD:** Comprehensive API for Tours, Reservations, Reviews, and Users.

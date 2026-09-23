# Pickleball League App

A comprehensive, full-stack web application designed for managing pickleball tournaments, player registrations, real-time brackets, and dynamic performance ratings. Built on the modern **TALL Stack** (Tailwind CSS, Alpine.js, Laravel 11, and Livewire 3).

## 🚀 System Deliverables & Features

### 1. Tournament Director Portal (Admin Control Panel)
A centralized hub for tournament directors to manage events with a highly responsive, wide-screen optimized UI.
- **Tournament Status Management:** Instantly switch tournaments between Registration Open, Active Matches, and Completed states.
- **Real-Time Bracket Engine:** Automatically generate single-elimination brackets based on player ratings (Elo/DUPR) or random draw.
- **Match Scoring & Dispute Resolution:** Input scores live to advance winners in the bracket and update dynamic performance ratings.
- **Financial Oversight:** Monitor registration payments, review uploaded proof-of-payment receipts, and approve/reject teams.
- **Player Overrides:** Directors can manually add players or teams, overriding capacity limits or requiring new guest accounts on the fly.

### 2. Interactive Public Bracket
A live, beautifully designed tournament bracket that players and fans can view in real-time.
- **Live Auto-Sync:** Brackets update without refreshing, pulling live scores and advancements using Livewire polling.
- **Wide-Screen UI:** Optimized for large displays, horizontally scrollable for deep tournament trees, ensuring the entire bracket is readable.
- **Match Status Indicators:** Clear visual cues for Scheduled, Live (In Progress), Disputed, and Final (Completed) matches.

### 3. Player Dashboard
A personalized hub for registered players to track their career stats and upcoming games.
- **KPI Stats Grid:** Displays the player's dynamic performance rating (DUPR/Elo equivalent), overall win rate, and total W/L records.
- **My Registered Tournaments:** A dedicated panel showing all active tournament registrations and payment statuses, with quick links to the respective brackets.
- **Upcoming Matches:** A rundown of scheduled matches, court assignments, and times.
- **Category Standings & Match History:** Leaderboard ranks within specific categories and a log of recent match results.
- **Partner Invitations:** Accept or decline pending doubles partner invites directly from the dashboard.

### 4. Registration Wizard
A smooth, multi-step registration flow for upcoming tournaments.
- **Category Selection:** Choose divisions (e.g., Men's Singles, Mixed Doubles).
- **Partner Invitation:** Invite a partner by selecting an existing user, or entering a guest's details to automatically provision an account and send an invite.
- **Payment Gateway:** Upload proof of payment or receipt images to secure the tournament slot.

## 🛠 Technology Stack (TALL Stack)
- **Backend:** Laravel 11 (PHP 8.3)
- **Frontend Framework:** Livewire 3 (Volt Components)
- **Javascript/Reactivity:** Alpine.js
- **Styling:** Tailwind CSS (Vanilla CSS integration for complex glassmorphism and modern aesthetics)
- **Database:** SQLite (default for development) / MySQL / PostgreSQL compatible

## 💻 Local Development Setup

1. **Clone the repository and install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Environment Setup:**
   Copy the `.env.example` file to `.env` and configure your database settings. (Ensure `DB_CONNECTION` is set correctly for your local environment).
   ```bash
   cp .env.example .env
   ```

3. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

4. **Run Database Migrations and Seeders:**
   The seeders will populate the database with dummy users, tournaments, registrations, and matches for testing.
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Test Admin Account:* `admin@example.com` / `password`
   *Test Player Account:* `player@example.com` / `password`

5. **Run the Development Servers:**
   Start the Laravel backend server:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
   In a separate terminal, start the Vite build server for frontend assets:
   ```bash
   npm run dev
   ```

6. **Access the Application:**
   Open your browser and navigate to `http://127.0.0.1:8000`.

## 🎨 Design Philosophy
The application prioritizes a **premium, dark-mode aesthetic** with vibrant neon accents (lime, cyan, purple). It utilizes glassmorphism (backdrop blurs), smooth CSS transitions, and high-contrast micro-interactions to create a highly engaging user experience. All views are built fully responsive, shifting from compact mobile layouts to expansive, data-rich grids on wide screens.

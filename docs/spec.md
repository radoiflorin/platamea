# spec.md — Reminder Platform (Laravel, Multi-Language)

## 1. Overview
Reminder Platform is a standalone, multi-language web application built with Laravel.  
It helps users manage all types of repeating or one-time reminders:

- administrative & taxes  
- banking & finance  
- household & personal  
- health & life events  
- freelancer/business tasks  
- expirable documents  
- subscriptions  
- fully custom reminders  

The platform is designed for scalability, multi-language support, templates, categories, notifications, and multi-device access.

---

## 2. Goals
- Centralized reminder hub for individuals, families, freelancers.
- Intelligent default templates.
- Multi-language UI (RO/EN at launch).
- Automatic notifications.
- Personal + business reminders.
- Architecture prepared for mobile apps and API.

---

## 3. Target Users
- Busy Professionals
- Freelancers & Entrepreneurs
- Families / Parents
- Users with Expirable Documents

---

## 4. Public Website (Unauthenticated)
- `/` — Landing page
- `/features`
- `/pricing`
- `/how-it-works`
- `/about`
- `/faq`
- `/contact`
- `/login`
- `/register`

All pages translated using `/ro/...` and `/en/...`.

---

## 5. Multi-Language System
### Localization of UI
- `resources/lang/{locale}/*.php`
- Locales: `ro`, `en`

### Localized DB Content
Tables have translations:
- categories
- templates

Pattern:
- main table + translations table

### User Language
- Saved in `users.locale`
- Middleware `SetLocale`

---

## 6. Reminder Categories

### Administrative & Taxes
- Impozit auto
- Impozit locuință
- Declarația unică
- Rovinietă
- RCA, CASCO, ITP
- Pașaport

### Banking / Finance
- Reînnoire card
- Expirare promoții dobândă
- Refinanțare credit

### Household / Personal
- Citire index gaz/curent/apă
- Verificare centrală termică
- Verificare aer condiționat
- Revizie auto/electrocasnice

### Health & Life
- Programări medic
- Analize anuale
- Vaccin copil
- Rețetă recurentă
- Zile de naștere / evenimente

### Freelancers / Entrepreneurs
- Emitere factură lunară
- Reînnoire domeniu / hosting
- Deadlines proiecte
- Documente către contabilitate

### Expirable Documents
- Buletin
- Permis auto
- Asigurări
- Certificate / licențe

### Subscriptions
- Sală
- Streaming
- Telefonie / internet
- Software SaaS

### Custom Reminders
- Fully user-defined.

---

## 7. Core Application

### Dashboard
- Upcoming reminders (7 days)
- Monthly overview
- Overdue reminders
- Filters
- Stats per category

### Calendar View
- Monthly calendar
- Weekly list
- Add reminder on selected day

### Reminder Management (CRUD)
Fields:
- title
- description
- category_id
- due_date
- recurrence_type
- recurrence_interval
- notify_before_days
- second_notify_before_days
- timezone
- notification_channel
- is_active
- last_notified_at

Operations:
- create
- edit
- delete
- activate/deactivate
- mark as done
- compute next recurrence

### Templates
- Predefined templates per category
- Click → prefilled reminder form

---

## 8. User Settings
- Profile: name, email, password, locale, timezone
- Notification preferences

---

## 9. Admin Panel
Admin can:
- Manage categories + translations
- Manage templates + translations
- Manage users (optional)
- Manage static pages (future)

---

## 10. Technology Stack
Backend:
- PHP 8.x
- Laravel 11+
- Breeze (Blade)
- Sanctum (future API)

Frontend:
- Blade
- TailwindCSS
- Alpine.js

Database:
- MySQL 8
- Redis (queues)

---

## 11. Database Schema

### users
- id
- name
- email
- password
- locale
- timezone
- timestamps

### reminder_categories
- id
- slug
- icon
- is_system
- user_id
- timestamps

### reminder_category_translations
- id
- category_id
- locale
- name
- description
- timestamps

### reminder_templates
- id
- category_id
- default_recurrence_type
- default_recurrence_interval
- default_notify_before_days
- default_due_month
- default_due_day
- is_active
- timestamps

### reminder_template_translations
- id
- template_id
- locale
- title
- description
- timestamps

### reminders
- id
- user_id
- category_id
- title
- description
- due_date
- recurrence_type
- recurrence_interval
- notify_before_days
- second_notify_before_days
- notification_channel
- timezone
- is_active
- last_notified_at
- timestamps

### reminder_notifications
- id
- reminder_id
- channel
- status
- sent_at
- meta (json)
- timestamps

---

## 12. Notification System

### Schedule
- Daily cron at 08:00 user local time (V1)
- Future: hourly

### Process
1. Determine today for each user (timezone).
2. Fetch reminders where:
   - today = due_date - notify_before_days  
   - today = due_date - second_notify_before_days  
3. Send email.
4. Log in `reminder_notifications`.
5. Update recurrence (if applicable).

---

## 13. Routing

### Public (`/{locale}`)
- `/`
- `/features`
- `/pricing`
- `/how-it-works`
- `/about`
- `/faq`
- `/contact`
- `/login`
- `/register`

### Authenticated (`/app`)
- `/dashboard`
- `/reminders`
  - `/create`
  - `/{id}/edit`
- `/calendar`
- `/templates`
- `/settings/profile`
- `/settings/language`
- `/settings/notifications`

---

## 14. Security
- Auth for all `/app` routes
- Policies for Reminder & Category
- Email verification (optional)
- Rate limiting
- GDPR compliance

---

## 15. Future Roadmap
- Mobile apps (API)
- Push notifications
- SMS notifications
- AI suggestions
- Calendar sync (Google/iCal)
- Premium plans
- Team/shared reminders

---

## 16. Project Initialization Steps
1. `laravel new reminder-platform`
2. Install Breeze
3. Configure DB
4. Run migrations
5. Implement SetLocale middleware
6. Seed categories & templates
7. Implement reminder engine
8. Build UI
9. Build public multilingual site

---

# END OF FILE

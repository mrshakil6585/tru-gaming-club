# TRU Gaming Club Management Portal

COMP 3540 – Advanced Web Design and Programming  
Student: M R Shakil · Instructor: Md. Wahedul Islam

## About
A web portal for the TRU Gaming Club so the club no longer has to manage
members and tournaments by hand. Admins manage members, user accounts and
events. Members can sign up, browse events, register for tournaments and
manage their own profile.

Built with **PHP, MySQL, Bootstrap 5, Bootstrap Icons and JavaScript (fetch API)**, running on MAMP.

![Dashboard](docs/screenshots/dashboard-admin.png)

## Features
- Login / logout with PHP sessions
- Passwords stored with `password_hash()` and checked with `password_verify()`
- Two roles: **admin** and **member**, with admin pages blocked on the server
- Students can **sign up** for their own account (always the member role)
- **Member CRUD**: admins add, edit and delete members, set roles and reset passwords
- **Event CRUD** with a details page showing registered players
- **Event registration** with checks for full events, past events and double sign-ups
- Members can **edit their own profile** and change their password (current password required)
- **Search** on the members page and **AJAX live search** on the events page
- Dashboard with club stats, event cards with live capacity bars and an admin tools panel
- Custom TRU-themed responsive design (works on phone and desktop)

## Setup
1. Install and start **MAMP** (Apache + MySQL).
2. Copy the `tru-gaming-club` folder into `/Applications/MAMP/htdocs/`.
3. Open phpMyAdmin → **Import** → choose `database/tru_gaming_club.sql` → **Go**.
   This creates the `tru_gaming` database with sample data.
4. Check `config/db.php` matches your MySQL settings (MAMP default: port 8889, root/root).
5. Visit `http://localhost:8888/tru-gaming-club/`

### Demo accounts
| Username | Password | Role |
|---|---|---|
| admin | password | Admin |
| alex | password | Member |
| priya | password | Member |

## Database design
| Table | Columns |
|---|---|
| users | user_id (PK), username, password_hash, role, created_at |
| members | member_id (PK), user_id (FK → users), real_name, gamertag, email, program, favorite_game, gaming_platform, join_date |
| events | event_id (PK), event_name, game_title, event_date, location, max_players |
| registrations | registration_id (PK), member_id (FK → members), event_id (FK → events), registered_at |

- Each user account has one member profile (`user_id` is unique in `members`).
- `UNIQUE (member_id, event_id)` stops someone registering twice for the same event.
- Foreign keys use `ON DELETE CASCADE`, so deleting a member or event also removes their registrations.
- `gaming_platform` is an ENUM (PC, PlayStation, Xbox, Nintendo Switch, Mobile, Other).

![Database](docs/screenshots/database.png)

## Permissions
| Feature | Admin | Member |
|---|---|---|
| Login / Logout | ✅ | ✅ |
| Manage Users | ✅ | ❌ |
| Manage Members | ✅ | ❌ |
| Manage Events | ✅ | ❌ |
| Register for Events | ✅ | ✅ |
| View / Edit Own Profile | ✅ | ✅ |

Admin pages call `require_admin()` at the top. A member who types an admin URL
directly is sent back to the dashboard with an error message. Hiding the links
alone would not be enough.

![Access denied](docs/screenshots/access-denied.png)

## Security
- **SQL injection:** every query with user input uses prepared statements (`bind_param`).
- **XSS:** all output is escaped with `htmlspecialchars()` (the `e()` helper).
- **CSRF:** every form has a random token that is checked on the server.
- **Sessions:** `session_regenerate_id()` after login, HttpOnly + SameSite cookie, full session destroy on logout.
- **Passwords:** bcrypt hashes only. Same error for a wrong username or a wrong password. The current password is required to change it.
- **Validation** in the browser (HTML5) and again on the server.
- **Role safety:** sign-up always creates a member; an admin cannot delete their own account or remove their own admin role.
- Deletes, registrations and cancellations only work through POST forms, never plain links.
- Database errors are never shown to users.

## AJAX feature
On the Events page, typing in the search box calls `events/search.php` with
`fetch()` after a 300 ms pause. The server sends back only the matching event
cards and JavaScript swaps them into the page, so it never reloads. The Search
button still works as a normal form if JavaScript is off.

![Live search](docs/screenshots/live-search.png)

## Project structure
```
assets/css/style.css     custom theme
config/db.php            database connection
includes/                auth helpers, header, footer
members/                 member CRUD (admin only)
events/                  event CRUD, registration, AJAX search
database/                SQL script
docs/screenshots/        screenshots for this README
index.php                login page
signup.php               member sign-up
dashboard.php            home page after login
profile.php              user's own profile
profile_edit.php         edit own profile / change password
logout.php
```

## Screenshots
| | |
|---|---|
| Login ![](docs/screenshots/login.png) | Sign up ![](docs/screenshots/signup.png) |
| Admin dashboard ![](docs/screenshots/dashboard-admin.png) | Member dashboard ![](docs/screenshots/dashboard-member.png) |
| Events ![](docs/screenshots/events.png) | Event details ![](docs/screenshots/event-details.png) |
| Members ![](docs/screenshots/members.png) | Add member ![](docs/screenshots/member-form.png) |
| My profile ![](docs/screenshots/profile.png) | Edit profile ![](docs/screenshots/profile-edit.png) |
| Mobile view ![](docs/screenshots/mobile.png) | Access denied ![](docs/screenshots/access-denied.png) |

## Challenges
- My database connection first failed because the database name in `db.php`
  didn't match the database my SQL script created. Temporarily printing the
  real error message helped me find it.
- My stylesheet wasn't loading because the file was saved in `assets/` instead
  of `assets/css/`. Opening the CSS URL directly in the browser showed "Not Found",
  which pointed me to the problem.
- Adding a member needs two inserts (users + members), so I used a transaction:
  if one fails, neither is saved.
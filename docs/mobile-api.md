# LearnQuest Mobile API

The versioned JSON API is rooted at `/api/v1`. Authenticated requests use a
Sanctum bearer token and JSON responses. Login and registration requests are
rate-limited.

## Authentication

| Method | Path | Purpose |
| --- | --- | --- |
| `POST` | `/auth/child/login` | Child username and PIN sign-in |
| `POST` | `/auth/parent/login` | Parent email and password sign-in |
| `POST` | `/auth/parent/register` | Parent registration |
| `GET` | `/me` | Restore the current account |
| `POST` | `/auth/logout` | Revoke the current bearer token |

Sign-in and registration require a `device_name`. Mobile clients should send a
stable per-installation value such as `android:<random-installation-id>`, not a
shared platform name. A new login replaces the token for that installation and
leaves tokens belonging to other installations intact.

## Parent child management

All paths below require a parent token and parent account:

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/parent/children` | List child profiles |
| `POST` | `/parent/children` | Create a child; returns the generated username and PIN once |
| `PATCH` | `/parent/children/{child}` | Update profile fields |
| `PATCH` | `/parent/children/{child}/status` | Pause or resume sign-in with `is_active` |
| `POST` | `/parent/children/{child}/pin` | Reset PIN; returns the new PIN once |
| `DELETE` | `/parent/children/{child}` | Permanently remove the child and associated records |

Every action is scoped to the authenticated parent's children. Child creation
also enforces plan limits and validates unique usernames without regard to
letter case.

## Child learning

Child routes require a child token. A parent token can read a selected child's
learning data by sending `X-Child-Id` with each `/child/*` request. Parent
preview is read-only: activity completion, quiz submissions, and challenge
claims do not change the child's progress. Nova preview does not expose saved
conversation history.

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/child/home` | Child dashboard |
| `GET` | `/child/journey` | Current course, lesson, and activity |
| `GET` | `/child/worlds` | Active learning worlds |
| `GET` | `/child/worlds/{slug}` | World details |
| `GET` | `/child/courses` | Published courses, optionally filtered by `world` |
| `GET` | `/child/courses/{course}` | Course modules and lessons |
| `GET` | `/child/lessons/{lesson}` | Lesson activities |
| `GET` | `/child/activities/{activity}` | Client-safe activity content |
| `POST` | `/child/activities/{activity}/submit` | Submit a quiz option index |
| `POST` | `/child/activities/{activity}/complete` | Complete a non-quiz activity |
| `GET` | `/child/profile` | Child stats, skills, and badges |
| `GET` | `/child/daily-challenges` | Current challenge state |
| `POST` | `/child/daily-challenges/{key}/claim` | Claim an eligible challenge reward |
| `GET` | `/child/nova/messages` | Load Nova history and daily limit state |
| `POST` | `/child/nova/messages` | Send a message to Nova |

Course listing accepts `page` (default `1`) and `per_page` (default `20`, maximum
`50`). Its `data` remains an array; `meta` contains `current_page`, `per_page`,
`last_page`, `total`, and `has_more`.

## Reverse-proxy deployment

When the Laravel app is behind a reverse proxy, set `TRUSTED_PROXIES` to the
proxy's actual IP addresses or CIDRs, comma-separated (for example,
`10.0.0.10,10.0.1.0/24`). Leave it empty when requests connect directly to the
app. Never use `*`; only trust infrastructure under your control. Refresh the
Laravel config cache after changing the deployment environment.

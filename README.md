# Sprintdesk

Sprintdesk names a sprint, the goal, the start, and the end.

![List of Sprint Tracker records in Sprintdesk](docs/screenshots/list.svg)

![New Sprints form in Sprintdesk](docs/screenshots/form.svg)

![Pocket view of Sprintdesk](docs/screenshots/pocket.svg)

Sprintdesk is the Sprint Tracker for a person in Porto. The only working list in the admin is **Sprints**. Records live in `sprints`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Sprintdesk when they need sprint written down before the day moves on. Sprintdesk names a sprint, the goal, the start, and the end. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Sprints, and add a row. Each row is one sprint tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Sprintdesk screens, not a shared mock. The list shows saved rows. The form shows a new sprints entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Sprint, Goal, Start, End.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Sprint | `name` | string | free value |
| Goal | `goal` | string | free value |
| Start | `start_on` | date | free value |
| End | `end_on` | date | free value |

- **Sprint** (`name`) is the string a person fills when they are working in Sprintdesk. On the Sprints screen it is not optional decoration. Example: Sprint 1.
- **Goal** (`goal`) is the string a person fills when they are working in Sprintdesk. On the Sprints screen it is not optional decoration. Example: Goal 1.
- **Start** (`start_on`) is the date a person fills when they are working in Sprintdesk. On the Sprints screen it is not optional decoration. Example: 2026-12-02.
- **End** (`end_on`) is the date a person fills when they are working in Sprintdesk. On the Sprints screen it is not optional decoration. Example: 2026-12-02.

## A worked week

| Sprint | Goal | Start | End |
| --- | --- | --- | --- |
| Sprint 1 | Goal 1 | 2026-12-02 | 2026-12-02 |
| Sprint 2 | Goal 2 | 2026-12-03 | 2026-12-03 |
| Sprint 3 | Goal 3 | 2026-12-04 | 2026-12-04 |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many sprints rows exist.
3. Open **Sprints**.
4. Create a row. Start with **Sprint**.
5. Fill Goal, Start, End.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Sprintdesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on sprint tracker.

## Road ahead

- Export the `sprints` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Goal** falls due.
- Let two people share one Sprintdesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open sprints rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


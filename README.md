# Weekgrid

Weekgrid is a seven-day grid of blocks, with a theme for the week and a review on Sunday.

![List of Weekly Planner records in Weekgrid](docs/screenshots/list.svg)

![New Week form in Weekgrid](docs/screenshots/form.svg)

![Pocket view of Weekgrid](docs/screenshots/pocket.svg)

Weekgrid is the Weekly Planner for a person in Helsinki. The only working list in the admin is **Week**. Records live in `week_slots`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Weekgrid when they need week theme written down before the day moves on. Weekgrid is a seven-day grid of blocks, with a theme for the week and a review on Sunday. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Week, and add a row. Each row is one weekly planner entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Weekgrid screens, not a shared mock. The list shows saved rows. The form shows a new week entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Week theme, Day, Block, Done.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week theme | `week_theme` | string | free value |
| Day | `day_name` | select | mon, tue, wed, thu, fri, sat, sun |
| Block | `block` | string | free value |
| Done | `done` | bool | free value |
| Sunday review | `review` | text | free value |

- **Week theme** (`week_theme`) is the string a person fills when they are working in Weekgrid. On the Week screen it is not optional decoration. Example: Week theme 1.
- **Day** (`day_name`) is the select a person fills when they are working in Weekgrid. On the Week screen it is not optional decoration. Example: mon.
- **Block** (`block`) is the string a person fills when they are working in Weekgrid. On the Week screen it is not optional decoration. Example: Block 1.
- **Done** (`done`) is the bool a person fills when they are working in Weekgrid. On the Week screen it is not optional decoration. Example: yes.
- **Sunday review** (`review`) is the text a person fills when they are working in Weekgrid. On the Week screen it is not optional decoration. Example: Notes for sunday review on record 1..

## Sample entries

| Week theme | Day | Block | Done | Sunday review |
| --- | --- | --- | --- | --- |
| Week theme 1 | mon | Block 1 | yes | Notes for sunday review on record 1. |
| Week theme 2 | tue | Block 2 | no | Notes for sunday review on record 2. |
| Week theme 3 | wed | Block 3 | yes | Notes for sunday review on record 3. |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many week rows exist.
3. Open **Week**.
4. Create a row. Start with **Week theme**.
5. Fill Day, Block, Done, Sunday review.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Weekgrid does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on weekly planner.

## Later

- Export the `week_slots` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Day** falls due.
- Let two people share one Weekgrid login without overwriting each other's last edit.
- Add a quiet weekly email that lists open week rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


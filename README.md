# Sessionplan

Sessionplan writes the next session before you arrive: the focus, the moves, and the day.

![List of Workout Planner records in Sessionplan](docs/screenshots/list.svg)

![New Plan form in Sessionplan](docs/screenshots/form.svg)

![Pocket view of Sessionplan](docs/screenshots/pocket.svg)

Sessionplan is the Workout Planner for a person in Nairobi. The only working list in the admin is **Plan**. Records live in `workout_plans`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Sessionplan when they need date written down before the day moves on. Sessionplan writes the next session before you arrive: the focus, the moves, and the day. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Plan, and add a row. Each row is one workout planner entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Sessionplan screens, not a shared mock. The list shows saved rows. The form shows a new plan entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Focus, Moves, Place.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Focus | `focus` | string | free value |
| Moves | `moves` | text | free value |
| Place | `place` | string | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Sessionplan. On the Plan screen it is not optional decoration. Example: 2026-12-02.
- **Focus** (`focus`) is the string a person fills when they are working in Sessionplan. On the Plan screen it is not optional decoration. Example: Focus 1.
- **Moves** (`moves`) is the text a person fills when they are working in Sessionplan. On the Plan screen it is not optional decoration. Example: Notes for moves on record 1..
- **Place** (`place`) is the string a person fills when they are working in Sessionplan. On the Plan screen it is not optional decoration. Example: Place 1.

## Sample entries

| Date | Focus | Moves | Place |
| --- | --- | --- | --- |
| 2026-12-02 | Focus 1 | Notes for moves on record 1. | Place 1 |
| 2026-12-03 | Focus 2 | Notes for moves on record 2. | Place 2 |
| 2026-12-04 | Focus 3 | Notes for moves on record 3. | Place 3 |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many plan rows exist.
3. Open **Plan**.
4. Create a row. Start with **Date**.
5. Fill Focus, Moves, Place.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Sessionplan does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on workout planner.

## Later

- Export the `workout_plans` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Focus** falls due.
- Let two people share one Sessionplan login without overwriting each other's last edit.
- Add a quiet weekly email that lists open plan rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


# Comply

Comply is a rule, the owner, the due date, and whether the evidence is filed.

![List of Compliance Checklist records in Comply](docs/screenshots/list.svg)

![New Compliance form in Comply](docs/screenshots/form.svg)

![Pocket view of Comply](docs/screenshots/pocket.svg)

Comply is the Compliance Checklist for a person in Busan. The only working list in the admin is **Compliance**. Records live in `compliance_items`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Comply when they need rule written down before the day moves on. Comply is a rule, the owner, the due date, and whether the evidence is filed. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Compliance, and add a row. Each row is one compliance checklist entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Comply screens, not a shared mock. The list shows saved rows. The form shows a new compliance entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Rule, Owner, Due, Evidence filed.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Rule | `rule` | string | free value |
| Owner | `owner` | string | free value |
| Due | `due_on` | date | free value |
| Evidence filed | `evidence` | bool | free value |

- **Rule** (`rule`) is the string a person fills when they are working in Comply. On the Compliance screen it is not optional decoration. Example: Rule 1.
- **Owner** (`owner`) is the string a person fills when they are working in Comply. On the Compliance screen it is not optional decoration. Example: Owner 1.
- **Due** (`due_on`) is the date a person fills when they are working in Comply. On the Compliance screen it is not optional decoration. Example: 2026-12-02.
- **Evidence filed** (`evidence`) is the bool a person fills when they are working in Comply. On the Compliance screen it is not optional decoration. Example: yes.

## A worked week

| Rule | Owner | Due | Evidence filed |
| --- | --- | --- | --- |
| Rule 1 | Owner 1 | 2026-12-02 | yes |
| Rule 2 | Owner 2 | 2026-12-03 | no |
| Rule 3 | Owner 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many compliance rows exist.
3. Open **Compliance**.
4. Create a row. Start with **Rule**.
5. Fill Owner, Due, Evidence filed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Comply does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on compliance checklist.

## Road ahead

- Export the `compliance_items` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Owner** falls due.
- Let two people share one Comply login without overwriting each other's last edit.
- Add a quiet weekly email that lists open compliance rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


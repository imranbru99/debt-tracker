# Debtline

Debtline tracks who you owe, the balance, the rate, and the next payment date.

![List of Debt Tracker records in Debtline](docs/screenshots/list.svg)

![New Debts form in Debtline](docs/screenshots/form.svg)

![Pocket view of Debtline](docs/screenshots/pocket.svg)

Debtline is the Debt Tracker for a person in Chattogram. The only working list in the admin is **Debts**. Records live in `debt_rows`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Debtline when they need lender written down before the day moves on. Debtline tracks who you owe, the balance, the rate, and the next payment date. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Debts, and add a row. Each row is one debt tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Debtline screens, not a shared mock. The list shows saved rows. The form shows a new debts entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Lender, Balance, Rate, Next payment.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Lender | `lender` | string | free value |
| Balance | `balance` | decimal | free value |
| Rate | `rate` | decimal | free value |
| Next payment | `next_pay` | date | free value |
| Note | `note` | text | free value |

- **Lender** (`lender`) is the string a person fills when they are working in Debtline. On the Debts screen it is not optional decoration. Example: Lender 1.
- **Balance** (`balance`) is the decimal a person fills when they are working in Debtline. On the Debts screen it is not optional decoration. Example: 18.50.
- **Rate** (`rate`) is the decimal a person fills when they are working in Debtline. On the Debts screen it is not optional decoration. Example: 18.50.
- **Next payment** (`next_pay`) is the date a person fills when they are working in Debtline. On the Debts screen it is not optional decoration. Example: 2026-12-02.
- **Note** (`note`) is the text a person fills when they are working in Debtline. On the Debts screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Lender | Balance | Rate | Next payment | Note |
| --- | --- | --- | --- | --- |
| Lender 1 | 18.50 | 18.50 | 2026-12-02 | Notes for note on record 1. |
| Lender 2 | 36.50 | 36.50 | 2026-12-03 | Notes for note on record 2. |
| Lender 3 | 54.50 | 54.50 | 2026-12-04 | Notes for note on record 3. |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many debts rows exist.
3. Open **Debts**.
4. Create a row. Start with **Lender**.
5. Fill Balance, Rate, Next payment, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Debtline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on debt tracker.

## Later

- Export the `debt_rows` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Balance** falls due.
- Let two people share one Debtline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open debts rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


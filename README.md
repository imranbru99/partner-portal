# Partnerroom

Partnerroom lists a partner, the deal they can see, and whether the file is open.

![List of Partner Portal records in Partnerroom](docs/screenshots/list.svg)

![New Partner portal form in Partnerroom](docs/screenshots/form.svg)

![Pocket view of Partnerroom](docs/screenshots/pocket.svg)

Partnerroom is the Partner Portal for a person in Helsinki. The only working list in the admin is **Partner portal**. Records live in `partner_shares`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Partnerroom when they need partner written down before the day moves on. Partnerroom lists a partner, the deal they can see, and whether the file is open. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Partner portal, and add a row. Each row is one partner portal entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Partnerroom screens, not a shared mock. The list shows saved rows. The form shows a new partner portal entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Partner, Deal, Open, Note.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Partner | `partner` | string | free value |
| Deal | `deal` | string | free value |
| Open | `open` | bool | free value |
| Note | `note` | text | free value |

- **Partner** (`partner`) is the string a person fills when they are working in Partnerroom. On the Partner portal screen it is not optional decoration. Example: Partner 1.
- **Deal** (`deal`) is the string a person fills when they are working in Partnerroom. On the Partner portal screen it is not optional decoration. Example: Deal 1.
- **Open** (`open`) is the bool a person fills when they are working in Partnerroom. On the Partner portal screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Partnerroom. On the Partner portal screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Partner | Deal | Open | Note |
| --- | --- | --- | --- |
| Partner 1 | Deal 1 | yes | Notes for note on record 1. |
| Partner 2 | Deal 2 | no | Notes for note on record 2. |
| Partner 3 | Deal 3 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many partner portal rows exist.
3. Open **Partner portal**.
4. Create a row. Start with **Partner**.
5. Fill Deal, Open, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Partnerroom does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on partner portal.

## What ships next

- Export the `partner_shares` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Deal** falls due.
- Let two people share one Partnerroom login without overwriting each other's last edit.
- Add a quiet weekly email that lists open partner portal rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


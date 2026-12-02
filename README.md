# Heartverse

Heartverse sets a verse to learn, the day you recited it cleanly, and the translation your mouth is actually using.

![List in Heartverse](docs/screenshots/list.svg)

![Form in Heartverse](docs/screenshots/form.svg)

![Pocket view of Heartverse](docs/screenshots/pocket.svg)

Heartverse is a Christianity desk for **Bible Memory Verses**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Memory** and **Households**.

## Why it exists now

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Heartverse, that week is not a banner. You open **Memory** and write **Verse** while the date is still true. Heartverse sets a verse to learn, the day you recited it cleanly, and the translation your mouth is actually using.

## Pictures

The three pictures are this product. The list shows saved memory rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Verse | `verse_ref` | string | written by the steward |
| Recited clean | `clean_on` | date | written by the steward |
| Translation | `translation` | select | kjv, esv, niv, nrsv |
| Attempts | `attempts` | int | written by the steward |
| Clean recitation | `clean` | bool | written by the steward |
| Pack | `pack_name` | string | written by the steward |
| Where you stumbled | `stumble` | text | written by the steward |

**Verse.** On the Memory form this is the string a steward fills for Heartverse. A saved example from the seeder looks like: Verse 1.

**Recited clean.** On the Memory form this is the date a steward fills for Heartverse. A saved example from the seeder looks like: 2026-12-02.

**Translation.** On the Memory form this is the select a steward fills for Heartverse. A saved example from the seeder looks like: kjv.

**Attempts.** On the Memory form this is the int a steward fills for Heartverse. A saved example from the seeder looks like: 3.

**Clean recitation.** On the Memory form this is the bool a steward fills for Heartverse. A saved example from the seeder looks like: yes.

**Pack.** On the Memory form this is the string a steward fills for Heartverse. A saved example from the seeder looks like: Pack 1.

**Where you stumbled.** On the Memory form this is the text a steward fills for Heartverse. A saved example from the seeder looks like: Notes for where you stumbled on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Verse | Recited clean | Translation | Attempts | Clean recitation | Pack | Where you stumbled |
| --- | --- | --- | --- | --- | --- | --- |
| Verse 1 | 2026-12-02 | kjv | 3 | yes | Pack 1 | Notes for where you stumbled on record 1. |
| Verse 2 | 2026-12-03 | esv | 7 | no | Pack 2 | Notes for where you stumbled on record 2. |
| Verse 3 | 2026-12-04 | niv | 11 | yes | Pack 3 | Notes for where you stumbled on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Memory can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts memory rows and households.
3. Open **Memory**. Edit a seeded row or create one.
4. Fill Verse, Recited clean, Translation, Attempts, Clean recitation, Pack, Where you stumbled.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Heartverse does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `memory_verses` when a household asks for its own copy.
- Remind stewards the day before a dated **Recited clean** falls due.
- Let two people edit the same Heartverse row without overwriting each other’s last note.
- Keep a weekly digest that lists open memory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


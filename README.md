# Paurimemory

Paurimemory sets pauris to learn, the day you recited them cleanly, and the person who listened.

![List in Paurimemory](docs/screenshots/list.svg)

![Form in Paurimemory](docs/screenshots/form.svg)

![Pocket view of Paurimemory](docs/screenshots/pocket.svg)

Paurimemory is a Sikhism desk for **Gurbani Memorization**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Memory** and **Families**.

## The practice

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Paurimemory, that week is not a banner. You open **Memory** and write **Bani part** while the date is still true. Paurimemory sets pauris to learn, the day you recited them cleanly, and the person who listened.

## Visuals

The three pictures are this product. The list shows saved memory rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Bani part | `bani_part` | string | written by the steward |
| Clean recitation | `clean_on` | date | written by the steward |
| Listener | `listener_name` | string | written by the steward |
| Pauris | `pauris` | int | written by the steward |
| Clean | `clean` | bool | written by the steward |
| Attempts | `attempts` | int | written by the steward |
| Where you stumbled | `stumble` | text | written by the steward |

**Bani part.** On the Memory form this is the string a steward fills for Paurimemory. A saved example from the seeder looks like: Bani part 1.

**Clean recitation.** On the Memory form this is the date a steward fills for Paurimemory. A saved example from the seeder looks like: 2026-12-02.

**Listener.** On the Memory form this is the string a steward fills for Paurimemory. A saved example from the seeder looks like: Listener 1.

**Pauris.** On the Memory form this is the int a steward fills for Paurimemory. A saved example from the seeder looks like: 3.

**Clean.** On the Memory form this is the bool a steward fills for Paurimemory. A saved example from the seeder looks like: yes.

**Attempts.** On the Memory form this is the int a steward fills for Paurimemory. A saved example from the seeder looks like: 3.

**Where you stumbled.** On the Memory form this is the text a steward fills for Paurimemory. A saved example from the seeder looks like: Notes for where you stumbled on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Bani part | Clean recitation | Listener | Pauris | Clean | Attempts | Where you stumbled |
| --- | --- | --- | --- | --- | --- | --- |
| Bani part 1 | 2026-12-02 | Listener 1 | 3 | yes | 3 | Notes for where you stumbled on record 1. |
| Bani part 2 | 2026-12-03 | Listener 2 | 7 | no | 7 | Notes for where you stumbled on record 2. |
| Bani part 3 | 2026-12-04 | Listener 3 | 11 | yes | 11 | Notes for where you stumbled on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Memory can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts memory rows and families.
3. Open **Memory**. Edit a seeded row or create one.
4. Fill Bani part, Clean recitation, Listener, Pauris, Clean, Attempts, Where you stumbled.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Paurimemory does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `pauri_packs` when a household asks for its own copy.
- Remind stewards the day before a dated **Clean recitation** falls due.
- Let two people edit the same Paurimemory row without overwriting each other’s last note.
- Keep a weekly digest that lists open memory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


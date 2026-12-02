# Salahstreak

Salahstreak marks the five prayers of one day and whether each was prayed on time or made up later.

![List in Salahstreak](docs/screenshots/list.svg)

![Form in Salahstreak](docs/screenshots/form.svg)

![Pocket view of Salahstreak](docs/screenshots/pocket.svg)

Salahstreak is a Islam desk for **Prayer Streak Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Streak** and **Households**.

## The practice

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Salahstreak, that week is not a banner. You open **Streak** and write **Day** while the date is still true. Salahstreak marks the five prayers of one day and whether each was prayed on time or made up later.

## Visuals

The three pictures are this product. The list shows saved streak rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Day | `day_label` | string | written by the steward |
| Date | `prayed_on` | date | written by the steward |
| Fajr | `fajr_state` | select | on_time, made_up, missed |
| Dhuhr | `dhuhr_state` | select | on_time, made_up, missed |
| Asr | `asr_state` | select | on_time, made_up, missed |
| Maghrib | `maghrib_state` | select | on_time, made_up, missed |
| Isha | `isha_state` | select | on_time, made_up, missed |
| On time | `on_time_count` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Day.** On the Streak form this is the string a steward fills for Salahstreak. A saved example from the seeder looks like: Day 1.

**Date.** On the Streak form this is the date a steward fills for Salahstreak. A saved example from the seeder looks like: 2026-12-02.

**Fajr.** On the Streak form this is the select a steward fills for Salahstreak. A saved example from the seeder looks like: on time.

**Dhuhr.** On the Streak form this is the select a steward fills for Salahstreak. A saved example from the seeder looks like: on time.

**Asr.** On the Streak form this is the select a steward fills for Salahstreak. A saved example from the seeder looks like: on time.

**Maghrib.** On the Streak form this is the select a steward fills for Salahstreak. A saved example from the seeder looks like: on time.

**Isha.** On the Streak form this is the select a steward fills for Salahstreak. A saved example from the seeder looks like: on time.

**On time.** On the Streak form this is the int a steward fills for Salahstreak. A saved example from the seeder looks like: 3.

**Note.** On the Streak form this is the text a steward fills for Salahstreak. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Day | Date | Fajr | Dhuhr | Asr | Maghrib | Isha | On time | Note |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Day 1 | 2026-12-02 | on time | on time | on time | on time | on time | 3 | Notes for note on record 1. |
| Day 2 | 2026-12-03 | made up | made up | made up | made up | made up | 7 | Notes for note on record 2. |
| Day 3 | 2026-12-04 | missed | missed | missed | missed | missed | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Streak can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts streak rows and households.
3. Open **Streak**. Edit a seeded row or create one.
4. Fill Day, Date, Fajr, Dhuhr, Asr, Maghrib, Isha, On time, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Salahstreak does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `salah_marks` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Salahstreak row without overwriting each other’s last note.
- Keep a weekly digest that lists open streak rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


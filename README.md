# animals.formy.show

Exhibitor animal & herd management platform for the **For My Show** ecosystem (inspired by / replacement candidate for pedigree & herd trackers like petabreed.com).

## What This App Owns

- **Animal Registry & Herd Profiles:** Track rabbits, cavies, poultry, livestock, dogs, horses, and pocket pets with ear/leg-band tattoos, registration numbers, breed/variety, DOB, and photos.
- **Pedigrees & Lineage:** Sire/dam multi-generation pedigree trees and breeding records.
- **Health, Weight & Care Logs:** Vaccination, weight tracking, breeding/kindling notes, and medical reminders.
- **Show Entries & Legs History:** Link animals directly to shows registered on [`formy.show`](https://formy.show) and track placements, legs, and awards.

## Integration with `formy.show`

`animals.formy.show` uses the `formy.show` API for:
1. **Show Directory & Details** (`api/shows.php`) — search/browse upcoming shows to enter animals in.
2. **Show Tours** (`api/tours.php`) — view planned multi-stop show routes.
3. **Federated Exhibitor / Organizer Auth** (`api/auth.php`) — shared `fms_session` / service-key account bridge.

See [docs/FORMY_SHOW_API.md](docs/FORMY_SHOW_API.md) for the full endpoint contract.

## Local XAMPP Setup

1. Ensure Apache and MySQL are running in XAMPP, and `C:\xampp\htdocs\formy.show` is present for live local API calls (`http://127.0.0.1/formy.show/api`).
2. Copy `api/config.example.php` to `api/config.local.php` (gitignored) and set your local MySQL credentials and `formy_show.service_api_key`.
3. Import `api/database.sql` into your local `animals_formy_show` MySQL database (or let `api/db.php` auto-create the database).
4. Install dependencies and build the React frontend:
   ```powershell
   npm install
   npm run build
   ```
5. Open `http://localhost/animals.formy.show` in your browser.

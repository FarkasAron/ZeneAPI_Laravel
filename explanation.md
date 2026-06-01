# ZeneAPI Laravel – Teljes projekt magyarázat

Ez a dokumentum az egész projektet magyarázza el, fájlonként és soronként, úgy hogy ha bármit megkérdeznének belőle, könnyen meg tudd magyarázni.

---

## Mi ez a projekt?

A **ZeneAPI** egy REST API, amit Laravel keretrendszerrel írtunk PHP-ban. Az API zenei adatokat (zenekarok, előadók, albumok, dalok, hangszerek, tagságok) tárol, és ezeket az adatokat HTTP kéréseken keresztül lehet lekérni, létrehozni, módosítani és törölni. Az adatokat egy **MariaDB** adatbázisból (neve: `zeneapi_laravel`) olvassa, és a válaszokat **JSON** formátumban küldi vissza.

A projekt egy korábbi sima PHP-ban írt projekt (fa_zenek adatbázis) újraírása Laravelben – ugyanaz az adatstruktúra, de most a keretrendszer elvégzi a nehéz munkát.

---

## A projekt struktúrája

```
ZeneAPI_Laravel/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/        ← Vezérlők: az API logikája
│   │   │   ├── BandController.php
│   │   │   ├── ArtistController.php
│   │   │   ├── AlbumController.php
│   │   │   ├── TrackController.php
│   │   │   ├── InstrumentController.php
│   │   │   └── BandMembershipController.php
│   │   └── Requests/           ← FormRequest osztályok: validáció
│   │       ├── BandRequest.php
│   │       ├── ArtistRequest.php
│   │       ├── AlbumRequest.php
│   │       ├── TrackRequest.php
│   │       ├── InstrumentRequest.php
│   │       └── BandMembershipRequest.php
│   └── Models/                 ← Eloquent modellek: adatbázis táblák
│       ├── Band.php
│       ├── Artist.php
│       ├── Album.php
│       ├── Track.php
│       ├── Instrument.php
│       └── BandMembership.php
│
├── database/
│   ├── migrations/             ← Táblák létrehozása
│   ├── seeders/                ← Adatok feltöltése
│   │   ├── DatabaseSeeder.php
│   │   ├── BandSeeder.php
│   │   ├── ArtistSeeder.php
│   │   ├── InstrumentSeeder.php
│   │   ├── AlbumSeeder.php
│   │   ├── TrackSeeder.php
│   │   ├── BandMembershipSeeder.php
│   │   └── ArtistInstrumentSeeder.php
│   └── factories/              ← Véletlenszerű tesztadatok
│       ├── BandFactory.php
│       ├── ArtistFactory.php
│       ├── AlbumFactory.php
│       ├── TrackFactory.php
│       ├── InstrumentFactory.php
│       └── BandMembershipFactory.php
│
├── routes/
│   └── api.php                 ← Minden API végpont definíciója
│
├── public/
│   └── app.html                ← Frontend (HTML + JavaScript)
│
└── .env                        ← Környezeti beállítások (adatbázis jelszó stb.)
```

---

## Hogyan működik a Laravel kéréskezelés?

Amikor egy böngésző vagy app elküldi pl. a `GET http://localhost:8000/api/bands` kérést, ez történik:

```
HTTP kérés érkezik
    → routes/api.php megkeresi a megfelelő route-ot
        → A route meghívja a megfelelő Controller metódust
            → A Controller (esetleg FormRequest segítségével) elvégzi a validációt
                → A Controller az Eloquent Modellen keresztül lekérdezi az adatbázist
                    → Az adatbázis visszaadja az adatokat
                        → A Controller JSON válaszként visszaküldi a böngészőnek
```

---

## 1. Környezeti beállítások – `.env`

```
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zeneapi_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Ez a fájl mondja meg Laravelnek, hogy melyik adatbázishoz csatlakozzon.

- `DB_CONNECTION=mariadb` – MariaDB-t használ (az XAMPP-ban futó adatbázis típusa)
- `DB_HOST=127.0.0.1` – az adatbázis a saját gépen fut (localhost)
- `DB_PORT=3306` – a MariaDB alapértelmezett portja
- `DB_DATABASE=zeneapi_laravel` – az adatbázis neve
- `DB_USERNAME=root` – felhasználónév (XAMPP alapértelmezés)
- `DB_PASSWORD=` – üres jelszó (XAMPP fejlesztői alapértelmezés)

A `.env` fájl soha nem kerül fel a GitHubra, mert érzékeny adatokat tartalmaz (jelszavak). Ezért van egy `.env.example` fájl is, ami a sablon.

---

## 2. Migrációk – `database/migrations/`

A migráció egy PHP fájl, ami leírja az adatbázis tábla struktúráját. A `php artisan migrate` parancs futtatja le őket, és hozza létre a táblákat az adatbázisban.

### Miért jó ez?

Sima PHP-ban kézzel kellett megírni az SQL `CREATE TABLE` parancsokat. Laravelben a migrációk PHP kóddal írják le ugyanezt, és verziókövethetők (Gitben tárolhatók). Ha valaki klónozza a projektet, egyetlen paranccsal (`php artisan migrate`) felépíti az egész adatbázist.

### Példa – `create_bands_table`

```php
Schema::create('bands', function (Blueprint $table) {
    $table->id();                              // AUTO_INCREMENT elsődleges kulcs (id)
    $table->string('name', 200)->unique();     // VARCHAR(200), egyedi értékek
    $table->integer('formed_year')->nullable(); // INT, lehet NULL
    $table->string('origin_country', 100)->nullable();
    $table->string('genre_primary', 100)->nullable();
    $table->timestamps();                      // created_at és updated_at oszlopok
});
```

- `$table->id()` – automatikusan növekvő egész szám, ez lesz az elsődleges kulcs
- `->unique()` – adatbázis szinten tiltja a duplikált értékeket
- `->nullable()` – az oszlop értéke lehet NULL (nem kötelező megadni)
- `$table->timestamps()` – két oszlopot hoz létre: `created_at` (mikor jött létre a sor) és `updated_at` (mikor módosítottak rajta utoljára). Eloquent ezeket automatikusan tölti ki.

### Idegen kulcsok (foreign key)

```php
// albums tábla
$table->foreignId('band_id')->constrained()->cascadeOnDelete();
```

- `foreignId('band_id')` – egész szám oszlop, ami a `bands` tábla `id` oszlopára mutat
- `->constrained()` – Laravel automatikusan kikövetkezteti, hogy ez a `bands.id`-re mutat
- `->cascadeOnDelete()` – ha egy zenekart törlünk, az összes albuma is törlődik automatikusan

### Many-to-many pivot tábla – `create_artist_instruments_table`

```php
Schema::create('artist_instruments', function (Blueprint $table) {
    $table->foreignId('artist_id')->constrained()->cascadeOnDelete();
    $table->foreignId('instrument_id')->constrained()->cascadeOnDelete();
    $table->primary(['artist_id', 'instrument_id']); // összetett elsődleges kulcs
});
```

Ez a tábla két modell között N:N kapcsolatot hoz létre (egy előadónak több hangszere is lehet, egy hangszert több előadó is játszhat). Nincs saját `id` oszlopa, hanem a két idegen kulcs együttesen alkotja az elsődleges kulcsot – így nem lehet ugyanaz a pár kétszer.

### Migrációk futtatása

```bash
php artisan migrate           # futtatja az összes még nem futtatott migrációt
php artisan migrate:fresh     # TÖRÖL mindent, majd újra létrehozza az összes táblát
php artisan migrate:fresh --seed  # töröl, újralétrehoz, majd feltölti adatokkal
```

---

## 3. Modellek – `app/Models/`

Az Eloquent Model egy PHP osztály, ami egy adatbázis táblát képvisel. Egy modell példány (instance) = egy sor az adatbázisban.

### `Band.php`

```php
namespace App\Models;                                 // Laravel névtér, itt találja meg a fájlt

use Illuminate\Database\Eloquent\Factories\HasFactory; // Factory támogatás
use Illuminate\Database\Eloquent\Model;                // Az alap Eloquent Model osztály

class Band extends Model                              // Band örökli az Eloquent Model-t
{
    use HasFactory;                                    // Ez engedélyezi: Band::factory()

    protected $fillable = ['name', 'formed_year', 'origin_country', 'genre_primary'];
    // $fillable: melyik oszlopok tölthetők ki tömeges hozzárendeléssel (Band::create([...]))
    // Amit itt nem sorolunk fel, azt nem lehet Band::create()-vel feltölteni
    // Ez véd a "mass assignment" biztonsági rés ellen

    public function albums()                          // Kapcsolat: egy zenekarnak több albuma van
    {
        return $this->hasMany(Album::class);           // hasMany = 1:N kapcsolat (Band → Album)
        // Ez azt mondja: az albums táblában a band_id oszlop mutat erre a Band-re
    }

    public function memberships()                     // Kapcsolat: tagságok
    {
        return $this->hasMany(BandMembership::class);  // egy zenekarnak több tagsági sora lehet
    }
}
```

### `Artist.php`

```php
protected $fillable = ['full_name', 'birth_year', 'birth_country'];

public function memberships()
{
    return $this->hasMany(BandMembership::class);      // egy előadónak több tagság-sora lehet
}

public function instruments()
{
    return $this->belongsToMany(Instrument::class, 'artist_instruments');
    // belongsToMany = N:N kapcsolat
    // 'artist_instruments' = a pivot tábla neve (ahol az összekötés tárolva van)
    // Eredmény: $artist->instruments visszaadja az összes hangszerét
}
```

### `Album.php`

```php
protected $fillable = ['band_id', 'title', 'release_year', 'cover_url', 'total_streams'];

public function band()
{
    return $this->belongsTo(Band::class);  // belongsTo = fordított 1:N (Album → Band)
    // Ez azt mondja: az album.band_id oszlop mutat a Band-re
    // Eredmény: $album->band visszaadja a zenekart
}

public function tracks()
{
    return $this->hasMany(Track::class);   // egy albumnak több dala van
}
```

### `Track.php`

```php
protected $fillable = ['album_id', 'track_number', 'title', 'duration_seconds', 'total_streams'];

public function album()
{
    return $this->belongsTo(Album::class); // minden dalnak van egy albuma
}
```

### `Instrument.php`

```php
protected $fillable = ['name'];

public function artists()
{
    return $this->belongsToMany(Artist::class, 'artist_instruments');
    // Az Artist.instruments() kapcsolat tükörképe
    // Eredmény: $instrument->artists visszaadja az összes előadót, aki ezt játszik
}
```

### `BandMembership.php`

```php
protected $fillable = ['band_id', 'artist_id', 'role', 'active_period', 'start_date', 'end_date'];

public function band()
{
    return $this->belongsTo(Band::class);    // melyik zenekarhoz tartozik
}

public function artist()
{
    return $this->belongsTo(Artist::class);  // melyik előadóhoz tartozik
}
```

### Kapcsolatok összefoglalása

| Kapcsolat | Mit jelent | Példa |
|---|---|---|
| `hasMany` | 1:N, a másik táblában van az idegen kulcs | Band → albumok |
| `belongsTo` | N:1, ebben a táblában van az idegen kulcs | Album → Band |
| `belongsToMany` | N:N, pivot táblán keresztül | Artist ↔ Instrument |

### Hogyan kell használni a modelleket?

```php
Band::all()              // SELECT * FROM bands
Band::find(3)            // SELECT * FROM bands WHERE id = 3
Band::create([...])      // INSERT INTO bands ...
$band->update([...])     // UPDATE bands SET ... WHERE id = ?
$band->delete()          // DELETE FROM bands WHERE id = ?
$band->albums            // SELECT * FROM albums WHERE band_id = ? (lazy load)
$band->albums()->with('tracks')->get()  // eager load: albums + tracks egyszerre
```

---

## 4. Routes – `routes/api.php`

Ez a fájl mondja meg Laravelnek, hogy melyik HTTP kérés melyik Controller metódushoz kerüljön.

```php
use App\Http\Controllers\BandController;
// ... többi use ...

Route::apiResource('bands', BandController::class);
```

Az `apiResource` egyetlen sorban **5 route-ot** regisztrál egyszerre:

| HTTP metódus | URL | Controller metódus | Mit csinál |
|---|---|---|---|
| `GET` | `/api/bands` | `index()` | Összes zenekar listázása |
| `POST` | `/api/bands` | `store()` | Új zenekar létrehozása |
| `GET` | `/api/bands/{band}` | `show()` | Egy zenekar lekérése |
| `PUT/PATCH` | `/api/bands/{band}` | `update()` | Zenekar módosítása |
| `DELETE` | `/api/bands/{band}` | `destroy()` | Zenekar törlése |

Az `{band}` az URL-ben egy **route model binding** paraméter: Laravel automatikusan lekéri a megfelelő Band sort az adatbázisból az id alapján.

```php
// Extra, nem szabványos route-ok:
Route::get('bands/{band}/albums', [BandController::class, 'albums']);
// GET /api/bands/3/albums → visszaadja a 3-as zenekar összes albumát

Route::get('bands/{band}/memberships', [BandController::class, 'memberships']);
// GET /api/bands/3/memberships → visszaadja a 3-as zenekar tagjait
```

### Az összes route (34 db)

```
GET    /api/bands                        → bands.index
POST   /api/bands                        → bands.store
GET    /api/bands/{band}                 → bands.show
PUT    /api/bands/{band}                 → bands.update
DELETE /api/bands/{band}                 → bands.destroy
GET    /api/bands/{band}/albums          → BandController@albums
GET    /api/bands/{band}/memberships     → BandController@memberships

GET    /api/artists                      → artists.index
POST   /api/artists                      → artists.store
GET    /api/artists/{artist}             → artists.show
PUT    /api/artists/{artist}             → artists.update
DELETE /api/artists/{artist}             → artists.destroy
GET    /api/artists/{artist}/instruments → ArtistController@instruments

GET    /api/albums                       → albums.index
POST   /api/albums                       → albums.store
GET    /api/albums/{album}              → albums.show
PUT    /api/albums/{album}              → albums.update
DELETE /api/albums/{album}              → albums.destroy
GET    /api/albums/{album}/tracks       → AlbumController@tracks

GET    /api/tracks / POST / GET {id} / PUT {id} / DELETE {id}
GET    /api/instruments / POST / GET {id} / PUT {id} / DELETE {id}
GET    /api/band-memberships / POST / GET {id} / PUT {id} / DELETE {id}
```

---

## 5. FormRequest osztályok – `app/Http/Requests/`

A FormRequest egy különálló osztály, amibe kiszervezzük a validációs szabályokat a Controllerből. A Controller így tiszta marad, és a validáció újra felhasználható.

### `BandRequest.php`

```php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;  // Az alap FormRequest osztály
use Illuminate\Validation\Rule;              // Rule::unique() használatához

class BandRequest extends FormRequest        // Örökli a FormRequest-et
{
    public function authorize(): bool        // Ki küldhet ilyen kérést?
    {
        return true;                         // Mindenki (nincs authentikáció)
        // Ha return false lenne, 403 Forbidden választ kapnának
    }

    public function rules(): array           // Validációs szabályok
    {
        return [
            'name' => [
                'sometimes',   // csak akkor validálja, HA szerepel a kérésben
                               // → működik PUT-ra (teljes csere) és PATCH-re (részleges) is
                'required',    // ha szerepel, nem lehet üres
                'string',      // szövegnek kell lennie
                'max:200',     // maximum 200 karakter
                Rule::unique('bands')->ignore($this->route('band')),
                // unique: egyedi kell legyen a bands táblában
                // ->ignore($this->route('band')): DE: a saját sora kivétel
                //   $this->route('band') a route model binding által lekért Band példány
                //   Ez azért kell, mert UPDATE-nél különben saját magával ütközne
            ],
            'formed_year' => [
                'nullable',  // lehet NULL (nem kötelező mezők mindig nullable-lel kezdődnek)
                'integer',   // egész szám
                'min:1800',  // legalább 1800
                'max:2100',  // legfeljebb 2100
            ],
            'origin_country' => ['nullable', 'string', 'max:100'],
            'genre_primary'  => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array        // Egyéni hibaüzenetek (magyarrul)
    {
        return [
            'name.required' => 'A zenekar neve kötelező.',
            // Formátum: 'mezőnév.szabály' => 'hibaüzenet'
            'name.max'      => 'A zenekar neve maximum 200 karakter lehet.',
            'name.unique'   => 'Ez a zenekar név már foglalt.',
            // ... stb.
        ];
    }
}
```

### Miért `sometimes` és nem `required`?

Ha csak `required`-et írnánk:
- **Store (POST)**: helyes, a kérésben kell legyen a mező
- **Update (PUT/PATCH)**: ha az ügyfél csak a `genre_primary`-t akarja módosítani,
  és nem küldi el a `name`-et, akkor `required` hibát kapna – pedig nem akarjuk megváltoztatni

A `sometimes` megoldja ezt: "csak akkor validáld, ha benne van a kérésben". Így egyetlen Request osztályt használhatunk mindkét műveletnél.

### A többi Request osztály ugyanezzel a mintával működik

- **`ArtistRequest`**: `full_name` (sometimes+required), `birth_year`, `birth_country` (nullable)
- **`AlbumRequest`**: `band_id` (exists:bands,id – ellenőrzi, hogy létezik-e ilyen zenekar), `title`, `release_year`, `cover_url` (url szabály), `total_streams`
- **`TrackRequest`**: `album_id` (exists:albums,id), `track_number`, `title`, `duration_seconds`, `total_streams`
- **`InstrumentRequest`**: `name` (Rule::unique + ignore, mint BandRequest)
- **`BandMembershipRequest`**: `band_id`, `artist_id`, `start_date`, `end_date` (after_or_equal:start_date – vége nem lehet korábbi a kezdetnél)

---

## 6. Controllerek – `app/Http/Controllers/`

A Controller tartalmazza az API logikáját. Fogadja a kérést, elvégzi a műveletet, visszaküldi a választ.

### `BandController.php`

```php
namespace App\Http\Controllers;

use App\Http\Requests\BandRequest;  // a saját FormRequest-ünk
use App\Models\Band;                // a Band Eloquent modell

class BandController extends Controller  // örökli az alap Controller-t
{
    public function index()              // GET /api/bands
    {
        return Band::all();
        // Band::all() = SELECT * FROM bands
        // Laravel automatikusan JSON-ná alakítja a visszatérési értéket
        // HTTP státusz: 200 OK (alapértelmezett)
    }

    public function store(BandRequest $request)  // POST /api/bands
    {
        // 1. Laravel automatikusan futtatja a BandRequest->rules() validációt
        //    Ha hibás adat jön → 422 Unprocessable Entity + hibaüzenetek, a kód nem fut tovább
        //    Ha helyes → $request->validated() visszaadja csak a validált mezőket

        return response()->json(Band::create($request->validated()), 201);
        // Band::create([...]) = INSERT INTO bands SET ...
        // response()->json(..., 201) = JSON válasz, HTTP 201 Created státusszal
        //   (201 = az erőforrás sikeresen létrejött, szemben a 200 OK-val ami csak "rendben")
    }

    public function show(Band $band)    // GET /api/bands/{band}
    {
        // $band paraméter: Route Model Binding
        // Laravel megnézi az URL-ben lévő {band} értéket (pl. 3)
        // Automatikusan lekéri: Band::find(3)
        // Ha nincs ilyen id → automatikusan 404 Not Found választ küld
        // Ha van → $band már a kész Band objektum

        return $band;  // JSON-ná alakítja és visszaküldi (200 OK)
    }

    public function update(BandRequest $request, Band $band)  // PUT /api/bands/{band}
    {
        // $request: validált adatok (BandRequest futott)
        // $band: route model binding által lekért Band objektum

        $band->update($request->validated());
        // UPDATE bands SET name=?, formed_year=? ... WHERE id = ?
        // Csak azokat a mezőket frissíti, amik a validated() tömbben vannak

        return $band;  // visszaküldi a módosított objektumot (200 OK)
        // Eloquent automatikusan frissíti az $band objektumot update() után
    }

    public function destroy(Band $band) // DELETE /api/bands/{band}
    {
        $band->delete();
        // DELETE FROM bands WHERE id = ?
        // A cascade miatt az összes albuma is törlődik (a migrációban beállítottuk)

        return response()->noContent();
        // HTTP 204 No Content – sikeres törlés, nincs visszaküldendő adat
        // (204-et kell visszaadni törlés után, nem 200-at)
    }

    public function albums(Band $band)  // GET /api/bands/{band}/albums
    {
        return $band->albums;
        // $band->albums = a BandModel-ben definiált hasMany kapcsolat
        // Eloquent futtat egy SELECT * FROM albums WHERE band_id = ? lekérdezést
        // Az eredményt JSON-ként küldi vissza
    }

    public function memberships(Band $band)  // GET /api/bands/{band}/memberships
    {
        return $band->memberships()->with('artist')->get();
        // $band->memberships() = a kapcsolat builder objektuma (még nem futott lekérdezés)
        // ->with('artist') = eager loading: az összes tagsághoz egyszerre tölti be az előadót
        //   Nélküle: 1 lekérdezés a tagságokért + N lekérdezés minden egyes előadóért
        //   Vele: 1 lekérdezés a tagságokért + 1 lekérdezés az összes előadóért = 2 összesen
        // ->get() = ténylegesen lefuttatja a lekérdezést
    }
}
```

### A többi Controller ugyanezzel a mintával

**`ArtistController`**: ugyanaz, plusz `instruments()` metódus (`$artist->instruments`).

**`AlbumController`**: ugyanaz, plusz `tracks()` metódus:
```php
public function tracks(Album $album)
{
    return $album->tracks()->orderBy('track_number')->get();
    // orderBy('track_number') = ORDER BY track_number ASC
    // A dalok sorszám szerint rendezve jönnek vissza
}
```

**`TrackController`**, **`InstrumentController`**: tiszta CRUD, extra metódus nélkül.

**`BandMembershipController`**: az `index()` és `show()` metódusokban `with(['band', 'artist'])` eager loading van, mert a tagság önmagában értelmetlen – mindig kell tudni, melyik zenekarban és melyik előadó:
```php
public function index()
{
    return BandMembership::with(['band', 'artist'])->get();
    // 3 lekérdezés összesen: band_memberships + bands + artists
    // Eager loading nélkül: 1 + N + N lekérdezés lenne
}

public function show(BandMembership $bandMembership)
{
    return $bandMembership->load(['band', 'artist']);
    // load() = like with(), de már meglévő objektumon (lazy eager loading)
}
```

---

## 7. Seederek – `database/seeders/`

A seeder feltölti az adatbázist adatokkal. A `php artisan db:seed` parancs futtatja őket.

### `DatabaseSeeder.php` – az orchestrátor

```php
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BandSeeder::class,          // 1. Zenekarok (nincs függőségük)
            ArtistSeeder::class,        // 2. Előadók (nincs függőségük)
            InstrumentSeeder::class,    // 3. Hangszerek (nincs függőségük)
            AlbumSeeder::class,         // 4. Albumok (kell: band_id → BandSeeder előbb)
            TrackSeeder::class,         // 5. Dalok (kell: album_id → AlbumSeeder előbb)
            BandMembershipSeeder::class,// 6. Tagságok (kell: band_id + artist_id)
            ArtistInstrumentSeeder::class, // 7. Pivot tábla (kell: artist_id + instrument_id)
        ]);
    }
}
```

A sorrend kritikus: az idegen kulcsok miatt a szülőt mindig a gyerek előtt kell létrehozni. Ha pl. az AlbumSeeder előtt futna a BandSeeder, az albumhoz nem lenne érvényes `band_id`.

### `BandSeeder.php`

```php
public function run(): void
{
    $bands = [
        ['name' => 'Metallica', 'formed_year' => 1981, ...],
        // ...
    ];

    foreach ($bands as $band) {
        Band::create($band);  // INSERT INTO bands SET name='Metallica', ...
    }
}
```

### `AlbumSeeder.php` – hogyan hivatkozik más táblára

```php
$metallica = Band::where('name', 'Metallica')->first();
// SELECT * FROM bands WHERE name = 'Metallica' LIMIT 1
// Azért keresünk névvel és nem id-vel, mert az id változhat (migrate:fresh után más lesz)

$albums = [
    ['band_id' => $metallica->id, 'title' => 'Master of Puppets', ...],
    // $metallica->id az imént lekért zenekar id-ja
];
```

### `ArtistInstrumentSeeder.php` – a pivot tábla feltöltése

```php
$map = [
    'James Hetfield' => [$guitar, $vocals],  // Hetfield: gitár + ének
    // ...
];

foreach ($map as $fullName => $instruments) {
    $artist = Artist::where('full_name', $fullName)->first();

    $artist->instruments()->attach(
        collect($instruments)->pluck('id')->toArray()
        // collect([...]) = Laravel Collection (hasznos segédosztály)
        // ->pluck('id') = csak az id mezőket szedi ki: [1, 4]
        // ->toArray() = PHP tömbbé alakítja
    );
    // attach([1, 4]) = INSERT INTO artist_instruments (artist_id, instrument_id) VALUES (?, 1), (?, 4)
    // Ez a belongsToMany kapcsolat write-oldala
}
```

---

## 8. Factoryk – `database/factories/`

A factory véletlenszerű, de valósnak tűnő adatokat generál Faker könyvtár segítségével. Teszteléshez és bemutató adatokhoz használjuk.

### `BandFactory.php`

```php
class BandFactory extends Factory
{
    public function definition(): array  // Egy sor leírása
    {
        return [
            'name' => $this->faker->unique()->words(mt_rand(1, 3), true),
            // $this->faker = a Faker generátor példány
            // ->unique() = garantálja, hogy nem generál kétszer ugyanolyan értéket
            // ->words(2, true) = 2 véletlenszerű angol szót ad vissza, stringként ("lorem ipsum")
            // mt_rand(1, 3) = 1, 2 vagy 3 szó

            'formed_year' => $this->faker->numberBetween(1950, 2023),
            // véletlenszerű egész szám 1950 és 2023 között

            'origin_country' => $this->faker->country(),
            // véletlenszerű ország neve ("Hungary", "Germany", stb.)

            'genre_primary' => $this->faker->randomElement([
                'Rock', 'Metal', 'Pop', 'Jazz', 'Electronic', ...
            ]),
            // random.választ a listából
        ];
    }
}
```

### `AlbumFactory.php` – kapcsolódó modell automatikus létrehozása

```php
'band_id' => Band::factory(),
// Ha Album::factory()->create() hívódik, és nem adunk meg band_id-t,
// automatikusan létrehoz egy véletlenszerű Band-et is,
// és annak id-ját használja → az 1:N integritás megmarad
```

### Hogyan kell használni a factory-kat?

```php
// 1 véletlenszerű zenekar létrehozása az adatbázisban:
Band::factory()->create();

// 10 véletlenszerű előadó:
Artist::factory()->count(10)->create();

// 5 zenekar, mindegyikhez 10 album:
Band::factory()
    ->count(5)
    ->hasAlbums(10)
    ->create();

// Saját értékkel felülírva:
Band::factory()->create(['name' => 'Saját Zenekar Neve']);
```

---

## 9. Frontend – `public/app.html`

A frontend egy egyszerű HTML fájl, ami JavaScript `fetch()` segítségével kommunikál az API-val. A `public/` mappában van, így a Laravel szerver közvetlenül kiszolgálja: `http://localhost:8000/app.html`.

### Az adatfolyam

```
Böngésző → fetch('/api/bands') → Laravel API → JSON válasz → DOM-ba írva
```

### Főbb JavaScript részek

```javascript
const API = '/api';   // Relatív URL, mert ugyanazon a szerveren fut (localhost:8000)

const cache = {};     // Egyszerű memória-cache
                      // Ha már lekértük /api/bands-t, nem kérdez újra

async function get(url) {
    if (!cache[url]) {
        const r = await fetch(API + url);  // HTTP GET kérés az API-ra
        cache[url] = await r.json();       // JSON-ból JavaScript objektummá alakít
    }
    return cache[url];
}
```

```javascript
// Navigáció – egyszerű "router" history tömbbel
function nav(view, id, pushHistory = true) {
    if (pushHistory && current.view) history.push({...current});
    // Ha visszalépünk, history.pop() visszaadja az előző oldalt
    // ...
}
```

```javascript
// Adatok megjelenítése (pl. zenekarok)
async function showBands() {
    const bands = await get('/bands');  // API hívás (vagy cache-ből)
    const cards = bands.map((b, i) => `
        <div class="card" onclick="nav('band', ${b.id})">
            <div class="card-title">${esc(b.name)}</div>
        </div>
    `).join('');
    // .map() = minden zenekarból HTML kártya
    // .join('') = tömb elemeit egy stringgé fűzi
    // esc() = HTML escape, biztonsági okokból (XSS védelem)
    //   pl. ha a zenekar neve "<script>alert(1)</script>", azt nem futtatja le
}
```

---

## 10. Artisan parancsok összefoglalása

| Parancs | Mit csinál |
|---|---|
| `php artisan serve` | Elindítja a fejlesztői szervert (http://localhost:8000) |
| `php artisan migrate` | Futtatja az összes még nem futtatott migrációt |
| `php artisan migrate:fresh` | Töröl mindent, újrafut minden migráció |
| `php artisan migrate:fresh --seed` | Töröl, újrafut, majd futtatja a seedereket |
| `php artisan db:seed` | Csak a seedereket futtatja (migrate nélkül) |
| `php artisan route:list` | Listázza az összes regisztrált route-ot |
| `php artisan tinker` | Interaktív PHP konzol, ahol Eloquent kódot lehet futtatni |
| `php artisan make:model ModelNeve` | Új modell osztályt generál |
| `php artisan make:migration neve` | Új migrációs fájlt generál |
| `php artisan make:controller Neve` | Új controllert generál |
| `php artisan make:request Neve` | Új FormRequest osztályt generál |
| `php artisan make:factory Neve` | Új factory fájlt generál |
| `php artisan make:seeder Neve` | Új seedert generál |

---

## 11. HTTP státuszkódok az API-ban

| Kód | Neve | Mikor használjuk |
|---|---|---|
| `200 OK` | Rendben | Sikeres GET, PUT (implicit, Laravel automatikusan) |
| `201 Created` | Létrehozva | Sikeres POST (új sor jött létre) |
| `204 No Content` | Nincs tartalom | Sikeres DELETE (nincs mit visszaküldeni) |
| `404 Not Found` | Nem található | Az id-hoz nem létezik rekord (route model binding kezeli) |
| `422 Unprocessable Entity` | Feldolgozhatatlan | A validáció hibát talált (FormRequest kezeli) |

---

## 12. Az adatbázis struktúra (ER diagram szövegesen)

```
bands
  id, name, formed_year, origin_country, genre_primary, created_at, updated_at
  └─── 1:N ──→ albums
                id, band_id, title, release_year, cover_url, total_streams, created_at, updated_at
                └─── 1:N ──→ tracks
                              id, album_id, track_number, title, duration_seconds, total_streams, created_at, updated_at

artists
  id, full_name, birth_year, birth_country, created_at, updated_at
  └─── N:N (artist_instruments) ──→ instruments
                                     id, name, created_at, updated_at

bands ←── N:N (band_memberships) ──→ artists
           id, band_id, artist_id, role, active_period, start_date, end_date, created_at, updated_at
```

A `band_memberships` tábla különleges: ez ugyan N:N pivot, de van saját `id`-ja és extra mezői (`role`, `start_date`, stb.), ezért külön Eloquent modellel rendelkezik (`BandMembership`). Az `artist_instruments` ezzel szemben egy "tiszta" pivot – csak a két idegen kulcs, extra adatok nélkül, ezért nincs saját modellje.

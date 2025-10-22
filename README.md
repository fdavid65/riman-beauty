# Riman Beauty & Body - Egyedi WordPress Sablon

Ez a dokumentum a Riman Beauty & Body számára készült egyedi WordPress sablon telepítési és használati útmutatóját tartalmazza, kifejezetten a **Local by Flywheel** fejlesztői környezetre optimalizálva.

A sablon Bootstrap 5 alapokon nyugszik, és működése nagymértékben az Advanced Custom Fields (ACF) bővítményre épül.

## Előfeltételek

Mielőtt elkezdenéd, győződj meg róla, hogy a következő szoftverek telepítve vannak a gépeden:
1.  **Local by Flywheel:** [https://localwp.com/](https://localwp.com/)
2.  **A sablon fájljai:** Rendelkezned kell a `riman-beauty` nevű mappával, ami a sablon összes fájlját tartalmazza.

## Telepítés lépésről lépésre

Kövesd az alábbi lépéseket a sablon sikeres telepítéséhez és beüzemeléséhez.

### 1. Hozz létre egy új weboldalt a Local-ban

1.  Nyisd meg a Local alkalmazást.
2.  Kattints a bal alsó sarokban lévő `+` ("Add Local Site") gombra.
3.  Válaszd a "Create a new site" opciót, majd kattints a "Continue" gombra.
4.  Adj egy nevet a weboldalnak (pl. `riman-beauty-local`), majd kattints a "Continue" gombra.
5.  A "Preferred" beállítások általában megfelelőek. Kattints a "Continue" gombra.
6.  Adj meg egy WordPress felhasználónevet és jelszót, majd kattints az "Add Site" gombra. A Local létrehozza a WordPress telepítést.

### 2. Nyisd meg a sablonok mappáját

Miután a weboldal létrejött, a Local felületén:
1.  Válaszd ki az imént létrehozott oldalt a bal oldali listából.
2.  A weboldal neve alatt látsz egy elérési útvonalat. Kattints a mellette lévő kis nyíl (`>` vagy "Go to site folder") ikonra.
3.  A fájlkezelődben megnyílik a weboldalad gyökérmappája. Navigálj innen a következő almappába: `app/public/wp-content/themes/`.

   *Ez a `themes` mappa az a célmappa, ahova a sablont telepíteni kell.*

### 3. Telepítsd a sablont (Válassz egyet az alábbi módszerek közül)

#### A) Módszer: Letöltött ZIP fájl használata

Ha a sablont egy `.zip` fájlként kaptad meg:
1.  Csomagold ki a letöltött ZIP fájlt. A kitömörített mappa neve `riman-beauty` kell, hogy legyen.
2.  Másold be a teljes `riman-beauty` mappát a **2. lépésben megnyitott `themes` mappába**.

#### B) Módszer: Git klónozás (fejlesztőknek)

Ha hozzáférésed van a projekt Git repository-jához:
1.  Nyiss egy terminált vagy parancssort.
2.  Navigálj a terminálban a **2. lépésben megnyitott `themes` mappába**. A parancs valahogy így fog kinézni:
    ```bash
    cd "ELÉRÉSI/ÚTVONAL/riman-beauty-local/app/public/wp-content/themes"
    ```
3.  Klónozd a repository-t a következő paranccsal (cseréld le a `repository-url`-t a valódi URL-re):
    ```bash
    git clone [repository-url] riman-beauty
    ```
    *Fontos:* A `riman-beauty` a parancs végén biztosítja, hogy a mappa neve helyes legyen, még ha a repository neve más is lenne.

### 4. Aktiváld a sablont

1.  A Local felületén kattints a "WP Admin" gombra a weboldalad admin felületének megnyitásához.
2.  Jelentkezz be a korábban megadott WordPress felhasználónévvel és jelszóval.
3.  A bal oldali menüben navigálj a `Megjelenés` -> `Sablonok` (`Appearance` -> `Themes`) menüpontra.
4.  Keresd meg a "Riman Beauty" sablont, és kattints az "Aktiválás" ("Activate") gombra.

## Szükséges Bővítmények

A sablon működéséhez elengedhetetlen az **Advanced Custom Fields (ACF)** bővítmény. A többnyelvűséghez pedig a **Polylang** szükséges.

1.  **Telepítés:** A sablon aktiválása után egy **figyelmeztető üzenet** fog megjelenni a vezérlőpult tetején, ami jelzi az ACF bővítmény hiányát.
2.  Kattints a figyelmeztetésben található "telepítsd és aktiváld" linkre. Ez automatikusan elvisz az ACF bővítmény telepítő oldalára. Telepítsd és aktiváld az **ingyenes** verziót.
3.  Navigálj a `Bővítmények` -> `Új hozzáadása` menüponthoz, keresd meg a **Polylang** bővítményt, majd telepítsd és aktiváld.

## Kezdeti Beállítások (Nagyon Fontos!)

A sablon aktiválása és a bővítmények telepítése után van néhány fontos lépés a megfelelő működéshez.

### 1. Polylang beállítása
1.  A Polylang aktiválása után kövesd a beállítási varázslót.
2.  Add hozzá a nyelveket (pl. Magyar, English).
3.  A varázsló végén hagyd bekapcsolva a tartalomfordítást.

### 2. Menük beállítása
1.  Navigálj a `Megjelenés` -> `Menük` (`Appearance` -> `Menus`) oldalra.
2.  Minden nyelvhez hozz létre két menüt:
    *   Egyet a **főmenünek** (pl. "Főmenü HU", "Primary Menu EN").
    *   Egyet a **lábléc menünek** (pl. "Lábléc HU", "Footer EN").
3.  A "Menü helye" ("Menu Settings") résznél, az adott nyelv fülén, rendeld a megfelelő menüket a "Primary Menu" és "Footer Sitemap" pozíciókhoz.

### 3. Főoldal beállítása
1.  Hozz létre egy új oldalt "Főoldal" néven (vagy "Homepage" angolul). Fordítsd le az oldalt a Polylang segítségével.
2.  Navigálj a `Beállítások` -> `Olvasás` (`Settings` -> `Reading`) menüpontra.
3.  A "A honlap főoldala" ("Your homepage displays") résznél válaszd az "Egy statikus oldal" ("A static page") opciót.
4.  A "Honlap" legördülő menüből válaszd ki az imént létrehozott főoldalt.

### 4. Közvetlen hivatkozások frissítése (Elengedhetetlen!)
Ez a lépés biztosítja, hogy az egyedi tartalomtípusok (Termékek, Csomagok) URL-jei helyesen működjenek.
1.  Navigálj a `Beállítások` -> `Közvetlen hivatkozások` (`Settings` -> `Permalinks`) menüpontra.
2.  **Ne változtass semmin, csak egyszerűen kattints a "Változtatások mentése" ("Save Changes") gombra.**
3.  Ezt a lépést minden alkalommal érdemes megismételni, ha új tartalomtípust vagy rewrite rule-t adsz a sablonhoz.

## A sablon használata

### Termékek kezelése
-   A bal oldali menüben található "Products" menüpont alatt tudsz új termékeket felvinni és a meglévőket szerkeszteni.
-   Minden terméknél megtalálod a "Termék Adatok" mezőcsoportot, ahol beállíthatod a termék alcímét, méretét, leírását, és hogy kiemelt termék legyen-e.
-   Ne felejtsd el lefordítani a termékeket a Polylang segítségével!

### Csomagok kezelése
-   A bal oldali "Csomagok" menüpont alatt tudod kezelni a termékcsomagokat.
-   A "Csomag Adatok" mezőcsoportban tudod megadni az árat, pontértéket, és a `Relationship` mező segítségével hozzárendelni a csomaghoz tartozó termékeket.

### Főoldal tartalmának szerkesztése
-   A `Beállítások` -> `Olvasás` menüpontban beállított főoldal szerkesztő nézetében találod a "Főoldali Szekciók Tartalma" mezőcsoportot. Itt tudod módosítani a Hero szekció szövegeit, képeit és a parallax szekció tartalmát. Minden nyelvi verziónál külön kell ezeket beállítani.

---
**Készítette:** Farkas Dávid ([fdavid.hu](https://fdavid.hu))
**Verzió:** 1.1
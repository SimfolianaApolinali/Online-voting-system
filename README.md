# Online Voting System

Huu ni mfumo rahisi wa kupiga kura mtandaoni uliotengenezwa kwa PHP na MySQL. Mfumo unaruhusu msimamizi kuongeza wagombea, kuthibitisha wapiga kura, na kuona takwimu za kura. Mpiga kura aliyethibitishwa anaweza kuingia, kuchagua mgombea, na kupiga kura mara moja tu.

## Mahitaji

- PHP
- MySQL au MariaDB
- XAMPP, WAMP, Laragon, au server nyingine inayoweza kuendesha PHP na MySQL
- Browser kama Chrome, Edge, au Firefox

## Jinsi ya Ku-install

1. Weka folder la mradi ndani ya folder la server yako.

   Mfano kwa XAMPP:

   ```text
   C:\xampp\htdocs\online voting system
   ```

2. Washa huduma hizi kwenye XAMPP/WAMP:

   - Apache
   - MySQL

3. Fungua phpMyAdmin kwenye browser:

   ```text
   http://localhost/phpmyadmin
   ```

4. Import database kwa kutumia faili:

   ```text
   create_voting_db.sql
   ```

   Faili hili litatengeneza database inayoitwa:

   ```text
   online_voting_system
   ```

5. Hakikisha taarifa za connection kwenye `db.php` zinaendana na server yako:

   ```php
   $host = "localhost";
   $user = "root";
   $password = "";
   $database = "online_voting_system";
   ```

6. Fungua mfumo kwenye browser:

   ```text
   http://localhost/online voting system/
   ```

   Kama browser inahitaji nafasi zibadilishwe, tumia:

   ```text
   http://localhost/online%20voting%20system/
   ```

## Kurasa Muhimu

- `index.php` - Huelekeza mtumiaji kwenda ukurasa mkuu.
- `voting_home.php` - Ukurasa wa mwanzo wa mfumo.
- `voter_login.php` - Login ya mpiga kura.
- `vote.php` - Ukurasa wa kuchagua na kupiga kura.
- `results.php` - Ukurasa wa kuona matokeo ya kura.
- `admin_voting.php` - Ukurasa wa admin kusimamia wagombea na wapiga kura.
- `logout.php` - Hutoka kwenye session ya admin au voter.
- `db.php` - Connection ya database.
- `create_voting_db.sql` - Hutengeneza database, tables, admin user, na sample data.
- `voting_schema.sql` - Schema ya tables bila sample data zote.

## Admin Login

Baada ya ku-import `create_voting_db.sql`, unaweza kuingia kama admin kwa kutumia:

```text
Username: admin
Password: admin123
```

Admin anaweza:

- Kuongeza mgombea.
- Kufuta mgombea.
- Kuthibitisha wapiga kura.
- Kuona idadi ya wapiga kura na kura zilizopigwa.
- Kufungua ukurasa wa matokeo.

## Mtiririko wa Mpiga Kura

1. Mpiga kura anaingia kupitia `voter_login.php`.
2. Mfumo hukagua kama akaunti yake imethibitishwa.
3. Kama amethibitishwa, anaelekezwa kwenye `vote.php`.
4. Mpiga kura huchagua mgombea mmoja.
5. Baada ya kupiga kura, mfumo humzuia kupiga kura tena.
6. Mpiga kura anaweza kwenda `results.php` kuona matokeo.

## Database Tables

### `voters`

Hifadhi taarifa za wapiga kura:

- jina kamili
- national ID
- email
- password
- hali ya kuthibitishwa
- hali ya kupiga kura

### `candidates`

Hifadhi taarifa za wagombea:

- jina
- chama
- manifesto au maelezo
- idadi ya kura

### `votes`

Hifadhi kura zilizopigwa:

- mpiga kura
- mgombea
- muda wa kupiga kura

### `admin_users`

Hifadhi taarifa za admin wa mfumo.

## Angalizo Muhimu

- Ukurasa wa `voting_home.php` una link ya `voter_register.php`, lakini faili `voter_register.php` halipo kwenye folder hili kwa sasa. Ili usajili wa wapiga kura ufanye kazi, faili hilo linahitaji kuongezwa.
- Sample voters waliopo kwenye `create_voting_db.sql` wamewekewa password kwa `SHA2`, lakini `voter_login.php` inatumia `password_verify()`. Hivyo sample voters huenda wasiingie mpaka password zao ziwekwe kwa mfumo wa `password_hash()`, au login ibadilishwe kutumia njia ile ile ya kuhifadhi password.

## Matengenezo ya Haraka

Kama mfumo hauunganishi database:

- Hakikisha MySQL imewashwa.
- Hakikisha database `online_voting_system` ipo.
- Hakikisha username na password kwenye `db.php` ni sahihi.

Kama ukurasa haupatikani:

- Hakikisha folder lipo ndani ya `htdocs` au folder sahihi la server.
- Hakikisha Apache imewashwa.
- Jaribu kutumia `online%20voting%20system` kwenye URL kama jina la folder lina nafasi.

## Muhtasari

Mradi huu ni msingi mzuri wa kujifunza PHP, MySQL, sessions, login, admin management, na mfumo wa kupiga kura. Unaweza kuuendeleza kwa kuongeza ukurasa wa usajili, kuboresha usalama wa password, na kuongeza dashboard kamili ya admin.

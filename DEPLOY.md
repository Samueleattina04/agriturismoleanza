# Guida al Deploy — Agriturismo Leanza La Baita

## Hosting gratuiti consigliati

| Hosting | Piano gratuito | MySQL | Note |
|---------|---------------|-------|------|
| **InfinityFree** | ✅ Illimitato | ✅ MySQL | Ideale, cPanel classico |
| **000webhost** | ✅ | ✅ MySQL | Semplice da usare |
| **Railway** | ✅ $5 crediti/mese | ✅ MySQL | Più tecnico, ottimo |
| **Render** | ✅ (si spegne inattivo) | ✅ | Ottimo per demo |

> **Consiglio**: Per presentare il sito all'agriturismo usa **InfinityFree** o **000webhost** — hosting PHP classico, zero configurazione, dominio gratuito incluso (es. `leanzalabaita.infinityfreeapp.com`).

---

## Deploy su InfinityFree / 000webhost (hosting cPanel)

### 1. Crea l'account
- Vai su [infinityfree.com](https://infinityfree.net) → registrati gratuitamente
- Crea un nuovo hosting → prendi nota di host MySQL, username, password

### 2. Prepara i file
```bash
# Sul tuo PC, nella cartella del progetto
composer install --optimize-autoloader --no-dev
cp .env.production.example .env
# Modifica .env con i dati reali (DB, mail, APP_URL)
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Carica i file
- Via **File Manager** nel cPanel oppure via **FTP** (FileZilla)
- Carica **tutto il progetto** nella cartella `htdocs/` o `public_html/`
- Poi sposta il contenuto di `public/` nella root `public_html/`
- Modifica `public_html/index.php`: cambia i path relativi in assoluti

**Alternativa più semplice** — modifica `index.php` per puntare alla cartella corretta:
```php
// public_html/index.php — cambia questi due require:
require __DIR__.'/../agriturismoleanza/vendor/autoload.php';
$app = require_once __DIR__.'/../agriturismoleanza/bootstrap/app.php';
```

### 4. Crea il database MySQL
- cPanel → MySQL Databases → crea DB e utente
- Copia host, db name, user, password nel `.env`
- Via phpMyAdmin oppure SSH: `php artisan migrate --force`

### 5. Configura il `.env`
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tuodominio.infinityfreeapp.com
DB_CONNECTION=mysql
DB_HOST=sql_host_dal_cpanel
DB_DATABASE=nome_db
DB_USERNAME=utente_db
DB_PASSWORD=password_db
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=leanzaturismorurale@gmail.com
MAIL_PASSWORD=app_password_gmail
```

### 6. Permessi cartelle
```bash
chmod -R 775 storage bootstrap/cache
```

---

## Deploy su Railway (più professionale)

```bash
# Installa Railway CLI
npm install -g @railway/cli

# Login
railway login

# Crea progetto
railway init

# Aggiungi MySQL
railway add mysql

# Deploy
railway up

# Variabili d'ambiente (dal dashboard Railway)
# Imposta tutte le variabili del .env.production.example
```

---

## Checklist pre-pubblicazione

- [ ] `APP_DEBUG=false` nel `.env`
- [ ] `APP_ENV=production`
- [ ] Chiave app generata (`php artisan key:generate`)
- [ ] Database migrato (`php artisan migrate --force`)
- [ ] Cache ottimizzata (`php artisan optimize`)
- [ ] MAIL_PASSWORD configurata (App Password Gmail)
- [ ] Decommentare la riga HTTPS redirect in `public/.htaccess`
- [ ] Aggiornare `Sitemap:` in `public/robots.txt` con l'URL reale
- [ ] Testare il form contatti
- [ ] Testare su mobile

---

## Configurazione Gmail per le email

1. Account Google → **Sicurezza** → attiva **Verifica in 2 passaggi**
2. Cerca **"Password per le app"** → crea nuova voce → copia il codice 16 caratteri
3. Incolla in `.env` come `MAIL_PASSWORD=xxxx xxxx xxxx xxxx`

---

## Comandi utili in produzione

```bash
php artisan optimize          # cache config + route + view
php artisan optimize:clear    # pulisce tutte le cache
php artisan migrate --force   # esegui migrazioni in produzione
php artisan queue:work        # se usi code (non necessario ora)
```

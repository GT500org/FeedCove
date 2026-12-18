# FeedCove

Version 1.0.9

FeedCove is a web page you open in a browser to read news and blog posts from many sites in one place. Instead of visiting each site, you subscribe to its feed. A feed is a file the site publishes so a reader like FeedCove can collect new posts automatically. FeedCove understands the three common kinds of feed: RSS, Atom, and JSON Feed.

FeedCove is meant to run on a server you control. More than one person can have an account. Each person has their own subscriptions, folders, stars, and reading history. An administrator looks after accounts and the site settings.

The reading screen is three columns: the library, the list of stories, and the article. The design of that screen was inspired by Papr.

![The reading screen, with the library, the story list, and an article open.](docs/reading.png)

![Appearance settings, with the built-in themes and custom colors.](docs/appearance.png)

## Features

- Subscribe to RSS, Atom, and JSON feeds.
- Put feeds in folders, and drag feeds and folders to reorder them or move a feed into a folder.
- Import and export subscriptions as OPML, the file format other feed readers use when you move a library.
- Mark stories read or unread, star them, or save them for later.
- Search titles and article text, and save a search so you can open it again like a folder.
- Four ways to look at stories beside the article, plus one that changes the page: a normal list, a compact list with a shorter article, cards with a plain article page, and a magazine layout with large serif type. Inline hides the article column and opens the story underneath the item you click. Click that same item again to close it. If you have scrolled down the story, a “Top of story” button brings the item back so you can close it.
- Smart views with counts: All, Unread, Starred, Read later, and Trash. Counts also show on folders, feeds, and tags.
- Color-coded tags you can put on stories by hand.
- Rules that run when a new story arrives. A rule can add a tag, star the story, save it for later, mark it read, move it to the trash, send you a notice inside FeedCove, or forward it by email. A rule can also skip the story entirely. Rules and filters can be downloaded together as one JSON file and imported into another FeedCove site. There is no shared file format for rules and filters, so the file is only for FeedCove.
- Content filters that keep or throw away stories based on words in the title, the author, the feed, or the text. A filter can also look at the language of the story.
- Rules and filters start with simple “contains this word” matching. You can turn on regular expressions when you need a more exact pattern. A regular expression is a small pattern language, not a plain sentence, so leave it off unless you already know how to write one.
- When a feed only includes a short summary, FeedCove can try to fetch the full article from the website and clean it for reading.
- Keyboard shortcuts for reading without the mouse.
- A layout that works on a desktop and on a phone.
- Duplicate detection, so the same story shared by more than one feed can be flagged or skipped.
- A way to follow a site that has no feed, by telling FeedCove which part of the page is the article list. You point at it with a CSS selector or an XPath expression. Those are ways of naming a piece of a web page. If that sounds unfamiliar, stick to real feeds.
- Audio playback for podcast episodes that include a sound file.
- Video playback, including YouTube videos and X posts from a FixupX or FxTwitter feed. X videos can be loaded through FeedCove so the player is allowed to fetch them. An administrator can turn that off under Administration, which keeps those video files off your server. The browser then tries to load the video itself.
- Each feed has its own button to check for new stories, and a button to mark every story in that feed as read. The same mark-all action is on the story list while that feed is open.
- Feeds show the site’s favicon next to the name, taken from the feed when it includes one, otherwise the site’s `/favicon.ico`. If that picture is missing, a letter is used instead.
- When you add a feed, leave the name blank and FeedCove uses the feed’s own title after the first download. The add dialog also has a button that fills the name in before you subscribe. If the address is empty, or the feed has no title, FeedCove tells you why.
- A recycle bin. Deleted stories and removed feeds sit in Trash, under Saved views in the library. Trash starts collapsed. Open it to restore one item, permanently delete one item, or empty the trash. Settings also has a separate button that permanently deletes every feed and folder, and the stories that came from them, but only after a second warning where you type DELETE. Your account, rules, filters, and tags are left in place.
- Seven built-in color themes: Harbor, Slate, Midnight, Abyss, Crimson, Iris, and Dusk. They use blues, grays, black, red, and blue-purple. There is no yellow or orange theme. There is also a custom theme: copy one of those as a starting point, then set your own colors. The custom colors are saved on your account.
- A first-run setup page, notices inside the app, and a scheduled update job so feeds refresh even when nobody has the page open.
- Optional public registration. The administrator can turn it off so only people they invite can join.
- The administrator can create an account and have FeedCove email a random password. If email is not working on the server, the password is shown on screen once so it is not lost.
- Each person can edit their own name, email, password, theme, and reading preferences. An administrator can set another person’s password by typing one, or make a random password and email it. If email is not working, the random password is shown on screen once so it is not lost.
- A default “how often to check feeds” setting for the whole site, plus a different interval on any single feed. While the site is open, FeedCove checks feeds on that schedule by itself. A new subscription is downloaded as soon as you add it. A separate schedule is only needed when nobody has the site open.
- A limit on how many stories to keep. The site has one default (40 until you change it). Any feed can use a different number, or no limit. Starred stories and ones saved for later are kept even when they are older than the limit. Unsubscribing and subscribing again starts that feed over, so stories already in the current feed file are loaded again.
- You can drag the dividers between the library, the story list, and the article. The list starts wider than the library, and all three columns grow when the window does. The widths are remembered in that browser.
- Pasting a YouTube channel address (a `/channel/…`, `/@name`, `/c/…`, or `/user/…` link) makes FeedCove look up that channel’s feed and subscribe to the feed address instead. If the channel page does not reveal a feed within 10 seconds, FeedCove says so and does not save a broken subscription.

## Requirements

You need all of the following before FeedCove will run.

- A computer that can stay on and reach the internet, so it can download new stories. This can be a home server or a rented web host.
- PHP 8.0 or any newer PHP 8 version. PHP is the programming language FeedCove is written in. The host must be allowed to run PHP for your site.
- These PHP pieces, which hosts often call extensions. Ask the host if you are not sure they are already on:
  - `pdo` and `pdo_sqlite` if you use the simple one-file database. This is the easiest choice.
  - `pdo_mysql` if you use MySQL or MariaDB.
  - `pdo_pgsql` if you use PostgreSQL.
  - `pdo_sqlsrv` (the Microsoft SQL Server driver) if you use Microsoft SQL Server. Many hosts do not include this. You only need it for that one database.
  - `curl`, so FeedCove can download feeds.
  - `dom`, `simplexml`, and `libxml`, so FeedCove can read feed files and web pages.
  - `mbstring`, so FeedCove can handle titles that use letters outside basic English.
  - `openssl`, so FeedCove can download feeds that use `https://`.
  - `json`, `session`, and `filter`, which ship with PHP itself.
- A web server in front of PHP. The two this guide covers are NGINX and Apache. You only need one of them.
- Permission for PHP to create and write a file called `config.php` in the FeedCove folder, and to create and write files inside the `data` folder. That is where the database file and a small lock file live when you choose SQLite.
- Optional: a working mail setup on the server (often a program called sendmail or Postfix) if you want password emails and forwarded stories to actually arrive. FeedCove asks PHP to send mail. It does not include its own mail server. If mail is not set up, FeedCove still shows a new random password on screen.

You do not need Node.js, Composer, or a separate build step. There is nothing to compile.

## Installation

These steps assume you can copy files onto the server and point a website at a folder. If a hosting company does that for you, the same ideas apply: the website address must open the `public` folder, not the folder above it.

1. Download FeedCove and unpack it so you have one folder. Inside it you should see `public`, `src`, `bin`, `data`, and `deploy`.
2. Put that folder somewhere on the server that is **not** already published on the web. For example, `/var/www/feedcove`. The pages people visit must come only from the `public` folder inside it. The folders next to `public` hold the program and, if you use SQLite, the database. Those must not be downloadable.
3. Make sure the user that runs PHP can write in the FeedCove folder (so setup can create `config.php`) and in `data` (so it can create the database). On a typical Linux server that user is often `www-data` or `nginx`.
4. Set up NGINX or Apache using the section below, then open the site in a browser.
5. The first page is the setup wizard. Pick a database, then create the administrator account. That first account is the only one that can manage other people.
6. Sign in, click the plus button, and paste a feed address. You can also import an OPML file from Settings if you are moving from another reader.
7. A schedule is optional. FeedCove checks feeds while the site is open. Add one from “Keeping feeds up to date” only if you want updates while nobody is reading.

If you only want to try FeedCove on the same computer you are sitting at, before you set up a real web server, you can start PHP’s tiny built-in server from the FeedCove folder:

```bash
php -S 127.0.0.1:8080 -t public public/router.php
```

Then open `http://127.0.0.1:8080` in a browser. This is fine for a private test. Do not use it as the way other people reach your site. It is slow under more than one visitor, and it does not add HTTPS (the padlock) by itself.

There is an environment switch named `COVE_PREVIEW`. It is only for the demonstration copy of FeedCove. Do not turn it on for a real site. It installs a sample library and signs the visitor in as a demo administrator.

## HTTP servers

The web server’s job is to hand every address under your site to `public/index.php`, except for real files that already exist (the stylesheet, the script, and the sample pictures). FeedCove then decides what to show.

Replace the example paths and domain name with your own. The important part is that the site root is the `public` folder.

### NGINX

NGINX does not run PHP by itself. It talks to a helper called PHP-FPM. The socket path below (`/run/php/php8.4-fpm.sock`) is a common one on Debian and Ubuntu with PHP 8.4. If your host uses a different version, the number in that path changes. A file you can copy is also in `deploy/nginx.conf.example`.

```nginx
server {
    listen 80;
    server_name reader.example.com;

    # Only this folder is on the web.
    root /var/www/feedcove/public;
    index index.php;

    client_max_body_size 8m;
    client_body_buffer_size 1m;

    # Private folders and the config file. A second lock if the root line is wrong.
    location ^~ /src/ { deny all; }
    location ^~ /bin/ { deny all; }
    location ^~ /data/ { deny all; }
    location ^~ /deploy/ { deny all; }
    location = /config.php { deny all; }
    location = /config.example.php { deny all; }

    # Never download a database, a log, a backup, or a key.
    location ~* \.(sqlite|sqlite3|db|log|sql|bak|ini|env|lock|pem|key)$ { deny all; }

    location ~ /\.(?!well-known) { deny all; }

    location / {
        try_files $uri $uri/ @feedcove;
    }

    # Pages that are not real files, including /api/opml, land here.
    # A named location keeps the original address and the request body.
    location @feedcove {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root/index.php;
        fastcgi_param SCRIPT_NAME /index.php;
        fastcgi_intercept_errors off;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }

    location = /index.php {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root/index.php;
        fastcgi_param SCRIPT_NAME /index.php;
        fastcgi_intercept_errors off;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }

    # Run only the front controller. Any other PHP file is refused.
    location ~ \.php$ { deny all; }
}
```

After you save that file, test it with `nginx -t` and reload NGINX. Point the domain at this server, then open it.

The `root` line is what keeps the private files off the web. It must be `/var/www/feedcove/public`, not `/var/www/feedcove`. The folder next to `public` holds `config.php` (the database password), `data` (the database file and logs), and `src` and `bin` (the program). Visitors should not be able to download any of those.

The lines that say `deny all` are a second lock, and you should leave them in. They refuse those folders and `config.php` even if the root is pointed one level too high. They also refuse a database file, a log, a backup, or a key if one is ever copied into `public`. Only `index.php` is allowed to run as PHP. A request for any other `.php` file is refused, so an uploaded file cannot be run as a program. FeedCove does not save uploads into the site. It reads an OPML file or a rules file in memory and then discards it.

A subscription file is sent in small pieces, the same kind of request as the other buttons. The old upload was one larger request. With the previous NGINX example, NGINX answered 500 itself while handing that request to PHP, so PHP never got to send a reason. Turning off `fastcgi_intercept_errors` does not change an error NGINX creates on its own. The sample config above uses a named location so the request body reaches PHP. If an import still fails, the red message is the sentence PHP returned, including a database error when that is the cause.

Use HTTPS in front of this if anyone will sign in from the public internet. HTTPS is the encrypted version of the site, the one whose address starts with `https://`. Certbot is a common free way to turn the snippet above into an HTTPS site. FeedCove’s login cookie is marked so browsers do not send it from other sites, but a site without the padlock still lets anyone on the network read passwords.

### Apache

Apache can use the `.htaccess` file that already sits in `public`. That file sends unknown addresses to `index.php`. You still have to tell Apache that the site lives in `public`, and that it is allowed to read `.htaccess`.

A short example is in `deploy/apache.conf.example`. The usual shape is:

```apache
<VirtualHost *:80>
    ServerName reader.example.com
    DocumentRoot /var/www/feedcove/public

    <Directory /var/www/feedcove>
        Require all denied
    </Directory>

    <Directory /var/www/feedcove/public>
        AllowOverride All
        Require all granted
        DirectoryIndex index.php
        Options -Indexes
        <FilesMatch "\.(sqlite|sqlite3|db|log|sql|bak|ini|env|lock|pem|key)$">
            Require all denied
        </FilesMatch>
    </Directory>
</VirtualHost>
```

You need PHP wired into Apache (`mod_php`, or PHP-FPM through `proxy_fcgi`) and `AllowOverride All` so the rewrite rules in `public/.htaccess` run. `mod_rewrite` has to be switched on. If pretty addresses do not work and you only see the raw front page for every link, the rewrite module or `AllowOverride` is the first thing to check. The API calls all go to `/api/...` on the same site, so once the front page loads and can sign in, rewrites are working.

The same warning as NGINX applies. `DocumentRoot` must be the `public` folder. The `<Directory /var/www/feedcove>` block with `Require all denied` is the second lock: it refuses `config.php`, `data`, `src`, and `bin` if they ever sit under the web root. `public/.htaccess` also refuses `router.php` and any database or log file that lands in `public`.

## Database

FeedCove stores accounts, subscriptions, and stories in a database. During setup you pick one. You can use any of these:

| Choice in the setup page | What it really is | When to pick it |
| --- | --- | --- |
| SQLite | One file, `data/feedcove.sqlite` | You, or a handful of people, on a single server. Nothing else to install. |
| MySQL / MariaDB | A separate database server | A busier site, or a host that already gives you MySQL. MariaDB uses this same choice. |
| PostgreSQL | A separate database server | You already run PostgreSQL. |
| SQL Server | Microsoft SQL Server | You already run SQL Server and PHP has the `sqlsrv` driver. |

Create the empty database yourself before setup if you are not using SQLite. FeedCove creates the tables. It does not create the MySQL, PostgreSQL, or SQL Server database for you. The database user needs permission to create tables and indexes in that database.

The connection details are saved in `config.php` next to the `public` folder. That file is created by the setup page. Do not commit it to a public place if it contains a password. A sample with the blanks left empty is `config.example.php`.

### SQLite and more than one person at once

SQLite is a single file. Two people saving at the exact same moment can bump into each other. FeedCove turns on the settings that make this as safe as SQLite allows:

- WAL mode (write-ahead logging), so someone reading the page does not have to wait for someone else who is saving.
- A busy wait of 8 seconds, so a save retries instead of failing the instant the file is busy.
- Immediate write transactions, which reserve the file at the start of a save and avoid a common kind of lock tangle.
- A few automatic retries when SQLite says the file is locked.

That is the right setup for a family or a small group. If dozens of people will use FeedCove at the same time, or you already have MySQL, MariaDB, PostgreSQL, or SQL Server, pick that instead. Those servers are built for many writers at once.

Back up the SQLite file while the site is quiet, or use SQLite’s own `.backup` command. Copying the file during a write can save a half-written copy. With WAL there may also be `feedcove.sqlite-wal` and `feedcove.sqlite-shm` beside the main file. They belong with it.

## Keeping feeds up to date

FeedCove checks feeds while you have it open. Each feed uses its own interval, or the site-wide default (60 minutes until you change it in Settings). Adding a feed downloads its current stories immediately, and later checks follow that interval. You do not need a schedule for ordinary reading. Add one only if you want new stories collected while nobody has the site open, for example so a rule can email you overnight. You only need one of the two below. Every 15 minutes is a good pace.

The exact lines, with your secret key already filled in, are on the Administration page inside Settings. What follows is the same idea, so you can read it before you sign in.

### Option 1. A command on the server

Use this when the schedule runs on the same computer that stores the FeedCove files.

1. Find the FeedCove folder. It is the one that contains `bin`, `src`, and `config.php`. In the examples below that folder is `/var/www/feedcove`. Use your real path instead.
2. Try the command once. It should print how many feeds it updated:

   ```bash
   php /var/www/feedcove/bin/cron.php
   ```

   The account that runs it must be allowed to read `config.php` and to write the database in `data`.

3. Schedule it. On Linux, run `crontab -e` and add this line. The five time fields mean “every 15 minutes, every hour, every day, every month, every weekday.”

   ```bash
   */15 * * * * php /var/www/feedcove/bin/cron.php
   ```

### Option 2. A private web address

Use this when a schedule can open a web address but cannot run PHP. After setup, Settings → Administration shows the full address, with the key already in it. It looks like this:

```text
https://reader.example.com/cron?key=your-secret-key
```

The key is a password. Anyone who has the address can make your server download feeds. Do not put it on a public page. You can make a new key on that same settings page. The old address stops working as soon as you do, so update the schedule with the new one.

Try it once:

```bash
curl -fsS "https://reader.example.com/cron?key=your-secret-key"
```

A Linux schedule that opens it every 15 minutes:

```bash
*/15 * * * * curl -fsS "https://reader.example.com/cron?key=your-secret-key"
```

On the Administration page, use the Copy address button so you do not have to retype the key.

Each click of the refresh button in the reader only checks a few feeds. The scheduled job checks more of them.

You can set how old a feed should be before it is checked again. There is one default for the whole site, and each feed can override it (15 minutes, hourly, daily, and so on).

## Email

FeedCove uses PHP’s built-in `mail()` function. That only works if the server already knows how to send mail. Set the “From” address in Settings to something the mail system will accept, often an address at your own domain.

Two features need mail:

- An administrator creates a person and asks FeedCove to email them a random password.
- A rule forwards a matching story by email.

If sending fails, FeedCove does not pretend it worked. For a new account, the password is shown on screen that one time. For a forward rule, a notice is left in the bell menu. Write the password down before you close the window. FeedCove does not store it in a way you can look up later. It only stores a scrambled form used to check the password at sign-in.

## Themes and shortcuts

The theme you pick is saved on your account and also remembered in the browser so the page does not flash the wrong colors. Built-in themes are Harbor (light blue, the default), Slate (gray), Midnight (dark blue), Abyss (black), Crimson (red), Iris (blue-purple), and Dusk (dark blue-purple). Custom lets you copy one of those and then change the page, the window, the text, the accent, and the other colors yourself.

On a computer, these keys work when you are not typing in a box:

| Key | What it does |
| --- | --- |
| J or Down | Next story |
| K or Up | Previous story |
| S | Star or unstar |
| L | Read later |
| M | Mark read or unread |
| T | Move to trash |
| R | Update the feed you are reading |
| / | Jump to search |
| ? | Show this list |
| Esc | Close a panel |

On a phone, the library, the story list, and the article each take the whole screen. Use the top bar to move between them.

## Accounts and privacy

Passwords are stored with PHP’s password hashing. They are not kept as plain text. The sign-in cookie is `HttpOnly`, so a script on the page cannot read it, and it is limited to this site.

FeedCove downloads feeds from the internet. By default it refuses addresses that point at your own network (such as `192.168.x.x` or `localhost`). That is to stop a subscribed link from being used to poke at machines that are not on the public internet. An administrator can allow private addresses in Settings if you really mean to follow a feed inside your own network. FeedCove still refuses the cloud metadata address (`169.254.169.254`) and similar link-local addresses.

Article HTML is cleaned before it is shown. Scripts from a feed are removed. Embedded frames are only kept when they are YouTube or Vimeo.

An imported OPML file, and the rules and filters file, are read in memory and not saved in the FeedCove folder. PHP may hold the upload in its own temporary directory until the request ends, then delete it. FeedCove never copies that file into place. FeedCove refuses a file that is too large, that is not the text it expects, or that tries to pull in another file from inside the upload. A subscription address in an OPML file has to be a normal `http` or `https` link. Anything else, such as a link that points at a file on the server, is skipped.

Registration can be turned off. Leave it off unless you want strangers to create accounts.

## Updating and moving

There is no separate upgrade program. Replace the `src`, `public`, and `bin` folders with the new copy, and leave `config.php` and `data` where they are. Then open the site once, or let the scheduled check run. FeedCove looks at the database and, if it was created by an older version, updates the tables to the current structure. Accounts, subscriptions, stories, tags, rules, and filters stay. Nothing is wiped, and you do not type a migration command.

If a future version needs a structure change, that change is applied the same way the first time the new code touches the database. You still only replace the program folders.

To move the SQLite site to another machine, copy the whole FeedCove folder, including `config.php` and `data`, and point the new web server at `public` the same way.

## Project layout

```text
config.php          Created by setup. Secrets live here. Not in git.
config.example.php  The same file with empty values, safe to read.
data/               SQLite database, lock file, and log. Not on the web.
public/             The only folder the web server should publish.
public/index.php    The front door for every page and API call.
src/                The PHP program.
bin/cron.php        The command the schedule runs.
deploy/             Example NGINX and Apache files.
```

## License

FeedCove is released under the MIT license. The short version: you can use it, change it, and share it, including in private, as long as you keep the copyright notice that is in the `LICENSE` file. It is provided as-is, without a warranty.

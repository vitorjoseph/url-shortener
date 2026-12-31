# URL Shortener

[![Tests](https://github.com/vitorjoseph/url-shortener/actions/workflows/tests.yml/badge.svg)](https://github.com/vitorjoseph/url-shortener/actions/workflows/tests.yml)

Turns a long link into a seven character one. It is a system design exercise put into practice, designed for **100 million new links a day**, kept for 10 years, available 24/7.

**Try it: [encurtei.duckdns.org](https://encurtei.duckdns.org)**

![Page with a long link and the short link created from it](docs/images/page.png)

Built with Laravel, React, PostgreSQL, Redis, Nginx, HAProxy, Patroni, etcd and Docker.

## Architecture

![Architecture diagram](docs/diagrams/architecture.excalidraw.png)

The second Nginx is only in the diagram, because it needs another server. Everything else runs with Docker Compose. More details: [requirements](docs/requirements.md), [estimates](docs/estimates.md) and [measurements](docs/measurements.md).

## Decisions

| Decision | Why | Cost |
| --- | --- | --- |
| **Short code from a counter**, shuffled with a Feistel network and written in base 62 | It never repeats, so there is no need to check the database, and the next code is not obvious | The secret key can never change |
| **Redirect with 302**, not 301 | The browser always comes back, so every click is counted | More requests to answer |
| **PostgreSQL**, not Cassandra | One server handles the expected requests, and it refuses a repeated code | After years of links, the data would have to be split between servers by hand |
| **Links table in 16 partitions** | A PostgreSQL table has a limit of 32 TB | Changing the number later means moving the data |
| **Two Redis**, cache and counters | The cache deletes old links when it is full, and counters can never be deleted that way | One more service to run |
| **Clicks added in Redis**, saved every minute by a worker | One update per click would make a popular link wait for its own row | A failure can lose up to a minute of clicks, or count some twice |
| **Three PostgreSQL with synchronous copy**, managed by Patroni | A link is confirmed only after two servers have it, and a replica takes over by itself | Each write waits for the copy |
| **Three application servers without session** | Any of them can answer any request, or stop | Nothing can be kept in the memory of a server |

## Getting started

You only need [Docker](https://docs.docker.com/get-started/get-docker/).

```bash
git clone https://github.com/vitorjoseph/url-shortener.git
cd url-shortener
cp apps/backend/.env.example apps/backend/.env

docker compose run --rm backend composer install
docker compose run --rm backend php artisan key:generate
docker compose run --rm backend php artisan short-code:key
docker compose run --rm backend php artisan migrate
docker compose up -d
```

Open http://localhost:8080. To run the tests:

```bash
docker compose exec backend php artisan test
```

## Credits

The exercise comes from a [system design class by Renato Augusto](https://www.youtube.com/watch?v=m_anIoKW7Jg) (in Portuguese), which follows the URL shortener chapter of the book *System Design Interview*, by Alex Xu.

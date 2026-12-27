# URL Shortener

[![Tests](https://github.com/vitorjoseph/url-shortener/actions/workflows/tests.yml/badge.svg)](https://github.com/vitorjoseph/url-shortener/actions/workflows/tests.yml)

## Functional requirements

1. **URL shortening:** given a long URL, return a much shorter URL.
2. **URL redirection:** given a short URL, redirect to the original URL.

## Non-functional requirements

1. The system must support 100 million URLs generated per day.
2. The shortened URL must be as short as possible.
3. Only numbers (0-9) and letters (a-z, A-Z) are allowed in the short URL.
4. For every write operation in the database, there will be 10 read operations.
5. The average length of the stored URLs is 100 bytes.
6. URLs must be stored for at least 10 years.
7. The system must be highly available (24/7).

## Architecture

![Architecture diagram](docs/diagrams/architecture.excalidraw.png)

## Getting started

You only need [Docker](https://docs.docker.com/get-started/get-docker/).

Clone the repository and create the settings file:

```bash
git clone https://github.com/vitorjoseph/url-shortener.git
cd url-shortener
cp apps/backend/.env.example apps/backend/.env
```

Install the dependencies, generate the secret keys and create the database tables:

```bash
docker compose run --rm backend composer install
docker compose run --rm backend php artisan key:generate
docker compose run --rm backend php artisan short-code:key
docker compose run --rm backend php artisan migrate
```

Start the project and open http://localhost:8080:

```bash
docker compose up -d
```

Run the tests:

```bash
docker compose exec backend php artisan test
```

Stop the project:

```bash
docker compose down
```

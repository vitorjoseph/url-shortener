# URL Shortener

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

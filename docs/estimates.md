# Capacity estimates

Rounded numbers, used to guide the design. They are not load test results.

## Summary

| What | Result |
| --- | --- |
| Storage in 10 years | **36.5 TB** |
| URLs in 10 years | **365 billion** |
| Short code length | **7 characters** |
| Writes | **1,150 per second** |
| Reads | **11,500 per second** |

**Conclusion:** the bottleneck is on reads.

## Input

- 100 million new URLs per day
- 100 bytes per URL
- 10 reads for every write
- URLs stored for 10 years

## Storage

| Period | Calculation | Result |
| --- | --- | --- |
| Day | 100 million × 100 bytes | 10 GB |
| Month | 10 GB × 30 | 300 GB |
| Year | 10 GB × 365 | 3.65 TB |
| 10 years | 3.65 TB × 10 | **36.5 TB** |

## Number of URLs

| Period | Calculation | Result |
| --- | --- | --- |
| Year | 100 million × 365 | 36.5 billion |
| 10 years | 36.5 billion × 10 | **365 billion** |

## Short code length

Each character can be a number (0-9) or a letter (a-z, A-Z): 10 + 26 + 26 = 62 options.

| Length | Calculation | Possible codes | Fits 365 billion? |
| --- | --- | --- | --- |
| 1 | 62^1 | 62 | No |
| 2 | 62^2 | 3,844 | No |
| 3 | 62^3 | 238,328 | No |
| 4 | 62^4 | 14,776,336 | No |
| 5 | 62^5 | 916,132,832 | No |
| 6 | 62^6 | 56,800,235,584 | No |
| 7 | 62^7 | 3,521,614,606,208 | **Yes** |

The shortest length that works is **7 characters**, with room for almost 10 times the URLs needed.

Very short codes can be avoided by starting the counter at a higher number. Starting at 62^3 (238,328), the first code already has 4 characters. Starting at 62^4 (14,776,336), it has 5.

If the codes are random, about 1 in 10 guesses would find a valid URL after 10 years (365 billion ÷ 3.52 trillion). A short URL should not be treated as a secret.

## Requests per second

A day has 86,400 seconds. It is rounded to 100,000, and 15% is added at the end to compensate.

| Type | Calculation | With 15% |
| --- | --- | --- |
| Writes | 100 million ÷ 100,000 = 1,000 | **1,150 per second** |
| Reads | 1,000 × 10 = 10,000 | **11,500 per second** |

These are daily averages. Peak traffic can be 2 to 3 times higher.

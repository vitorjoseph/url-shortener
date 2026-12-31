# Measurements

Every server ran on the same PC, so these numbers are only useful to compare.

| PC | |
| --- | --- |
| Processor | Intel Core i9-9900K, 8 cores and 16 threads |
| Memory | 16 GB, 8 GB of them for Docker |
| Disk | 1 TB NVMe SSD (Reletech P400 EVO) on PCIe 3.0, measured at 3,100 MB/s reading and 2,700 MB/s writing |
| System | Windows 10, Docker Desktop with WSL 2 |

## PostgreSQL and Cassandra

One million links. Each side could use up to 8 of the 16 threads in total.

| | PostgreSQL + Patroni (2 servers) | Cassandra (3 servers) |
| --- | --- | --- |
| Writes per second (needs 1,150) | 4,300 to 4,600 | 11,000 to 12,400 |
| Reads per second (needs 11,500) | 25,000 to 28,000 | 7,000 to 12,000 |
| Size of each link | 202 bytes | 116 bytes |
| Pause when a server is killed | 27.5 s | 0.1 s |
| Confirmed links lost | 0 | 0 |
| Same code saved twice | Refused | Replaces the link without a warning |

Cassandra waited for the answer of 2 of the 3 servers. Reading from only one, it reached 28,900 reads per second.

**Conclusion:** PostgreSQL is enough for the expected requests and protects the short code. Cassandra is better for more writes, more data and a shorter pause.

## Three PostgreSQL servers, with every write on two of them

| Test | Result | Why |
| --- | --- | --- |
| Synchronous replica killed | Writes stopped for 9 seconds | The other replica had to become the synchronous one |
| Primary killed | Writes stopped for 24 seconds | The synchronous replica takes over because it has every confirmed write, but first the lock of the old primary has to expire, which takes up to 30 seconds |
| Only one server left | No writes, reads still work | A write is only confirmed after a second server has the copy |

A program kept writing during the three tests. At the end, all the 531 writes confirmed to it were in the database.

## Clicks

Clicks are added up in Redis. Every minute, a worker takes them and saves them in PostgreSQL, about 1,000 links at a time.

| Test | Result | Why |
| --- | --- | --- |
| One minute of clicks at the expected 11,500 per second, each on a different link (690,000 links) | Saved in 15 seconds, before the next minute ends | One update saves about 1,000 links, instead of one update per click |
| Worker killed while saving | No click lost, 1,000 counted twice | The worker saved a group in PostgreSQL and died before removing it from Redis. Another worker found the group still there and saved it again |

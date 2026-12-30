FROM postgres:18

RUN apt-get update \
    && apt-get install -y --no-install-recommends patroni python3-etcd \
    && rm -rf /var/lib/apt/lists/*

USER postgres

CMD ["patroni", "/etc/patroni.yml"]

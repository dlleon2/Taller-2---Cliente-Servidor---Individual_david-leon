# Evidencia de la arquitectura Cliente-Servidor (dos nodos)

## Opción A — Dos nodos simulados con Docker (una sola computadora)

```bash
docker compose up -d --build
docker compose ps
```

```
Navegador ──► NODO 1 CLIENTE  nginx      172.28.0.10  (http://localhost:8081)
                    │ HTTP (proxy_pass)
                    ▼
              NODO 2 SERVIDOR Apache+PHP 172.28.0.20  (http://localhost:8080)
                    │ SQL (PDO)
                    ▼
              PostgreSQL                 172.28.0.30
```

Qué mostrar:

1. `docker network inspect gimnasio-cliente-servidor_red_gimnasio` → las IPs de los nodos.
2. Abrir http://localhost:8081 (nodo cliente). En el pie de página aparece
   `Nodo SERVIDOR: 172.28.0.20 (nodo-servidor) | Petición recibida desde (nodo CLIENTE): 172.28.0.10`.
3. En otra terminal `docker compose logs -f servidor`: al usar la app aparecen las peticiones
   llegando **desde 172.28.0.10** (`POST /index.php?controller=access&action=store ...`).
4. `docker compose stop servidor` → el cliente responde **502 Bad Gateway**: sin el nodo servidor
   el cliente no puede trabajar. `docker compose start servidor` → vuelve a funcionar.

## Opción B — Dos computadoras reales en la misma red

**Computadora 1 = SERVIDOR**

```bash
docker compose up -d db                       # solo la base de datos
ipconfig getifaddr en0                        # macOS: muestra la IP en la red (ej. 192.168.1.20)
DB_HOST=127.0.0.1 DB_PORT=5433 DB_USER=gimnasio DB_PASS=gimnasio_dev \
  php -S 0.0.0.0:8000 -t public               # escucha en toda la red
```

**Computadora 2 = CLIENTE**: abrir en el navegador `http://192.168.1.20:8000/index.php`
(la IP de la computadora 1). El pie de página muestra la IP del servidor y la IP real de la
computadora cliente, y la terminal del servidor imprime cada petición con la IP del cliente.

Si no carga, revisar el firewall de la computadora 1 (macOS: Ajustes → Red → Firewall) y que ambas
estén en la misma red Wi-Fi.

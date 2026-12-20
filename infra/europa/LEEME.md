# Zona EUROPA – infra22170172.online

| Servidor | IP wg1 | Puertos públicos (firewall proveedor) |
|---|---|---|
| LB-EU | — | 80, 443 (idealmente solo IPs de Cloudflare) |
| page1-EU | 10.20.0.32 | ninguno (51890/udp para WireGuard) |
| page2-EU | 10.20.0.33 | ninguno (51890/udp) |
| slave-EU | 10.20.0.31 | ninguno (51890/udp) |

## Pasos
1. En cada servidor: `bash instalar_base.sh lb|page|slave`. Copia la llave pública que imprime y mándala al Compañero 1.
2. Copia `wg1.conf` a `/etc/wireguard/` en page1, page2 y slave, pega tu llave privada (`cat /etc/wireguard/privada.key`) y los datos del Compañero 1.
   `systemctl enable --now wg-quick@wg1` → `ping 10.20.0.1`
3. Ya conectado por la VPN: `systemctl restart sshd` y entra por `ssh -p 2222 usuario@10.20.0.x`.
4. LB-EU: copia `infra22170172.online.conf` a `/etc/nginx/conf.d/`, luego `nginx -t && systemctl reload nginx`.
5. slave-EU: copia `replica.cnf` a `/etc/my.cnf.d/`, `systemctl restart mysqld`, y corre `conectar_replica.sql`.
6. page1/page2: pon la app del Compañero 2 con `zona.env` (`ZONA=Europa`).
7. Prueba: entra a https://infra22170172.online desde una IP de España/Francia/Italia → debe decir **Europa** antes y después del login.

Reemplaza todo lo que esté en MAYÚSCULAS (IP_..., PEGAR_..., CONTRASEÑA_...).

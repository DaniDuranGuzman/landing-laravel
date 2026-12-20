#!/bin/bash
# Correr como root en CADA servidor de Europa (Rocky Linux 9)
# Uso: bash instalar_base.sh <lb|page|slave>
set -e
ROL=$1
PUERTO_SSH=2222

dnf -y install wireguard-tools firewalld
systemctl enable --now firewalld

# --- Llaves WireGuard (manda publica.key al Compañero 1) ---
if [ "$ROL" != "lb" ]; then
  umask 077; mkdir -p /etc/wireguard; cd /etc/wireguard
  [ -f privada.key ] || { wg genkey | tee privada.key | wg pubkey > publica.key; }
  echo ">>> LLAVE PUBLICA de $(hostname): $(cat publica.key)"
fi

# --- SSH en otro puerto y solo desde la VPN de infraestructura ---
sed -i "s/^#\?Port .*/Port $PUERTO_SSH/" /etc/ssh/sshd_config
sed -i 's/^#\?PermitRootLogin .*/PermitRootLogin prohibit-password/' /etc/ssh/sshd_config
semanage port -a -t ssh_port_t -p tcp $PUERTO_SSH 2>/dev/null || semanage port -m -t ssh_port_t -p tcp $PUERTO_SSH
firewall-cmd --permanent --remove-service=ssh || true
firewall-cmd --permanent --new-zone=vpn 2>/dev/null || true
firewall-cmd --permanent --zone=vpn --add-source=10.20.0.0/24
firewall-cmd --permanent --zone=vpn --add-port=$PUERTO_SSH/tcp

case $ROL in
  lb)    dnf -y install nginx; systemctl enable --now nginx
         setsebool -P httpd_can_network_connect 1
         firewall-cmd --permanent --add-service=http --add-service=https ;;
  page)  firewall-cmd --permanent --add-rich-rule='rule family=ipv4 source address=IP_PRIVADA_LB_EU port port=80 protocol=tcp accept'
         firewall-cmd --permanent --add-port=51890/udp ;;
  slave) dnf -y install mysql-server; systemctl enable --now mysqld
         firewall-cmd --permanent --add-rich-rule='rule family=ipv4 source address=IP_PRIVADA_PAGE1_EU port port=3306 protocol=tcp accept'
         firewall-cmd --permanent --add-rich-rule='rule family=ipv4 source address=IP_PRIVADA_PAGE2_EU port port=3306 protocol=tcp accept'
         firewall-cmd --permanent --add-port=51890/udp ;;
esac
firewall-cmd --reload
echo "OK. NO reinicies sshd hasta que wg1 este arriba y puedas entrar por 10.20.0.x:$PUERTO_SSH"

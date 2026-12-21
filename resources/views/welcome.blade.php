<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tienda en línea · infra22170172.online</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh;background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 50%,#0f172a 100%);color:#e2e8f0;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 20px}
.badge{display:inline-block;padding:10px 28px;border-radius:999px;background:linear-gradient(90deg,#22d3ee,#6366f1);color:#fff;font-weight:700;font-size:1.3rem;letter-spacing:1px;box-shadow:0 0 30px rgba(99,102,241,.6);margin-bottom:24px}
h1{font-size:2.6rem;text-align:center;margin-bottom:12px}
p.sub{color:#94a3b8;text-align:center;max-width:620px;margin-bottom:40px;line-height:1.6}
.flow{display:flex;flex-wrap:wrap;gap:14px;justify-content:center;align-items:center;margin-bottom:40px}
.node{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.15);border-radius:14px;padding:16px 20px;text-align:center;min-width:120px;backdrop-filter:blur(6px)}
.node b{display:block;font-size:1.05rem;margin-bottom:4px}
.node span{font-size:.8rem;color:#94a3b8}
.node.active{border-color:#22d3ee;box-shadow:0 0 20px rgba(34,211,238,.5)}
.arrow{color:#22d3ee;font-size:1.4rem}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;max-width:900px;width:100%}
.card{background:rgba(255,255,255,.05);border-radius:14px;padding:20px;border-left:4px solid #6366f1}
.card h3{font-size:1rem;margin-bottom:6px}
.card p{font-size:.85rem;color:#94a3b8;line-height:1.5}
footer{margin-top:40px;font-size:.8rem;color:#64748b;text-align:center}
</style>
</head>
<body>
@include('partials.zona')
<div class="badge">{{ env('APP_SERVER', 'Server') }}</div>
<h1>Tienda en línea · infra22170172.online</h1>
<p class="sub">Laboratorio de servidores Rocky Linux 9 en DigitalOcean, protegido con Cloudflare, balanceo de carga y hardening de SSH con triple autenticación.</p>
<div class="flow">
<div class="node"><b>Cloudflare</b><span>Proxy</span></div><div class="arrow">→</div>
<div class="node"><b>LB</b><span>Nginx</span></div><div class="arrow">→</div>
<div class="node {{ env('APP_SERVER') == 'Server 1' ? 'active' : '' }}"><b>Web 1</b><span>Laravel</span></div>
<div class="node {{ env('APP_SERVER') == 'Server 2' ? 'active' : '' }}"><b>Web 2</b><span>Laravel</span></div><div class="arrow">→</div>
<div class="node"><b>DB</b><span>MariaDB</span></div>
</div>
<div class="cards">
<div class="card"><h3>🔐 Triple autenticación</h3><p>Llave privada, contraseña y código OTP para cada acceso.</p></div>
<div class="card"><h3>🧱 Doble firewall</h3><p>Firewall de DigitalOcean y firewalld en cada servidor.</p></div>
<div class="card"><h3>⚖️ Balanceo de carga</h3><p>Nginx reparte el tráfico entre Web 1 y Web 2.</p></div>
<div class="card"><h3>☁️ Proxy Cloudflare</h3><p>Oculta la IP real y protege contra ataques.</p></div>
</div>
<footer>Atendido por <b>{{ gethostname() }}</b> · {{ date('d/m/Y H:i') }}</footer>
</body>
</html>

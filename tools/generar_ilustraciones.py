"""Genera ilustraciones SVG originales (sin copyright de terceros) de los panes de Recuero´s."""
import math
import random
import sys
from pathlib import Path

OUT = Path(sys.argv[1])
W, H = 1200, 800

# Paleta de corteza
CRUST = {
    "dorado": ("#f2c27a", "#d98f3b", "#9c5a1e"),
    "tostado": ("#e0a45e", "#b8702c", "#6e3a12"),
    "oscuro": ("#a66a3c", "#6b3d1f", "#2e170a"),
    "palido": ("#fbeedb", "#f0d6ae", "#cfa877"),
    "integral": ("#b98552", "#8a5a30", "#4f2f15"),
    "brillo": ("#ffcf7e", "#e8902e", "#a85414"),
}


def defs(extra=""):
    grads = []
    for name, (light, mid, dark) in CRUST.items():
        grads.append(f"""
    <radialGradient id="crust-{name}" cx="40%" cy="32%" r="75%">
      <stop offset="0" stop-color="{light}"/>
      <stop offset="0.55" stop-color="{mid}"/>
      <stop offset="1" stop-color="{dark}"/>
    </radialGradient>""")
    return f"""<defs>{''.join(grads)}
    <filter id="sombra" x="-30%" y="-30%" width="160%" height="160%">
      <feGaussianBlur stdDeviation="18"/>
    </filter>
    <filter id="grano" x="0" y="0" width="100%" height="100%">
      <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" seed="7"/>
      <feColorMatrix type="matrix" values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 -0.9 0.5"/>
    </filter>
    <filter id="textura-corteza" x="-5%" y="-5%" width="110%" height="110%">
      <feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="3" seed="3" result="t"/>
      <feDisplacementMap in="SourceGraphic" in2="t" scale="6"/>
    </filter>
    <pattern id="arpillera" width="10" height="10" patternUnits="userSpaceOnUse">
      <rect width="10" height="10" fill="#cdb38a"/>
      <path d="M0 2.5h10M0 7.5h10" stroke="#b39466" stroke-width="2.2"/>
      <path d="M2.5 0v10M7.5 0v10" stroke="#d9c39d" stroke-width="1.6"/>
    </pattern>
    <pattern id="lino" width="6" height="6" patternUnits="userSpaceOnUse">
      <rect width="6" height="6" fill="#ece5da"/>
      <path d="M0 1.5h6M0 4.5h6" stroke="#e2d9cb" stroke-width="1"/>
    </pattern>
    <radialGradient id="miga" cx="50%" cy="50%" r="60%">
      <stop offset="0" stop-color="#fbf1dc"/>
      <stop offset="0.8" stop-color="#efdcb8"/>
      <stop offset="1" stop-color="#d9b98a"/>
    </radialGradient>
    <radialGradient id="miga-integral" cx="50%" cy="50%" r="60%">
      <stop offset="0" stop-color="#d9b88f"/>
      <stop offset="1" stop-color="#b48a5c"/>
    </radialGradient>
    {extra}
  </defs>"""


def svg(body, extra_defs=""):
    return f"""<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" width="{W}" height="{H}">
  {defs(extra_defs)}
  {body}
</svg>
"""


def sombra(cx, cy, rx, ry, opacity=0.35):
    return f'<ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" fill="#000" opacity="{opacity}" filter="url(#sombra)"/>'


def pan_ovalado(cx, cy, rx, ry, rot=0, crust="dorado", cortes=0, corte_ang=-35, harina=False, rnd=None):
    """Pieza ovalada (barra, bollo o hogaza) con cortes opcionales."""
    rnd = rnd or random.Random(1)
    parts = [f'<g transform="rotate({rot} {cx} {cy})">']
    parts.append(f'<ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" fill="url(#crust-{crust})" filter="url(#textura-corteza)"/>')
    # Brillo superior
    parts.append(f'<ellipse cx="{cx - rx * 0.15}" cy="{cy - ry * 0.35}" rx="{rx * 0.6}" ry="{ry * 0.35}" fill="#fff" opacity="0.13"/>')
    if cortes:
        light = CRUST[crust][0]
        span = rx * 1.5
        for i in range(cortes):
            x = cx - span / 2 + span * (i + 0.5) / cortes
            length = ry * 1.1 * math.sqrt(max(0.15, 1 - ((x - cx) / rx) ** 2))
            dx = math.cos(math.radians(corte_ang + 90)) * length / 2
            dy = math.sin(math.radians(corte_ang + 90)) * length / 2
            parts.append(
                f'<path d="M{x - dx:.1f} {cy - dy:.1f} Q{x + 6:.1f} {cy:.1f} {x + dx:.1f} {cy + dy:.1f}" '
                f'stroke="{light}" stroke-width="{max(8, ry * 0.16):.1f}" stroke-linecap="round" fill="none" opacity="0.95"/>'
            )
    if harina:
        for _ in range(int(rx * ry / 260)):
            a, r = rnd.uniform(0, 2 * math.pi), math.sqrt(rnd.random())
            x, y = cx + math.cos(a) * rx * r * 0.9, cy + math.sin(a) * ry * r * 0.9
            parts.append(f'<circle cx="{x:.1f}" cy="{y:.1f}" r="{rnd.uniform(1.2, 3.2):.1f}" fill="#fffaf0" opacity="{rnd.uniform(0.35, 0.8):.2f}"/>')
    parts.append("</g>")
    return "".join(parts)


def semillas(cx, cy, rx, ry, n, rnd, rot=0):
    s = [f'<g transform="rotate({rot} {cx} {cy})">']
    colores = ["#f3e2b8", "#e9d29d", "#5a3a1e", "#c9a46a", "#3d2a18"]
    for _ in range(n):
        a, r = rnd.uniform(0, 2 * math.pi), math.sqrt(rnd.random())
        x, y = cx + math.cos(a) * rx * r * 0.93, cy + math.sin(a) * ry * r * 0.93
        s.append(f'<ellipse cx="{x:.1f}" cy="{y:.1f}" rx="{rnd.uniform(3, 6):.1f}" ry="{rnd.uniform(1.6, 2.8):.1f}" '
                 f'transform="rotate({rnd.uniform(0, 180):.0f} {x:.1f} {y:.1f})" fill="{rnd.choice(colores)}"/>')
    s.append("</g>")
    return "".join(s)


def rebanada(cx, cy, w, h, rot=0, integral=False, rnd=None, crust="integral"):
    rnd = rnd or random.Random(2)
    fill = "url(#miga-integral)" if integral else "url(#miga)"
    s = [f'<g transform="rotate({rot} {cx} {cy})">']
    s.append(f'<rect x="{cx - w / 2}" y="{cy - h / 2}" width="{w}" height="{h}" rx="{w * 0.28}" fill="{CRUST[crust][1]}"/>')
    s.append(f'<rect x="{cx - w / 2 + 9}" y="{cy - h / 2 + 9}" width="{w - 18}" height="{h - 16}" rx="{w * 0.24}" fill="{fill}"/>')
    for _ in range(int(w * h / 500)):
        x = rnd.uniform(cx - w / 2 + 16, cx + w / 2 - 16)
        y = rnd.uniform(cy - h / 2 + 16, cy + h / 2 - 14)
        s.append(f'<ellipse cx="{x:.1f}" cy="{y:.1f}" rx="{rnd.uniform(1.5, 4.5):.1f}" ry="{rnd.uniform(1, 3):.1f}" fill="#8a6a45" opacity="0.35"/>')
    s.append("</g>")
    return "".join(s)


def tablones(colores, ancho=200):
    s = []
    for i, x in enumerate(range(0, W, ancho)):
        s.append(f'<rect x="{x}" y="0" width="{ancho}" height="{H}" fill="{colores[i % len(colores)]}"/>')
        s.append(f'<line x1="{x}" y1="0" x2="{x}" y2="{H}" stroke="#000" stroke-opacity="0.35" stroke-width="3"/>')
        for k in range(5):
            y = 80 + k * 150 + (i * 37) % 60
            s.append(f'<path d="M{x + 10} {y} q{ancho / 2} {-12 + (k % 3) * 10} {ancho - 20} 0" stroke="#000" stroke-opacity="0.12" stroke-width="2" fill="none"/>')
    return "".join(s)


def espiga(x, y, rot, escala=1.0):
    s = [f'<g transform="translate({x} {y}) rotate({rot}) scale({escala})" stroke="#c9a24f" fill="#d9b45f">']
    s.append('<line x1="0" y1="0" x2="0" y2="-170" stroke-width="4"/>')
    for i in range(7):
        yy = -60 - i * 16
        s.append(f'<ellipse cx="-9" cy="{yy}" rx="7" ry="15" transform="rotate(-25 -9 {yy})" stroke="none"/>')
        s.append(f'<ellipse cx="9" cy="{yy}" rx="7" ry="15" transform="rotate(25 9 {yy})" stroke="none"/>')
    s.append("</g>")
    return "".join(s)


def recuerito():
    rnd = random.Random(11)
    body = ['<rect width="1200" height="800" fill="#f1e4cf"/>', '<rect width="1200" height="800" fill="url(#lino)" opacity="0.55"/>']
    bollos = [(250, 300, 190, 150), (560, 230, 200, 155), (900, 300, 190, 150),
              (400, 560, 205, 160), (760, 560, 210, 160), (1100, 620, 180, 140), (90, 640, 170, 135)]
    for cx, cy, rx, ry in bollos:
        body.append(sombra(cx + 10, cy + 40, rx, ry * 0.7, 0.28))
    for cx, cy, rx, ry in bollos:
        body.append(pan_ovalado(cx, cy, rx, ry, rot=rnd.uniform(-15, 15), crust="dorado", cortes=1, corte_ang=-10, harina=True, rnd=rnd))
    return svg("".join(body) + '<rect width="1200" height="800" fill="#fff" filter="url(#grano)" opacity="0.35"/>')


def recuerazo():
    rnd = random.Random(12)
    body = ['<rect width="1200" height="800" fill="#141110"/>',
            '<radialGradient id="foco" cx="50%" cy="40%" r="60%"><stop offset="0" stop-color="#3a3029"/><stop offset="1" stop-color="#141110"/></radialGradient>'.replace("radialGradient id", "radialGradient id"),
            ]
    body = ['<rect width="1200" height="800" fill="url(#foco)"/>']
    # Tabla de madera
    body.append('<path d="M180 610 L1050 560 L1110 700 L230 760 Z" fill="#7a5233"/>')
    body.append('<path d="M230 760 L1110 700 L1110 720 L232 782 Z" fill="#4e3320"/>')
    for k in range(5):
        body.append(f'<path d="M{200 + k * 10} {630 + k * 25} L{1060 + k * 10} {580 + k * 25}" stroke="#5f3f27" stroke-width="2" opacity="0.6"/>')
    body.append(sombra(640, 640, 390, 60, 0.6))
    body.append(pan_ovalado(640, 560, 360, 130, rot=-6, crust="oscuro", cortes=4, corte_ang=-30, harina=True, rnd=rnd))
    body.append(sombra(600, 430, 330, 70, 0.55))
    body.append(pan_ovalado(600, 360, 330, 135, rot=-20, crust="oscuro", cortes=4, corte_ang=-30, harina=True, rnd=rnd))
    extra = '<radialGradient id="foco" cx="50%" cy="45%" r="65%"><stop offset="0" stop-color="#3b322b"/><stop offset="1" stop-color="#0f0c0b"/></radialGradient>'
    return svg("".join(body) + '<rect width="1200" height="800" fill="#fff" filter="url(#grano)" opacity="0.35"/>', extra)


def la_recuerita():
    rnd = random.Random(13)
    body = ['<rect width="1200" height="800" fill="#b58a5c"/>', tablones(["#b98d5e", "#ad8153", "#c09566"], 240)]
    body.append('<path d="M120 760 L260 300 L1050 220 L1150 700 Z" fill="url(#arpillera)"/>')
    body.append('<path d="M120 760 L260 300 L1050 220 L1150 700 Z" fill="#000" opacity="0.06"/>')
    # Cesta
    body.append(sombra(560, 620, 330, 80, 0.45))
    body.append('<ellipse cx="560" cy="520" rx="330" ry="150" fill="#3c2a1a"/>')
    for i in range(9):
        body.append(f'<ellipse cx="560" cy="520" rx="{330 - i * 4}" ry="{150 - i * 4}" fill="none" stroke="{"#5b3f26" if i % 2 else "#2c1e12"}" stroke-width="5"/>')
    body.append('<ellipse cx="560" cy="505" rx="285" ry="115" fill="#1d140c"/>')
    for x, y, rot in [(470, 380, -32), (640, 380, -20), (560, 450, -40)]:
        body.append(pan_ovalado(x, y, 300, 62, rot=rot, crust="dorado", cortes=5, corte_ang=-40, harina=True, rnd=rnd))
    # Borde delantero de la cesta
    body.append('<path d="M230 520 A330 150 0 0 0 890 520 L890 540 A330 150 0 0 1 230 540 Z" fill="#4a331f"/>')
    return svg("".join(body) + '<rect width="1200" height="800" fill="#fff" filter="url(#grano)" opacity="0.35"/>')


def recuero_integral():
    rnd = random.Random(14)
    body = ['<rect width="1200" height="800" fill="url(#arpillera)"/>', '<rect width="1200" height="800" fill="#6b4a2c" opacity="0.12"/>']
    body.append(sombra(470, 470, 340, 120, 0.45))
    body.append(pan_ovalado(450, 400, 330, 175, rot=-12, crust="integral", cortes=0, harina=True, rnd=rnd))
    body.append(semillas(450, 400, 300, 150, 120, rnd, rot=-12))
    # Rebanadas inclinadas
    for i, (x, rot) in enumerate([(780, -8), (850, -4), (920, 0), (990, 4)]):
        body.append(sombra(x + 20, 520, 70, 160, 0.25))
        body.append(rebanada(x, 420, 130, 330, rot=rot, integral=True, rnd=rnd))
    for _ in range(80):
        x, y = rnd.uniform(0, 1200), rnd.uniform(0, 800)
        body.append(f'<circle cx="{x:.0f}" cy="{y:.0f}" r="{rnd.uniform(1, 3):.1f}" fill="#7a5532" opacity="0.5"/>')
    return svg("".join(body) + '<rect width="1200" height="800" fill="#fff" filter="url(#grano)" opacity="0.35"/>')


def recuero_semillas():
    rnd = random.Random(15)
    body = [tablones(["#4a3020", "#543726", "#3f2a1c"], 170)]
    # Paño claro
    body.append('<path d="M330 130 L800 60 L880 640 L380 760 Z" fill="#f3eee3"/>')
    for _ in range(40):
        x, y = rnd.uniform(380, 820), rnd.uniform(120, 700)
        body.append(f'<g transform="translate({x:.0f} {y:.0f})"><circle r="7" fill="#7b8fc4" opacity="0.7"/><circle cx="9" cy="5" r="4" fill="#c7a640" opacity="0.6"/></g>')
    # Cuenco de copos
    body.append(sombra(140, 230, 90, 40, 0.5))
    body.append('<ellipse cx="130" cy="200" rx="95" ry="80" fill="#c9952f"/><ellipse cx="130" cy="185" rx="78" ry="58" fill="#e8d39d"/>')
    body.append(semillas(130, 185, 75, 55, 70, rnd))
    body.append('<rect x="160" y="60" width="18" height="120" rx="8" transform="rotate(35 169 120)" fill="#a0642d"/>')
    # Barra con semillas y rebanadas
    body.append(sombra(560, 470, 150, 300, 0.45))
    body.append(pan_ovalado(540, 400, 150, 300, rot=4, crust="tostado", rnd=rnd))
    body.append(semillas(540, 400, 140, 290, 420, rnd, rot=4))
    for x, y, rot in [(880, 300, 28), (930, 500, 10), (230, 700, -12)]:
        body.append(sombra(x + 15, y + 30, 110, 80, 0.4))
        body.append(rebanada(x, y, 210, 150, rot=rot, rnd=rnd, crust="tostado"))
        body.append(semillas(x, y - 60, 100, 16, 25, rnd, rot=rot))
    for _ in range(60):
        x, y = rnd.uniform(0, 330), rnd.uniform(0, 800)
        body.append(f'<ellipse cx="{x:.0f}" cy="{y:.0f}" rx="4" ry="2.4" fill="#f0e0b8" transform="rotate({rnd.randint(0, 180)} {x:.0f} {y:.0f})"/>')
    return svg("".join(body) + '<rect width="1200" height="800" fill="#fff" filter="url(#grano)" opacity="0.35"/>')


def recuero_pueblo():
    rnd = random.Random(16)
    body = ['<rect width="1200" height="800" fill="#e4d6c8"/>',
            '<rect y="0" width="1200" height="330" fill="#ead9ca"/>']
    for _ in range(10):
        body.append(f'<ellipse cx="{rnd.uniform(0, 1200):.0f}" cy="{rnd.uniform(0, 300):.0f}" rx="{rnd.uniform(40, 120):.0f}" ry="{rnd.uniform(15, 40):.0f}" fill="#c9a891" opacity="0.35" filter="url(#sombra)"/>')
    body.append('<rect y="330" width="1200" height="470" fill="#8f8a86"/>')
    for _ in range(900):
        x, y = rnd.uniform(0, 1200), rnd.uniform(335, 800)
        body.append(f'<circle cx="{x:.0f}" cy="{y:.0f}" r="{rnd.uniform(0.8, 2.2):.1f}" fill="#f4f1ec" opacity="{rnd.uniform(0.3, 0.8):.2f}"/>')
    body.append(espiga(150, 360, 25, 0.9) + espiga(185, 365, 40, 0.8))
    body.append(sombra(700, 640, 330, 70, 0.55))
    body.append(pan_ovalado(690, 470, 330, 250, rot=-4, crust="tostado", harina=True, rnd=rnd))
    # Oreja del corte principal
    body.append('<path d="M480 360 Q690 230 900 330" stroke="#f3d19a" stroke-width="34" fill="none" stroke-linecap="round"/>')
    body.append('<path d="M480 360 Q690 250 900 330" stroke="#7a3f12" stroke-width="8" fill="none" opacity="0.6"/>')
    body.append('<path d="M560 450 Q700 380 860 430" stroke="#e8b878" stroke-width="16" fill="none" stroke-linecap="round"/>')
    return svg("".join(body) + '<rect width="1200" height="800" fill="#fff" filter="url(#grano)" opacity="0.35"/>')


def recuero_burger():
    rnd = random.Random(17)
    body = ['<rect width="1200" height="800" fill="url(#lino)"/>']
    for k in range(6):
        body.append(f'<path d="M0 {120 + k * 120} Q600 {90 + k * 130} 1200 {140 + k * 115}" stroke="#d6cbbb" stroke-width="10" fill="none" opacity="0.5" filter="url(#sombra)"/>')
    # Base cortada (miga)
    body.append(sombra(520, 520, 330, 220, 0.25))
    body.append('<ellipse cx="480" cy="470" rx="330" ry="280" fill="#e7d3a3"/>')
    body.append('<ellipse cx="480" cy="470" rx="312" ry="262" fill="url(#miga)"/>')
    for _ in range(140):
        a, r = rnd.uniform(0, 2 * math.pi), math.sqrt(rnd.random())
        body.append(f'<ellipse cx="{480 + math.cos(a) * 290 * r:.0f}" cy="{470 + math.sin(a) * 240 * r:.0f}" rx="{rnd.uniform(2, 5):.1f}" ry="{rnd.uniform(1.5, 3.5):.1f}" fill="#d0b27a" opacity="0.6"/>')
    # Tapa
    body.append(sombra(720, 440, 300, 260, 0.35))
    body.append(pan_ovalado(700, 380, 310, 300, rot=-8, crust="palido", harina=True, rnd=rnd))
    body.append('<path d="M560 300 Q700 380 860 360" stroke="#d8b585" stroke-width="12" fill="none" stroke-linecap="round"/>')
    return svg("".join(body) + '<rect width="1200" height="800" fill="#fff" filter="url(#grano)" opacity="0.35"/>')


def recuero_dulce():
    rnd = random.Random(18)
    extra = '<radialGradient id="pizarra" cx="50%" cy="45%" r="70%"><stop offset="0" stop-color="#4a4644"/><stop offset="1" stop-color="#1f1d1c"/></radialGradient>'
    body = ['<rect width="1200" height="800" fill="url(#pizarra)"/>']
    body.append(sombra(470, 560, 260, 70, 0.6))
    body.append(pan_ovalado(450, 470, 260, 115, rot=-25, crust="brillo", cortes=4, corte_ang=-25, rnd=rnd))
    body.append(sombra(740, 430, 330, 80, 0.6))
    body.append(pan_ovalado(720, 330, 330, 135, rot=-12, crust="brillo", cortes=6, corte_ang=-20, rnd=rnd))
    return svg("".join(body) + '<rect width="1200" height="800" fill="#fff" filter="url(#grano)" opacity="0.35"/>', extra)


IMAGENES = {
    "recuerito.svg": recuerito,
    "recuerazo.svg": recuerazo,
    "la-recuerita.svg": la_recuerita,
    "recuero-integral.svg": recuero_integral,
    "recuero-semillas.svg": recuero_semillas,
    "recuero-pueblo.svg": recuero_pueblo,
    "recuero-burger.svg": recuero_burger,
    "recuero-dulce.svg": recuero_dulce,
}

OUT.mkdir(parents=True, exist_ok=True)
for nombre, fn in IMAGENES.items():
    (OUT / nombre).write_text(fn(), encoding="utf-8")
    print(nombre, (OUT / nombre).stat().st_size)

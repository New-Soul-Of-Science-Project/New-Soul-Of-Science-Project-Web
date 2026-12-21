// #: Live-Animation für den Vortrag "Wie lang ist der Moment in Zenons Pfeilflug?" - Achilles und die Schildkröte.
// Achilles läuft mit 10 m/s, die Schildkröte mit dem Bruchteil q = 1/b davon (wählbar: b = 2, 3 oder 10) und hat D = 100 m Vorsprung.
// Zwei Ansichten:
//   "Wirklichkeit": beide laufen gleichmäßig, Achilles überholt die Schildkröte (Überholpunkt D / (1 - q)).
//   "Zenons Ansicht": die Erzählung Etappe für Etappe. Etappe n führt Achilles von A(n-1) nach A(n), dem Ort, an dem die
//   Schildkröte zu Beginn der Etappe war (A(0) = Start, A(1) = Startpunkt der Schildkröte, A(n) = D (1 - q^n) / (1 - q) = D (b^n - 1) / ((b - 1) b^(n-1))).
//   Die Kamera zoomt selbstständig mit: Der Abstand zwischen Achilles und Schildkröte bleibt immer gleich breit im Bild,
//   die Ortsmarken ziehen vorbei, es gibt nie ein sichtbares Ende. Gezeigt werden nMax Etappen (so viele, dass q^nMax etwa 1/1000000 ist), danach "... und so weiter".
// Der Regler unten ist wie bei den übrigen Animationen die Zeit t. Klick in die Grafik oder das Symbol links vor dem Regler
// hält die Zeit an. Zweidimensional auf Canvas, schematisch (nicht maßstäblich bei den Figuren).
import { addPlayControl, whenSized } from './Animation-Werkzeuge.js?v=2';

// --- Modell -----------------------------------------------------------------------------------------------------------
const D = 100;               // m Vorsprung der Schildkröte
const PRINT_T = 19.8;        // s Zeit t des Standbilds in der Druckansicht ("?print-pdf")
const V_A = 10;              // m/s Geschwindigkeit von Achilles
const SPEED = 1.5;           // Wiedergabe: 1 s Rennen dauert 1/1,5 s
const HOLD = 1.5;            // s Ruhe am Ende vor dem Neustart
const TWEEN_MS = 800;        // Übergang zwischen den Ansichten
const SLIDER_AREA = 34;      // px unten für den Regler
const FONT = '"Open Sans", Arial, sans-serif';

// --- Hilfen -----------------------------------------------------------------------------------------------------------
const SUB = '₀₁₂₃₄₅₆₇₈₉';
function sub(n) { return String(n).split('').map((c) => SUB[+c]).join(''); }
const SUP = '⁰¹²³⁴⁵⁶⁷⁸⁹';
function sup(n) { return String(n).split('').map((c) => SUP[+c]).join(''); }
// #: Primfaktorzerlegung (Probedivision, mit Zwischenspeicher: wird pro Bild für mehrere Marken gebraucht).
const factorCache = new Map();
function factorize(m) {
  if (factorCache.has(m)) return factorCache.get(m);
  const f = []; let x = m;
  for (let p = 2; p * p <= x; p++) { let e = 0; while (x % p === 0) { x /= p; e++; } if (e) f.push([p, e]); }
  if (x > 1) f.push([x, 1]);
  factorCache.set(m, f);
  return f;
}
function powStr(p, e) { return e === 1 ? String(p) : p + sup(e); }
// #: Bruch aus Primfaktoren: Zähler und Nenner jeweils als Liste [[p, e], ...]; mehrere Faktoren in Klammern.
function fracStr(numF, denF) {
  const n = numF.length ? numF.map(([p, e]) => powStr(p, e)).join('·') : '1';
  if (!denF.length) return n;
  const d = denF.map(([p, e]) => powStr(p, e)).join('·');
  return (n.includes('·') ? '(' + n + ')' : n) + '/' + (d.includes('·') ? '(' + d + ')' : d);
}
const denFactors = (b, k) => (k <= 0 ? [] : factorize(b).map(([p, e]) => [p, e * k]));   // Primfaktoren von b^k
// Ort der Marke A(n) in Einheiten des Vorsprungs D für q = 1/b: A(n) = (b^n - 1) / (b - 1) / b^(n-1), z. B. b = 2: 1, 3/2, 7/4, 15/8.
const markerNum = (b, n) => (Math.pow(b, n) - 1) / (b - 1);
// #: Bei kleinem n als gekürzter Bruch, bei größerem n in Potenzform A(n) = b/(b-1) - 1/((b-1) b^(n-1)), damit die Beschriftung kurz bleibt.
function markerFraction(b, n) {
  if (n === 1) return '1';
  const txt = markerNum(b, n) + '/' + Math.pow(b, n - 1);
  if (n <= 6 && txt.length <= 13) return txt;
  const lead = b === 2 ? '2' : b + '/' + (b - 1);
  return '(' + lead + ' − 1/' + (b === 2 ? b + sup(n - 1) : '(' + (b - 1) + '·' + b + sup(n - 1) + ')') + ')';
}
// #: Ort der Marke A(n) als Bruch aus Primzahlpotenzen, z. B. b = 2: A(4) = (3·5)/2³, A(6) = (3²·7)/2⁵; b = 10: A(3) = 111/(2²·5²).
function markerPrimeFraction(b, n) { return n === 1 ? '1' : fracStr(factorize(markerNum(b, n)), denFactors(b, n - 1)); }
// #: Länge der Etappe n in Einheiten des Vorsprungs D: 1, 1/b, 1/b², ... (in Primfaktoren des Nenners)
function etappeFraction(b, n) { return n === 1 ? '1' : fracStr([], denFactors(b, n - 1)); }
// #: Rest zur Schildkröte als Bruch aus Primzahlpotenzen: f (von 1 bis 1/b laufend) mal Etappenlänge, auf das Raster 1/b^m
// (mindestens 64 Schritte) gerundet; Zähler und Nenner gekürzt. Beispiel b = 2, n = 3, k = 45: (3²·5)/2⁸.
function restPrimeFraction(b, n, f) {
  let m = 1; while (Math.pow(b, m) < 64) m++;
  let k = Math.max(0, Math.round(f * Math.pow(b, m)));
  if (k === 0) return '0';
  const den = factorize(b).map(([p, e]) => [p, e * (m + n - 1)]);
  den.forEach((d) => { while (k % d[0] === 0 && d[1] > 0) { k /= d[0]; d[1]--; } });
  return fracStr(k === 1 ? [] : factorize(k), den.filter((d) => d[1] > 0));
}
// #: Laufende Zahlen immer mit zwei Nachkommastellen, damit die Anzeige nicht springt.
function deNum(n) { return n.toFixed(2).replace('.', ','); }
function fmtLen(m) {
  const a = Math.abs(m);
  if (a >= 1) return deNum(m) + ' m';
  if (a >= 0.01) return deNum(m * 100) + ' cm';
  if (a >= 1e-3) return deNum(m * 1e3) + ' mm';
  if (a >= 1e-6) return deNum(m * 1e6) + ' µm';
  return deNum(m * 1e9) + ' nm';
}
function fmtTime(s) {
  const a = Math.abs(s);
  if (a >= 1) return deNum(s) + ' s';
  if (a >= 1e-3) return deNum(s * 1e3) + ' ms';
  return deNum(s * 1e6) + ' µs';
}

// --- Figuren (Canvas) -------------------------------------------------------------------------------------------------
// #: Achilles als einfacher Läufer, nach rechts blickend, "h" = Körperhöhe in Pixeln, "phase" = Laufphase.
function drawAchilles(ctx, x, y, h, phase) {
  const u = h / 10;
  const bob = 0.15 * u * Math.abs(Math.sin(phase));
  const hipY = y - 4.7 * u - bob, shX = x + 0.55 * u, shY = hipY - 3.1 * u;
  ctx.lineCap = 'round'; ctx.lineJoin = 'round';
  // Schatten
  ctx.fillStyle = 'rgba(0,0,0,0.18)';
  ctx.beginPath(); ctx.ellipse(x, y + 0.1 * u, 2.2 * u, 0.4 * u, 0, 0, Math.PI * 2); ctx.fill();
  const leg = (s, color) => {
    const th = 0.9 * Math.sin(phase + s), bend = 0.25 + 0.85 * Math.max(0, Math.sin(phase + s + 1.3));
    const kx = x + 2.35 * u * Math.sin(th), ky = hipY + 2.35 * u * Math.cos(th);
    const fx = kx + 2.35 * u * Math.sin(th - bend), fy = ky + 2.35 * u * Math.cos(th - bend);
    ctx.strokeStyle = color; ctx.lineWidth = 0.7 * u;
    ctx.beginPath(); ctx.moveTo(x, hipY); ctx.lineTo(kx, ky); ctx.lineTo(fx, fy); ctx.stroke();
    ctx.strokeStyle = '#5a3a22'; ctx.lineWidth = 0.55 * u; // Fuß
    ctx.beginPath(); ctx.moveTo(fx, fy); ctx.lineTo(fx + 0.8 * u, fy + 0.05 * u); ctx.stroke();
  };
  const arm = (s, color) => {
    const th = -0.95 * Math.sin(phase + s), ex = shX + 1.6 * u * Math.sin(th + 0.2), ey = shY + 0.35 * u + 1.6 * u * Math.cos(th + 0.2);
    const hx = ex + 1.5 * u * Math.sin(th + 1.35), hy = ey + 1.5 * u * Math.cos(th + 1.35);
    ctx.strokeStyle = color; ctx.lineWidth = 0.55 * u;
    ctx.beginPath(); ctx.moveTo(shX, shY + 0.35 * u); ctx.lineTo(ex, ey); ctx.lineTo(hx, hy); ctx.stroke();
  };
  leg(Math.PI, '#c28a62'); arm(0, '#c28a62');
  // Tunika
  ctx.fillStyle = '#b8322a';
  ctx.beginPath();
  ctx.moveTo(shX - 1.0 * u, shY); ctx.lineTo(shX + 1.0 * u, shY + 0.1 * u);
  ctx.lineTo(x + 1.3 * u, hipY + 1.2 * u); ctx.lineTo(x - 1.3 * u, hipY + 1.4 * u); ctx.closePath(); ctx.fill();
  leg(0, '#e0ac82'); arm(Math.PI, '#e0ac82');
  // Kopf mit Helm
  const hx = shX + 0.3 * u, hy = shY - 1.15 * u;
  ctx.fillStyle = '#e0ac82'; ctx.beginPath(); ctx.arc(hx, hy, 0.95 * u, 0, Math.PI * 2); ctx.fill();
  ctx.fillStyle = '#b8860b'; ctx.beginPath(); ctx.arc(hx, hy, 1.02 * u, Math.PI, 2 * Math.PI); ctx.closePath(); ctx.fill();
  ctx.fillStyle = '#c0392b'; ctx.beginPath(); ctx.ellipse(hx - 0.35 * u, hy - 1.15 * u, 1.0 * u, 0.38 * u, -0.35, 0, Math.PI * 2); ctx.fill();
  ctx.fillStyle = '#222'; ctx.beginPath(); ctx.arc(hx + 0.45 * u, hy - 0.1 * u, 0.09 * u, 0, Math.PI * 2); ctx.fill();
}

// #: Schildkröte, nach rechts blickend, "s" = Panzerbreite in Pixeln.
function drawTortoise(ctx, x, y, s, phase) {
  ctx.lineCap = 'round'; ctx.lineJoin = 'round';
  ctx.fillStyle = 'rgba(0,0,0,0.18)';
  ctx.beginPath(); ctx.ellipse(x, y + 0.02 * s, 0.6 * s, 0.07 * s, 0, 0, Math.PI * 2); ctx.fill();
  const legW = 0.14 * s, legH = 0.17 * s;
  [[-0.3, 0], [-0.12, Math.PI], [0.12, Math.PI], [0.3, 0]].forEach(([dx, ph], i) => {
    const lift = Math.max(0, Math.sin(phase + ph)) * 0.05 * s;
    ctx.fillStyle = i % 2 ? '#8aa65a' : '#7b9a4c';
    ctx.beginPath(); ctx.roundRect(x + dx * s - legW / 2, y - legH - lift, legW, legH + 0.01 * s, 0.05 * s); ctx.fill();
  });
  // Schwanz, Hals und Kopf
  ctx.fillStyle = '#8aa65a';
  ctx.beginPath(); ctx.moveTo(x - 0.5 * s, y - 0.2 * s); ctx.lineTo(x - 0.62 * s, y - 0.14 * s); ctx.lineTo(x - 0.48 * s, y - 0.12 * s); ctx.fill();
  ctx.strokeStyle = '#8aa65a'; ctx.lineWidth = 0.1 * s;
  ctx.beginPath(); ctx.moveTo(x + 0.42 * s, y - 0.25 * s); ctx.lineTo(x + 0.57 * s, y - 0.3 * s); ctx.stroke();
  ctx.fillStyle = '#9ab868'; ctx.beginPath(); ctx.ellipse(x + 0.62 * s, y - 0.31 * s, 0.1 * s, 0.075 * s, 0, 0, Math.PI * 2); ctx.fill();
  ctx.fillStyle = '#222'; ctx.beginPath(); ctx.arc(x + 0.66 * s, y - 0.33 * s, 0.012 * s, 0, Math.PI * 2); ctx.fill();
  // Panzer
  const cy = y - 0.17 * s, rx = 0.5 * s, ry = 0.36 * s;
  const g = ctx.createLinearGradient(0, cy - ry, 0, cy);
  g.addColorStop(0, '#7a9a46'); g.addColorStop(1, '#4f6b2c');
  ctx.fillStyle = g; ctx.strokeStyle = '#34471d'; ctx.lineWidth = 0.02 * s;
  ctx.beginPath(); ctx.ellipse(x, cy, rx, ry, 0, Math.PI, 2 * Math.PI); ctx.closePath(); ctx.fill(); ctx.stroke();
  ctx.beginPath();
  [-0.33, -0.12, 0.12, 0.33].forEach((f) => { ctx.moveTo(x + f * s, cy); ctx.quadraticCurveTo(x + f * s * 1.05, cy - ry * 0.7, x + f * s * 0.55, cy - ry * (1 - Math.abs(f) * 0.6)); });
  ctx.moveTo(x - 0.44 * s, cy - 0.12 * s); ctx.quadraticCurveTo(x, cy - 0.2 * s, x + 0.44 * s, cy - 0.12 * s);
  ctx.stroke();
}

// --- Hauptfunktion ----------------------------------------------------------------------------------------------------
export function initAchillesAnimation(containerId, options = {}) {
  const container = document.getElementById(containerId);
  if (!container) return;
  if (container.clientWidth === 0 || container.clientHeight === 0) {
    whenSized(container, () => initAchillesAnimation(containerId, options));
    return;
  }
  const width = container.clientWidth, height = container.clientHeight;
  const W = width, H = height - SLIDER_AREA;

  const canvas = document.createElement('canvas');
  const dpr = window.devicePixelRatio || 1;
  canvas.width = Math.round(W * dpr); canvas.height = Math.round(H * dpr);
  canvas.style.cssText = 'display:block; width:' + W + 'px; height:' + H + 'px;';
  container.appendChild(canvas);
  const ctx = canvas.getContext('2d');
  ctx.scale(dpr, dpr);

  let b = 2, q, tStar, xOver, nMax;               // q = 1/b: Verhältnis der Geschwindigkeiten (Schildkröte / Achilles)
  function setB(nb) {
    b = nb; q = 1 / b;
    tStar = D / (V_A * (1 - q));                   // Zeitpunkt des Überholens
    xOver = D / (1 - q);                           // Ort des Überholens
    nMax = Math.round(6 / Math.log10(b));          // Zahl der gezeigten Etappen: q^nMax etwa 1/1000000
  }
  setB([2, 3, 10].includes(options.b) ? options.b : 2);
  const marker = (n) => D * (1 - Math.pow(q, n)) / (1 - q);   // A(n)
  const xA = (t) => V_A * t, xT = (t) => D + q * V_A * t;
  let view = options.view === 'wirklichkeit' ? 'wirklichkeit' : 'zenon';
  const tMax = () => view === 'zenon' ? tStar * (1 - Math.pow(q, nMax)) : tStar * 1.25;

  // Kamera: Mitte und Breite des sichtbaren Weltbereichs (in m)
  function camTarget(v, t) {
    if (v === 'zenon') { const gap = Math.max(xT(t) - xA(t), D * Math.pow(q, nMax)); return { cx: (xA(t) + xT(t)) / 2, w: 4 * gap }; }
    const xmin = -0.08 * xOver, xmax = 1.32 * xOver;
    return { cx: (xmin + xmax) / 2, w: xmax - xmin };
  }
  let tween = null;   // { from, start } beim Wechsel der Ansicht
  function camNow(t) {
    const to = camTarget(view, t);
    if (!tween) return to;
    const p = Math.min(1, (performance.now() - tween.start) / TWEEN_MS), e = p * p * (3 - 2 * p);
    if (p >= 1) { tween = null; return to; }
    return { cx: tween.from.cx + (to.cx - tween.from.cx) * e, w: Math.exp(Math.log(tween.from.w) + (Math.log(to.w) - Math.log(tween.from.w)) * e) };
  }

  // Auswahl der Ansicht (rechts oben)
  const panel = document.createElement('div');
  panel.style.cssText = 'position:absolute; right:14px; top:12px; padding:8px 12px; font-family:' + FONT + '; font-size:17px; color:#111; background:rgba(255,255,255,0.85); border-radius:8px; text-align:right;';
  panel.innerHTML = '<div style="margin-bottom:6px;">Ansicht</div>';
  const btnWrap = document.createElement('div');
  panel.appendChild(btnWrap);
  const printView = /[?&]print-pdf/.test(window.location.search);   // Druckansicht: festes Standbild, kein Abspielen
  let notation = printView ? 'prim' : 'bruch';   // Schreibweise der Marken: 'bruch' (gekürzte Brüche) oder 'prim' (Primzahlpotenzen)
  const VIEWS = [['wirklichkeit', 'Wirklichkeit'], ['zenon', 'Zenons Ansicht']];
  const buttons = VIEWS.map(([id, label]) => {
    const b = document.createElement('button');
    b.type = 'button'; b.textContent = label;
    b.style.cssText = 'margin-left:6px; padding:4px 12px; font:inherit; border:2px solid #cc3333; border-radius:6px; cursor:pointer;';
    b.addEventListener('click', () => setView(id));
    btnWrap.appendChild(b);
    return [id, b];
  });
  function styleButtons() {
    buttons.forEach(([id, b]) => { const on = id === view; b.style.background = on ? '#cc3333' : '#fff'; b.style.color = on ? '#fff' : '#cc3333'; });
  }
  styleButtons();
  const nHead = document.createElement('div');
  nHead.style.cssText = 'margin:8px 0 6px 0;'; nHead.textContent = 'Schreibweise der Marken';
  panel.appendChild(nHead);
  const nWrap = document.createElement('div');
  panel.appendChild(nWrap);
  const nButtons = [['bruch', 'Brüche'], ['prim', 'Primzahlpotenzen']].map(([id, label]) => {
    const b = document.createElement('button');
    b.type = 'button'; b.textContent = label;
    b.style.cssText = 'margin-left:6px; padding:4px 12px; font:inherit; border:2px solid #cc3333; border-radius:6px; cursor:pointer;';
    b.addEventListener('click', () => { notation = id; styleNotation(); renderFrame(); });
    nWrap.appendChild(b);
    return [id, b];
  });
  function styleNotation() {
    nButtons.forEach(([id, b]) => { const on = id === notation; b.style.background = on ? '#cc3333' : '#fff'; b.style.color = on ? '#fff' : '#cc3333'; });
  }
  styleNotation();
  const qHead = document.createElement('div');
  qHead.style.cssText = 'margin:8px 0 6px 0;'; qHead.textContent = 'Schildkröte läuft so schnell wie Achilles mal';
  panel.appendChild(qHead);
  const qWrap = document.createElement('div');
  panel.appendChild(qWrap);
  const qButtons = [[2, '1/2'], [3, '1/3'], [10, '1/10']].map(([id, label]) => {
    const bt = document.createElement('button');
    bt.type = 'button'; bt.textContent = label;
    bt.style.cssText = 'margin-left:6px; padding:4px 12px; font:inherit; border:2px solid #cc3333; border-radius:6px; cursor:pointer;';
    bt.addEventListener('click', () => changeRatio(id));
    qWrap.appendChild(bt);
    return [id, bt];
  });
  function styleRatio() {
    qButtons.forEach(([id, bt]) => { const on = id === b; bt.style.background = on ? '#cc3333' : '#fff'; bt.style.color = on ? '#fff' : '#cc3333'; });
  }
  styleRatio();
  container.appendChild(panel);

  const hud = document.createElement('div');
  hud.style.cssText = 'position:absolute; left:14px; top:12px; padding:8px 14px; font-family:' + FONT + '; font-size:19px; line-height:1.55; color:#111; background:rgba(255,255,255,0.85); border-radius:8px; pointer-events:none;';
  container.appendChild(hud);
  const it = (s) => '<i style="font-style:italic">' + s + '</i>';

  // Regler: Zeit t
  const slider = document.createElement('input');
  slider.type = 'range'; slider.min = '0'; slider.max = '1'; slider.step = '0.0005'; slider.value = '0';
  slider.setAttribute('aria-label', 'Zeit t des Rennens');
  slider.style.cssText = 'position:absolute; left:12px; right:12px; bottom:6px; width:calc(100% - 24px); accent-color:#cc3333;';
  container.appendChild(slider);

  let clock = printView ? PRINT_T : 0, running = false, rafId = null, lastNow = 0, tweenRaf = null;

  function setView(v) {
    if (v === view) return;
    const t = Math.min(clock, tMax());
    tween = { from: camNow(t), start: performance.now() };
    view = v; styleButtons();
    clock = Math.min(clock, tMax());
    renderFrame();
    if (!tweenRaf) tweenRaf = requestAnimationFrame(tweenStep);
  }
  function changeRatio(nb) {
    if (nb === b) return;
    tween = { from: camNow(Math.min(clock, tMax())), start: performance.now() };
    setB(nb); styleRatio();
    clock = 0;
    renderFrame();
    if (!tweenRaf) tweenRaf = requestAnimationFrame(tweenStep);
  }
  function tweenStep() { tweenRaf = null; renderFrame(); if (tween) tweenRaf = requestAnimationFrame(tweenStep); }

  const GY = Math.round(H * 0.72);      // Bodenlinie
  const ACH_H = 150, TOR_W = 96;        // Figurengrößen in Pixeln

  function renderFrame() {
    const t = Math.min(clock, tMax());
    slider.value = String(t / tMax());
    const cam = camNow(t);
    const sx = (x) => W / 2 + (x - cam.cx) / cam.w * W;
    const ax = xA(t), tx = xT(t);

    // Himmel und Boden
    const sky = ctx.createLinearGradient(0, 0, 0, GY);
    sky.addColorStop(0, '#9fd0f0'); sky.addColorStop(1, '#e6f3fb');
    ctx.fillStyle = sky; ctx.fillRect(0, 0, W, GY);
    const gr = ctx.createLinearGradient(0, GY, 0, H);
    gr.addColorStop(0, '#7fb05a'); gr.addColorStop(1, '#4e8a3a');
    ctx.fillStyle = gr; ctx.fillRect(0, GY, W, H - GY);
    ctx.fillStyle = '#d8c79a'; ctx.fillRect(0, GY, W, 14);   // Laufbahn
    ctx.strokeStyle = '#8c7b4a'; ctx.lineWidth = 2;
    ctx.beginPath(); ctx.moveTo(0, GY); ctx.lineTo(W, GY); ctx.stroke();

    // Skala auf der Bahn: Teilstriche in Zweierpotenzen, die beim Zoomen weich ein- und ausgeblendet werden
    const k = Math.log2(cam.w / 15), kf = Math.floor(k), fr = k - kf, sp = Math.pow(2, kf);
    const i0 = Math.floor((cam.cx - cam.w / 2) / sp), i1 = Math.ceil((cam.cx + cam.w / 2) / sp);
    ctx.lineWidth = 2;
    for (let i = i0; i <= i1; i++) {
      const even = i % 2 === 0, a = even ? 0.55 : 0.55 * (1 - fr);
      if (a <= 0.01) continue;
      ctx.strokeStyle = 'rgba(90,70,30,' + a + ')';
      const px = sx(i * sp);
      ctx.beginPath(); ctx.moveTo(px, GY + 1); ctx.lineTo(px, GY + (even ? 14 : 8)); ctx.stroke();
    }

    // Ortsmarken A(n): bereits erreicht grau, das Ziel der laufenden Etappe rot
    const r = Math.max(1 - t / tStar, 1e-12);
    const passed = Math.floor(Math.log(r) / Math.log(q) + 1e-9);   // Zahl der Marken, die Achilles schon passiert hat
    const nEt = Math.min(passed + 1, nMax);
    ctx.font = '600 20px ' + FONT; ctx.textAlign = 'center';
    let lastLabelX = -1e9;
    for (let n = Math.min(nEt + 8, nMax + 6); n >= 1; n--) {
      const px = sx(marker(n));
      if (px < -40 || px > W + 40) continue;
      const isTarget = view === 'zenon' && n === nEt, color = isTarget ? '#c0392b' : '#6b6b6b';
      ctx.strokeStyle = color; ctx.fillStyle = color; ctx.lineWidth = isTarget ? 4 : 3;
      ctx.beginPath(); ctx.moveTo(px, GY); ctx.lineTo(px, GY - 78); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(px, GY - 78); ctx.lineTo(px + 26, GY - 69); ctx.lineTo(px, GY - 60); ctx.closePath(); ctx.fill();
      const txt = 'A' + sub(n) + ' = ' + (notation === 'prim' ? markerPrimeFraction(b, n) : markerFraction(b, n)) + ' · ' + D + ' m', tw = ctx.measureText(txt).width;
      if (Math.abs(px - lastLabelX) > tw + 14) { ctx.fillText(txt, px + 2, GY - 86); lastLabelX = px; }
    }
    // Startfähnchen A₀ bei 0 m (Start des Achilles), Bezugspunkt aller Ortsangaben
    const x0 = sx(0);
    if (x0 > -40 && x0 < W + 40) {
      ctx.strokeStyle = '#6b6b6b'; ctx.fillStyle = '#6b6b6b'; ctx.lineWidth = 3;
      ctx.beginPath(); ctx.moveTo(x0, GY); ctx.lineTo(x0, GY - 78); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(x0, GY - 78); ctx.lineTo(x0 + 26, GY - 69); ctx.lineTo(x0, GY - 60); ctx.closePath(); ctx.fill();
      ctx.fillText('A₀ = 0 m', x0 + 2, GY - 86);
    }
    if (view === 'wirklichkeit') { // Überholpunkt
      const px = sx(xOver);
      ctx.strokeStyle = '#d4a017'; ctx.fillStyle = '#d4a017'; ctx.lineWidth = 4;
      ctx.beginPath(); ctx.moveTo(px, GY); ctx.lineTo(px, GY - 120); ctx.stroke();
      ctx.beginPath(); ctx.arc(px, GY - 128, 9, 0, Math.PI * 2); ctx.fill();
      ctx.fillStyle = '#7a5a00'; ctx.font = '600 20px ' + FONT; ctx.fillText('Überholpunkt', px, GY - 148);
    }

    // Figuren: Schildkröte (langsamer Schritt), Achilles (Laufschritt, solange er läuft)
    drawTortoise(ctx, sx(tx), GY + 4, TOR_W, t * 4);
    drawAchilles(ctx, sx(ax), GY + 4, ACH_H, t * 2 * Math.PI * 2.2);

    // Maßlinie des Abstands zwischen Achilles und Schildkröte
    const gapM = tx - ax, by = GY - 215;
    const bx0 = sx(ax), bx1 = sx(tx);
    if (Math.abs(bx1 - bx0) > 6) {
      ctx.strokeStyle = '#b3261e'; ctx.fillStyle = '#b3261e'; ctx.lineWidth = 3;
      ctx.beginPath(); ctx.moveTo(bx0, by); ctx.lineTo(bx1, by); ctx.moveTo(bx0, by - 9); ctx.lineTo(bx0, by + 9); ctx.moveTo(bx1, by - 9); ctx.lineTo(bx1, by + 9); ctx.stroke();
    }
    // Im Modus "Primzahlpotenzen" (Zenons Ansicht): der stetig laufende Rest, auf ein feines Raster gerundet, als Bruch.
    const restPrim = '≈ ' + restPrimeFraction(b, nEt, gapM / (D * Math.pow(q, nEt - 1))) + ' · ' + D + ' m';
    let label = gapM >= 0 ? (view === 'zenon' ? 'Rest bis zur Schildkröte: ' : 'Abstand: ') + (view === 'zenon' && notation === 'prim' ? restPrim : fmtLen(gapM)) : 'Achilles liegt vorn: ' + fmtLen(-gapM);
    ctx.font = '600 24px ' + FONT; ctx.textAlign = 'center';
    const lw = ctx.measureText(label).width + 20, lx = Math.min(Math.max((bx0 + bx1) / 2, lw / 2 + 4), W - lw / 2 - 4);
    ctx.fillStyle = 'rgba(255,255,255,0.88)'; ctx.beginPath(); ctx.roundRect(lx - lw / 2, by - 44, lw, 32, 7); ctx.fill();
    ctx.fillStyle = '#b3261e'; ctx.fillText(label, lx, by - 20);

    // Schluss von Zenons Ansicht
    if (view === 'zenon' && t >= tMax() - 1e-9 && !tween) {
      ctx.font = '600 30px ' + FONT; ctx.fillStyle = '#222';
      ctx.fillText('… und so weiter: Es kommen immer weitere Etappen.', W / 2, 150);
    }

    // Beschriftung links oben
    let text = it('t') + ' = ' + deNum(t) + ' s';
    if (view === 'zenon') {
      const g = D * Math.pow(q, nEt - 1);
      text += '<br>Etappe ' + it('n') + ' = ' + nEt + ' (Ziel A' + sub(nEt) + ')<br>Länge der Etappe: ' + (notation === 'prim' ? etappeFraction(b, nEt) + ' · ' + D + ' m' : fmtLen(g)) + '<br>Dauer der Etappe: ' + fmtTime(g / V_A);
    } else {
      text += '<br>Achilles: ' + String(V_A).replace('.', ',') + ' m/s, Schildkröte: ' + (Number.isInteger(q * V_A) ? String(q * V_A) : deNum(q * V_A)) + ' m/s';
    }
    hud.innerHTML = text;
  }

  function animate(now) {
    if (!running) return;
    const dt = Math.min(0.05, (now - lastNow) / 1000);
    lastNow = now;
    clock += dt * SPEED;
    if (clock > tMax() + HOLD) clock = 0;
    renderFrame();
    rafId = requestAnimationFrame(animate);
  }
  function start() { if (running) return; running = true; lastNow = performance.now(); rafId = requestAnimationFrame(animate); playControl.refresh(); }
  function stop() { running = false; if (rafId) cancelAnimationFrame(rafId); playControl.refresh(); }
  slider.addEventListener('input', () => { stop(); clock = parseFloat(slider.value) * tMax(); renderFrame(); });

  // #: Ein Ziehen soll die Zeit nicht anhalten (hier nicht nötig, aber gleiches Verhalten wie bei den 3D-Animationen).
  const playControl = addPlayControl({
    container, canvas, slider, accent: '#cc3333',
    isRunning: () => running,
    onToggle: () => { if (running) stop(); else start(); },
    texts: { pause: 'Zeit anhalten', play: 'Zeit fortsetzen' },
  });

  // #: Nur während die Folie sichtbar ist laufen lassen (reveal.js markiert sie mit "present").
  function syncWithSlide() {
    const section = container.closest('section');
    if (!printView && section && section.classList.contains('present')) start(); else stop();
    renderFrame();
  }
  // #: Der Browser (vor allem Safari) kann den Inhalt einer Zeichenfläche verwerfen, wenn man zwischendurch woanders war
  // (anderer Tab, anderes Programm, ausgeblendete Folie). Läuft die Animation, wird sofort neu gezeichnet; steht sie, bleibt
  // die Fläche leer. Deshalb zusätzlich neu zeichnen, sobald Seite oder Folie wieder sichtbar werden.
  document.addEventListener('visibilitychange', () => { if (!document.hidden) renderFrame(); });
  window.addEventListener('focus', () => renderFrame());
  window.addEventListener('pageshow', () => renderFrame());
  if (typeof IntersectionObserver === 'function') new IntersectionObserver((entries) => { if (entries.some((e) => e.isIntersecting)) renderFrame(); }).observe(container);
  new ResizeObserver(() => { if (container.clientWidth > 0) renderFrame(); }).observe(container);
  syncWithSlide();
  if (window.Reveal && typeof window.Reveal.on === 'function') {
    window.Reveal.on('slidechanged', syncWithSlide);
    window.Reveal.on('ready', syncWithSlide);
  } else {
    start();
  }
  renderFrame();
}

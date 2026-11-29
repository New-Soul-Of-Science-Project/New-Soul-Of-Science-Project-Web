// #: Live-Animation für den Vortrag "Wie lang ist der Moment in Zenons Pfeilflug?" - das Teilungsraster der Strecke von 0 bis 1.
// Die natürlichen Zahlen n = 1, 2, 3, ... kommen der Reihe nach hinzu. Von den Primfaktoren jeder Zahl werden nur die
// noch fehlenden gesammelt; so ist die Zahl der Teile N immer das kleinste gemeinsame Vielfache der Zahlen 1 bis n
// (wie die Konstruktion in "Zwei-Konstruktionen-von-s-3D.html"). Alle früheren Teilpunkte bleiben erhalten. Die Farbe
// eines Teilpunkts zeigt, durch welche Primzahl er neu hinzugekommen ist. Die Lupe darunter zeigt die Umgebung eines
// gesuchten Punkts (anfangs 1/3, auf beiden Strecken mit der Maus verschiebbar) und vergrößert so stark, dass immer
// etwa gleich viele Teile sichtbar sind.
// Der Regler unten läuft durch die Zahlen n. Klick in die Grafik oder das Symbol links vor dem Regler spielt
// eine feste Folge ab. Zweidimensional auf Canvas.
import { addPlayControl, whenSized } from './Animation-Werkzeuge.js?v=2';

// --- Modell -----------------------------------------------------------------------------------------------------------
const PRIMES = [2, 3, 5, 7];
const COLORS = { 1: '#222', 2: '#1f6fb4', 3: '#c8262b', 5: '#238b23', 7: '#c97a00' };
const N_TOP = 10;                     // größte gezeigte Zahl n (N = 2520)
const STEP_S = 2.4;                   // s je Schritt beim Abspielen
const HOLD_S = 4.0;                   // s Ruhe am Ende vor dem Neustart
const GROW_MS = 700;                  // Wachsen der neuen Teilstriche
const LENS_GAPS = 24;                 // etwa so viele Teile zeigt die Lupe
const SLIDER_AREA = 34;               // px unten für den Regler
const FONT = '"Open Sans", Arial, sans-serif';

// --- Hilfen -----------------------------------------------------------------------------------------------------------
const SUP = '⁰¹²³⁴⁵⁶⁷⁸⁹';
function sup(n) { return String(n).split('').map((c) => SUP[+c]).join(''); }
function gcd(a, b) { while (b) { [a, b] = [b, a % b]; } return a; }
function fraction(k, n) {
  if (k === 0) return '0';
  const d = gcd(k, n);
  return d === n ? String(k / d) : (k / d) + '/' + (n / d);
}
// #: Einfacher Bruch p/q (q bis 12) in der Nähe von x, sonst null - damit die Lupe dort einrastet.
function simpleFraction(x, tolerance) {
  let best = null;
  for (let q = 2; q <= 12; q++) {
    const p = Math.round(x * q);
    if (p <= 0 || p >= q || gcd(p, q) !== 1) continue;
    const dist = Math.abs(x - p / q);
    if (dist <= tolerance && (!best || dist < best.dist)) best = { p, q, dist };
  }
  return best;
}

// #: Primfaktorzerlegung als Liste [[p, e], ...].
function factorize(m) {
  const f = [];
  for (let p = 2; m > 1; p++) { let e = 0; while (m % p === 0) { m /= p; e++; } if (e) f.push([p, e]); }
  return f;
}
// #: STEPS[i] = Faktor, um den N beim Hinzukommen der Zahl n = i + 2 wächst (1: schon enthalten).
const STEPS = [];
for (let n = 2, N = 1; n <= N_TOP; n++) { const factor = n / gcd(N, n); STEPS.push(factor); N *= factor; }

// --- Hauptfunktion ----------------------------------------------------------------------------------------------------
export function initRasterAnimation(containerId) {
  const container = document.getElementById(containerId);
  if (!container) return;
  if (container.clientWidth === 0 || container.clientHeight === 0) {
    whenSized(container, () => initRasterAnimation(containerId));
    return;
  }
  const W = container.clientWidth, H = container.clientHeight - SLIDER_AREA;
  container.style.background = '#f7f5ec';
  container.setAttribute('data-prevent-swipe', '');

  const canvas = document.createElement('canvas');
  const dpr = window.devicePixelRatio || 1;
  canvas.width = Math.round(W * dpr); canvas.height = Math.round(H * dpr);
  canvas.style.cssText = 'display:block; width:' + W + 'px; height:' + H + 'px; touch-action:none;';
  container.appendChild(canvas);
  const ctx = canvas.getContext('2d');
  ctx.scale(dpr, dpr);

  const history = STEPS;               // Faktor je Schritt
  let step = 0;                        // gezeigter Schritt (0: n = 1, die ungeteilte Strecke)
  let target = { p: 1, q: 3, x: 1 / 3 };  // gesuchter Punkt; q = 0: frei gewählte Stelle ohne einfachen Bruch
  let grownAt = 0, growRaf = null;
  let heldStart = null;                // linker Rand der Lupe, solange die Markierung in der Lupe gezogen wird
  const partsAt = (i) => history.slice(0, i).reduce((n, p) => n * p, 1);

  // Maße
  const X0 = 60, X1 = W - 60, LEN = X1 - X0;
  const Y_MAIN = Math.round(H * 0.40), Y_LENS = Math.round(H * 0.78);
  const sx = (x) => X0 + x * LEN;

  // Anzeige links oben
  const hud = document.createElement('div');
  hud.style.cssText = 'position:absolute; left:14px; top:10px; font-family:' + FONT + '; font-size:24px; line-height:1.5; color:#111; pointer-events:none;';
  container.appendChild(hud);

  // Knöpfe rechts oben
  const panel = document.createElement('div');
  panel.style.cssText = 'position:absolute; right:14px; top:12px; font-family:' + FONT + '; font-size:19px; text-align:right;';
  function makeButton(label, color, onClick) {
    const bt = document.createElement('button');
    bt.type = 'button'; bt.textContent = label;
    bt.style.cssText = 'margin-left:8px; padding:6px 16px; font:inherit; font-weight:600; border:2px solid ' + color + '; color:' + color + '; background:#fff; border-radius:6px; cursor:pointer;';
    bt.addEventListener('click', onClick);
    panel.appendChild(bt);
    return bt;
  }
  makeButton('n zurück', '#4a7a3a', () => go(step - 1));
  makeButton('n weiter', '#4a7a3a', () => go(step + 1));
  makeButton('Zurücksetzen', '#555', () => go(0));
  container.appendChild(panel);

  // Regler: Teilungsschritt
  const slider = document.createElement('input');
  slider.type = 'range'; slider.min = '0'; slider.step = '1'; slider.value = '0';
  slider.setAttribute('aria-label', 'Zahl n');
  slider.style.cssText = 'position:absolute; left:12px; right:12px; bottom:6px; width:calc(100% - 24px); accent-color:#4a7a3a;';
  container.appendChild(slider);

  function grow() {
    grownAt = performance.now();
    if (!growRaf) growRaf = requestAnimationFrame(growStep);
  }
  function growStep() {
    growRaf = null; renderFrame();
    if (performance.now() - grownAt < GROW_MS) growRaf = requestAnimationFrame(growStep);
  }
  // #: Zu Schritt "s" gehen (Abspielen anhalten); beim Vorwärtsgehen wachsen die neuen Striche.
  function go(s) {
    stop();
    const next = Math.min(Math.max(s, 0), STEPS.length);
    if (next > step) { step = next; grow(); } else step = next;
    renderFrame();
  }

  // #: Teilstriche eines Bereichs [a, b] zeichnen: ältere Punkte länger und obenauf, neue wachsen aus der Strecke heraus.
  function drawTicks(a, b, map, y, base, labels) {
    const N = partsAt(step);
    const parts = []; for (let i = 0, n = 1; i <= step; i++) { parts.push(n); n *= history[i] || 1; }
    const growth = Math.min(1, (performance.now() - grownAt) / GROW_MS);
    const buckets = parts.map(() => []);
    const k0 = Math.max(0, Math.ceil(a * N - 1e-9)), k1 = Math.min(N, Math.floor(b * N + 1e-9));
    for (let k = k0; k <= k1; k++) {
      let i = 0; while ((k * parts[i]) % N !== 0) i++;
      buckets[i].push(k);
    }
    const gapPx = (map(a + 1 / N) - map(a));
    for (let i = step; i >= 0; i--) {
      const color = i === 0 ? '#222' : COLORS[history[i - 1]];
      let h = base * (i === 0 ? 1 : Math.max(0.35, 1 - 0.1 * i));
      if (i === step && i > 0) h *= growth;
      ctx.strokeStyle = color;
      ctx.lineWidth = Math.max(1, Math.min(4, gapPx * 0.45));
      ctx.beginPath();
      buckets[i].forEach((k) => { const px = map(k / N); ctx.moveTo(px, y - h); ctx.lineTo(px, y + h); });
      ctx.stroke();
      if (labels && gapPx >= 46) {
        ctx.fillStyle = color; ctx.font = '600 ' + (gapPx >= 70 ? 20 : 16) + 'px ' + FONT; ctx.textAlign = 'center';
        buckets[i].forEach((k) => {
          const txt = fraction(k, N);
          if (ctx.measureText(txt).width < gapPx - 4) ctx.fillText(txt, map(k / N), y + base + 24);
        });
      }
    }
  }

  function renderFrame() {
    const N = partsAt(step);
    slider.max = String(STEPS.length); slider.value = String(step);
    ctx.fillStyle = '#f7f5ec'; ctx.fillRect(0, 0, W, H);

    // ganze Strecke
    ctx.strokeStyle = '#333'; ctx.lineWidth = 3;
    ctx.beginPath(); ctx.moveTo(X0, Y_MAIN); ctx.lineTo(X1, Y_MAIN); ctx.stroke();
    drawTicks(0, 1, sx, Y_MAIN, 42, true);

    // Ausschnitt der Lupe
    const wl = Math.min(0.5, LENS_GAPS / N);
    const a = heldStart !== null ? heldStart : Math.min(Math.max(target.x - wl / 2, 0), 1 - wl), b = a + wl;
    const lx = (x) => X0 + (x - a) / wl * LEN;
    const bx0 = sx(a), bx1 = Math.max(sx(b), sx(a) + 3);
    ctx.fillStyle = 'rgba(74,122,58,0.14)';
    ctx.beginPath(); ctx.moveTo(bx0, Y_MAIN + 50); ctx.lineTo(bx1, Y_MAIN + 50); ctx.lineTo(X1, Y_LENS - 62); ctx.lineTo(X0, Y_LENS - 62); ctx.closePath(); ctx.fill();
    ctx.fillStyle = '#fff'; ctx.fillRect(X0 - 30, Y_LENS - 62, LEN + 60, 124);
    ctx.strokeStyle = '#4a7a3a'; ctx.lineWidth = 2; ctx.strokeRect(X0 - 30, Y_LENS - 62, LEN + 60, 124);
    ctx.strokeStyle = '#333'; ctx.lineWidth = 3;
    ctx.beginPath(); ctx.moveTo(X0, Y_LENS); ctx.lineTo(X1, Y_LENS); ctx.stroke();
    drawTicks(a, b, lx, Y_LENS, 30, true);

    // gesuchter Punkt auf beiden Strecken
    const hit = target.q ? N % target.q === 0 : false;
    const mark = (px, y, h) => {
      ctx.strokeStyle = '#6a2c91'; ctx.fillStyle = '#6a2c91'; ctx.lineWidth = 2;
      ctx.setLineDash([6, 5]); ctx.beginPath(); ctx.moveTo(px, y - h); ctx.lineTo(px, y + (hit ? 0 : 12)); ctx.stroke(); ctx.setLineDash([]);
      ctx.beginPath(); ctx.moveTo(px, y - h); ctx.lineTo(px - 10, y - h - 14); ctx.lineTo(px + 10, y - h - 14); ctx.closePath(); ctx.fill();
      if (hit) { ctx.beginPath(); ctx.arc(px, y, 8, 0, Math.PI * 2); ctx.fill(); }
    };
    mark(sx(target.x), Y_MAIN, 52);
    mark(lx(target.x), Y_LENS, 40);

    // Meldung zum gesuchten Punkt
    const name = target.q ? target.p + '/' + target.q : target.x.toFixed(4).replace('.', ',');
    let msg;
    if (hit) msg = name + ' ist ein Teilpunkt.';
    else {
      const k = Math.round(target.x * N);
      msg = (target.q ? name + ' ist noch kein Teilpunkt. ' : 'Gewählte Stelle ' + name + '. ') + 'Nächster Teilpunkt: ' + fraction(k, N);
    }
    ctx.font = '600 24px ' + FONT; ctx.textAlign = 'center'; ctx.fillStyle = '#6a2c91';
    ctx.fillText(msg, W / 2, Y_LENS - 74);

    // Anzeige links oben: die hinzukommende Zahl n mit ihren Primfaktoren, darunter das gesammelte N
    const n = step + 1;
    const col = (p, txt) => '<span style="color:' + COLORS[p] + '; font-weight:700;">' + txt + '</span>';
    const powers = (m) => factorize(m).map(([p, e]) => col(p, p + (e > 1 ? sup(e) : ''))).join(' · ');
    let text;
    if (n === 1) text = 'Zahl <i>n</i> = 1: die ganze Strecke<br><i>N</i> = 1 Teil';
    else {
      const factor = STEPS[step - 1], f = factorize(n);
      text = 'Zahl <i>n</i> = <b>' + n + '</b>' + (f.length === 1 && f[0][1] === 1 ? ', eine Primzahl' : ' = ' + powers(n)) + ': ';
      text += factor > 1 ? 'neu ist der Faktor ' + col(factor, factor) : 'schon ganz enthalten';
      text += '<br><i>N</i> = ' + powers(N) + (factorize(N).length > 1 || factorize(N)[0][1] > 1 ? ' = ' + N : '') + ' Teile, teilbar durch alle Zahlen von 1 bis ' + n;
    }
    hud.innerHTML = text + '<br>Abstand zweier Teilpunkte: ' + (N === 1 ? '1' : '1/' + N);
  }

  // --- Markierung verschieben (auf beiden Strecken) -------------------------------------------------------------------
  // #: In der Lupe bleibt der Ausschnitt während des Ziehens stehen, sonst liefe er unter der Maus davon; beim Loslassen
  // rückt die Markierung wieder in die Mitte.
  let dragging = null, dragged = false;
  function pointer(e) {
    const r = canvas.getBoundingClientRect();
    return { x: (e.clientX - r.left) / r.width * W, y: (e.clientY - r.top) / r.height * H };
  }
  const bandAt = (y) => Math.abs(y - Y_MAIN) <= 75 ? 'main' : (Math.abs(y - Y_LENS) <= 62 ? 'lens' : null);
  function setTarget(px) {
    const wl = Math.min(0.5, LENS_GAPS / partsAt(step));
    const frac = Math.min(1, Math.max(0, (px - X0) / LEN));
    const x = heldStart !== null ? heldStart + frac * wl : frac;
    const s = simpleFraction(x, 8 / LEN * (heldStart !== null ? wl : 1));
    target = s ? { p: s.p, q: s.q, x: s.p / s.q } : { p: 0, q: 0, x };
    renderFrame();
  }
  canvas.addEventListener('pointerdown', (e) => {
    const p = pointer(e), band = bandAt(p.y);
    dragged = false;
    if (!band) return;
    stop();
    if (band === 'lens') {
      const wl = Math.min(0.5, LENS_GAPS / partsAt(step));
      heldStart = Math.min(Math.max(target.x - wl / 2, 0), 1 - wl);
    }
    dragging = e.pointerId; dragged = true;
    canvas.setPointerCapture(e.pointerId);
    setTarget(p.x);
  });
  canvas.addEventListener('pointermove', (e) => {
    const p = pointer(e);
    if (dragging === e.pointerId) setTarget(p.x);
    canvas.style.cursor = dragging !== null || bandAt(p.y) ? 'ew-resize' : 'pointer';
  });
  const release = () => { dragging = null; heldStart = null; renderFrame(); };
  canvas.addEventListener('pointerup', release);
  canvas.addEventListener('pointercancel', release);
  // #: Vor "addPlayControl" angemeldet: ein Klick, der die Lupe verschiebt, soll nicht zugleich abspielen oder anhalten.
  canvas.addEventListener('click', (e) => { if (dragged) { e.stopImmediatePropagation(); dragged = false; } });

  // --- Abspielen ------------------------------------------------------------------------------------------------------
  let running = false, timer = null;
  function tick() {
    if (!running) return;
    if (step >= STEPS.length) step = 0; else { step++; grow(); }
    renderFrame();
    timer = setTimeout(tick, (step >= STEPS.length ? HOLD_S : STEP_S) * 1000);
  }
  function start() {
    if (running) return;
    if (step >= STEPS.length) step = 0;
    running = true; timer = setTimeout(tick, STEP_S * 1000); renderFrame(); playControl.refresh();
  }
  function stop() { running = false; clearTimeout(timer); playControl.refresh(); }
  slider.addEventListener('input', () => go(parseInt(slider.value, 10)));

  const playControl = addPlayControl({
    container, canvas, slider, accent: '#4a7a3a',
    isRunning: () => running,
    onToggle: () => { if (running) stop(); else start(); },
    texts: { pause: 'Teilung anhalten', play: 'Teilung abspielen' },
  });

  // #: Beim Betreten der Folie beginnt die Folge von vorn; außerhalb der Folie steht sie.
  let present = false;
  function syncWithSlide() {
    const section = container.closest('section');
    const now = !!(section && section.classList.contains('present'));
    if (now && !present) { stop(); step = 0; start(); }
    if (!now) stop();
    present = now;
    renderFrame();
  }
  // #: Der Browser (vor allem Safari) kann den Inhalt einer Zeichenfläche verwerfen - dann neu zeichnen.
  document.addEventListener('visibilitychange', () => { if (!document.hidden) renderFrame(); });
  window.addEventListener('focus', () => renderFrame());
  window.addEventListener('pageshow', () => renderFrame());
  if (typeof IntersectionObserver === 'function') new IntersectionObserver((entries) => { if (entries.some((e) => e.isIntersecting)) renderFrame(); }).observe(container);
  new ResizeObserver(() => { if (container.clientWidth > 0) renderFrame(); }).observe(container);
  if (window.Reveal && typeof window.Reveal.on === 'function') {
    window.Reveal.on('slidechanged', syncWithSlide);
    window.Reveal.on('ready', syncWithSlide);
    syncWithSlide();
  } else {
    start();
  }
  renderFrame();
}

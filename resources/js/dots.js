/*
 * The pictures made of dots: the two logos in the hero, the requests that change lanes and the bars
 * of the benchmark. The edges between night and day are a background in site.css.
 *
 * Each [data-dots="logos|lanes|fill"] box gets a canvas of its own, so its dots move with the page.
 * One WebGL2 context, off the page, draws them all.
 */

const ROUTES = 6;

const vertex = `#version 300 es
void main() { gl_Position = vec4(vec2(gl_VertexID & 1, gl_VertexID >> 1) * 4.0 - 1.0, 0.0, 1.0); }`;

const picture = `#version 300 es
precision highp float;
out vec4 color;

uniform float time, ratio;
uniform vec2 view, pitch;
uniform vec2 bar; // rust, share. A share below zero stands for the lanes.
uniform float routes[${ROUTES}];

const vec3 indigo = vec3(0.294, 0.310, 0.627);
const vec3 lavender = vec3(0.561, 0.584, 0.949);
const vec3 rust = vec3(0.761, 0.255, 0.047);
const vec3 orange = vec3(1.0, 0.416, 0.102);

float bell(float x, float w) { return exp(-(x / w) * (x / w)); }
float ramp(float a, float b, float x) { float t = clamp((x - a) / (b - a), 0.0, 1.0); return t * t * (3.0 - 2.0 * t); }

float silk(vec2 p, float t) {
  vec2 q = p / vec2(960.0, 540.0);
  float bend = 0.55 * sin(q.x * 1.5 + t * 0.5) + 0.25 * sin(q.y * 2.1 - t * 0.35);
  return 0.5 + 0.5 * sin((q.y * 1.25 + q.x * 0.75 + bend) * 3.6 - t * 1.15);
}

/* Requests come in on the left and part ways: PHP's lane on top, Rust's below. */
void drawLanes(vec2 p, inout vec3 c, inout float s) {
  vec2 q = p / view;
  float ends = ramp(0.0, 0.05, q.x) * ramp(1.0, 0.95, q.x);
  float split = ramp(0.24, 0.62, q.x);
  float up = mix(0.5, 0.2, split), down = mix(0.5, 0.8, split);
  float thick = 0.085;
  float php = bell(q.y - up, thick), warm = bell(q.y - down, thick);
  s = 0.15 * max(php, warm) * ends;
  c = mix(lavender, orange, warm / (php + warm + 0.001));
  c = mix(c, vec3(0.72, 0.68, 0.64), 1.0 - split);
  float best = 0.0;
  for (int k = 0; k < 12; k++) {
    float seed = float(k) + 0.35 * sin(float(k) * 12.9);
    float x = fract(seed / 12.0 + time * 0.045);
    float on = routes[k % ${ROUTES}];
    float y = mix(0.5, mix(0.2, 0.8, on), ramp(0.24, 0.62, x));
    vec2 d = vec2((q.x - x) * view.x / 17.0, (q.y - y) * view.y / 17.0);
    float hit = exp(-dot(d, d));
    if (hit > best) {
      best = hit;
      vec3 tint = mix(indigo, rust, on);
      c = mix(c, mix(tint, mix(lavender, orange, on), 0.35 * ramp(0.6, 1.0, hit)), ramp(0.05, 0.3, hit));
    }
  }
  s = max(s, 0.46 * pow(best, 0.62) * ends);
}

void drawBar(vec2 p, inout vec3 c, inout float s) {
  float inside = ramp(5.0, -5.0, p.x - view.x * bar.y);
  float light = silk((p + vec2(0.0, 90.0 * bar.x)) * vec2(2.2, 1.0), time * 1.4);
  s = mix(0.11, 0.38 + 0.06 * light, inside);
  c = mix(vec3(0.73, 0.68, 0.64), mix(mix(indigo, lavender, light * 0.55), mix(rust, orange, light * 0.8), bar.x), inside);
}

void main() {
  vec2 p = vec2(gl_FragCoord.x / ratio, view.y - gl_FragCoord.y / ratio);
  vec2 middle = (floor(p / pitch) + 0.5) * pitch;
  vec3 c = vec3(0.0);
  float s = 0.0;
  if (bar.y < 0.0) drawLanes(middle, c, s);
  else drawBar(middle, c, s);
  float soft = 0.75 / ratio;
  float inside = smoothstep(soft, -soft, length(p - middle) - min(s, 1.0) * pitch.y) * step(0.004, s);
  color = vec4(c * inside, inside);
}`;

// The two logos in the hero: the middle and the width of each, in widths of their box.
const PHP = [0.37, 0.255, 0.7];
const RUST = [0.665, 0.43, 0.6];

/* The PHP and the Rust logo, one over the other. */
const logo = `#version 300 es
precision highp float;
uniform sampler2D logos; // how much of each dot's square PHP (red) and Rust (green) cover
uniform vec2 view;
uniform float cols, time, ratio;
out vec4 tint;

float ramp(float a, float b, float x) { float t = clamp((x - a) / (b - a), 0.0, 1.0); return t * t * (3.0 - 2.0 * t); }

void main() {
  ivec2 cell = ivec2(gl_VertexID % int(cols), gl_VertexID / int(cols));
  vec2 uv = (vec2(cell) + 0.5) / cols; // both in widths of the box
  vec2 cover = texelFetch(logos, cell, 0).rg;

  // Where the logos overlap, PHP's dots turn into Rust's across a slanted seam, which sways a little.
  // Outside the overlap each logo keeps all of its dots.
  vec2 off = uv - vec2(0.53, 0.36);
  float rust = ramp(-0.045, 0.045, dot(off, vec2(0.8, 0.6)) + 0.007 * sin(dot(off, vec2(-0.6, 0.8)) * 14.0 + time * 0.6));
  float oval = length((uv - vec2(${PHP[0]}, ${PHP[1]})) / vec2(0.5, 0.264)) - ${PHP[2]};
  float gear = length(uv - vec2(${RUST[0]}, ${RUST[1]})) * 2.0 - ${RUST[2]};
  rust = max(rust, step(0.0, oval)) * step(gear, 0.0);

  // Light from the upper left, and a slow swell over it.
  float swell = 0.5 + 0.5 * sin(uv.x * 4.2 + uv.y * 5.4 - time * 0.55 + 0.6 * sin(uv.y * 3.0 + time * 0.2));
  float lit = clamp(1.05 - dot(uv, vec2(0.35, 0.7)) + 0.34 * (swell - 0.5), 0.0, 1.0);
  vec3 violet = mix(vec3(0.330, 0.340, 0.680), vec3(0.640, 0.660, 0.965), lit);
  vec3 orange = mix(vec3(0.700, 0.235, 0.050), vec3(1.000, 0.500, 0.190), lit);
  tint = vec4(mix(violet, orange, rust), 1.0);

  float size = sqrt(ramp(0.2, 0.95, mix(cover.r, cover.g, rust))) * (0.5 + 0.37 * lit) * view.x / cols * ratio;
  vec2 at = uv * view.x / view;
  gl_PointSize = size + 1.0;
  gl_Position = size > 0.4 * view.x / cols * ratio ? vec4(at.x * 2.0 - 1.0, 1.0 - at.y * 2.0, 0.0, 1.0) : vec4(2.0, 2.0, 2.0, 1.0);
}`;

const dot = `#version 300 es
precision highp float;
in vec4 tint;
out vec4 color;
void main() {
  float d = length(gl_PointCoord - 0.5);
  color = vec4(tint.rgb, smoothstep(0.5, 0.5 - fwidth(gl_PointCoord.x) * 1.2, d));
}`;

const boxes = [...document.querySelectorAll('[data-dots]')];

if (boxes.length) {
    const canvas = document.createElement('canvas');
    const gl = canvas.getContext('webgl2', { antialias: false, powerPreference: 'low-power' });
    if (gl) start(canvas, gl);
}

function start(canvas, gl) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const pause = document.querySelector('[data-dots-pause]');
    const still = { matches: reduced.matches };
    const switches = [...document.querySelectorAll('[data-dots-route]')].slice(0, ROUTES);
    const onRust = (element) => Number(element.getAttribute('aria-checked') === 'true');
    const routes = switches.map(onRust);
    const pictures = boxes.map((box) => ({ box, kind: box.dataset.dots, paper: document.createElement('canvas'), share: 0, seen: false }));

    let programs;
    let ratio;
    let cols; // dots in a row of the logos

    const compile = (source, points = vertex) => {
        const program = gl.createProgram();
        for (const [type, text] of [[gl.VERTEX_SHADER, points], [gl.FRAGMENT_SHADER, source]]) {
            const shader = gl.createShader(type);
            gl.shaderSource(shader, text);
            gl.compileShader(shader);
            gl.attachShader(program, shader);
        }
        gl.linkProgram(program);
        if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return null;
        const names = {};
        for (let i = 0; i < gl.getProgramParameter(program, gl.ACTIVE_UNIFORMS); i++) {
            const { name } = gl.getActiveUniform(program, i);
            names[name.replace('[0]', '')] = gl.getUniformLocation(program, name);
        }
        return { program, at: names };
    };

    const setUp = () => {
        programs = [compile(picture), compile(dot, logo)];
        gl.bindVertexArray(gl.createVertexArray());
        gl.enable(gl.BLEND);
        cols = 0;
        return programs.every(Boolean);
    };

    // Both logos go into one small picture with a pixel per dot. The browser's own smoothing gives the
    // dots on an outline their smaller size.
    const loadLogos = (box, width) => {
        cols = width;
        const tall = Math.ceil(cols * 0.75);
        const layers = [...box.querySelectorAll('path')].map((path, i) => {
            const paper = new OffscreenCanvas(cols, tall).getContext('2d');
            const [x, y, across] = [PHP, RUST][i];
            const scale = (cols / 24) * across;
            paper.setTransform(scale, 0, 0, scale, cols * x - 12 * scale, cols * y - 12 * scale);
            paper.fill(new Path2D(path.getAttribute('d')));
            return paper.getImageData(0, 0, cols, tall).data;
        });
        const pixels = new Uint8Array(cols * tall * 4).map((_, i) => (i % 4 < 2 ? layers[i % 4][i - (i % 4) + 3] : 0));
        gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
        gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA8, cols, tall, 0, gl.RGBA, gl.UNSIGNED_BYTE, pixels);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.NEAREST);
    };

    const measure = () => {
        ratio = Math.min(devicePixelRatio || 1, 2);
        pictures.forEach((it) => {
            it.width = it.box.clientWidth;
            it.height = it.box.clientHeight;
            it.paper.width = Math.round(it.width * ratio);
            it.paper.height = Math.round(it.height * ratio);
            if (it.kind !== 'logos') return;
            const across = Math.round(it.width / (innerWidth < 640 ? 4.2 : 4.8));
            if (across && across !== cols) loadLogos(it.box, across);
        });
        canvas.width = Math.max(1, ...pictures.map((it) => it.paper.width));
        canvas.height = Math.max(1, ...pictures.map((it) => it.paper.height));
    };

    let last = 0;
    let time = 14;

    const paint = ({ box, kind, paper, width, height, share }) => {
        if (!paper.width || !paper.height) return;
        const { program, at } = programs[Number(kind === 'logos')];
        gl.viewport(0, 0, paper.width, paper.height);
        gl.clear(gl.COLOR_BUFFER_BIT);
        gl.useProgram(program);
        gl.uniform1f(at.time, time);
        gl.uniform1f(at.ratio, ratio);
        gl.uniform2f(at.view, width, height);
        if (kind === 'logos') {
            gl.blendFuncSeparate(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA, gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
            gl.uniform1f(at.cols, cols);
            gl.drawArrays(gl.POINTS, 0, cols * Math.ceil(cols * 0.75));
        } else {
            // Whole dots only: the rows and columns fill the box exactly.
            const pitch = innerWidth < 640 ? 5 : 6;
            gl.blendFunc(gl.ONE, gl.ZERO);
            gl.uniform2f(at.pitch, width / Math.round(width / pitch), height / Math.round(height / pitch));
            gl.uniform2f(at.bar, Number(box.dataset.dotsRuntime === 'rust'), kind === 'fill' ? box.dataset.dotsShare * share : -1);
            if (switches.length) gl.uniform1fv(at.routes, routes);
            gl.drawArrays(gl.TRIANGLES, 0, 3);
        }
        const page = paper.getContext('2d');
        page.clearRect(0, 0, paper.width, paper.height);
        page.drawImage(canvas, 0, canvas.height - paper.height, paper.width, paper.height, 0, 0, paper.width, paper.height);
    };

    const draw = (now, all) => {
        const step = still.matches ? 10 : Math.min(0.05, (now - last) / 1000);
        last = now;
        if (!still.matches) time += step;
        switches.forEach((element, i) => (routes[i] += (onRust(element) - routes[i]) * (1 - Math.exp(-step * 4))));
        pictures.filter((it) => all || it.seen).forEach((it) => {
            if (it.seen || still.matches) it.share += (1 - it.share) * (1 - Math.exp(-step * 2.6));
            paint(it);
        });
    };

    let ticket = 0;
    const loop = (now) => {
        ticket = 0;
        draw(now);
        if (!still.matches && pictures.some((it) => it.seen)) request();
    };
    const request = () => (ticket ||= requestAnimationFrame(loop));
    const redraw = () => {
        measure();
        draw(performance.now(), true);
        request();
    };

    if (!setUp()) return;
    pictures.forEach(({ box, paper }) => box.prepend(paper));

    // Only what's in the window moves.
    const watch = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => (pictures.find((it) => it.box === target).seen = isIntersecting));
        request();
    }, { rootMargin: '0px 0px -8% 0px' });
    const size = new ResizeObserver(redraw);
    boxes.forEach((box) => { watch.observe(box); size.observe(box); });

    document.addEventListener('dots:change', request);
    reduced.addEventListener('change', () => { still.matches = reduced.matches; request(); });
    pause.hidden = reduced.matches;
    pause.addEventListener('click', () => {
        still.matches = !still.matches;
        pause.setAttribute('aria-pressed', String(still.matches));
        request();
    });
    // The pages keep their last picture until the context comes back.
    canvas.addEventListener('webglcontextlost', (event) => event.preventDefault());
    canvas.addEventListener('webglcontextrestored', () => setUp() && redraw());
}

(function () {
  // Plain JS port of dynamic-wave-canvas-background.tsx
  const canvasId = 'hero-wave-canvas';
  let canvas = null;
  let ctx = null;
  let width = 0, height = 0, imageData = null, data = null;
  const SCALE = 2;

  function init() {
    canvas = document.getElementById(canvasId);
    if (!canvas) return;
    ctx = canvas.getContext('2d');
    if (!ctx) return;

    function resize() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
      width = Math.floor(canvas.width / SCALE);
      height = Math.floor(canvas.height / SCALE);
      imageData = ctx.createImageData(width, height);
      data = imageData.data;
    }

    window.addEventListener('resize', resize);
    resize();

    const startTime = Date.now();

    const SIN_TABLE = new Float32Array(1024);
    const COS_TABLE = new Float32Array(1024);
    for (let i = 0; i < 1024; i++) {
      const angle = (i / 1024) * Math.PI * 2;
      SIN_TABLE[i] = Math.sin(angle);
      COS_TABLE[i] = Math.cos(angle);
    }

    function fastSin(x) {
      const index = Math.floor(((x % (Math.PI * 2)) / (Math.PI * 2)) * 1024) & 1023;
      return SIN_TABLE[index];
    }
    function fastCos(x) {
      const index = Math.floor(((x % (Math.PI * 2)) / (Math.PI * 2)) * 1024) & 1023;
      return COS_TABLE[index];
    }

    // throttle rendering to avoid hogging CPU (limit to 30 FPS)
    let lastFrameTime = 0;
    function render(timeMs) {
      // timeMs is provided by requestAnimationFrame (high resolution timestamp)
      if (!timeMs) timeMs = Date.now();
      if (timeMs - lastFrameTime < 1000 / 30) {
        requestAnimationFrame(render);
        return;
      }
      lastFrameTime = timeMs;

      const time = (Date.now() - startTime) * 0.001;

      for (let y = 0; y < height; y++) {
        for (let x = 0; x < width; x++) {
          const u_x = (2 * x - width) / height;
          const u_y = (2 * y - height) / height;

          let a = 0;
          let d = 0;

          for (let i = 0; i < 4; i++) {
            a += fastCos(i - d + time * 0.5 - a * u_x);
            d += fastSin(i * u_y + a);
          }

          const wave = (fastSin(a) + fastCos(d)) * 0.5;
          const intensity = 0.3 + 0.4 * wave;
          const baseVal = 0.1 + 0.15 * fastCos(u_x + u_y + time * 0.3);
          const blueAccent = 0.2 * fastSin(a * 1.5 + time * 0.2);
          const purpleAccent = 0.15 * fastCos(d * 2 + time * 0.1);

          const r = Math.max(0, Math.min(1, baseVal + purpleAccent * 0.8)) * intensity;
          const g = Math.max(0, Math.min(1, baseVal + blueAccent * 0.6)) * intensity;
          const b = Math.max(0, Math.min(1, baseVal + blueAccent * 1.2 + purpleAccent * 0.4)) * intensity;

          const index = (y * width + x) * 4;
          data[index] = Math.floor(r * 255);
          data[index + 1] = Math.floor(g * 255);
          data[index + 2] = Math.floor(b * 255);
          data[index + 3] = 255;
        }
      }

      ctx.putImageData(imageData, 0, 0);
      if (SCALE > 1) {
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(canvas, 0, 0, width, height, 0, 0, canvas.width, canvas.height);
      }

      requestAnimationFrame(render);
    }

    requestAnimationFrame(render);

    // cleanup: use pagehide instead of unload (some browsers/frames disallow 'unload')
    // pagehide is part of the Page Lifecycle API and is safer for cleanup
    function cleanup() {
      try { window.removeEventListener('resize', resize); } catch (e) { }
    }
    if ('onpagehide' in window) {
      window.addEventListener('pagehide', cleanup);
    } else {
      // fallback to visibilitychange or beforeunload if supported
      window.addEventListener('visibilitychange', function () { if (document.visibilityState === 'hidden') cleanup(); });
    }
  }

  if (document.readyState === 'complete' || document.readyState === 'interactive') {
    setTimeout(init, 0);
  } else {
    document.addEventListener('DOMContentLoaded', init);
  }
})();

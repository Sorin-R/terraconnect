/* Procedural smoke only. The photograph and all page content stay in HTML. */
'use strict';
let canvas, gl, program, buffer, uniforms, latest, pending = 0;
function compile(type, source) {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);
    if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) throw new Error('Smoke shader unavailable');
    return shader;
}
function paint() {
    pending = 0;
    if (!gl || !latest) return;
    const { size, time, radius, wakes } = latest;
    if (canvas.width !== size.width || canvas.height !== size.height) {
        canvas.width = size.width; canvas.height = size.height;
        gl.viewport(0, 0, size.width, size.height);
    }
    gl.uniform2f(uniforms.resolution, size.width, size.height);
    gl.uniform2f(uniforms.ring, size.scale, size.center);
    gl.uniform1f(uniforms.time, time);
    gl.uniform1f(uniforms.radius, radius);
    gl.uniform4fv(uniforms.wakes, wakes);
    gl.drawArrays(gl.TRIANGLES, 0, 6);
}
self.onmessage = event => {
    const data = event.data;
    if (data.type === 'init') {
        try {
            canvas = data.canvas;
            gl = canvas.getContext('webgl2', { alpha: true, antialias: false,
                depth: false, stencil: false, premultipliedAlpha: false, powerPreference: 'low-power' });
            if (!gl) throw new Error('Offscreen WebGL unavailable');
            const vertex = compile(gl.VERTEX_SHADER, data.vertex);
            const fragment = compile(gl.FRAGMENT_SHADER, data.fragment);
            program = gl.createProgram(); gl.attachShader(program, vertex); gl.attachShader(program, fragment);
            gl.linkProgram(program);
            if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw new Error('Smoke program unavailable');
            gl.deleteShader(vertex); gl.deleteShader(fragment); gl.useProgram(program);
            buffer = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
            gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1,-1,1,-1,-1,1,-1,1,1,-1,1,1]), gl.STATIC_DRAW);
            const position = gl.getAttribLocation(program, 'position');
            gl.enableVertexAttribArray(position); gl.vertexAttribPointer(position, 2, gl.FLOAT, false, 0, 0);
            uniforms = { resolution: gl.getUniformLocation(program, 'resolution'), ring: gl.getUniformLocation(program, 'ring'),
                time: gl.getUniformLocation(program, 'time'), radius: gl.getUniformLocation(program, 'ringRadius'),
                wakes: gl.getUniformLocation(program, 'wakes[0]') };
            gl.uniform1f(gl.getUniformLocation(program, 'ringRim'), 0);
            canvas.addEventListener('webglcontextlost', event => {
                event.preventDefault(); gl = null; self.postMessage({ type: 'lost' });
            });
            self.postMessage({ type: 'ready' });
        } catch (_) { gl = null; self.postMessage({ type: 'unsupported' }); }
    } else if (data.type === 'frame') {
        latest = data;
        if (gl && !pending) pending = typeof requestAnimationFrame === 'function' ?
            requestAnimationFrame(paint) : setTimeout(paint, 16);
    }
};

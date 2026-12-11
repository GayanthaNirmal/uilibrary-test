/**
 * UILibrary — Aurora background.
 * Vanilla WebGL2 port of the original React/OGL aurora shader.
 * Usage: <div class="aurora-container" data-aurora data-colors="#7cff67,#B497CF,#5227FF"></div>
 */
(function () {
	"use strict";

	var VERT = "#version 300 es\nin vec2 position;\nvoid main(){gl_Position=vec4(position,0.0,1.0);}";

	var FRAG = [
		"#version 300 es",
		"precision highp float;",
		"uniform float uTime;",
		"uniform float uAmplitude;",
		"uniform vec3 uColorStops[3];",
		"uniform vec2 uResolution;",
		"uniform float uBlend;",
		"out vec4 fragColor;",
		"vec3 permute(vec3 x){return mod(((x*34.0)+1.0)*x,289.0);}",
		"float snoise(vec2 v){",
		"  const vec4 C=vec4(0.211324865405187,0.366025403784439,-0.577350269189626,0.024390243902439);",
		"  vec2 i=floor(v+dot(v,C.yy));",
		"  vec2 x0=v-i+dot(i,C.xx);",
		"  vec2 i1=(x0.x>x0.y)?vec2(1.0,0.0):vec2(0.0,1.0);",
		"  vec4 x12=x0.xyxy+C.xxzz;",
		"  x12.xy-=i1;",
		"  i=mod(i,289.0);",
		"  vec3 p=permute(permute(i.y+vec3(0.0,i1.y,1.0))+i.x+vec3(0.0,i1.x,1.0));",
		"  vec3 m=max(0.5-vec3(dot(x0,x0),dot(x12.xy,x12.xy),dot(x12.zw,x12.zw)),0.0);",
		"  m=m*m; m=m*m;",
		"  vec3 x=2.0*fract(p*C.www)-1.0;",
		"  vec3 h=abs(x)-0.5;",
		"  vec3 ox=floor(x+0.5);",
		"  vec3 a0=x-ox;",
		"  m*=1.79284291400159-0.85373472095314*(a0*a0+h*h);",
		"  vec3 g;",
		"  g.x=a0.x*x0.x+h.x*x0.y;",
		"  g.yz=a0.yz*x12.xz+h.yz*x12.yw;",
		"  return 130.0*dot(m,g);",
		"}",
		"struct ColorStop{vec3 color;float position;};",
		"void main(){",
		"  vec2 uv=gl_FragCoord.xy/uResolution;",
		"  ColorStop colors[3];",
		"  colors[0]=ColorStop(uColorStops[0],0.0);",
		"  colors[1]=ColorStop(uColorStops[1],0.5);",
		"  colors[2]=ColorStop(uColorStops[2],1.0);",
		"  int index=0;",
		"  for(int i=0;i<2;i++){",
		"    bool isInBetween=colors[i].position<=uv.x;",
		"    index=int(mix(float(index),float(i),float(isInBetween)));",
		"  }",
		"  ColorStop currentColor=colors[index];",
		"  ColorStop nextColor=colors[index+1];",
		"  float range=nextColor.position-currentColor.position;",
		"  float lerpFactor=(uv.x-currentColor.position)/range;",
		"  vec3 rampColor=mix(currentColor.color,nextColor.color,lerpFactor);",
		"  float height=snoise(vec2(uv.x*2.0+uTime*0.1,uTime*0.25))*0.5*uAmplitude;",
		"  height=exp(height);",
		"  height=(uv.y*2.0-height+0.2);",
		"  float intensity=0.6*height;",
		"  float midPoint=0.20;",
		"  float auroraAlpha=smoothstep(midPoint-uBlend*0.5,midPoint+uBlend*0.5,intensity);",
		"  vec3 auroraColor=intensity*rampColor;",
		"  fragColor=vec4(auroraColor*auroraAlpha,auroraAlpha);",
		"}"
	].join("\n");

	function hexToRgb(hex) {
		hex = hex.trim().replace("#", "");
		if (hex.length === 3) {
			hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
		}
		var n = parseInt(hex, 16);
		return [((n >> 16) & 255) / 255, ((n >> 8) & 255) / 255, (n & 255) / 255];
	}

	function compile(gl, type, src) {
		var s = gl.createShader(type);
		gl.shaderSource(s, src);
		gl.compileShader(s);
		if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) {
			return null;
		}
		return s;
	}

	function initAurora(container) {
		var colors = (container.getAttribute("data-colors") || "#7cff67,#B497CF,#5227FF").split(",");
		var amplitude = parseFloat(container.getAttribute("data-amplitude") || "1");
		var blend = parseFloat(container.getAttribute("data-blend") || "0.5");
		var speed = parseFloat(container.getAttribute("data-speed") || "1");

		var canvas = document.createElement("canvas");
		var gl = canvas.getContext("webgl2", { alpha: true, premultipliedAlpha: true, antialias: true });
		if (!gl) {
			container.classList.add("aurora-fallback");
			return;
		}
		container.appendChild(canvas);

		gl.clearColor(0, 0, 0, 0);
		gl.enable(gl.BLEND);
		gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);

		var vs = compile(gl, gl.VERTEX_SHADER, VERT);
		var fs = compile(gl, gl.FRAGMENT_SHADER, FRAG);
		if (!vs || !fs) {
			container.classList.add("aurora-fallback");
			container.removeChild(canvas);
			return;
		}

		var prog = gl.createProgram();
		gl.attachShader(prog, vs);
		gl.attachShader(prog, fs);
		gl.linkProgram(prog);
		if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) {
			container.classList.add("aurora-fallback");
			container.removeChild(canvas);
			return;
		}
		gl.useProgram(prog);

		// Fullscreen triangle
		var buf = gl.createBuffer();
		gl.bindBuffer(gl.ARRAY_BUFFER, buf);
		gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
		var loc = gl.getAttribLocation(prog, "position");
		gl.enableVertexAttribArray(loc);
		gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);

		var uTime = gl.getUniformLocation(prog, "uTime");
		var uAmplitude = gl.getUniformLocation(prog, "uAmplitude");
		var uColorStops = gl.getUniformLocation(prog, "uColorStops");
		var uResolution = gl.getUniformLocation(prog, "uResolution");
		var uBlend = gl.getUniformLocation(prog, "uBlend");

		var stops = [];
		for (var i = 0; i < 3; i++) {
			var rgb = hexToRgb(colors[i] || colors[colors.length - 1]);
			stops.push(rgb[0], rgb[1], rgb[2]);
		}

		gl.uniform1f(uAmplitude, amplitude);
		gl.uniform1f(uBlend, blend);
		gl.uniform3fv(uColorStops, new Float32Array(stops));

		function resize() {
			var w = container.offsetWidth || 1;
			var h = container.offsetHeight || 1;
			var dpr = Math.min(window.devicePixelRatio || 1, 2);
			canvas.width = w * dpr;
			canvas.height = h * dpr;
			canvas.style.width = w + "px";
			canvas.style.height = h + "px";
			gl.viewport(0, 0, canvas.width, canvas.height);
			gl.uniform2f(uResolution, canvas.width, canvas.height);
		}
		window.addEventListener("resize", resize);
		resize();

		function frame(t) {
			requestAnimationFrame(frame);
			gl.uniform1f(uTime, t * 0.01 * speed * 0.1);
			gl.clear(gl.COLOR_BUFFER_BIT);
			gl.drawArrays(gl.TRIANGLES, 0, 3);
		}
		requestAnimationFrame(frame);
	}

	function boot() {
		var nodes = document.querySelectorAll("[data-aurora]");
		for (var i = 0; i < nodes.length; i++) {
			initAurora(nodes[i]);
		}
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", boot);
	} else {
		boot();
	}
})();

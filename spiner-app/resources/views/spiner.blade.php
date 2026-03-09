<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPINING WHEEL</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #FFD700;
            --gold-dark: #B8860B;
            --bg: #0a0a0f;
            --panel: #13131f;
            /*setting center roda*/
            --wheel-size: min(85vw, 32vh);
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        #bgVideo {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover; z-index: 0; opacity: 1;
        }

        body {
            min-height: 100vh; min-height: 100dvh;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Nunito', sans-serif; overflow: hidden;
        }

        .container {
            position: relative; z-index: 2; width: 100%; max-width: 600px;
            padding: 4vh 4vw; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 3vh; min-height: 100vh; min-height: 100dvh;
        }

        .wheel-scene {
            position: relative;
            width: var(--wheel-size); height: var(--wheel-size);
            flex-shrink: 0;
        }

        .wheel-scene::before {
            content: ''; position: absolute; inset: -3%; border-radius: 50%;
            background: conic-gradient(#f44336,#2196f3,#4caf50,#ffeb3b,#9c27b0,#f44336,#2196f3,#4caf50,#ffeb3b,#9c27b0,#f44336);
            filter: blur(20px); opacity: .6; animation: rotateGlow 8s linear infinite;
        }
        @keyframes rotateGlow { to { transform:rotate(360deg); } }

        .wheel-ring {
            position: absolute; inset: -1.5%; border-radius: 50%; z-index: 1;
            background: conic-gradient(var(--gold) 0deg,#fff8dc 30deg,var(--gold) 60deg,var(--gold-dark) 90deg,var(--gold) 120deg,#fff8dc 150deg,var(--gold) 180deg,var(--gold-dark) 210deg,var(--gold) 240deg,#fff8dc 270deg,var(--gold) 300deg,var(--gold-dark) 330deg,var(--gold) 360deg);
        }
        .wheel-ring::after {
            content: ''; position: absolute; inset: 1.5%; border-radius: 50%; background: var(--bg);
        }

        canvas#wheelCanvas {
            position: relative; z-index: 2; border-radius: 50%;
            display: block; width: 100% !important; height: 100% !important;
        }

        .pointer {
            position: absolute; top: -2%; left: 50%; transform: translateX(-50%);
            z-index: 10; filter: drop-shadow(0 3px 8px rgba(0,0,0,.8)); width: 10%;
        }
        .pointer svg { width: 100%; height: auto; display: block; }

        /* gambar roda */
        .center-cap {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%,-50%);
            width: 25%; height: 25%; border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #fff8dc, var(--gold-dark));
            border: 3px solid var(--gold);
            box-shadow: 0 0 20px rgba(255,215,0,.5), inset 0 2px 4px rgba(255,255,255,.4);
            z-index: 5;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; transition: all .4s cubic-bezier(.34,1.56,.64,1);
        }
        .center-cap img {
            width: 90%; height: 90%; object-fit: center;
            opacity: 0; transition: opacity .4s; position: absolute;
        }
        .center-cap img.visible { opacity: 1; }
        .center-cap .cap-label {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(.4rem, 1.2vw, .8rem);
            color: #5a3800;
        }

        .btn-row { display: flex; gap: 2vw; justify-content: center; width: 100%; }

        .spin-btn {
            padding: clamp(.7rem,1.8vh,.8rem) clamp(1.8rem,5vw,3rem);
            font-family: 'Bebas Neue', sans-serif; font-size: clamp(1.2rem, 3.5vw, 2rem);
            letter-spacing: .2em; color: #1a0a00;
            background: linear-gradient(135deg, #FFD700, #FFA500, #FFD700);
            background-size: 200% 200%; border: none; border-radius: 50px; cursor: pointer;
            box-shadow: 0 0 40px rgba(255,165,0,.5), 0 4px 15px rgba(0,0,0,.5);
            transition: all .2s; animation: shimmer 2s ease-in-out infinite;
            position: relative; overflow: hidden;
        }
        .spin-btn::before { content: ''; position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(255,255,255,.3), transparent); border-radius: inherit; }
        @keyframes shimmer { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        .spin-btn:hover:not(:disabled) { transform:translateY(-3px) scale(1.03); }
        .spin-btn:disabled { opacity:.5; cursor:not-allowed; animation:none; }

        .results-fixed {
            position: fixed; top: 1.2rem; right: 1.2rem; z-index: 50;
            display: flex; align-items: center; gap: .4rem;
            padding: .5rem 1rem; font-family: 'Bebas Neue', sans-serif;
            font-size: .95rem; letter-spacing: .15em;
            color: rgba(255,255,255,.5); background: rgba(0,0,0,.3);
            backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,.1);
            border-radius: 20px; text-decoration: none; transition: all .2s;
        }
        .results-fixed:hover { color: #fff; background: rgba(0,0,0,.5); border-color: rgba(255,255,255,.25); }
        .results-fixed svg { opacity: .6; }
        .results-fixed:hover svg { opacity: 1; }

        .admin-fixed {
            position: fixed; top: 1.2rem; left: 1.2rem; z-index: 50;
            display: flex; align-items: center; gap: .4rem;
            padding: .5rem 1rem; font-family: 'Bebas Neue', sans-serif;
            font-size: .95rem; letter-spacing: .15em;
            color: rgba(255,255,255,.3); background: rgba(0,0,0,.2);
            backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,.07);
            border-radius: 20px; text-decoration: none; transition: all .2s;
        }
        .admin-fixed:hover { color: rgba(255,255,255,.7); border-color: rgba(255,255,255,.15); }

        .spin-counter {
            font-size: clamp(.7rem, 1.8vw, 1rem); letter-spacing: .25em;
            text-transform: uppercase; color: rgba(255,255,255,.4);
            text-shadow: 0 1px 6px rgba(0,0,0,.8);
        }
        .spin-counter span { color: rgba(255,215,0,.8); font-weight:700; }

        .result-panel { width: 100%; display: flex; align-items: center; justify-content: center; min-height: clamp(70px,10vh,110px); }

        .result-card {
            background: rgba(10,10,15,0.75); backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255,215,0,.25);
            border-radius: 20px; padding: clamp(.8rem,2.5vh,1.5rem) clamp(1.5rem,5vw,3.5rem);
            opacity: 0; transform: translateY(20px) scale(.95);
            transition: all .5s cubic-bezier(.34,1.56,.64,1); text-align: center;
        }
        .result-card.show { opacity:1; transform:translateY(0) scale(1); }
        .result-label { font-size: clamp(.6rem,1.6vw,.9rem); letter-spacing: .3em; text-transform: uppercase; color: rgba(255,255,255,.4); margin-bottom: .3rem; }
        .result-prize {
            font-family: 'Bebas Neue', sans-serif; font-size: clamp(1.8rem,6vw,3.5rem); letter-spacing: .1em;
            background: linear-gradient(135deg,#FFD700,#FFF8DC);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }

        .confetti-container { position:fixed; inset:0; pointer-events:none; z-index:100; }
        .confetti-piece { position:absolute; border-radius:2px; animation:confettiFall 2.5s ease-in forwards; }
        @keyframes confettiFall { 0%{opacity:1;transform:translateY(0) rotate(0deg) scale(1)} 100%{opacity:0;transform:translateY(100vh) rotate(720deg) scale(.3)} }

        .loading-dots { display:inline-flex; gap:6px; align-items:center; }
        .loading-dots span { width:7px; height:7px; background:rgba(255,215,0,.8); border-radius:50%; animation:dotBounce .8s ease-in-out infinite; }
        .loading-dots span:nth-child(2){animation-delay:.15s}
        .loading-dots span:nth-child(3){animation-delay:.3s}
        @keyframes dotBounce { 0%,100%{transform:translateY(0);opacity:.5} 50%{transform:translateY(-6px);opacity:1} }
    </style>
</head>
<body>

<video autoplay muted loop playsinline id="bgVideo">
    <source src="{{ asset('video/jarum.mp4') }}" type="video/mp4">
</video>

<a class="admin-fixed" href="/admin">⚙️ Admin</a>

<a class="results-fixed" href="/results">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 17H5a2 2 0 0 0-2 2v0a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v0a2 2 0 0 0-2-2h-4"/>
        <rect x="9" y="3" width="6" height="14" rx="1"/>
    </svg>
    Hasil
</a>

<div class="container">

    <div class="wheel-scene">
        <div class="wheel-ring"></div>
        <div class="pointer">
            <svg viewBox="0 0 44 52" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="arrowG" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" style="stop-color:#FF6B6B"/>
                        <stop offset="100%" style="stop-color:#C0392B"/>
                    </linearGradient>
                </defs>
                <polygon points="22,4 40,48 22,40 4,48" fill="url(#arrowG)" stroke="#fff" stroke-width="1.5"/>
                <circle cx="22" cy="44" r="5" fill="url(#arrowG)" stroke="#fff" stroke-width="1.5"/>
            </svg>
        </div>
        <canvas id="wheelCanvas" width="500" height="500"></canvas>
        <div class="center-cap" id="centerCap">
            <span class="cap-label" id="capLabel">SPIN</span>
            <img id="capImg" src="" alt="">
        </div>
    </div>

    <div class="btn-row">
        <button class="spin-btn" id="spinBtn" onclick="spinWheel()">PUTAR</button>
    </div>

    <div class="spin-counter">Total Spin: <span id="spinCount">0</span></div>

    <div class="result-panel">
        <div class="result-card" id="resultCard">
            <div class="result-label">Selamat! Kamu mendapatkan</div>
            <div class="result-prize" id="resultPrize">—</div>
        </div>
    </div>

</div>

<div class="confetti-container" id="confettiContainer"></div>

<script>
// ── PRIZES dari database via Blade ──
var PRIZES = [
    @foreach($prizes as $prize)
    {
        id        : {{ $prize->id }},
        text      : @json($prize->name),
        fillStyle : @json($prize->color ?? '#7f8c8d'),
        image     : @json($prize->image ? asset('storage/'.$prize->image) : null),
    },
    @endforeach
];

var NUM_SEGMENTS = PRIZES.length;
var DEG_PER_SEG  = 360 / NUM_SEGMENTS;

// ── Winwheel dengan dukungan gambar ──
(function(w){
    function Winwheel(o){
        var d=o||{};
        this.canvasId       = d.canvasId||'wheelCanvas';
        this.numSegments    = d.numSegments||6;
        this.outerRadius    = d.outerRadius||200;
        this.innerRadius    = d.innerRadius||0;
        this.textFontSize   = d.textFontSize||16;
        this.textFontFamily = d.textFontFamily||'Arial';
        this.textFontWeight = d.textFontWeight||'bold';
        this.textFillStyle  = d.textFillStyle||'#fff';
        this.lineWidth      = d.lineWidth||1;
        this.strokeStyle    = d.strokeStyle||'#fff';
        this.rotationAngle  = d.rotationAngle||0;
        this.segments       = d.segments||[];
        this.animation      = d.animation||{};
        this.pins           = d.pins||null;
        this._raf           = null;
        this._pendingPrize  = '';
        this._pendingImage  = null;
        this._totalSpin     = 0;
        this._images        = {};
        this._canvas        = document.getElementById(this.canvasId);
        this._ctx           = this._canvas ? this._canvas.getContext('2d') : null;
        this._cx            = this._canvas ? this._canvas.width/2  : 0;
        this._cy            = this._canvas ? this._canvas.height/2 : 0;
        var self = this;
        this.segments.forEach(function(seg, i){
            if(seg.image){
                var img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = function(){ self._images[i] = img; self.draw(); };
                img.src = seg.image;
            }
        });
        this.draw();
    }

    Winwheel.prototype.draw = function(){
        var ctx=this._ctx, cx=this._cx, cy=this._cy;
        if(!ctx) return;
        ctx.clearRect(0,0,this._canvas.width,this._canvas.height);
        var n=this.numSegments, deg=360/n;
        ctx.save();
        ctx.translate(cx,cy);
        ctx.rotate(this.rotationAngle*(Math.PI/180));

        for(var i=0;i<n;i++){
            var seg=this.segments[i]||{};
            var startRad=(i*deg-90)*(Math.PI/180);
            var endRad=((i+1)*deg-90)*(Math.PI/180);
            ctx.beginPath();
            if(this.innerRadius>0){
                ctx.arc(0,0,this.outerRadius,startRad,endRad);
                ctx.arc(0,0,this.innerRadius,endRad,startRad,true);
            } else {
                ctx.moveTo(0,0);
                ctx.arc(0,0,this.outerRadius,startRad,endRad);
            }
            ctx.closePath();
            ctx.fillStyle=seg.fillStyle||'#888';
            ctx.fill();
            ctx.strokeStyle=this.strokeStyle;
            ctx.lineWidth=this.lineWidth;
            ctx.stroke();

            var midRad=(i*deg+(deg/2)-90)*(Math.PI/180);
            var tr=this.outerRadius*0.65;
            ctx.save();
            ctx.translate(tr*Math.cos(midRad), tr*Math.sin(midRad));
            ctx.rotate(midRad+Math.PI/2);

            // Gambar teks atau gambar hadiah
            if(this._images[i]){
                var imgSize = this.outerRadius * 0.32;
                ctx.drawImage(this._images[i], -imgSize/2, -imgSize*1.1, imgSize, imgSize);
                ctx.fillStyle='rgba(255,255,255,0.9)';
                ctx.font='bold '+(this.textFontSize*1.5)+'px '+this.textFontFamily;
                ctx.textAlign='center'; ctx.textBaseline='middle';
                ctx.fillText(seg.text||'', 0, imgSize*0.5);
            } else {
                ctx.fillStyle=this.textFillStyle;
                ctx.font=this.textFontWeight+' '+this.textFontSize+'px '+this.textFontFamily;
                ctx.textAlign='center'; ctx.textBaseline='middle';
                ctx.fillText(seg.text||'',0,0);
            }
            ctx.restore();
        }

        if(this.pins && this.pins.number){
            var pn=this.pins.number, pr=this.pins.outerRadius||4;
            for(var p=0;p<pn;p++){
                var pa=(p*(360/pn)-90)*(Math.PI/180);
                var px=(this.outerRadius-pr)*Math.cos(pa), py=(this.outerRadius-pr)*Math.sin(pa);
                ctx.beginPath(); ctx.arc(px,py,pr,0,Math.PI*2);
                ctx.fillStyle=this.pins.fillStyle||'gold'; ctx.fill();
                ctx.strokeStyle=this.pins.strokeStyle||'#000';
                ctx.lineWidth=this.pins.lineWidth||1; ctx.stroke();
            }
        }
        ctx.restore();
    };

    Winwheel.prototype.startAnimation = function(){
        var self=this, anim=this.animation;
        var duration=(anim.duration||5)*1000, spins=anim.spins||8;
        var stopAngle=anim.stopAngle||0, totalDeg=spins*360+stopAngle;
        var startTime=null, lastSeg=-1;
        function easeOut(t){ return 1-Math.pow(1-t,4); }
        function checkSound(angle){
            var norm=((angle%360)+360)%360;
            var seg=Math.floor(norm/(360/self.numSegments));
            if(seg!==lastSeg){ lastSeg=seg; if(typeof anim.callbackSound==='function') anim.callbackSound(); }
        }
        function step(ts){
            if(!startTime) startTime=ts;
            var p=Math.min((ts-startTime)/duration,1), e=easeOut(p);
            self.rotationAngle=e*totalDeg%360;
            checkSound(self.rotationAngle); self.draw();
            if(p<1){ self._raf=requestAnimationFrame(step); }
            else {
                self.rotationAngle=stopAngle; self.draw();
                if(typeof anim.callbackFinished==='function') anim.callbackFinished();
            }
        }
        if(self._raf) cancelAnimationFrame(self._raf);
        self._raf=requestAnimationFrame(step);
    };

    Winwheel.prototype.stopAnimation = function(){
        if(this._raf) cancelAnimationFrame(this._raf);
    };
    w.Winwheel=Winwheel;
})(window);

var theWheel = new Winwheel({
    canvasId:'wheelCanvas', numSegments:NUM_SEGMENTS,
    outerRadius:225, innerRadius:45,
    textFontSize:16, textFontFamily:'Nunito', textFontWeight:'900',
    textFillStyle:'#ffffff', lineWidth:2, strokeStyle:'rgba(255,255,255,0.2)',
    segments: PRIZES.map(function(p){ return { fillStyle:p.fillStyle, text:p.text, image:p.image }; }),
    animation:{ type:'spinToStop', duration:6, spins:8, callbackFinished:onSpinFinished, callbackSound:playTick },
    pins:{ number:NUM_SEGMENTS, outerRadius:7, fillStyle:'gold', strokeStyle:'rgba(0,0,0,0.5)', lineWidth:1 },
});

function calcStopAngle(prizeId){
    var idx = PRIZES.findIndex(function(p){ return p.id === prizeId; });
    if(idx < 0) idx = 0;
    var mid = (idx * DEG_PER_SEG) + (DEG_PER_SEG / 2);
    return (360 - mid + 360) % 360;
}

var audioCtx = null;
function playTick(){
    try {
        if(!audioCtx) audioCtx = new (window.AudioContext||window.webkitAudioContext)();
        var osc=audioCtx.createOscillator(), gain=audioCtx.createGain();
        osc.connect(gain); gain.connect(audioCtx.destination);
        osc.frequency.value=900;
        gain.gain.setValueAtTime(0.1,audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001,audioCtx.currentTime+0.04);
        osc.start(audioCtx.currentTime); osc.stop(audioCtx.currentTime+0.04);
    } catch(e){}
}

var isSpinning = false;

function spinWheel(){
    if(isSpinning) return;
    isSpinning = true;
    var btn = document.getElementById('spinBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="loading-dots"><span></span><span></span><span></span></span>';
    document.getElementById('resultCard').classList.remove('show');
    var capImg = document.getElementById('capImg');
    var capLabel = document.getElementById('capLabel');
    capImg.classList.remove('visible');
    capLabel.style.display = 'block';
    capLabel.textContent = 'SPIN';

    fetch('/spin', {
        method:'POST',
        headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
    })
    .then(function(res){ if(!res.ok) throw new Error('Server error '+res.status); return res.json(); })
    .then(function(data){
        theWheel.animation.stopAngle = calcStopAngle(parseInt(data.id));
        theWheel._pendingPrize       = data.prize;
        theWheel._pendingImage       = data.image || null;
        theWheel._totalSpin          = data.total_spin;
        theWheel.startAnimation();
        btn.innerHTML = '⏳ Berputar...';
    })
    .catch(function(err){
        console.error(err);
        alert('Gagal: '+err.message);
        resetButton(); isSpinning = false;
    });
}

function onSpinFinished(){
    var prize    = theWheel._pendingPrize || '—';
    var prizeImg = theWheel._pendingImage || null;
    var capImg   = document.getElementById('capImg');
    var capLabel = document.getElementById('capLabel');

    if(prizeImg){
        capImg.src = prizeImg;
        capImg.classList.add('visible');
        capLabel.style.display = 'none';
    } else {
        capLabel.textContent = '🎁';
        capLabel.style.display = 'block';
    }

    document.getElementById('resultPrize').textContent = prize;
    setTimeout(function(){ document.getElementById('resultCard').classList.add('show'); }, 200);
    if(prize.toLowerCase() !== 'zonk') burstConfetti();
    document.getElementById('spinCount').textContent = theWheel._totalSpin || '—';
    resetButton();
    isSpinning = false;
}

function resetButton(){
    var btn = document.getElementById('spinBtn');
    btn.disabled = false; btn.innerHTML = 'PUTAR';
}

function burstConfetti(){
    var container = document.getElementById('confettiContainer');
    var colors = ['#FFD700','#FF4757','#2ed573','#1e90ff','#ff6b81','#fff'];
    for(var i=0;i<120;i++){
        var el=document.createElement('div');
        el.className='confetti-piece';
        el.style.cssText='left:'+Math.random()*100+'vw;top:-10px;background:'+colors[Math.floor(Math.random()*colors.length)]+';width:'+(8+Math.random()*14)+'px;height:'+(8+Math.random()*14)+'px;border-radius:'+(Math.random()>.5?'50%':'2px')+';animation-duration:'+(2+Math.random()*2.5)+'s;animation-delay:'+(Math.random()*.8)+'s;';
        container.appendChild(el);
        el.addEventListener('animationend',function(){ this.remove(); });
    }
}

fetch('/spin/count')
    .then(function(r){ return r.json(); })
    .then(function(d){ document.getElementById('spinCount').textContent = d.total; });
</script>

</body>
</html>
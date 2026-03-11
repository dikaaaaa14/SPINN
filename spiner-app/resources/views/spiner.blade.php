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
            --wheel-size: min(72vw, 62vh);
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        /* ── DUAL VIDEO BG ── */
        .bg-video {
            position: fixed; top:0; left:0;
            width:100%; height:100%;
            object-fit:cover; z-index:0;
            transition: opacity 1.5s ease;
        }
        #bgStandby { opacity:1; z-index:0; }
        #bgSpin    { opacity:0; z-index:1; }
        body.active #bgStandby { opacity:0; }
        body.active #bgSpin    { opacity:1; }

        body {
            min-height:100vh; min-height:100dvh;
            display:flex; align-items:center; justify-content:center;
            font-family:'Nunito',sans-serif; overflow:hidden;
        }

        /* ── CONTAINER ── */
        .container {
            position:relative; z-index:2; width:100%; max-width:700px;
            padding: 8vh 4vw 4vh; /* lebih banyak padding atas → roda turun ke tengah */
            display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            gap:3vh; min-height:100vh; min-height:100dvh;
            opacity:1; transition:opacity 1.2s ease;
        }
        .container.idle { opacity:0; pointer-events:none; }

        /* ── RODA ── */
        .wheel-scene {
            position:relative;
            width:var(--wheel-size); height:var(--wheel-size);
            flex-shrink:0;
        }
        .wheel-scene::before {
            content:''; position:absolute; inset:-3%; border-radius:50%;
            background:conic-gradient(#f44336,#2196f3,#4caf50,#ffeb3b,#9c27b0,#f44336,#2196f3,#4caf50,#ffeb3b,#9c27b0,#f44336);
            filter:blur(20px); opacity:.6; animation:rotateGlow 8s linear infinite;
        }
        @keyframes rotateGlow { to { transform:rotate(360deg); } }

        .wheel-ring {
            position:absolute; inset:-1.5%; border-radius:50%; z-index:1;
            background:conic-gradient(var(--gold) 0deg,#fff8dc 30deg,var(--gold) 60deg,var(--gold-dark) 90deg,var(--gold) 120deg,#fff8dc 150deg,var(--gold) 180deg,var(--gold-dark) 210deg,var(--gold) 240deg,#fff8dc 270deg,var(--gold) 300deg,var(--gold-dark) 330deg,var(--gold) 360deg);
        }
        .wheel-ring::after {
            content:''; position:absolute; inset:1.5%; border-radius:50%; background:var(--bg);
        }

        canvas#wheelCanvas {
            position:relative; z-index:2; border-radius:50%;
            display:block; width:100% !important; height:100% !important;
        }

        /* ── JARUM — diarahkan ke BAWAH ── */
        .pointer {
            position:absolute;
            bottom:90%;           /* pindah ke bawah */
            left:50%; transform:translateX(-50%) rotate(180deg); /* putar 180° */
            z-index:10; filter:drop-shadow(0 3px 8px rgba(0,0,0,.8)); width:10%;
        }
        .pointer svg { width:100%; height:auto; display:block; }

        /* ── CENTER CAP ── */
        .center-cap {
            position:absolute; top:50%; left:50%;
            transform:translate(-50%,-50%);
            width:22%; height:22%; border-radius:50%;
            background:radial-gradient(circle at 35% 35%, #fff8dc, var(--gold-dark));
            border:3px solid var(--gold);
            box-shadow:0 0 20px rgba(255,215,0,.5), inset 0 2px 4px rgba(255,255,255,.4);
            z-index:5; display:flex; align-items:center; justify-content:center;
            overflow:hidden; transition:all .4s cubic-bezier(.34,1.56,.64,1);
        }
        .center-cap img {
            width:80%; height:80%; object-fit:contain;
            opacity:0; transition:opacity .4s; position:absolute;
        }
        .center-cap img.visible { opacity:1; }
        .center-cap .cap-label {
            font-family:'Bebas Neue',sans-serif;
            font-size:clamp(.4rem,1.2vw,.8rem); color:#5a3800;
        }

        /* ── TOMBOL PUTAR ── */
        .btn-row { display:flex; gap:2vw; justify-content:center; width:100%; }
        .spin-btn {
            padding:clamp(1.4rem,3.2vh,1.6rem) clamp(3.2rem,10vw,6rem);
            font-family:'Bebas Neue',sans-serif; font-size:clamp(2.4rem,7vw,4rem);
            letter-spacing:.2em; color:#1a0a00;
            background:linear-gradient(135deg,#FFD700,#FFA500,#FFD700);
            background-size:200% 200%; border:none; border-radius:50px; cursor:pointer;
            box-shadow:0 0 40px rgba(255,165,0,.5),0 4px 15px rgba(0,0,0,.5);
            transition:all .2s; animation:shimmer 2s ease-in-out infinite;
            position:relative; overflow:hidden;
        }
        .spin-btn::before { content:''; position:absolute; inset:0; background:linear-gradient(to bottom,rgba(255,255,255,.3),transparent); border-radius:inherit; }
        @keyframes shimmer { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        .spin-btn:hover:not(:disabled) { transform:translateY(-3px) scale(1.03); }
        .spin-btn:disabled { opacity:.5; cursor:not-allowed; animation:none; }

        /* ── TOMBOL POJOK ── */
        .results-fixed {
            opacity: 0.15;
            position:fixed; top:1.2rem; right:1.2rem; z-index:50;
            display:flex; align-items:center; gap:.4rem;
            padding:.5rem 1rem; font-family:'Bebas Neue',sans-serif;
            font-size:.95rem; letter-spacing:.15em;
            color:rgba(255,255,255,.5); background:rgba(0,0,0,.3);
            backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,.1);
            border-radius:20px; text-decoration:none; transition:opacity .3s;
        }
        .results-fixed:hover { opacity: 1; }
        .admin-fixed {
            opacity: 0.15;
            position:fixed; top:1.2rem; left:1.2rem; z-index:50;
            display:flex; align-items:center; gap:.4rem;
            padding:.5rem 1rem; font-family:'Bebas Neue',sans-serif;
            font-size:.95rem; letter-spacing:.15em;
            color:rgba(255,255,255,.3); background:rgba(0,0,0,.2);
            backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,.07);
            border-radius:20px; text-decoration:none; transition:opacity .3s;
        }
        .admin-fixed:hover { opacity: 1; }

        /* ── POPUP HADIAH — gambar besar ── */
        .prize-popup-overlay {
            position:fixed; inset:0; z-index:200;
            display:flex; align-items:center; justify-content:center;
            background:rgba(0,0,0,.75); backdrop-filter:blur(8px);
            opacity:0; pointer-events:none;
            transition:opacity .5s ease;
        }
        .prize-popup-overlay.show { opacity:1; pointer-events:all; }

        .prize-popup {
            display:flex; flex-direction:column; align-items:center; gap:2vh;
            transform:scale(.8); transition:transform .5s cubic-bezier(.34,1.56,.64,1);
        }
        .prize-popup-overlay.show .prize-popup { transform:scale(1); }

        .prize-popup-img {
            width: min(30vw, 28vh);
            height: min(30vw, 28vh);
            border-radius:24px;
            border:4px solid var(--gold);
            box-shadow:0 0 60px rgba(255,215,0,.5);
            object-fit:contain;
            background:rgba(0,0,0,.4);
        }
        /* Fallback kalau tidak ada gambar */
        .prize-popup-emoji {
            width:min(30vw,28vh); height:min(30vw,28vh);
            border-radius:24px; border:4px solid var(--gold);
            box-shadow:0 0 60px rgba(255,215,0,.5);
            display:flex; align-items:center; justify-content:center;
            font-size:min(25vw,22vh); background:rgba(0,0,0,.4);
        }

        .prize-popup-name {
            font-family:'Bebas Neue',sans-serif;
            font-size:clamp(1.2rem,4vw,2.5rem);
            letter-spacing:.15em;
            background:linear-gradient(135deg,#FFD700,#FFF8DC);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
            text-align:center;
        }
        .prize-popup-label {
            font-size:clamp(.7rem,2vw,1rem); letter-spacing:.3em;
            text-transform:uppercase; color:rgba(255,255,255,.5);
        }
        .prize-popup-close {
            margin-top:.5vh;
            padding:.6rem 2.5rem; border-radius:50px; border:none; cursor:pointer;
            font-family:'Bebas Neue',sans-serif; font-size:clamp(1rem,2.5vw,1.5rem);
            letter-spacing:.15em; color:#1a0a00;
            background:linear-gradient(135deg,#FFD700,#FFA500);
            box-shadow:0 4px 20px rgba(255,165,0,.4);
            transition:all .2s;
        }
        .prize-popup-close:hover { transform:translateY(-2px); }

        /* ── CONFETTI ── */
        .confetti-container { position:fixed; inset:0; pointer-events:none; z-index:100; }
        .confetti-piece { position:absolute; border-radius:2px; animation:confettiFall 2.5s ease-in forwards; }
        @keyframes confettiFall { 0%{opacity:1;transform:translateY(0) rotate(0deg) scale(1)} 100%{opacity:0;transform:translateY(100vh) rotate(720deg) scale(.3)} }

        .loading-dots { display:flex; gap:6px; align-items:center; justify-content:center; width:100%; }
        .loading-dots span { width:7px; height:7px; background:rgba(255,215,0,.8); border-radius:50%; animation:dotBounce .8s ease-in-out infinite; }
        .loading-dots span:nth-child(2){animation-delay:.15s}
        .loading-dots span:nth-child(3){animation-delay:.3s}
        @keyframes dotBounce { 0%,100%{transform:translateY(0);opacity:.5} 50%{transform:translateY(-6px);opacity:1} }
    </style>
</head>
<body>

{{-- VIDEO BACKGROUND --}}
<video autoplay muted loop playsinline id="bgStandby" class="bg-video">
    <source src="{{ asset('video/standby.mp4') }}" type="video/mp4">
</video>
<video autoplay muted loop playsinline id="bgSpin" class="bg-video">
    <source src="{{ asset('video/motion.mp4') }}" type="video/mp4">
</video>

{{-- ══════════════════════════════════════════
     AUDIO — taruh file sound di public/audio/
     Ganti nama file sesuai kebutuhan:
     - spin.mp3   → suara saat roda berputar
     - win.mp3    → suara saat menang
     
══════════════════════════════════════════ --}}
<audio id="audioSpin" src="{{ asset('audio/backsound.mp3') }}" preload="auto" loop></audio>
<audio id="audioWin"  src="{{ asset('audio/win1.mp3') }}"  preload="auto"></audio>


{{-- POPUP HADIAH --}}
<div class="prize-popup-overlay" id="prizePopup">
    <div class="prize-popup">
        <div class="prize-popup-label">Selamat! Kamu mendapatkan</div>
        <img class="prize-popup-img" id="popupImg" src="" alt="" style="display:none">
        <div class="prize-popup-emoji" id="popupEmoji" style="display:none">🎁</div>
        <div class="prize-popup-name" id="popupName">—</div>
        <button class="prize-popup-close" onclick="closePopup()">KLAIM HADIAH</button>
    </div>
</div>

<a class="admin-fixed" href="/admin">⚙️ Admin</a>
<a class="results-fixed" href="/results">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 17H5a2 2 0 0 0-2 2v0a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v0a2 2 0 0 0-2-2h-4"/><rect x="9" y="3" width="6" height="14" rx="1"/></svg>
    Hasil
</a>

<div class="container" id="mainContainer">
    <div class="wheel-scene">
        <div class="wheel-ring"></div>

        {{-- JARUM ke BAWAH --}}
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
        <button class="spin-btn" id="spinBtn">🎰 PUTAR</button>
    </div>
</div>

<div class="confetti-container" id="confettiContainer"></div>

<script>
// ══════════════════════════════════════════════════
// KONFIGURASI
// ══════════════════════════════════════════════════
var IDLE_TIMEOUT = 30; // detik sebelum standby

// ══════════════════════════════════════════════════
// PRIZES dari DB
// ══════════════════════════════════════════════════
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

// ══════════════════════════════════════════════════
// WINWHEEL
// ══════════════════════════════════════════════════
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
        this.segments.forEach(function(seg,i){
            if(seg.image){
                var img=new Image(); img.crossOrigin='anonymous';
                img.onload=function(){ self._images[i]=img; self.draw(); };
                img.src=seg.image;
            }
        });
        this.draw();
    }

    Winwheel.prototype.draw = function(){
        var ctx=this._ctx, cx=this._cx, cy=this._cy;
        if(!ctx) return;
        ctx.clearRect(0,0,this._canvas.width,this._canvas.height);
        var n=this.numSegments, deg=360/n;
        ctx.save(); ctx.translate(cx,cy); ctx.rotate(this.rotationAngle*(Math.PI/180));
        for(var i=0;i<n;i++){
            var seg=this.segments[i]||{};
            var startRad=(i*deg-90)*(Math.PI/180), endRad=((i+1)*deg-90)*(Math.PI/180);
            ctx.beginPath();
            if(this.innerRadius>0){
                ctx.arc(0,0,this.outerRadius,startRad,endRad);
                ctx.arc(0,0,this.innerRadius,endRad,startRad,true);
            } else { ctx.moveTo(0,0); ctx.arc(0,0,this.outerRadius,startRad,endRad); }
            ctx.closePath();
            ctx.fillStyle=seg.fillStyle||'#888'; ctx.fill();
            ctx.strokeStyle=this.strokeStyle; ctx.lineWidth=this.lineWidth; ctx.stroke();
            var midRad=(i*deg+(deg/2)-90)*(Math.PI/180), tr=this.outerRadius*0.65;
            ctx.save();
            ctx.translate(tr*Math.cos(midRad),tr*Math.sin(midRad));
            ctx.rotate(midRad+Math.PI/2);
            if(this._images[i]){
                var imgSize=this.outerRadius*0.22;
                ctx.drawImage(this._images[i],-imgSize/2,-imgSize*1.1,imgSize,imgSize);
                ctx.fillStyle='rgba(255,255,255,0.9)';
                ctx.font='bold '+(this.textFontSize*0.75)+'px '+this.textFontFamily;
                ctx.textAlign='center'; ctx.textBaseline='middle';
                ctx.fillText(seg.text||'',0,imgSize*0.3);
            } else {
                ctx.fillStyle=this.textFillStyle;
                ctx.font=this.textFontWeight+' '+this.textFontSize+'px '+this.textFontFamily;
                ctx.textAlign='center'; ctx.textBaseline='middle';
                ctx.fillText(seg.text||'',0,0);
            }
            ctx.restore();
        }
        if(this.pins&&this.pins.number){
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

    Winwheel.prototype.stopAnimation=function(){ if(this._raf) cancelAnimationFrame(this._raf); };
    w.Winwheel=Winwheel;
})(window);

// ── Jarum di bawah → offset 180° untuk stop angle ──
function calcStopAngle(prizeId){
    var idx = PRIZES.findIndex(function(p){ return p.id === prizeId; });
    if(idx < 0) idx = 0;
    var mid = (idx * DEG_PER_SEG) + (DEG_PER_SEG / 2);
    // Tambah 180 karena jarum sekarang di bawah
    return (360 - mid  + 360) % 360;
}

var theWheel = new Winwheel({
    canvasId:'wheelCanvas', numSegments:NUM_SEGMENTS,
    outerRadius:225, innerRadius:45,
    textFontSize:16, textFontFamily:'Nunito', textFontWeight:'900',
    textFillStyle:'#ffffff', lineWidth:2, strokeStyle:'rgba(255,255,255,0.2)',
    segments: PRIZES.map(function(p){ return { fillStyle:p.fillStyle, text:p.text, image:p.image }; }),
    animation:{ type:'spinToStop', duration:6, spins:8, callbackFinished:onSpinFinished, callbackSound:playTick },
    pins:{ number:NUM_SEGMENTS, outerRadius:7, fillStyle:'gold', strokeStyle:'rgba(0,0,0,0.5)', lineWidth:1 },
});

// ══════════════════════════════════════════════════
// AUDIO HELPERS
// ══════════════════════════════════════════════════
function playSound(id){
    try {
        var el = document.getElementById(id);
        if(!el) return;
        el.currentTime = 0;
        el.play().catch(function(){});
    } catch(e){}
}
function stopSound(id){
    try {
        var el = document.getElementById(id);
        if(!el) return;
        el.pause(); el.currentTime = 0;
    } catch(e){}
}

// Tick suara per segmen — pakai audioTick jika ada, fallback oscillator
function playTick(){
    var tickEl = document.getElementById('audioTick');
    if(tickEl && tickEl.src && tickEl.readyState >= 2){
        playSound('audioTick');
    } else {
        // fallback oscillator
        try {
            if(!window._audioCtx) window._audioCtx = new (window.AudioContext||window.webkitAudioContext)();
            var osc=window._audioCtx.createOscillator(), gain=window._audioCtx.createGain();
            osc.connect(gain); gain.connect(window._audioCtx.destination);
            osc.frequency.value=900;
            gain.gain.setValueAtTime(0.08,window._audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001,window._audioCtx.currentTime+0.04);
            osc.start(window._audioCtx.currentTime); osc.stop(window._audioCtx.currentTime+0.04);
        } catch(e){}
    }
}

// ══════════════════════════════════════════════════
// IDLE MODE
// ══════════════════════════════════════════════════
var isIdle     = false;
var idleTimer  = null;
var isSpinning = false;

function getContainer()   { return document.getElementById('mainContainer'); }

function goIdle(){
    if(isSpinning){ resetIdleTimer(); return; }
    isIdle = true;
    var c = getContainer();
    if(c) c.classList.add('idle');
    document.body.classList.remove('active');
}

function wakeUp(){
    if(!isIdle) return;
    isIdle = false;
    var c = getContainer();
    if(c) c.classList.remove('idle');
    document.body.classList.add('active');
    resetIdleTimer();
}

function resetIdleTimer(){
    clearTimeout(idleTimer);
    idleTimer = setTimeout(goIdle, IDLE_TIMEOUT * 1000);
}

['mousemove','mousedown','touchstart','touchmove','keydown','click'].forEach(function(evt){
    document.addEventListener(evt, function(){ if(isIdle){ wakeUp(); } else { resetIdleTimer(); } }, { passive:true });
});

window.addEventListener('load', function(){
    document.body.classList.add('active');
    resetIdleTimer();
    document.getElementById('spinBtn').addEventListener('click', spinWheel);
    document.addEventListener('click', function startBg(){
        playSound('audioSpin');
        document.removeEventListener('click', startBg);
    }, { once: true });
});

// ══════════════════════════════════════════════════
// SPIN
// ══════════════════════════════════════════════════
function spinWheel(){
    if(isSpinning) return;
    isSpinning = true;
    resetIdleTimer();

    var btn = document.getElementById('spinBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="loading-dots"><span></span><span></span><span></span></span>';

    // Reset center cap
    var capImg   = document.getElementById('capImg');
    var capLabel = document.getElementById('capLabel');
    if(capImg){ capImg.classList.remove('visible'); }
    if(capLabel){ capLabel.style.display='block'; capLabel.textContent='SPIN'; }

    // Mulai suara spin
    playSound('audioSpin');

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
        stopSound('audioSpin');
        alert('Gagal: '+err.message);
        resetButton(); isSpinning = false;
    });
}

function onSpinFinished(){
    // Stop suara spin, mainkan suara menang
    stopSound('audioSpin');

    var prize    = theWheel._pendingPrize || '—';
    var prizeImg = theWheel._pendingImage || null;

    // Update center cap
    var capImg   = document.getElementById('capImg');
    var capLabel = document.getElementById('capLabel');
    if(capImg && capLabel){
        if(prizeImg){
            capImg.src = prizeImg;
            capImg.classList.add('visible');
            capLabel.style.display = 'none';
        } else {
            capLabel.textContent = '🎁';
            capLabel.style.display = 'block';
        }
    }

    // Tampilkan popup hadiah
    setTimeout(function(){ showPrizePopup(prize, prizeImg); }, 400);

    resetButton();
    isSpinning = false;
    resetIdleTimer();
}

// ══════════════════════════════════════════════════
// POPUP HADIAH
// ══════════════════════════════════════════════════
function showPrizePopup(prize, imgUrl){
    var overlay  = document.getElementById('prizePopup');
    var popupImg = document.getElementById('popupImg');
    var popupEmoji = document.getElementById('popupEmoji');
    var popupName  = document.getElementById('popupName');

    if(popupName) popupName.textContent = prize;

    if(imgUrl && popupImg){
        popupImg.src = imgUrl;
        popupImg.style.display = 'block';
        if(popupEmoji) popupEmoji.style.display = 'none';
    } else {
        if(popupImg) popupImg.style.display = 'none';
        if(popupEmoji) popupEmoji.style.display = 'flex';
    }

    if(overlay) overlay.classList.add('show');

    if(prize.toLowerCase() !== 'zonk'){
        burstConfetti();
        playSound('audioWin');
    }
}

function closePopup(){
    var overlay = document.getElementById('prizePopup');
    if(overlay) overlay.classList.remove('show');
    stopSound('audioWin');
}

// Klik di luar popup juga tutup
document.addEventListener('click', function(e){
    var overlay = document.getElementById('prizePopup');
    if(overlay && e.target === overlay) closePopup();
});

function resetButton(){
    var btn = document.getElementById('spinBtn');
    if(btn){ btn.disabled=false; btn.innerHTML='🎰 PUTAR'; }
}

function burstConfetti(){
    var c = document.getElementById('confettiContainer');
    if(!c) return;
    var colors=['#FFD700','#FF4757','#2ed573','#1e90ff','#ff6b81','#fff'];
    for(var i=0;i<120;i++){
        var el=document.createElement('div');
        el.className='confetti-piece';
        el.style.cssText='left:'+Math.random()*100+'vw;top:-10px;background:'+colors[Math.floor(Math.random()*colors.length)]+';width:'+(8+Math.random()*14)+'px;height:'+(8+Math.random()*14)+'px;border-radius:'+(Math.random()>.5?'50%':'2px')+';animation-duration:'+(2+Math.random()*2.5)+'s;animation-delay:'+(Math.random()*.8)+'s;';
        c.appendChild(el);
        el.addEventListener('animationend',function(){ this.remove(); });
    }
}
</script>

</body>
</html>
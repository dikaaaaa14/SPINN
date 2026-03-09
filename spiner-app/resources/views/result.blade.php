<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Spin — Lucky Draw</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --gold:#FFD700; --gold-dark:#B8860B; --bg:#0a0a0f; --panel:#13131f; --border:rgba(255,255,255,0.07); }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:var(--bg); min-height:100vh; font-family:'Nunito',sans-serif; color:#fff; }
        body::before {
            content:''; position:fixed; inset:0;
            background: radial-gradient(ellipse at 10% 20%, rgba(255,215,0,0.04) 0%, transparent 50%),
                        radial-gradient(ellipse at 90% 80%, rgba(46,213,115,0.03) 0%, transparent 50%);
            pointer-events:none;
        }
        .topbar {
            position:sticky; top:0; z-index:50;
            background:rgba(10,10,15,0.85); backdrop-filter:blur(12px);
            border-bottom:1px solid var(--border);
            padding:1rem 2rem; display:flex; align-items:center; justify-content:space-between; gap:1rem;
        }
        .topbar-left { display:flex; align-items:center; gap:1rem; }
        .back-btn {
            display:flex; align-items:center; gap:.4rem;
            color:rgba(255,255,255,0.5); text-decoration:none;
            font-size:.8rem; letter-spacing:.15em; text-transform:uppercase;
            padding:.5rem .8rem; border:1px solid rgba(255,255,255,0.1); border-radius:8px; transition:all .2s;
        }
        .back-btn:hover { color:#fff; border-color:rgba(255,255,255,0.3); background:rgba(255,255,255,0.05); }
        .back-btn svg { width:14px; height:14px; }
        .page-title {
            font-family:'Bebas Neue',sans-serif; font-size:1.4rem; letter-spacing:.15em;
            background:linear-gradient(135deg,#FFD700,#FFF8DC);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
        }
        .export-btn {
            display:flex; align-items:center; gap:.5rem;
            padding:.6rem 1.5rem; font-family:'Bebas Neue',sans-serif; font-size:1rem; letter-spacing:.15em;
            color:#0a2e0a; background:linear-gradient(135deg,#2ed573,#7bed9f);
            border:none; border-radius:8px; cursor:pointer; text-decoration:none;
            box-shadow:0 0 20px rgba(46,213,115,0.3); transition:all .2s;
        }
        .export-btn:hover { transform:translateY(-2px); box-shadow:0 0 30px rgba(46,213,115,0.5); }
        .export-btn svg { width:15px; height:15px; }

        .stats-row { display:flex; gap:1rem; flex-wrap:wrap; padding:1.5rem 2rem; max-width:1100px; margin:0 auto; }
        .stat-card { flex:1; min-width:130px; background:var(--panel); border:1px solid var(--border); border-radius:12px; padding:1rem 1.2rem; }
        .stat-label { font-size:.65rem; letter-spacing:.25em; text-transform:uppercase; color:rgba(255,255,255,.35); margin-bottom:.3rem; }
        .stat-value { font-family:'Bebas Neue',sans-serif; font-size:1.8rem; letter-spacing:.05em; }
        .stat-value.gold { background:linear-gradient(135deg,#FFD700,#FFF8DC); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

        .table-wrap { max-width:1100px; margin:0 auto; padding:0 2rem 3rem; }
        .table-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem; }
        .table-title { font-family:'Bebas Neue',sans-serif; font-size:1.1rem; letter-spacing:.1em; color:rgba(255,255,255,.6); }
        .search-box {
            background:var(--panel); border:1px solid var(--border); border-radius:8px;
            padding:.45rem 1rem; color:#fff; font-family:'Nunito',sans-serif; font-size:.85rem;
            width:200px; outline:none; transition:border-color .2s;
        }
        .search-box:focus { border-color:rgba(255,215,0,.4); }
        .search-box::placeholder { color:rgba(255,255,255,.25); }
        table { width:100%; border-collapse:collapse; font-size:.9rem; }
        thead tr { background:rgba(255,255,255,0.03); border-bottom:1px solid var(--border); }
        th { padding:.85rem 1rem; text-align:left; font-size:.65rem; letter-spacing:.2em; text-transform:uppercase; color:rgba(255,255,255,.35); font-weight:600; }
        tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
        tbody tr:hover { background:rgba(255,255,255,0.025); }
        td { padding:.85rem 1rem; color:rgba(255,255,255,.8); }
        td.no { color:rgba(255,255,255,.3); font-size:.8rem; }
        td.time { color:rgba(255,255,255,.4); font-size:.82rem; }
        .badge { display:inline-block; padding:.25rem .7rem; border-radius:20px; font-size:.75rem; font-weight:700; letter-spacing:.05em; }
        .badge-default { background:rgba(255,255,255,.08); color:rgba(255,255,255,.6); border:1px solid rgba(255,255,255,.1); }
        .empty-state { text-align:center; padding:4rem 2rem; color:rgba(255,255,255,.25); }
        .empty-state svg { width:48px; height:48px; margin-bottom:1rem; opacity:.3; }
        .empty-state p { font-size:.9rem; letter-spacing:.1em; }
        .pagination { display:flex; gap:.4rem; justify-content:center; margin-top:1.5rem; }
        .page-btn {
            width:34px; height:34px; display:flex; align-items:center; justify-content:center;
            border-radius:8px; font-size:.8rem; font-weight:700; cursor:pointer;
            border:1px solid var(--border); background:transparent; color:rgba(255,255,255,.5);
            transition:all .15s; text-decoration:none;
        }
        .page-btn:hover, .page-btn.active { background:rgba(255,215,0,.1); border-color:rgba(255,215,0,.3); color:#FFD700; }
        .page-btn:disabled { opacity:.3; cursor:not-allowed; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <a class="back-btn" href="/">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali
        </a>
        <div class="page-title">📋 Hasil Spin</div>
    </div>
    <a class="export-btn" href="/spin/export">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        Export CSV
    </a>
</div>

{{-- STATS — otomatis dari DB --}}
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total Spin</div>
        <div class="stat-value gold">{{ $stats['total'] }}</div>
    </div>
    @foreach($stats['prizes'] as $p)
    <div class="stat-card">
        <div class="stat-label">{{ $p['name'] }}</div>
        <div class="stat-value" style="color: {{ $p['color'] ?? '#FFD700' }}">{{ $p['count'] }}</div>
    </div>
    @endforeach
</div>

<div class="table-wrap">
    <div class="table-header">
        <div class="table-title">RIWAYAT SPIN</div>
        <input class="search-box" type="text" id="searchInput" placeholder="🔍 Cari hadiah..." oninput="filterTable()">
    </div>

    <table id="spinTable">
        <thead>
            <tr><th>No</th><th>Hadiah</th><th>Waktu</th></tr>
        </thead>
        <tbody id="tableBody">
            @forelse($logs as $i => $log)
            <tr>
                <td class="no">{{ $logs->total() - $logs->firstItem() - $i + 1 }}</td>
                <td>
                    @php
                        $badgeColor = '#aaa';
                        foreach($stats['prizes'] as $p) {
                            if(strtolower(trim($p['name'])) === strtolower(trim($log->prize_name))) {
                                $badgeColor = $p['color'] ?? '#aaa';
                                break;
                            }
                        }
                        $rgb = ltrim($badgeColor, '#');
                        $r = hexdec(substr($rgb,0,2));
                        $g = hexdec(substr($rgb,2,2));
                        $b = hexdec(substr($rgb,4,2));
                    @endphp
                    <span class="badge" style="color:{{ $badgeColor }};background:rgba({{ $r }},{{ $g }},{{ $b }},0.15);border:1px solid rgba({{ $r }},{{ $g }},{{ $b }},0.35)">
                        {{ $log->prize_name }}
                    </span>
                </td>
                <td class="time">{{ $log->created_at->format('d M Y, H:i:s') }}</td>
            </tr>
            @empty
            <tr><td colspan="3">
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <p>Belum ada data spin.</p>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        @if($logs->onFirstPage())
            <button class="page-btn" disabled>‹</button>
        @else
            <a class="page-btn" href="{{ $logs->previousPageUrl() }}">‹</a>
        @endif
        @foreach($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
            <a class="page-btn {{ $page == $logs->currentPage() ? 'active' : '' }}" href="{{ $url }}">{{ $page }}</a>
        @endforeach
        @if($logs->hasMorePages())
            <a class="page-btn" href="{{ $logs->nextPageUrl() }}">›</a>
        @else
            <button class="page-btn" disabled>›</button>
        @endif
    </div>
</div>

<script>
function filterTable(){
    var q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#tableBody tr').forEach(function(row){
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>
</body>
</html>
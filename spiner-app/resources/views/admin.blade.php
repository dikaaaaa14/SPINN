<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Kelola Hadiah</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --gold:#FFD700; --bg:#0a0a0f; --panel:#13131f; --panel2:#1a1a2e; --border:rgba(255,255,255,0.07); --green:#2ed573; --red:#ff4757; }
        * { margin:0; padding:0; box-sizing:border-box; }

        body { background:var(--bg); min-height:100vh; font-family:'Nunito',sans-serif; color:#fff; }

        body::before {
            content:''; position:fixed; inset:0;
            background: radial-gradient(ellipse at 10% 20%, rgba(255,215,0,0.03) 0%, transparent 50%),
                        radial-gradient(ellipse at 90% 80%, rgba(46,213,115,0.02) 0%, transparent 50%);
            pointer-events:none;
        }

        .topbar {
            position:sticky; top:0; z-index:50;
            background:rgba(10,10,15,0.9); backdrop-filter:blur(12px);
            border-bottom:1px solid var(--border);
            padding:1rem 2rem;
            display:flex; align-items:center; justify-content:space-between;
        }
        .topbar-left { display:flex; align-items:center; gap:1rem; }
        .back-btn {
            display:flex; align-items:center; gap:.4rem;
            color:rgba(255,255,255,0.5); text-decoration:none;
            font-size:.8rem; letter-spacing:.15em; text-transform:uppercase;
            padding:.5rem .8rem; border:1px solid rgba(255,255,255,0.1); border-radius:8px; transition:all .2s;
        }
        .back-btn:hover { color:#fff; border-color:rgba(255,255,255,0.3); background:rgba(255,255,255,0.05); }
        .page-title {
            font-family:'Bebas Neue',sans-serif; font-size:1.4rem; letter-spacing:.15em;
            background:linear-gradient(135deg,#FFD700,#FFF8DC);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
        }
        .reset-btn {
            display:flex; align-items:center; gap:.4rem;
            padding:.5rem 1.2rem; font-family:'Bebas Neue',sans-serif; font-size:.9rem; letter-spacing:.1em;
            color:#fff; background:rgba(255,71,87,.15); border:1px solid rgba(255,71,87,.4);
            border-radius:8px; cursor:pointer; text-decoration:none; transition:all .2s;
        }
        .reset-btn:hover { background:rgba(255,71,87,.3); }

        .alert { margin:1.5rem 2rem 0; padding:.8rem 1.2rem; border-radius:10px; font-size:.85rem; font-weight:600; }
        .alert-success { background:rgba(46,213,115,.1); border:1px solid rgba(46,213,115,.3); color:var(--green); }
        .alert-error   { background:rgba(255,71,87,.1);  border:1px solid rgba(255,71,87,.3);  color:var(--red); }

        .main { max-width:1100px; margin:0 auto; padding:2rem; display:grid; grid-template-columns:380px 1fr; gap:2rem; align-items:start; }

        .form-card { background:var(--panel); border:1px solid var(--border); border-radius:16px; padding:1.5rem; position:sticky; top:80px; }
        .form-title {
            font-family:'Bebas Neue',sans-serif; font-size:1.1rem; letter-spacing:.1em;
            color:rgba(255,255,255,.6); margin-bottom:1.2rem;
            padding-bottom:.8rem; border-bottom:1px solid var(--border);
        }

        .form-group { margin-bottom:1rem; }
        .form-label { display:block; font-size:.72rem; letter-spacing:.2em; text-transform:uppercase; color:rgba(255,255,255,.4); margin-bottom:.4rem; }

        .form-input {
            width:100%; padding:.6rem .9rem;
            background:rgba(255,255,255,.05); border:1px solid var(--border); border-radius:8px;
            color:#fff; font-family:'Nunito',sans-serif; font-size:.9rem;
            outline:none; transition:border-color .2s;
        }
        .form-input:focus { border-color:rgba(255,215,0,.4); }
        .form-input::placeholder { color:rgba(255,255,255,.2); }

        .color-row { display:flex; gap:.6rem; align-items:center; }
        .color-picker { width:48px; height:38px; padding:2px; border-radius:8px; border:1px solid var(--border); background:transparent; cursor:pointer; }

        .image-preview {
            width:100%; height:120px; border-radius:8px;
            border:2px dashed rgba(255,255,255,.1);
            display:flex; align-items:center; justify-content:center;
            overflow:hidden; margin-top:.5rem; cursor:pointer;
            transition:border-color .2s; position:relative;
        }
        .image-preview:hover { border-color:rgba(255,215,0,.3); }
        .image-preview img { width:100%; height:100%; object-fit:contain; }
        .image-preview .placeholder { color:rgba(255,255,255,.2); font-size:.8rem; text-align:center; }
        .image-preview .placeholder svg { width:32px; height:32px; display:block; margin:0 auto .4rem; }
        input[type="file"] { display:none; }

        .form-hint { font-size:.72rem; color:rgba(255,255,255,.3); margin-top:.3rem; }

        .submit-btn {
            width:100%; padding:.75rem;
            font-family:'Bebas Neue',sans-serif; font-size:1.1rem; letter-spacing:.15em;
            color:#1a0a00; background:linear-gradient(135deg,#FFD700,#FFA500);
            border:none; border-radius:10px; cursor:pointer; transition:all .2s; margin-top:.5rem;
        }
        .submit-btn:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(255,165,0,.3); }

        .list-card { background:var(--panel); border:1px solid var(--border); border-radius:16px; overflow:hidden; }
        .list-header { padding:1rem 1.5rem; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; }
        .list-title { font-family:'Bebas Neue',sans-serif; font-size:1.1rem; letter-spacing:.1em; color:rgba(255,255,255,.6); }
        .prize-count { font-size:.75rem; color:rgba(255,215,0,.6); }

        .prize-item {
            display:grid; grid-template-columns:56px 1fr auto;
            align-items:center; gap:1rem;
            padding:1rem 1.5rem; border-bottom:1px solid var(--border); transition:background .15s;
        }
        .prize-item:last-child { border-bottom:none; }
        .prize-item:hover { background:rgba(255,255,255,.02); }

        .prize-thumb {
            width:56px; height:56px; border-radius:10px;
            overflow:hidden; border:1px solid var(--border);
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .prize-thumb img { width:100%; height:100%; object-fit:contain; }
        .prize-thumb .no-img { font-size:1.5rem; width:100%; height:100%; display:flex; align-items:center; justify-content:center; }

        .prize-info { min-width:0; }
        .prize-name { font-weight:700; font-size:.95rem; margin-bottom:.2rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .prize-meta { display:flex; gap:.8rem; font-size:.75rem; color:rgba(255,255,255,.35); }
        .prize-color-dot { width:10px; height:10px; border-radius:50%; display:inline-block; margin-right:.3rem; }

        .prize-actions { display:flex; gap:.5rem; flex-shrink:0; }
        .btn-edit, .btn-del {
            padding:.4rem .8rem; border-radius:7px; border:1px solid;
            font-size:.75rem; font-weight:700; letter-spacing:.05em;
            cursor:pointer; transition:all .15s; background:transparent;
        }
        .btn-edit { border-color:rgba(255,215,0,.3); color:rgba(255,215,0,.7); }
        .btn-edit:hover { background:rgba(255,215,0,.1); color:#FFD700; }
        .btn-del  { border-color:rgba(255,71,87,.3); color:rgba(255,71,87,.7); }
        .btn-del:hover  { background:rgba(255,71,87,.1); color:var(--red); }

        .empty-prizes { padding:3rem; text-align:center; color:rgba(255,255,255,.2); font-size:.9rem; }

        .modal-overlay {
            position:fixed; inset:0; background:rgba(0,0,0,.8); backdrop-filter:blur(6px);
            z-index:100; display:none; align-items:center; justify-content:center; padding:1rem;
        }
        .modal-overlay.open { display:flex; }
        .modal {
            background:var(--panel2); border:1px solid var(--border); border-radius:16px;
            padding:1.5rem; width:100%; max-width:420px; max-height:90vh; overflow-y:auto;
        }
        .modal-title {
            font-family:'Bebas Neue',sans-serif; font-size:1.1rem; letter-spacing:.1em;
            color:rgba(255,255,255,.6); margin-bottom:1.2rem;
            padding-bottom:.8rem; border-bottom:1px solid var(--border);
            display:flex; justify-content:space-between; align-items:center;
        }
        .modal-close { cursor:pointer; color:rgba(255,255,255,.3); font-size:1.2rem; line-height:1; }
        .modal-close:hover { color:#fff; }
        .modal-actions { display:flex; gap:.8rem; margin-top:1rem; }
        .cancel-btn {
            flex:1; padding:.7rem; border-radius:10px; border:1px solid var(--border);
            background:transparent; color:rgba(255,255,255,.5); font-family:'Bebas Neue',sans-serif;
            font-size:1rem; letter-spacing:.1em; cursor:pointer; transition:all .2s;
        }
        .cancel-btn:hover { border-color:rgba(255,255,255,.2); color:#fff; }
        .save-btn {
            flex:2; padding:.7rem; border-radius:10px; border:none;
            background:linear-gradient(135deg,#FFD700,#FFA500); color:#1a0a00;
            font-family:'Bebas Neue',sans-serif; font-size:1rem; letter-spacing:.1em;
            cursor:pointer; transition:all .2s;
        }
        .save-btn:hover { transform:translateY(-1px); }

        .remove-img-row { display:flex; align-items:center; gap:.5rem; margin-top:.5rem; font-size:.8rem; color:rgba(255,255,255,.4); }
        .remove-img-row input { width:14px; height:14px; cursor:pointer; }

        @media(max-width:768px) {
            .main { grid-template-columns:1fr; }
            .form-card { position:static; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <a class="back-btn" href="/">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            Spinner
        </a>
        <div class="page-title">⚙️ Kelola Hadiah</div>
    </div>
    <form method="POST" action="/admin/reset" onsubmit="return confirm('Reset semua data spin? Ini tidak bisa dibatalkan!')">
        @csrf
        <button type="submit" class="reset-btn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.5"/></svg>
            Reset Semua Spin
        </button>
    </form>
</div>

@if(session('success'))
<div class="alert alert-success">✅ {{ session('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-error">❌ {{ $errors->first() }}</div>
@endif

<div class="main">

    {{-- FORM TAMBAH --}}
    <div class="form-card">
        <div class="form-title">➕ Tambah Hadiah Baru</div>
        <form method="POST" action="/admin/prizes" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Hadiah</label>
                <input class="form-input" type="text" name="name" placeholder="Contoh: Voucher 50K" required>
            </div>
            <div class="form-group">
                <label class="form-label">Probabilitas (1–100)</label>
                <input class="form-input" type="number" name="probability" min="1" max="100" value="10" required>
                <div class="form-hint">Semakin besar angka = semakin sering keluar</div>
            </div>
            <div class="form-group">
                <label class="form-label">Stok</label>
                <input class="form-input" type="number" name="stock" min="1" value="100" required>
            </div>
            <div class="form-group">
                <label class="form-label">Warna Segmen</label>
                <div class="color-row">
                    <input class="color-picker" type="color" name="color" id="addColor" value="#e74c3c">
                    <input class="form-input" type="text" id="addColorText" value="#e74c3c" placeholder="#e74c3c" style="flex:1">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Gambar Hadiah</label>
                <div class="image-preview" id="addPreview" onclick="document.getElementById('addImage').click()">
                    <div class="placeholder">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        Klik untuk upload gambar
                    </div>
                </div>
                <input type="file" id="addImage" name="image" accept="image/*" onchange="previewImage(this,'addPreview')">
                <div class="form-hint">JPG, PNG, WebP — maks 2MB</div>
            </div>
            <button type="submit" class="submit-btn">💾 SIMPAN HADIAH</button>
        </form>
    </div>

    {{-- DAFTAR HADIAH --}}
    <div class="list-card">
        <div class="list-header">
            <div class="list-title">Daftar Hadiah</div>
            <div class="prize-count">{{ $prizes->count() }} hadiah terdaftar</div>
        </div>

        @forelse($prizes as $prize)
        @php $imgUrl = $prize->image ? asset('storage/'.$prize->image) : ''; @endphp
        <div class="prize-item">
            <div class="prize-thumb" style="background:{{ $prize->color }}22;">
                @if($prize->image)
                    <img src="{{ $imgUrl }}" alt="{{ $prize->name }}">
                @else
                    <div class="no-img">🎁</div>
                @endif
            </div>
            <div class="prize-info">
                <div class="prize-name">
                    <span class="prize-color-dot" style="background:{{ $prize->color }}"></span>
                    {{ $prize->name }}
                </div>
                <div class="prize-meta">
                    <span>🎯 Prob: {{ $prize->probability }}</span>
                    <span>📦 Stok: {{ $prize->stock - $prize->win_count }}/{{ $prize->stock }}</span>
                    <span>✅ Menang: {{ $prize->win_count }}</span>
                </div>
            </div>
            <div class="prize-actions">
                {{-- Gunakan data-attribute agar tidak ada konflik tanda kutip / arrow --}}
                <button class="btn-edit"
                    data-id="{{ $prize->id }}"
                    data-name="{{ $prize->name }}"
                    data-prob="{{ $prize->probability }}"
                    data-stock="{{ $prize->stock }}"
                    data-color="{{ $prize->color }}"
                    data-img="{{ $imgUrl }}"
                    onclick="openEditBtn(this)">Edit</button>

                <form method="POST" action="/admin/prizes/{{ $prize->id }}/delete"
                    onsubmit="return confirm('Hapus hadiah {{ addslashes($prize->name) }}?')"
                    style="display:inline">
                    @csrf
                    <button type="submit" class="btn-del">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-prizes">Belum ada hadiah. Tambahkan di form kiri.</div>
        @endforelse
    </div>

</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-title">
            ✏️ Edit Hadiah
            <span class="modal-close" onclick="closeEdit()">✕</span>
        </div>
        <form method="POST" id="editForm" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Hadiah</label>
                <input class="form-input" type="text" name="name" id="editName" required>
            </div>
            <div class="form-group">
                <label class="form-label">Probabilitas (1–100)</label>
                <input class="form-input" type="number" name="probability" id="editProb" min="1" max="100" required>
            </div>
            <div class="form-group">
                <label class="form-label">Stok</label>
                <input class="form-input" type="number" name="stock" id="editStock" min="1" required>
            </div>
            <div class="form-group">
                <label class="form-label">Warna Segmen</label>
                <div class="color-row">
                    <input class="color-picker" type="color" name="color" id="editColor">
                    <input class="form-input" type="text" id="editColorText" style="flex:1">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Ganti Gambar (opsional)</label>
                <div class="image-preview" id="editPreview" onclick="document.getElementById('editImage').click()">
                    <div class="placeholder">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        Klik untuk ganti gambar
                    </div>
                </div>
                <input type="file" id="editImage" name="image" accept="image/*" onchange="previewImage(this,'editPreview')">
                <div class="remove-img-row" id="removeImgRow" style="display:none">
                    <input type="checkbox" name="remove_image" id="removeImg">
                    <label for="removeImg">Hapus gambar saat ini</label>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="cancel-btn" onclick="closeEdit()">BATAL</button>
                <button type="submit" class="save-btn">💾 SIMPAN</button>
            </div>
        </form>
    </div>
</div>

<script>
// Sync color picker ↔ text (tambah)
document.getElementById('addColor').addEventListener('input', function(){
    document.getElementById('addColorText').value = this.value;
});
document.getElementById('addColorText').addEventListener('input', function(){
    if(/^#[0-9a-fA-F]{6}$/.test(this.value))
        document.getElementById('addColor').value = this.value;
});

// Sync color picker ↔ text (edit)
document.getElementById('editColor').addEventListener('input', function(){
    document.getElementById('editColorText').value = this.value;
});
document.getElementById('editColorText').addEventListener('input', function(){
    if(/^#[0-9a-fA-F]{6}$/.test(this.value))
        document.getElementById('editColor').value = this.value;
});

// Preview gambar
function previewImage(input, previewId) {
    var preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" alt="preview">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Buka modal edit via data-attribute (tidak ada konflik tanda kutip)
function openEditBtn(btn) {
    var id       = btn.getAttribute('data-id');
    var name     = btn.getAttribute('data-name');
    var prob     = btn.getAttribute('data-prob');
    var stock    = btn.getAttribute('data-stock');
    var color    = btn.getAttribute('data-color');
    var imageUrl = btn.getAttribute('data-img');

    document.getElementById('editForm').action    = '/admin/prizes/' + id + '/update';
    document.getElementById('editName').value     = name;
    document.getElementById('editProb').value     = prob;
    document.getElementById('editStock').value    = stock;
    document.getElementById('editColor').value    = color;
    document.getElementById('editColorText').value = color;

    var preview = document.getElementById('editPreview');
    if (imageUrl) {
        preview.innerHTML = '<img src="' + imageUrl + '" alt="preview">';
        document.getElementById('removeImgRow').style.display = 'flex';
    } else {
        preview.innerHTML = '<div class="placeholder"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>Klik untuk ganti gambar</div>';
        document.getElementById('removeImgRow').style.display = 'none';
    }

    document.getElementById('editImage').value = '';
    document.getElementById('editModal').classList.add('open');
}

function closeEdit() {
    document.getElementById('editModal').classList.remove('open');
}

document.getElementById('editModal').addEventListener('click', function(e){
    if (e.target === this) closeEdit();
});
</script>

</body>
</html>
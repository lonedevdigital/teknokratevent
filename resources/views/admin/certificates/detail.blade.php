@extends('templateAdminLTE.home')
@section('sub-breadcrumb', 'Designer Sertifikat')

@section('content')

    {{-- --- STYLES --- --}}
    <style>
        /* Container Editor */
        .editor-container {
            background-color: #e9ecef;
            border: 2px dashed #adb5bd;
            border-radius: 8px;
            overflow: hidden; /* Mencegah scrollbar ganda */
            position: relative;
            min-height: 500px;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Start dari atas agar tidak terpotong */
            padding: 40px;
        }

        /* Canvas Wrapper (Area Gambar) */
        .canvas-wrapper {
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            line-height: 0;
            user-select: none;
            transition: transform 0.2s;
        }

        .canvas-wrapper img {
            max-width: 100%; /* Responsif di container */
            height: auto;
            pointer-events: none; /* Gambar tidak bisa di-drag browser default */
        }

        /* Elemen Teks yang Bisa Digeser */
        .draggable-item {
            position: absolute;
            cursor: move;
            border: 1px dashed rgba(0, 123, 255, 0.4);
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 8px;
            white-space: nowrap;
            transform-origin: center;
            transition: border 0.1s, background 0.1s;
            z-index: 10;
        }

        .draggable-item:hover {
            border: 1px solid #007bff;
            background: rgba(255, 255, 255, 0.5);
        }

        .draggable-item.active {
            border: 2px solid #007bff;
            background: rgba(255, 255, 255, 0.85);
            z-index: 20;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .form-color-input {
            height: 38px;
            width: 100%;
            padding: 2px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        /* Animasi Collapse */
        .collapse-anim {
            overflow: hidden;
            height: 0;
            opacity: 0;
            transition: height 0.35s ease, opacity 0.25s ease;
        }
        .collapse-anim.show {
            opacity: 1;
            height: auto;
        }
    </style>

    <div class="container-fluid pb-5">

        <div class="row">
            {{-- KOLOM KIRI: TOOLS & PROPERTIES --}}
            <div class="col-lg-3 col-md-12 mb-4">

                <div class="card card-primary card-outline shadow-sm h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-sliders-h mr-2"></i>Editor Tools</h3>
                    </div>

                    <div class="card-body p-3">

                        {{-- 1. SETUP AWAL --}}
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="font-weight-bold small text-muted text-uppercase mb-2">1. Upload Background</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="bgFile" accept="image/jpeg,image/png">
                                <label class="custom-file-label" for="bgFile">Pilih Gambar...</label>
                            </div>
                            <small class="text-muted d-block mt-1">Gunakan file JPG/PNG (Landscape A4).</small>
                        </div>

                        {{-- 2. INPUT KONTEN --}}
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="font-weight-bold small text-muted text-uppercase mb-2">2. Isi Konten Variabel</label>

                            {{-- Nomor Sertifikat --}}
                            <div class="form-group mb-2">
                                <label class="small mb-1">Format Nomor <i class="fas fa-info-circle text-info" title="Gunakan $001 untuk auto increment dengan padding 3 digit, atau $1 untuk tanpa padding."></i></label>
                                <input type="text" id="input_nomor" class="form-control form-control-sm" value="NO: SRT/{{ date('Y') }}/$001">
                                <small class="text-success d-block mt-1" id="nomorPreview" style="font-size: 0.75rem;">
                                    <i class="fas fa-eye mr-1"></i> Preview urutan ke-1: <b>-</b>
                                </small>
                            </div>

                            {{-- Deskripsi Event --}}
                            <div class="form-group mb-2">
                                <label class="small mb-1">Deskripsi Event</label>
                                <textarea id="input_deskripsi" class="form-control form-control-sm" rows="3">Telah berpartisipasi aktif dalam kegiatan {{ $event->nama_event }} yang diselenggarakan pada tanggal {{ $event->tanggal_pelaksanaan }}</textarea>
                            </div>
                        </div>

                        {{-- 3. PROPERTI ELEMENT --}}
                        <div id="propertiesPanel" style="display:none;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="font-weight-bold small text-success text-uppercase mb-0">3. Properti</label>
                                <span class="badge badge-light border" id="activeElName">-</span>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="small">Ukuran (px)</label>
                                    <input type="number" id="prop_size" class="form-control form-control-sm" min="10" max="300">
                                </div>
                                <div class="col-6">
                                    <label class="small">Warna</label>
                                    <input type="color" id="prop_color" class="form-control form-control-sm form-color-input">
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-12">
                                    <label class="small">Alignment</label>
                                    <select id="prop_align" class="form-control form-control-sm">
                                        <option value="left">Kiri</option>
                                        <option value="center">Tengah</option>
                                        <option value="right">Kanan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-12 d-flex justify-content-between">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="prop_bold">
                                        <label class="custom-control-label small" for="prop_bold">Bold</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="prop_italic">
                                        <label class="custom-control-label small" for="prop_italic">Italic</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Placeholder Properti --}}
                        <div id="propertiesPlaceholder" class="text-center text-muted py-4">
                            <i class="fas fa-mouse-pointer fa-2x mb-2 opacity-50"></i>
                            <p class="small mb-0">Klik teks di gambar untuk edit style.</p>
                        </div>

                        <hr>

                        {{-- AKSI --}}
                        <button id="btnSaveTemplate" class="btn btn-outline-success btn-block btn-sm mb-2">
                            <i class="fas fa-save mr-1"></i> Simpan Template
                        </button>
                        <button id="btnGenerate" class="btn btn-primary btn-block shadow">
                            <i class="fas fa-magic mr-1"></i> Generate Sertifikat
                        </button>

                    </div>
                </div>

            </div>

            {{-- KOLOM KANAN: WORKSPACE --}}
            <div class="col-lg-9 col-md-12 mb-4">

                <div class="card card-outline card-dark shadow-sm h-100">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold">Visual Designer</h3>
                        <div class="card-tools">
                            <span class="badge badge-warning"><i class="fas fa-arrows-alt mr-1"></i> Drag & Drop Mode</span>
                        </div>
                    </div>

                    <div class="card-body p-0 bg-dark">
                        <div class="editor-container" id="editorContainer">

                            {{-- CANVAS WRAPPER --}}
                            <div class="canvas-wrapper" id="canvasWrapper" style="display:none;">
                                {{-- Background Image --}}
                                <img id="bgPreview" src="#" alt="Background">

                                {{-- Draggable Elements --}}
                                <div class="draggable-item" id="el_nama" data-key="nama">[Nama Peserta]</div>
                                <div class="draggable-item" id="el_role" data-key="role">[Peran Peserta]</div>
                                <div class="draggable-item" id="el_nomor" data-key="nomor">[Nomor Sertifikat]</div>
                                <div class="draggable-item" id="el_deskripsi" data-key="deskripsi" style="max-width: 600px; white-space: normal; text-align: center;">[Deskripsi Event]</div>
                            </div>

                            {{-- Placeholder --}}
                            <div id="editorPlaceholder" class="text-center text-muted m-auto">
                                <i class="fas fa-image fa-4x mb-3 text-secondary"></i>
                                <h5 class="text-white">Belum ada background</h5>
                                <p class="text-white-50">Silakan upload gambar background di panel sebelah kiri.</p>
                            </div>

                        </div>
                    </div>

                    {{-- Console Log / Progress --}}
                    <div class="card-footer bg-white border-top" id="consoleFooter" style="display:none;">
                        <p class="font-weight-bold mb-1 small text-uppercase">Proses Generate:</p>
                        <div class="progress mb-2" style="height: 20px;">
                            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 0%">0%</div>
                        </div>
                        <div id="logArea" class="border rounded p-2 bg-light text-monospace small text-dark" style="height: 100px; overflow-y: auto; border: 1px solid #ddd;"></div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ROW BAWAH: DATA PESERTA & FORM TAMBAH MANUAL --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-success shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-users mr-2"></i>Data Peserta & Kehadiran</h3>
                        <div class="card-tools">
                            {{-- TOMBOL TOGGLE TAMBAH PESERTA --}}
                            <button type="button" class="btn btn-sm btn-success" id="btnToggleAddParticipant">
                                <i class="fas fa-user-plus mr-1"></i> Tambah Manual
                            </button>
                        </div>
                    </div>

                    {{-- FORM TAMBAH PESERTA MANUAL (COLLAPSIBLE) --}}
                    <div class="collapse-anim bg-light border-bottom" id="addParticipantPanel">
                        <div class="card-body">
                            <h6 class="text-success font-weight-bold mb-3">Form Tambah Peserta Manual</h6>
                            <div class="row align-items-end">
                                <div class="col-md-4 col-sm-12 mb-2">
                                    <label class="small text-muted mb-1">NPM Mahasiswa</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="add_npm" placeholder="Contoh: 202131xxx">
                                    </div>
                                </div>
                                <div class="col-md-5 col-sm-12 mb-2">
                                    <label class="small text-muted mb-1">Prodi (Kode / Nama)</label>
                                    <input type="text" class="form-control" id="add_prodi" placeholder="Contoh: Informatika">
                                </div>
                                <div class="col-md-3 col-sm-12 mb-2">
                                    <button class="btn btn-success btn-block" type="button" id="btnAddParticipant">
                                        <i class="fas fa-save mr-1"></i> Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TABEL PESERTA --}}
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped text-nowrap mb-0">
                                <thead class="thead-light">
                                <tr>
                                    <th>Nama Mahasiswa</th>
                                    <th>NPM</th>
                                    <th>Role</th>
                                    <th>Sertifikat</th>
                                    <th class="text-center" style="width: 100px;">Absensi</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($registrations as $reg)
                                    @php
                                        // Cek attendance_status atau status utama
                                        $isPresent = ($reg->attendance_status === 'present') || ($reg->status === 'attended');
                                    @endphp
                                    <tr id="row-reg-{{ $reg->id }}">
                                        <td>
                                            <span class="font-weight-bold">{{ $reg->mahasiswa->nama_mahasiswa ?? '-' }}</span>
                                        </td>
                                        <td>{{ $reg->mahasiswa->npm_mahasiswa ?? '-' }}</td>
                                        <td>
                                            <span class="badge badge-secondary">{{ $reg->role ?? 'Peserta' }}</span>
                                        </td>
                                        <td>
                                            @if($reg->certificate_url)
                                                <a href="{{ asset($reg->certificate_url) }}" target="_blank" class="btn btn-xs btn-outline-primary">
                                                    <i class="fas fa-file-download mr-1"></i> Download
                                                </a>
                                            @else
                                                <span class="text-muted small font-italic">Belum digenerate</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input attendance-checkbox"
                                                       id="switch-{{ $reg->id }}"
                                                       data-registration-id="{{ $reg->id }}"
                                                    {{ $isPresent ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="switch-{{ $reg->id }}">
                                                    <span class="badge {{ $isPresent ? 'badge-success' : 'badge-danger' }}" id="badge-att-{{ $reg->id }}">
                                                        {{ $isPresent ? 'Hadir' : 'Absen' }}
                                                    </span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            Belum ada peserta terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- --- LOGIC EDITOR & GENERATOR --- --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // --- CONSTANTS & CONFIG ---
            let SCALE = 1;
            let ORIGINAL_WIDTH = 0;
            let ORIGINAL_HEIGHT = 0;

            let config = {
                'nama':      { x: 50, y: 40, size: 80, color: '#000000', align: 'center', bold: true,  italic: false, text: '[Nama Peserta]' },
                'role':      { x: 50, y: 55, size: 50, color: '#0062ff', align: 'center', bold: true,  italic: false, text: '[Peran Peserta]' },
                'nomor':     { x: 50, y: 25, size: 30, color: '#000000', align: 'center', bold: false, italic: false, text: '[Nomor Sertifikat]' },
                'deskripsi': { x: 50, y: 65, size: 30, color: '#333333', align: 'center', bold: false, italic: false, text: '[Deskripsi Event]', width: 60 }
            };

            let activeElementKey = null;

            // --- DOM ELEMENTS ---
            const bgFile = document.getElementById('bgFile');
            const bgPreview = document.getElementById('bgPreview');
            const canvasWrapper = document.getElementById('canvasWrapper');
            const editorPlaceholder = document.getElementById('editorPlaceholder');

            // Inputs Content
            const inputNomor = document.getElementById('input_nomor');
            const nomorPreview = document.getElementById('nomorPreview');
            const inputDeskripsi = document.getElementById('input_deskripsi');

            // Panels & Tools
            const propPanel = document.getElementById('propertiesPanel');
            const propPlaceholder = document.getElementById('propertiesPlaceholder');
            const elNameDisplay = document.getElementById('activeElName');

            // Inputs Properties
            const propSize = document.getElementById('prop_size');
            const propColor = document.getElementById('prop_color');
            const propAlign = document.getElementById('prop_align');
            const propBold = document.getElementById('prop_bold');
            const propItalic = document.getElementById('prop_italic');

            // Buttons
            const btnGenerate = document.getElementById('btnGenerate');

            // --- INITIALIZATION ---
            loadTemplateFromServer();
            updateNomorPreview(); // Init preview

            // ============================================
            // 1. HELPER: PARSE NOMOR ($001 -> 001)
            // ============================================
            function parseCertificateNumber(templateStr, loopIndex) {
                // Regex: cari tanda $ diikuti angka (0-9)
                return templateStr.replace(/\$(\d+)/g, (match, digits) => {
                    const startNumber = parseInt(digits, 10);
                    const currentNumber = startNumber + loopIndex;

                    // Jika user nulis $001 (ada leading zero), pakai padding
                    if (digits.startsWith('0')) {
                        return currentNumber.toString().padStart(digits.length, '0');
                    }
                    return currentNumber.toString();
                });
            }

            function updateNomorPreview() {
                const raw = inputNomor.value;
                const result = parseCertificateNumber(raw, 0); // Preview index 0
                nomorPreview.innerHTML = `<i class="fas fa-eye mr-1"></i> Preview urutan ke-1: <b>${result}</b>`;
            }

            // Event listener live typing
            inputNomor.addEventListener('input', updateNomorPreview);


            // ============================================
            // 2. LOGIC EDITOR (VISUAL)
            // ============================================

            // A. Upload Background
            bgFile.addEventListener('change', function(e) {
                if(this.files && this.files[0]) {
                    const url = URL.createObjectURL(this.files[0]);
                    const img = new Image();
                    img.onload = function() {
                        ORIGINAL_WIDTH = this.naturalWidth;
                        ORIGINAL_HEIGHT = this.naturalHeight;
                        bgPreview.src = url;
                        editorPlaceholder.style.display = 'none';
                        canvasWrapper.style.display = 'block';
                        updateVisualPositions();
                    }
                    img.src = url;
                }
            });

            window.addEventListener('resize', updateVisualPositions);
            bgPreview.addEventListener('load', updateVisualPositions);

            // B. Update CSS Posisi Elemen
            function updateVisualPositions() {
                if(bgPreview.naturalWidth === 0) return;
                const currentWidth = bgPreview.clientWidth;
                SCALE = currentWidth / bgPreview.naturalWidth;

                ['nama', 'role', 'nomor', 'deskripsi'].forEach(key => {
                    const el = document.getElementById('el_' + key);
                    const data = config[key];

                    // Posisi (Persentase)
                    el.style.left = (data.x) + '%';
                    el.style.top  = (data.y) + '%';
                    el.style.transform = 'translate(-50%, -50%)';

                    // Styling
                    el.style.fontSize = (data.size * SCALE) + 'px';
                    el.style.color = data.color;
                    el.style.textAlign = data.align;
                    el.style.fontWeight = data.bold ? 'bold' : 'normal';
                    el.style.fontStyle = data.italic ? 'italic' : 'normal';

                    // Khusus deskripsi (multiline wrapping)
                    if(key === 'deskripsi') {
                        el.style.width = (data.width || 60) + '%';
                        el.style.whiteSpace = 'normal';
                    }
                });
            }

            // C. Drag Logic
            const draggables = document.querySelectorAll('.draggable-item');
            let isDragging = false;
            let currentDrag = null;
            let startX, startY, startLeft, startTop;

            draggables.forEach(el => {
                el.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    isDragging = true;
                    currentDrag = el;
                    setActiveElement(el.dataset.key);

                    startX = e.clientX;
                    startY = e.clientY;
                    startLeft = parseFloat(el.style.left); // percentage string
                    startTop  = parseFloat(el.style.top);  // percentage string
                });
            });

            document.addEventListener('mousemove', (e) => {
                if (!isDragging || !currentDrag) return;

                const wrapperRect = canvasWrapper.getBoundingClientRect();
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;

                // Konversi gerakan pixel mouse ke persentase canvas
                const dxPercent = (dx / wrapperRect.width) * 100;
                const dyPercent = (dy / wrapperRect.height) * 100;

                const key = currentDrag.dataset.key;
                config[key].x = startLeft + dxPercent;
                config[key].y = startTop + dyPercent;

                updateVisualPositions();
            });

            document.addEventListener('mouseup', () => {
                isDragging = false;
                currentDrag = null;
            });


            // D. Property Editing
            function setActiveElement(key) {
                activeElementKey = key;
                const data = config[key];

                // Visual Highlight
                document.querySelectorAll('.draggable-item').forEach(el => el.classList.remove('active'));
                document.getElementById('el_' + key).classList.add('active');

                // Tampilkan Panel
                propPlaceholder.style.display = 'none';
                propPanel.style.display = 'block';
                elNameDisplay.innerText = key.toUpperCase();

                // Isi Form
                propSize.value = data.size;
                propColor.value = data.color;
                propAlign.value = data.align;
                propBold.checked = data.bold;
                propItalic.checked = data.italic;
            }

            // Bind Event Form ke Config
            [propSize, propColor, propAlign, propBold, propItalic].forEach(input => {
                input.addEventListener('input', () => {
                    if(!activeElementKey) return;
                    config[activeElementKey].size = parseInt(propSize.value);
                    config[activeElementKey].color = propColor.value;
                    config[activeElementKey].align = propAlign.value;
                    config[activeElementKey].bold = propBold.checked;
                    config[activeElementKey].italic = propItalic.checked;

                    updateVisualPositions();
                });
            });


            // ============================================
            // 3. GENERATE LOGIC
            // ============================================
            btnGenerate.addEventListener('click', async () => {
                // Validasi Awal
                if(!bgFile.files[0]) return alert("Harap upload background sertifikat terlebih dahulu!");
                if(!confirm("Mulai generate sertifikat untuk semua peserta yang HADIR?\nProses ini tidak bisa dibatalkan.")) return;

                // UI Loading
                const logArea = document.getElementById('logArea');
                const progressBar = document.getElementById('progressBar');
                document.getElementById('consoleFooter').style.display = 'block';

                logArea.innerHTML = "> Memulai proses generate...<br>";
                btnGenerate.disabled = true;

                // 1. Load Background Image High-Res ke Memory
                const bgUrl = URL.createObjectURL(bgFile.files[0]);
                const bgImg = new Image();
                bgImg.src = bgUrl;
                await new Promise(r => bgImg.onload = r);

                // 2. Siapkan Canvas di Memory
                const canvas = document.createElement('canvas');
                canvas.width = bgImg.naturalWidth;
                canvas.height = bgImg.naturalHeight;
                const ctx = canvas.getContext('2d');

                // 3. Ambil Peserta Hadir via API
                let participants = [];
                try {
                    const res = await fetch("/admin/api/certificates/event/{{ $event->id }}"); // Pastikan route ini return JSON peserta hadir
                    const json = await res.json();
                    participants = json.participants || [];
                } catch(e) {
                    alert("Gagal mengambil data peserta: " + e.message);
                    btnGenerate.disabled = false;
                    return;
                }

                if(participants.length === 0) {
                    logArea.innerHTML += "<span class='text-danger'>Tidak ada peserta hadir (Attended/Present) untuk digenerate.</span><br>";
                    btnGenerate.disabled = false;
                    return;
                }

                logArea.innerHTML += `> Ditemukan ${participants.length} peserta hadir.<br>`;

                // 4. Loop Generate
                let done = 0;
                for(const p of participants) {
                    try {
                        // Bersihkan Canvas & Gambar Background
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                        ctx.drawImage(bgImg, 0, 0);

                        // Render Setiap Elemen Text
                        ['nama', 'role', 'nomor', 'deskripsi'].forEach(key => {
                            const setting = config[key];
                            let textToRender = "";

                            // Tentukan Isi Teks
                            if(key === 'nama')      textToRender = p.nama;
                            else if(key === 'role') textToRender = p.role;
                            else if(key === 'nomor') {
                                // === LOGIKA AUTO INCREMENT ===
                                textToRender = parseCertificateNumber(inputNomor.value, done);
                            }
                            else if(key === 'deskripsi') textToRender = inputDeskripsi.value;

                            // Setup Font Context
                            const fontStyle = setting.italic ? 'italic' : '';
                            const fontWeight = setting.bold ? 'bold' : 'normal';
                            // Note: size harus dalam pixel asli canvas, bukan scale
                            ctx.font = `${fontStyle} ${fontWeight} ${setting.size}px Arial`;
                            ctx.fillStyle = setting.color;
                            ctx.textAlign = setting.align;
                            ctx.textBaseline = 'middle'; // Agar positioning y center lebih akurat

                            // Kalkulasi Posisi Pixel (Dari Persentase)
                            const xPx = (setting.x / 100) * canvas.width;
                            const yPx = (setting.y / 100) * canvas.height;

                            // Render Text
                            if(key === 'deskripsi') {
                                // Handle Multiline wrapping
                                const maxWidth = (setting.width / 100) * canvas.width;
                                wrapText(ctx, textToRender, xPx, yPx, maxWidth, setting.size * 1.2);
                            } else {
                                // Single line
                                ctx.fillText(textToRender, xPx, yPx);
                            }
                        });

                        // 5. Convert Canvas ke Blob (JPEG)
                        const blob = await new Promise(r => canvas.toBlob(r, 'image/jpeg', 0.9));

                        // 6. Upload ke Server
                        const formData = new FormData();
                        formData.append("event_id", "{{ $event->id }}");
                        formData.append("user_id",  p.user_id);
                        formData.append("file",     blob, `cert_${p.user_id}.jpg`);

                        const uploadRes = await fetch("/admin/api/certificates/upload", {
                            method: "POST",
                            headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                            body: formData
                        });

                        if(!uploadRes.ok) throw new Error("Server error");

                        // Update Log
                        logArea.innerHTML += `<span class="text-success small">✔ ${p.nama} - OK</span><br>`;

                    } catch(err) {
                        console.error(err);
                        logArea.innerHTML += `<span class="text-danger small">✘ ${p.nama} - Error</span><br>`;
                    }

                    // Update Progress Bar
                    done++;
                    const pct = Math.round((done / participants.length) * 100) + "%";
                    progressBar.style.width = pct;
                    progressBar.innerText = pct;
                    logArea.scrollTop = logArea.scrollHeight;
                }

                alert("Proses Generate Selesai!");
                location.reload(); // Refresh halaman untuk melihat link download baru
            });


            // ============================================
            // 4. UTILS: TEXT WRAPPING (CANVAS)
            // ============================================
            function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
                const words = text.split(' ');
                let line = '';
                let lines = [];

                for(let n = 0; n < words.length; n++) {
                    const testLine = line + words[n] + ' ';
                    const metrics = ctx.measureText(testLine);
                    if (metrics.width > maxWidth && n > 0) {
                        lines.push(line);
                        line = words[n] + ' ';
                    } else {
                        line = testLine;
                    }
                }
                lines.push(line);

                // Center vertical block adjustment
                const totalHeight = lines.length * lineHeight;
                let currentY = y - (totalHeight / 2) + (lineHeight/2);

                for(let i=0; i<lines.length; i++) {
                    ctx.fillText(lines[i], x, currentY);
                    currentY += lineHeight;
                }
            }


            // ============================================
            // 5. SERVER SAVE/LOAD TEMPLATE
            // ============================================
            document.getElementById('btnSaveTemplate').addEventListener('click', async () => {
                const btn = document.getElementById('btnSaveTemplate');
                const oldHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                btn.disabled = true;

                try {
                    const payload = {
                        role: 'default',
                        name: 'Custom Layout',
                        canvas_width: ORIGINAL_WIDTH || 2000,
                        canvas_height: ORIGINAL_HEIGHT || 1414,
                        template_json: config
                    };

                    const res = await fetch("{{ route('certificates.store_template', $event->id) }}", {
                        method: "POST",
                        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                        body: JSON.stringify(payload)
                    });

                    const json = await res.json();
                    if(json.success) alert('Template berhasil disimpan!');
                    else throw new Error('Gagal response server');
                } catch(e) {
                    alert('Gagal menyimpan template: ' + e);
                } finally {
                    btn.innerHTML = oldHtml;
                    btn.disabled = false;
                }
            });

            async function loadTemplateFromServer() {
                try {
                    const res = await fetch("{{ route('certificates.show_template', $event->id) }}?role=default");
                    const json = await res.json();
                    if(json.success && json.template && json.template.template_json) {
                        const serverConfig = json.template.template_json;
                        // Validasi sederhana
                        if(serverConfig.nama && serverConfig.nomor) {
                            config = serverConfig;
                            console.log("Template loaded from server.");
                        }
                    }
                } catch(e) { console.log("Menggunakan template default (lokal)."); }
            }

            // ============================================
            // 6. FITUR TAMBAHAN (Absensi & Tambah Manual)
            // ============================================

            // Toggle Form Tambah Peserta
            const btnToggleAdd = document.getElementById('btnToggleAddParticipant');
            const panelAdd = document.getElementById('addParticipantPanel');
            if(btnToggleAdd && panelAdd) {
                btnToggleAdd.addEventListener('click', () => {
                    if (panelAdd.classList.contains('show')) {
                        panelAdd.classList.remove('show');
                        panelAdd.style.height = '0';
                    } else {
                        panelAdd.classList.add('show');
                        panelAdd.style.height = 'auto';
                    }
                });
            }

            // Aksi Simpan Peserta Manual
            const btnSavePart = document.getElementById('btnAddParticipant');
            if(btnSavePart) {
                btnSavePart.addEventListener('click', async () => {
                    const npm   = document.getElementById('add_npm').value.trim();
                    const prodi = document.getElementById('add_prodi').value.trim();

                    if (!npm) return alert('NPM wajib diisi');

                    btnSavePart.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ...';
                    btnSavePart.disabled = true;

                    try {
                        const res = await fetch(`/admin/api/events/{{ $event->id }}/participants/add`, {
                            method: "POST",
                            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                            body: JSON.stringify({ npm, prodi })
                        });
                        const json = await res.json();
                        if (!json.success) throw new Error(json.message);

                        alert(json.message);
                        location.reload();
                    } catch (err) {
                        alert(err.message);
                    } finally {
                        btnSavePart.disabled = false;
                        btnSavePart.innerHTML = '<i class="fas fa-save mr-1"></i> Simpan';
                    }
                });
            }

            // Aksi Toggle Switch Kehadiran
            document.querySelectorAll('.attendance-checkbox').forEach(cb => {
                cb.addEventListener('change', async (e) => {
                    const id = e.target.dataset.registrationId;
                    const present = e.target.checked;
                    const badge = document.getElementById(`badge-att-${id}`);

                    e.target.disabled = true; // prevent double click

                    try {
                        const res = await fetch(`/admin/api/event-registrations/${id}/attendance`, {
                            method: "POST",
                            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                            body: JSON.stringify({ present })
                        });
                        const json = await res.json();

                        // Update UI visual
                        if(present) {
                            badge.className = 'badge badge-success';
                            badge.innerText = 'Hadir';
                        } else {
                            badge.className = 'badge badge-danger';
                            badge.innerText = 'Absen';
                        }
                    } catch(err) {
                        alert("Gagal update absensi");
                        e.target.checked = !present; // revert
                    } finally {
                        e.target.disabled = false;
                    }
                });
            });

        });
    </script>
@endsection

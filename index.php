<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduProjex - Dashboard & Portofolio Mahasiswa</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- jsPDF & jsPDF-AutoTable untuk ekspor dokumen PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Style scrollbar kustom */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #6366f1;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between overflow-x-hidden">

    <!-- SISTEM NOTIFIKASI TOAST -->
    <div id="customToast" class="fixed top-5 right-5 z-50 transform translate-x-96 opacity-0 transition-all duration-300 max-w-sm w-full bg-slate-900 border border-indigo-500 rounded-xl shadow-2xl p-4 flex items-center space-x-3 pointer-events-none">
        <div class="p-2 rounded-lg bg-indigo-500/10 text-indigo-400" id="toastIcon">
            <i class="fas fa-check-circle text-xl"></i>
        </div>
        <div>
            <h4 class="font-bold text-slate-100 text-xs" id="toastTitle">Sistem Informasi</h4>
            <p class="text-[11px] text-slate-400 mt-0.5" id="toastMessage">Pemberitahuan penting sukses dijalankan.</p>
        </div>
    </div>

    <!-- ================= 1. SECTION LOGIN ================= -->
    <div id="loginSection" class="hidden min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
        <!-- Canvas Animasi Latar Belakang -->
        <canvas id="animBgCanvas" class="absolute inset-0 w-full h-full -z-10 bg-slate-950"></canvas>
        
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 p-8 rounded-2xl shadow-2xl w-full max-w-md relative z-10">
            <div class="text-center mb-6">
                <div class="inline-flex p-3 bg-indigo-500/10 rounded-2xl text-indigo-400 mb-3">
                    <i class="fa-solid fa-graduation-cap text-3xl animate-bounce"></i>
                </div>
                <h1 class="text-2xl font-black bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">
                    EduProjex Portal
                </h1>
                <p class="text-xs text-slate-400 mt-1">Ujian & Validasi Proyek Akhir Pemrograman Web</p>
            </div>

            <form id="loginForm" class="space-y-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Username / Penguji</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 text-xs">
                            <i class="fas fa-user-shield"></i>
                        </span>
                        <input type="text" id="username" name="username" required value="admin"
                            class="w-full pl-9 pr-4 py-2.5 bg-slate-950/60 border border-slate-800 rounded-xl text-xs text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <span class="text-[9px] text-slate-500 block mt-1">Gunakan username default: <strong class="text-slate-300">admin</strong></span>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 text-xs">
                            <i class="fas fa-key"></i>
                        </span>
                        <input type="password" id="password" name="password" required value="admin123"
                            class="w-full pl-9 pr-4 py-2.5 bg-slate-950/60 border border-slate-800 rounded-xl text-xs text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <span class="text-[9px] text-slate-500 block mt-1">Gunakan sandi default: <strong class="text-slate-300">admin123</strong></span>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl transition-all shadow-lg shadow-indigo-600/30 flex items-center justify-center space-x-2">
                    <span>Masuk ke Dashboard</span>
                    <i class="fas fa-arrow-right-to-bracket"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- ================= 2. SECTION DASHBOARD ================= -->
    <div id="dashboardSection" class="hidden min-h-screen flex-col bg-slate-950 relative">
        
        <!-- Canvas Animasi Latar Belakang ONE PIECE PIXEL -->
        <canvas id="dashboardBgCanvas" class="fixed inset-0 w-full h-full z-0 opacity-20 pointer-events-none"></canvas>

        <!-- Header -->
        <header class="bg-slate-900/60 backdrop-blur-md border-b border-slate-800/80 sticky top-0 z-40 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="bg-indigo-600 text-white p-2 rounded-xl">
                    <i class="fa-solid fa-code text-md"></i>
                </div>
                <div>
                    <h2 class="font-bold text-sm text-slate-100">EduProjex Dashboard</h2>
                    <p class="text-[10px] text-slate-400">Arsitektur Modular PHP & Canvas TTD</p>
                </div>
            </div>
            <button id="logoutBtn" class="bg-slate-900 hover:bg-rose-950/30 border border-slate-800 hover:border-rose-800/40 px-3.5 py-1.5 rounded-xl text-slate-400 hover:text-rose-400 transition-all flex items-center gap-2 text-xs font-bold">
                <i class="fas fa-power-off"></i>
                <span>Keluar</span>
            </button>
        </header>

        <!-- Area Kerja Utama -->
        <main class="relative z-10 flex-1 p-6 max-w-7xl w-full mx-auto space-y-6">
            <!-- Grid Atas: Media Player & Portofolio Gelembung -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Video / Panduan Animasi -->
                <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col justify-between">
                    <div class="mb-3">
                        <span class="px-2 py-0.5 text-[9px] font-bold bg-indigo-500/10 text-indigo-400 rounded">Video Presentasi & Petunjuk</span>
                        <h3 class="text-md font-bold text-slate-100 mt-1">Panduan Penggunaan Sistem Evaluasi</h3>
                    </div>
                    <!-- Pemutar Video Youtube Terintegrasi -->
                    <div class="relative w-full aspect-video bg-black rounded-xl overflow-hidden border border-slate-800 shadow-inner">
                        <iframe class="w-full h-full" src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Panduan" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>

                <!-- DAFTAR HASIL PORTOFOLIO (TAMPILAN GELEMBUNG) -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col justify-between backdrop-blur-xl">
                    <div>
                        <span class="px-2 py-0.5 text-[9px] font-bold bg-fuchsia-500/10 text-fuchsia-400 rounded">Katalog Visual</span>
                        <h3 class="text-md font-bold text-slate-100 mt-1">Sorotan Proyek Mahasiswa</h3>
                        <p class="text-[10px] text-slate-400 mt-1">Daftar portofolio yang tersimpan dalam format gelembung interaktif.</p>
                    </div>

                    <!-- Wadah Gelembung (Diisi Otomatis oleh JavaScript) -->
                    <div id="portfolioBubblesContainer" class="my-4 flex flex-wrap content-start gap-2 overflow-y-auto h-[150px] pr-2 relative z-10">
                        <div class="w-full h-full flex items-center justify-center text-[10px] text-slate-500 animate-pulse">
                            Memuat gelembung portofolio...
                        </div>
                    </div>

                    <div class="mt-auto pt-3 border-t border-slate-800/80 space-y-1.5 relative z-10">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] text-slate-400">Total Proyek Terkumpul:</span>
                            <span class="text-sm font-black text-fuchsia-400" id="totalProjCounter">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] text-slate-400">Total Anggaran (IDR):</span>
                            <span class="text-[11px] font-bold text-emerald-400" id="statTotalIDR">Rp0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] text-slate-400">Konversi (USD):</span>
                            <span class="text-[11px] font-bold text-cyan-400" id="statTotalUSD">$0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel & Kontrol CRUD Data -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-xl overflow-hidden relative z-10">
                <!-- Header Kontrol Tabel -->
                <div class="p-5 border-b border-slate-800/80 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-md font-bold text-slate-100">Daftar Portofolio Praktikum</h3>
                        <p class="text-[10px] text-slate-400 mt-0.5">Dilengkapi real-time searching, pengubah mata uang, dan ekspor instan.</p>
                    </div>
                    
                    <!-- Toolbar Datatable -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Input Pencarian Real-Time -->
                        <div class="relative w-full sm:w-48">
                            <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-slate-500 text-[10px]">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" id="tableSearch" class="w-full pl-8 pr-3 py-1.5 bg-slate-950/60 border border-slate-800 rounded-xl text-[11px] focus:outline-none focus:ring-1 focus:ring-indigo-500" placeholder="Cari mahasiswa/NIM...">
                        </div>

                        <!-- Pengubah Mata Uang Dinamis -->
                        <div class="flex items-center bg-slate-950 border border-slate-800 rounded-xl px-2.5 py-1.5">
                            <label class="text-[9px] font-bold text-slate-500 uppercase mr-1.5">Valuta:</label>
                            <select id="currencySelector" class="bg-transparent text-[10px] text-indigo-400 font-bold focus:outline-none cursor-pointer">
                                <option value="IDR">IDR (Rp)</option>
                                <option value="USD">USD ($)</option>
                                <option value="EUR">EUR (€)</option>
                            </select>
                        </div>

                        <!-- Ekspor Berkas -->
                        <div class="relative inline-block text-left group">
                            <button class="bg-slate-800 hover:bg-slate-700 py-1.5 px-3 rounded-xl text-[10px] font-bold text-slate-200 border border-slate-700 transition-all flex items-center gap-1.5">
                                <i class="fas fa-file-export"></i> Ekspor <i class="fas fa-chevron-down text-[8px]"></i>
                            </button>
                            <div class="absolute right-0 mt-1 w-28 bg-slate-900 border border-slate-800 rounded-lg shadow-xl hidden group-hover:block hover:block z-50 p-1">
                                <button onclick="exportData('csv')" class="w-full text-left px-2 py-1.5 text-[10px] rounded hover:bg-indigo-600 transition-colors">CSV</button>
                                <button onclick="exportData('json')" class="w-full text-left px-2 py-1.5 text-[10px] rounded hover:bg-indigo-600 transition-colors">JSON</button>
                                <button onclick="exportData('pdf')" class="w-full text-left px-2 py-1.5 text-[10px] rounded hover:bg-indigo-600 transition-colors">PDF (.pdf)</button>
                            </div>
                        </div>

                        <!-- Tombol Tambah Proyek -->
                        <button id="openAddModalBtn" class="bg-indigo-600 hover:bg-indigo-500 py-1.5 px-3.5 rounded-xl text-[10px] font-bold text-white transition-all flex items-center gap-2">
                            <i class="fas fa-plus"></i> Proyek Baru
                        </button>
                    </div>
                </div>

                <!-- Bagian Tabel Utama -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-800 bg-slate-900/40 text-[9px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="p-4">Mahasiswa (NIM)</th>
                                <th class="p-4">Deskripsi Proyek</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4">Estimasi Biaya</th>
                                <th class="p-4">Lampiran</th>
                                <th class="p-4">TTD Validasi</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="projectTableBody" class="divide-y divide-slate-800 text-[11px] text-slate-300">
                            <!-- Diisi secara dinamis oleh AJAX -->
                        </tbody>
                    </table>
                </div>

                <!-- Tampilan Jika Tabel Kosong -->
                <div id="emptyState" class="hidden flex-col items-center justify-center py-12 text-center">
                    <i class="fas fa-database text-3xl text-slate-700 mb-2"></i>
                    <h4 class="text-xs font-bold text-slate-400">Database Kosong</h4>
                    <p class="text-[10px] text-slate-500">Silakan tambahkan data proyek baru.</p>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer Aplikasi -->
    <footer class="relative z-10 bg-slate-950 py-4 border-t border-slate-900 text-center text-[10px] text-slate-600">
        &copy; 2026 EduProjex - Tugas Besar Pemrograman Web Modular PHP & MySQL
    </footer>


    <!-- ================= 3. MODAL CRUD FORM (TAMBAH / UBAH) ================= -->
    <div id="crudModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl transition-transform duration-300 scale-95 flex flex-col">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-100" id="crudModalTitle">Tambah Proyek</h3>
                <button type="button" class="closeCrudModal text-slate-400 hover:text-rose-400">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="projectForm" enctype="multipart/form-data" class="p-5 space-y-4 flex-1">
                <input type="hidden" id="projectId" name="id">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 mb-1.5">Nama Mahasiswa</label>
                        <input type="text" id="studentName" name="studentName" required class="w-full px-3 py-2 bg-slate-950/60 border border-slate-800 rounded-xl text-xs text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 mb-1.5">NIM</label>
                        <input type="text" id="studentNim" name="studentNim" required class="w-full px-3 py-2 bg-slate-950/60 border border-slate-800 rounded-xl text-xs text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 mb-1.5">Nama Proyek</label>
                        <input type="text" id="projectName" name="projectName" required class="w-full px-3 py-2 bg-slate-950/60 border border-slate-800 rounded-xl text-xs text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 mb-1.5">Kategori Proyek</label>
                        <select id="projectCategory" name="projectCategory" required class="w-full px-3 py-2 bg-slate-950/60 border border-slate-800 rounded-xl text-xs text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="Frontend Web Development">Frontend Web Development</option>
                            <option value="Backend Web Development">Backend Web Development</option>
                            <option value="Fullstack Application">Fullstack Application</option>
                            <option value="UI/UX & Web Design">UI/UX & Web Design</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 mb-1.5">Biaya Proyek (IDR)</label>
                        <input type="number" id="projectCost" name="projectCost" required min="0" class="w-full px-3 py-2 bg-slate-950/60 border border-slate-800 rounded-xl text-xs text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 mb-1.5">Tanggal Publikasi</label>
                        <input type="date" id="projectDate" name="projectDate" required class="w-full px-3 py-2 bg-slate-950/60 border border-slate-800 rounded-xl text-xs text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- Input Unggah Banyak Berkas -->
                <div class="bg-slate-950/40 border border-slate-800 p-4 rounded-xl space-y-3">
                    <label class="block text-[10px] font-bold text-slate-400">Unggah Berkas Pendukung (Bisa pilih banyak sekaligus)</label>
                    <div class="border-2 border-dashed border-slate-800 hover:border-indigo-500 rounded-xl p-4 transition-colors relative cursor-pointer flex flex-col items-center justify-center">
                        <input type="file" id="attachments" name="attachments[]" multiple accept="image/*,.pdf,.doc,.docx,video/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <i class="fas fa-cloud-arrow-up text-xl text-indigo-400 mb-1"></i>
                        <p class="text-[9px] text-slate-400">Pilih beberapa file (PDF, DOCX, PNG, JPG, MP4)</p>
                    </div>
                    <!-- Pratinjau Daftar Ungguhan Berkas -->
                    <div id="fileUploadPreviews" class="grid grid-cols-2 gap-1.5 pt-1"></div>
                </div>

                <div class="border-t border-slate-800 pt-4 flex justify-end space-x-2">
                    <button type="button" class="closeCrudModal px-3.5 py-2 bg-slate-800 hover:bg-slate-700 rounded-xl text-xs text-slate-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-xs font-bold text-white shadow-lg">Simpan Proyek</button>
                </div>
            </form>
        </div>
    </div>


    <!-- ================= 4. MODAL CANVAS TANDA TANGAN (TTD) ================= -->
    <div id="signatureModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md shadow-2xl transition-transform duration-300 scale-95">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-slate-100">Bubuhi Tanda Tangan</h3>
                    <p class="text-[9px] text-slate-500 mt-0.5">Gunakan mouse atau layar sentuh perangkat Anda.</p>
                </div>
                <button type="button" id="closeSigModal" class="text-slate-400 hover:text-rose-400">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="p-5 space-y-3">
                <!-- Elemen Canvas TTD -->
                <div class="relative w-full aspect-[4/2] bg-white rounded-xl overflow-hidden border border-slate-800">
                    <canvas id="signatureCanvas" class="w-full h-full cursor-crosshair block"></canvas>
                </div>
                
                <div class="flex items-center justify-between">
                    <!-- Palet warna kuas -->
                    <div class="flex items-center space-x-1.5">
                        <button type="button" onclick="setPenColor('#000000')" class="w-4 h-4 rounded-full bg-black border border-slate-300 ring-2 ring-indigo-500 color-btn"></button>
                        <button type="button" onclick="setPenColor('#1e40af')" class="w-4 h-4 rounded-full bg-blue-800 border border-slate-300 color-btn"></button>
                        <button type="button" onclick="setPenColor('#991b1b')" class="w-4 h-4 rounded-full bg-red-800 border border-slate-300 color-btn"></button>
                    </div>
                    <button type="button" id="clearCanvasBtn" class="bg-slate-800 text-[9px] font-bold py-1 px-2.5 rounded-lg text-slate-300 flex items-center gap-1.5">
                        <i class="fas fa-eraser"></i> Hapus Goresan
                    </button>
                </div>

                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" id="cancelSigModal" class="px-3.5 py-1.5 bg-slate-800 rounded-xl text-xs text-slate-300">Batal</button>
                    <button type="button" id="saveSignatureBtn" class="px-4 py-1.5 bg-emerald-600 rounded-xl text-xs font-bold text-white shadow-lg">Sahkan TTD</button>
                </div>
            </div>
        </div>
    </div>


    <!-- ================= 5. MODAL LAMPIRAN PRATINJAU ================= -->
    <div id="fileViewerModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg shadow-2xl transition-transform duration-300 scale-95 flex flex-col max-h-[80vh]">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <h3 class="text-xs font-bold text-slate-100">Berkas Lampiran Mahasiswa</h3>
                <button type="button" id="closeFileViewer" class="text-slate-400 hover:text-rose-400">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-5 overflow-y-auto flex-1 space-y-3" id="fileViewerContent">
                <!-- Isi Dokumen Pratinjau diisi oleh JS -->
            </div>
        </div>
    </div>


    <!-- ================= JAVASCRIPT LOGIC SYSTEM ================= -->
    <script>
        // ================= WEB AUDIO SYNTHESIZER =================
        const AudioSynth = {
            ctx: null,
            init() {
                if (!this.ctx) {
                    this.ctx = new (window.AudioContext || window.webkitAudioContext)();
                }
            },
            playSuccess() {
                this.init();
                const now = this.ctx.currentTime;
                const osc = this.ctx.createOscillator();
                const gain = this.ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(587.33, now); // D5
                osc.frequency.setValueAtTime(880.00, now + 0.1); // A5
                gain.gain.setValueAtTime(0.08, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.3);
                osc.connect(gain);
                gain.connect(this.ctx.destination);
                osc.start(now);
                osc.stop(now + 0.3);
            },
            playDelete() {
                this.init();
                const now = this.ctx.currentTime;
                const osc = this.ctx.createOscillator();
                const gain = this.ctx.createGain();
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(220.00, now);
                osc.frequency.setValueAtTime(146.83, now + 0.1);
                gain.gain.setValueAtTime(0.08, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.3);
                osc.connect(gain);
                gain.connect(this.ctx.destination);
                osc.start(now);
                osc.stop(now + 0.3);
            },
            playClick() {
                this.init();
                const now = this.ctx.currentTime;
                const osc = this.ctx.createOscillator();
                const gain = this.ctx.createGain();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(600, now);
                gain.gain.setValueAtTime(0.04, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.05);
                osc.connect(gain);
                gain.connect(this.ctx.destination);
                osc.start(now);
                osc.stop(now + 0.05);
            }
        };

        // ================= STATE GLOBAL =================
        let projects = [];
        const exchangeRates = { IDR: 1, USD: 0.000063, EUR: 0.000059 };

        // ================= NOTIFIKASI TOAST =================
        function showToast(title, msg, type = 'success') {
            const toast = document.getElementById('customToast');
            const icon = document.getElementById('toastIcon');
            const tTitle = document.getElementById('toastTitle');
            const tMsg = document.getElementById('toastMessage');

            tTitle.innerText = title;
            tMsg.innerText = msg;

            if (type === 'success') {
                toast.classList.remove('border-rose-500');
                toast.classList.add('border-indigo-500');
                icon.innerHTML = '<i class="fas fa-check-circle text-lg"></i>';
                AudioSynth.playSuccess();
            } else {
                toast.classList.remove('border-indigo-500');
                toast.classList.add('border-rose-500');
                icon.innerHTML = '<i class="fas fa-exclamation-triangle text-lg text-rose-500"></i>';
                AudioSynth.playDelete();
            }

            toast.classList.remove('translate-x-96', 'opacity-0');
            toast.classList.add('translate-x-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.add('translate-x-96', 'opacity-0');
                toast.classList.remove('translate-x-0', 'opacity-100');
            }, 3000);
        }

        // ================= PEMERIKSAAN AUTENTIKASI SESSION =================
        function checkSession() {
            fetch('proses.php?action=check_session')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'authenticated') {
                        document.getElementById('loginSection').classList.add('hidden');
                        document.getElementById('dashboardSection').classList.remove('hidden');
                        document.getElementById('dashboardSection').classList.add('flex');
                        loadData();
                    } else {
                        document.getElementById('dashboardSection').classList.add('hidden');
                        document.getElementById('loginSection').classList.remove('hidden');
                        document.getElementById('loginSection').classList.add('flex');
                    }
                });
        }

        // AKSI FORM LOGIN
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('proses.php?action=login', {
                method: 'POST',
                body: formData
            })
            .then(async res => {
                const data = await res.json();
                if (res.ok) {
                    showToast('Sukses', data.message);
                    checkSession();
                } else {
                    showToast('Gagal', data.message, 'error');
                }
            })
            .catch(() => showToast('Gagal', 'Terjadi kesalahan sistem login.', 'error'));
        });

        // AKSI TOMBOL LOGOUT
        document.getElementById('logoutBtn').addEventListener('click', function() {
            AudioSynth.playClick();
            fetch('proses.php?action=logout')
                .then(res => res.json())
                .then(data => {
                    showToast('Keluar', data.message);
                    checkSession();
                });
        });

        // ================= CANVAS LATER BELAKANG LOGIN =================
        const animCanvas = document.getElementById('animBgCanvas');
        const animCtx = animCanvas.getContext('2d');
        let points = [];

        function resizeCanvas() {
            animCanvas.width = window.innerWidth;
            animCanvas.height = window.innerHeight;
            
            const dashCanvas = document.getElementById('dashboardBgCanvas');
            if(dashCanvas) {
                dashCanvas.width = window.innerWidth;
                dashCanvas.height = window.innerHeight;
            }
        }

        function initAnimation() {
            points = [];
            for (let i = 0; i < 35; i++) {
                points.push({
                    x: Math.random() * animCanvas.width,
                    y: Math.random() * animCanvas.height,
                    vx: (Math.random() - 0.5) * 1.2,
                    vy: (Math.random() - 0.5) * 1.2,
                    r: Math.random() * 2 + 1
                });
            }
        }

        function drawAnim() {
            animCtx.clearRect(0, 0, animCanvas.width, animCanvas.height);
            animCtx.fillStyle = '#090d16';
            animCtx.fillRect(0, 0, animCanvas.width, animCanvas.height);

            animCtx.strokeStyle = 'rgba(99, 102, 241, 0.05)';
            animCtx.lineWidth = 1;
            for (let i = 0; i < points.length; i++) {
                for (let j = i + 1; j < points.length; j++) {
                    let d = Math.hypot(points[i].x - points[j].x, points[i].y - points[j].y);
                    if (d < 120) {
                        animCtx.beginPath();
                        animCtx.moveTo(points[i].x, points[i].y);
                        animCtx.lineTo(points[j].x, points[j].y);
                        animCtx.stroke();
                    }
                }
            }

            animCtx.fillStyle = 'rgba(99, 102, 241, 0.35)';
            for (let p of points) {
                animCtx.beginPath();
                animCtx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                animCtx.fill();
                p.x += p.vx;
                p.y += p.vy;
                if (p.x < 0 || p.x > animCanvas.width) p.vx *= -1;
                if (p.y < 0 || p.y > animCanvas.height) p.vy *= -1;
            }
            requestAnimationFrame(drawAnim);
        }

        // ================= CANVAS ANIMASI ONE PIECE (BACKGROUND DASHBOARD) =================
        const opPalette = {
            'Y': '#fbbf24', // Kuning Topi Jerami / Rambut Sanji
            'B': '#111827', // Hitam Rambut / Jas / Celana
            'S': '#fed7aa', // Warna Kulit
            'R': '#ef4444', // Merah Baju Luffy
            'L': '#3b82f6', // Biru Celana Luffy
            'G': '#10b981', // Hijau Rambut Zoro
            'W': '#f8fafc', // Putih Pedang
            'O': '#f97316', // Oranye Rambut Nami
            'P': '#f472b6', // Pink Topi Chopper
            '.': null       // Transparan
        };

        const opSprites = [
            // Luffy (8x8)
            [
                ".YYYYYY.",
                "YYYYYYYY",
                ".BBSSB..",
                "..SSSS..",
                ".RRSSR..",
                "RRRRRRRR",
                ".LLLLLL.",
                ".S....S."
            ],
            // Zoro (8x8)
            [
                "..GGGG..",
                "..SSSS..",
                ".GGSSGG.",
                "WGGGGGGW",
                ".BBBBBB.",
                ".GGGGGG.",
                ".GG..GG.",
                ".B....B."
            ],
            // Sanji (8x8)
            [
                "..YYYY..",
                "..YSSS..",
                ".BBSSBB.",
                ".BBBBBB.",
                ".BBBBBB.",
                ".BBBBBB.",
                ".BB..BB.",
                ".B....B."
            ],
            // Chopper (8x8)
            [
                ".PPPPPP.",
                ".P.WW.P.",
                "..BSSB..",
                "..SLLS..",
                ".R.OO.R.",
                ".OOOOOO.",
                ".OOOOOO.",
                "..B..B.."
            ]
        ];

        let opCharacters = [];
        
        function initOPAnimation() {
            const dashCanvas = document.getElementById('dashboardBgCanvas');
            if(!dashCanvas) return;
            dashCanvas.width = window.innerWidth;
            dashCanvas.height = window.innerHeight;
            
            opCharacters = [];
            for (let i = 0; i < 35; i++) {
                opCharacters.push({
                    x: Math.random() * window.innerWidth,
                    y: Math.random() * window.innerHeight,
                    vx: (Math.random() - 0.5) * 2.5,
                    vy: (Math.random() - 0.5) * 2.5,
                    size: Math.random() * 4 + 2,
                    sprite: opSprites[Math.floor(Math.random() * opSprites.length)]
                });
            }
        }

        function drawPixelSprite(ctx, spriteMatrix, x, y, size) {
            for (let row = 0; row < 8; row++) {
                for (let col = 0; col < 8; col++) {
                    let colorCode = spriteMatrix[row][col];
                    if (colorCode !== '.') {
                        ctx.fillStyle = opPalette[colorCode];
                        ctx.fillRect(x + col * size, y + row * size, size, size);
                    }
                }
            }
        }

        function drawOPAnim() {
            const dashCanvas = document.getElementById('dashboardBgCanvas');
            // Hanya menggambar jika canvas ada dan dashboard tidak disembunyikan
            if (!dashCanvas || document.getElementById('dashboardSection').classList.contains('hidden')) {
                requestAnimationFrame(drawOPAnim);
                return;
            }
            
            const ctx = dashCanvas.getContext('2d');
            ctx.clearRect(0, 0, dashCanvas.width, dashCanvas.height);

            for (let p of opCharacters) {
                drawPixelSprite(ctx, p.sprite, p.x, p.y, p.size);
                p.x += p.vx;
                p.y += p.vy;
                
                // Pantulan pada dinding
                if (p.x < 0 || p.x + (8 * p.size) > dashCanvas.width) p.vx *= -1;
                if (p.y < 0 || p.y + (8 * p.size) > dashCanvas.height) p.vy *= -1;
            }
            requestAnimationFrame(drawOPAnim);
        }

        // Panggil fungsi resize pertama kali lalu inisialisasi semua animasi
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas(); 
        initAnimation(); 
        drawAnim();
        
        initOPAnimation();
        drawOPAnim();

        // ================= CRUD: BACA DATA DARI SERVER =================
        function loadData() {
            fetch('proses.php?action=read')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        projects = data.data;
                        renderTable();
                    }
                });
        }

        // ================= RENDERING DATA TABEL & DAFTAR GELEMBUNG =================
        document.getElementById('tableSearch').addEventListener('input', renderTable);
        document.getElementById('currencySelector').addEventListener('change', renderTable);

        function renderTable() {
            const tbody = document.getElementById('projectTableBody');
            const empty = document.getElementById('emptyState');
            const query = document.getElementById('tableSearch').value.toLowerCase();
            const curr = document.getElementById('currencySelector').value;

            tbody.innerHTML = '';

            const filtered = projects.filter(p => {
                return p.student_name.toLowerCase().includes(query) ||
                       p.student_nim.includes(query) ||
                       p.project_name.toLowerCase().includes(query);
            });

            // -------------------------------------------------------------
            // LOGIKA BARU: RENDER DAFTAR GELEMBUNG PORTOFOLIO
            // -------------------------------------------------------------
            const totalCostIDR = filtered.reduce((acc, c) => acc + parseFloat(c.project_cost), 0);
            
            document.getElementById('totalProjCounter').innerText = filtered.length;
            document.getElementById('statTotalIDR').innerText = "Rp " + totalCostIDR.toLocaleString('id-ID');
            document.getElementById('statTotalUSD').innerText = "$ " + (totalCostIDR * exchangeRates.USD).toFixed(2);
            
            const bubbleContainer = document.getElementById('portfolioBubblesContainer');
            bubbleContainer.innerHTML = '';

            if (filtered.length === 0) {
                bubbleContainer.innerHTML = `<span class="text-[10px] text-slate-500 italic mt-2">Tidak ada proyek yang ditemukan...</span>`;
            } else {
                // Warna-warna tema untuk gelembung agar estetik
                const badgeColors = [
                    "bg-indigo-500/15 text-indigo-300 border-indigo-500/30",
                    "bg-emerald-500/15 text-emerald-300 border-emerald-500/30",
                    "bg-blue-500/15 text-blue-300 border-blue-500/30",
                    "bg-fuchsia-500/15 text-fuchsia-300 border-fuchsia-500/30",
                    "bg-rose-500/15 text-rose-300 border-rose-500/30",
                    "bg-amber-500/15 text-amber-300 border-amber-500/30"
                ];

                filtered.forEach(p => {
                    // Tentukan warna gelembung berdasarkan ID agar konsisten
                    const colorClass = badgeColors[p.id % badgeColors.length];

                    const bubble = document.createElement('div');
                    bubble.className = `px-3 py-1.5 rounded-full border text-[10px] font-semibold whitespace-nowrap shadow-sm cursor-default hover:-translate-y-0.5 transition-transform ${colorClass}`;
                    bubble.innerHTML = `<i class="fas fa-cube mr-1 opacity-70"></i> ${p.project_name} <span class="opacity-50 ml-1 font-normal">(${p.student_name})</span>`;
                    
                    bubbleContainer.appendChild(bubble);
                });
            }

            // -------------------------------------------------------------
            // RENDERING TABEL
            // -------------------------------------------------------------
            if (filtered.length === 0) {
                empty.classList.remove('hidden');
                empty.classList.add('flex');
                return;
            }
            empty.classList.add('hidden');
            empty.classList.remove('flex');

            filtered.forEach(p => {
                // Konversi biaya
                let valConverted = p.project_cost;
                let symbol = "Rp";
                if (curr === 'USD') {
                    valConverted = (p.project_cost * exchangeRates.USD).toFixed(2);
                    symbol = "$";
                } else if (curr === 'EUR') {
                    valConverted = (p.project_cost * exchangeRates.EUR).toFixed(2);
                    symbol = "€";
                } else {
                    valConverted = parseFloat(p.project_cost).toLocaleString('id-ID');
                }

                // Tanda Tangan status kolom
                let ttdCol = `<button onclick="openSignatureModal(${p.id})" class="bg-indigo-600/10 text-indigo-400 border border-indigo-500/20 px-2.5 py-1 rounded text-[10px] font-bold">Verifikasi TTD</button>`;
                if (p.signature) {
                    ttdCol = `<img src="${p.signature}" class="h-8 w-20 object-contain bg-white rounded p-0.5 border border-slate-700 cursor-pointer mx-auto" onclick="openSignatureModal(${p.id})">`;
                }

                const row = document.createElement('tr');
                row.className = "hover:bg-slate-900/40 border-b border-slate-800 transition-colors";
                row.innerHTML = `
                    <td class="p-4">
                        <div class="font-bold text-slate-100">${p.student_name}</div>
                        <div class="text-[9px] text-slate-500 font-mono mt-0.5">${p.student_nim}</div>
                    </td>
                    <td class="p-4 font-semibold text-slate-300 max-w-xs truncate">${p.project_name}</td>
                    <td class="p-4"><span class="px-2 py-0.5 bg-slate-800 text-slate-300 rounded text-[10px]">${p.project_category}</span></td>
                    <td class="p-4 font-bold text-emerald-400">${symbol} ${valConverted}</td>
                    <td class="p-4">
                        <button onclick="viewFiles(${p.id})" class="text-indigo-400 hover:text-indigo-300 font-medium">
                            <i class="fas fa-paperclip"></i> ${p.files.length} File
                        </button>
                    </td>
                    <td class="p-4 text-center">${ttdCol}</td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center space-x-1.5">
                            <button onclick="exportIndividualPDF(${p.id})" title="Unduh PDF Surat Pengesahan" class="p-1.5 bg-indigo-950/40 text-indigo-400 border border-indigo-900/30 rounded hover:bg-indigo-900/60"><i class="fas fa-file-pdf"></i></button>
                            <button onclick="openEditModal(${p.id})" class="p-1.5 bg-slate-800 text-slate-300 rounded hover:bg-slate-700"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteProject(${p.id})" class="p-1.5 bg-rose-950/20 text-rose-400 rounded hover:bg-rose-900/40"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // ================= PRATINJAU UNGGAH FILE MULTIPEL =================
        const attachInput = document.getElementById('attachments');
        const attachPreview = document.getElementById('fileUploadPreviews');

        attachInput.addEventListener('change', function(e) {
            attachPreview.innerHTML = '';
            Array.from(e.target.files).forEach(f => {
                const item = document.createElement('div');
                item.className = "bg-slate-950 p-1.5 rounded-lg border border-slate-800 text-[10px] text-slate-400 flex items-center justify-between";
                item.innerHTML = `<span class="truncate max-w-[130px]">${f.name}</span> <i class="fas fa-check-circle text-emerald-500"></i>`;
                attachPreview.appendChild(item);
            });
        });

        // ================= KONTROL MODAL CRUD =================
        const crudModal = document.getElementById('crudModal');
        const projectForm = document.getElementById('projectForm');

        function openAddModal() {
            AudioSynth.playClick();
            document.getElementById('crudModalTitle').innerText = "Tambah Proyek Baru";
            projectForm.reset();
            document.getElementById('projectId').value = '';
            attachPreview.innerHTML = '';
            crudModal.classList.remove('hidden');
            setTimeout(() => {
                crudModal.classList.remove('opacity-0');
                crudModal.querySelector('.scale-95').classList.remove('scale-95');
            }, 50);
        }

        function openEditModal(id) {
            AudioSynth.playClick();
            const p = projects.find(item => item.id == id);
            if (!p) return;

            document.getElementById('crudModalTitle').innerText = "Ubah Proyek";
            document.getElementById('projectId').value = p.id;
            document.getElementById('studentName').value = p.student_name;
            document.getElementById('studentNim').value = p.student_nim;
            document.getElementById('projectName').value = p.project_name;
            document.getElementById('projectCategory').value = p.project_category;
            document.getElementById('projectCost').value = p.project_cost;
            document.getElementById('projectDate').value = p.project_date;
            
            attachPreview.innerHTML = `<div class="col-span-2 text-[9px] text-yellow-500"><i class="fas fa-info-circle"></i> File baru yang diupload akan menggantikan file lampiran lama.</div>`;

            crudModal.classList.remove('hidden');
            setTimeout(() => {
                crudModal.classList.remove('opacity-0');
                crudModal.querySelector('.scale-95').classList.remove('scale-95');
            }, 50);
        }

        function closeCrudModal() {
            AudioSynth.playClick();
            crudModal.querySelector('.scale-95')?.classList.add('scale-95');
            crudModal.classList.add('opacity-0');
            setTimeout(() => crudModal.classList.add('hidden'), 300);
        }

        document.getElementById('openAddModalBtn').addEventListener('click', openAddModal);
        document.querySelectorAll('.closeCrudModal').forEach(el => el.addEventListener('click', closeCrudModal));

        projectForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('proses.php?action=create_update', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast('Sukses', data.message);
                    closeCrudModal();
                    loadData();
                } else {
                    showToast('Gagal', data.message, 'error');
                }
            });
        });

        window.deleteProject = function(id) {
            if (confirm("Apakah Anda yakin ingin menghapus data proyek ini secara permanen dari server?")) {
                fetch(`proses.php?action=delete&id=${id}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            showToast('Terhapus', data.message, 'error');
                            loadData();
                        } else {
                            showToast('Gagal', data.message, 'error');
                        }
                    });
            }
        };

        // ================= VIEW BERKAS LAMPIRAN (Mendukung Video & PDF Embed Viewer) =================
        const fvModal = document.getElementById('fileViewerModal');
        const fvContent = document.getElementById('fileViewerContent');

        window.viewFiles = function(id) {
            AudioSynth.playClick();
            const p = projects.find(item => item.id == id);
            if (!p) return;

            fvContent.innerHTML = '';
            if (p.files.length === 0) {
                fvContent.innerHTML = `<p class="text-xs text-slate-500 text-center py-4">Belum ada file pendukung diunggah.</p>`;
            } else {
                p.files.forEach(f => {
                    const isImg = f.file_type.startsWith('image/');
                    const isVid = f.file_type.startsWith('video/');
                    const isPdf = f.file_type === 'application/pdf' || f.file_name.toLowerCase().endsWith('.pdf');
                    const item = document.createElement('div');
                    item.className = "bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-3";
                    
                    let viewer = `<div class="p-3 bg-slate-900 rounded-lg text-xs font-mono text-slate-300 break-all"><i class="fas fa-file-invoice mr-2 text-indigo-400"></i>${f.file_name}</div>`;
                    
                    if (isImg) {
                        viewer = `<img src="${f.file_path}" alt="${f.file_name}" class="max-h-56 mx-auto rounded-lg border border-slate-800 object-contain">`;
                    } else if (isVid) {
                        viewer = `<video src="${f.file_path}" controls class="max-h-56 mx-auto rounded-lg border border-slate-800 w-full"></video>`;
                    } else if (isPdf) {
                        // Embedded PDF Viewer menggunakan IFrame
                        viewer = `<iframe src="${f.file_path}" class="w-full h-96 rounded-lg border border-slate-800 bg-white"></iframe>`;
                    }

                    item.innerHTML = `
                        ${viewer}
                        <div class="flex items-center justify-between text-[10px]">
                            <span class="text-slate-500">Ukuran: ${(f.file_size / 1024).toFixed(1)} KB</span>
                            <a href="${f.file_path}" download="${f.file_name}" class="text-indigo-400 hover:text-indigo-300 font-bold flex items-center gap-1">
                                <i class="fas fa-download"></i> Unduh Berkas
                            </a>
                        </div>
                    `;
                    fvContent.appendChild(item);
                });
            }

            fvModal.classList.remove('hidden');
            setTimeout(() => {
                fvModal.classList.remove('opacity-0');
                fvModal.querySelector('.scale-95').classList.remove('scale-95');
            }, 50);
        };

        document.getElementById('closeFileViewer').addEventListener('click', () => {
            fvModal.querySelector('.scale-95')?.classList.add('scale-95');
            fvModal.classList.add('opacity-0');
            setTimeout(() => fvModal.classList.add('hidden'), 300);
        });

        // ================= HTML5 CANVAS: TANDA TANGAN DIGITAL =================
        const sigCanvas = document.getElementById('signatureCanvas');
        const sigCtx = sigCanvas.getContext('2d');
        let isDrawing = false;
        let lastX = 0, lastY = 0;
        let currentSigProjectId = null;

        function resizeSigCanvas() {
            const rect = sigCanvas.getBoundingClientRect();
            sigCanvas.width = rect.width;
            sigCanvas.height = rect.height;
            sigCtx.strokeStyle = '#000000';
            sigCtx.lineJoin = 'round';
            sigCtx.lineCap = 'round';
            sigCtx.lineWidth = 2.5;
        }

        function setPenColor(color) {
            AudioSynth.playClick();
            sigCtx.strokeStyle = color;
            document.querySelectorAll('.color-btn').forEach(btn => {
                btn.classList.remove('ring-2', 'ring-indigo-500');
            });
            event.target.classList.add('ring-2', 'ring-indigo-500');
        }

        function getCanvasPosition(e) {
            const rect = sigCanvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return { x: clientX - rect.left, y: clientY - rect.top };
        }

        function startSigDraw(e) {
            e.preventDefault();
            isDrawing = true;
            const pos = getCanvasPosition(e);
            lastX = pos.x; lastY = pos.y;
            AudioSynth.playClick();
        }

        function drawSig(e) {
            if (!isDrawing) return;
            e.preventDefault();
            const pos = getCanvasPosition(e);
            sigCtx.beginPath();
            sigCtx.moveTo(lastX, lastY);
            sigCtx.lineTo(pos.x, pos.y);
            sigCtx.stroke();
            lastX = pos.x; lastY = pos.y;
        }

        sigCanvas.addEventListener('mousedown', startSigDraw);
        sigCanvas.addEventListener('mousemove', drawSig);
        sigCanvas.addEventListener('mouseup', () => isDrawing = false);
        sigCanvas.addEventListener('touchstart', startSigDraw, { passive: false });
        sigCanvas.addEventListener('touchmove', drawSig, { passive: false });
        sigCanvas.addEventListener('touchend', () => isDrawing = false);

        document.getElementById('clearCanvasBtn').addEventListener('click', () => {
            AudioSynth.playClick();
            sigCtx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
        });

        window.openSignatureModal = function(id) {
            AudioSynth.playClick();
            currentSigProjectId = id;
            const modal = document.getElementById('signatureModal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('.scale-95').remove('scale-95');
                resizeSigCanvas();
            }, 50);
        };

        function closeSignatureModal() {
            AudioSynth.playClick();
            const modal = document.getElementById('signatureModal');
            modal.querySelector('.scale-95')?.classList.add('scale-95');
            modal.classList.add('opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        document.getElementById('closeSigModal').addEventListener('click', closeSignatureModal);
        document.getElementById('cancelSigModal').addEventListener('click', closeSignatureModal);

        document.getElementById('saveSignatureBtn').addEventListener('click', function() {
            // Periksa jika canvas masih bersih tanpa tanda tangan
            const isBlank = !sigCtx.getImageData(0, 0, sigCanvas.width, sigCanvas.height).data.some(c => c !== 0);
            if (isBlank) {
                showToast('Goresan Kosong', 'Goreskan tanda tangan terlebih dahulu pada canvas.', 'error');
                return;
            }

            const base64Url = sigCanvas.toDataURL();

            const formData = new FormData();
            formData.append('id', currentSigProjectId);
            formData.append('signature', base64Url);

            fetch('proses.php?action=save_signature', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast('Disahkan', data.message);
                    closeSignatureModal();
                    loadData();
                } else {
                    showToast('Gagal', data.message, 'error');
                }
            });
        });

        // ================= EKSPOR TABEL UTAMA (CSV, JSON, PDF) =================
        window.exportData = function(format) {
            AudioSynth.playClick();
            if (projects.length === 0) {
                showToast('Gagal', 'Tidak ada data untuk diekspor.', 'error');
                return;
            }

            let dataStr = '';
            let filename = `EduProjex_Ekspor_${Date.now()}`;
            let mimeType = '';

            if (format === 'csv') {
                mimeType = 'text/csv;charset=utf-8;';
                filename += '.csv';
                const headers = ['ID', 'NIM', 'Mahasiswa', 'Nama Proyek', 'Kategori', 'Estimasi Biaya (IDR)', 'Tanggal'];
                const rows = projects.map(p => [p.id, p.student_nim, p.student_name, p.project_name, p.project_category, p.project_cost, p.project_date]);
                dataStr = [headers.join(','), ...rows.map(r => r.map(v => `"${v}"`).join(','))].join('\n');
                
                const blob = new Blob([dataStr], { type: mimeType });
                const link = document.createElement('a');
                link.setAttribute('href', URL.createObjectURL(blob));
                link.setAttribute('download', filename);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                showToast('Sukses Ekspor', `File ${filename} berhasil diunduh.`);
            } else if (format === 'json') {
                mimeType = 'application/json;charset=utf-8;';
                filename += '.json';
                dataStr = JSON.stringify(projects, null, 2);
                
                const blob = new Blob([dataStr], { type: mimeType });
                const link = document.createElement('a');
                link.setAttribute('href', URL.createObjectURL(blob));
                link.setAttribute('download', filename);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                showToast('Sukses Ekspor', `File ${filename} berhasil diunduh.`);
            } else if (format === 'pdf') {
                // Ekspor ke PDF menggunakan jsPDF dan plugin AutoTable
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                
                // Judul Laporan PDF
                doc.setFont("Helvetica", "bold");
                doc.setFontSize(15);
                doc.text("Laporan Portofolio Proyek Mahasiswa - EduProjex", 14, 20);
                
                doc.setFont("Helvetica", "normal");
                doc.setFontSize(9);
                doc.text(`Dicetak pada tanggal: ${new Date().toLocaleString('id-ID')}`, 14, 27);
                
                // Susun data kolom dan baris
                const headers = [["NIM", "Mahasiswa", "Nama Proyek", "Kategori", "Biaya (IDR)", "Tanggal Publikasi"]];
                const rows = projects.map(p => [
                    p.student_nim,
                    p.student_name,
                    p.project_name,
                    p.project_category,
                    "Rp " + parseFloat(p.project_cost).toLocaleString('id-ID'),
                    p.project_date
                ]);
                
                doc.autoTable({
                    head: headers,
                    body: rows,
                    startY: 33,
                    theme: 'grid',
                    styles: { fontSize: 8, font: 'Helvetica' },
                    headStyles: { fillColor: [79, 70, 229] } // Warna Indigo-600
                });
                
                doc.save(`Laporan_EduProjex_${Date.now()}.pdf`);
                showToast('Sukses Ekspor', 'Laporan format PDF berhasil diunduh.');
            }
        };

        // ================= EKSPOR SERTIFIKAT / SURAT PENGESAHAN INDIVIDUAL PDF =================
        window.exportIndividualPDF = function(id) {
            AudioSynth.playClick();
            const p = projects.find(item => item.id == id);
            if (!p) return;
            
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            // 1. Kop Surat
            doc.setFont("Helvetica", "bold");
            doc.setFontSize(12);
            doc.text("KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI", 105, 20, { align: "center" });
            doc.setFontSize(11);
            doc.text("UNIVERSITAS TEKNOLOGI EDUPROJEX", 105, 26, { align: "center" });
            doc.setFont("Helvetica", "normal");
            doc.setFontSize(8);
            doc.text("Gedung Fakultas Ilmu Komputer, Kampus Hijau Sukabumi | Telp: (0211) 555-8899", 105, 31, { align: "center" });
            doc.line(14, 34, 196, 34); // Garis kop surat
            
            // 2. Judul Dokumen
            doc.setFont("Helvetica", "bold");
            doc.setFontSize(13);
            doc.text("SURAT KETERANGAN PENGESAHAN PROYEK", 105, 48, { align: "center" });
            doc.setFont("Helvetica", "normal");
            doc.setFontSize(9);
            doc.text(`Nomor Dokumen: ${p.id}/SKP-EP/${new Date(p.project_date).getFullYear()}`, 105, 53, { align: "center" });
            
            // 3. Konten / Kalimat Pembuka
            let currentY = 68;
            doc.setFontSize(10);
            doc.text("Yang bertanda tangan di bawah ini selaku Tim Penguji menerangkan dengan sebenarnya bahwa:", 14, currentY);
            
            // Detail Mahasiswa
            currentY += 12;
            doc.setFont("Helvetica", "bold");
            doc.text("Nama Mahasiswa", 20, currentY);
            doc.setFont("Helvetica", "normal");
            doc.text(`:  ${p.student_name}`, 60, currentY);
            
            currentY += 8;
            doc.setFont("Helvetica", "bold");
            doc.text("NIM Mahasiswa", 20, currentY);
            doc.setFont("Helvetica", "normal");
            doc.text(`:  ${p.student_nim}`, 60, currentY);
            
            // Deskripsi Portofolio Proyek
            currentY += 12;
            doc.text("Telah berhasil mengumpulkan, mendemonstrasikan, dan mempertahankan proyek akhir praktikum:", 14, currentY);
            
            currentY += 10;
            doc.setFont("Helvetica", "bold");
            doc.text("Judul Proyek", 20, currentY);
            doc.setFont("Helvetica", "normal");
            doc.text(`:  ${p.project_name}`, 60, currentY);
            
            currentY += 8;
            doc.setFont("Helvetica", "bold");
            doc.text("Kategori Web", 20, currentY);
            doc.setFont("Helvetica", "normal");
            doc.text(`:  ${p.project_category}`, 60, currentY);
            
            currentY += 8;
            doc.setFont("Helvetica", "bold");
            doc.text("Rencana Anggaran", 20, currentY);
            doc.setFont("Helvetica", "normal");
            doc.text(`:  Rp ${parseFloat(p.project_cost).toLocaleString('id-ID')}`, 60, currentY);
            
            currentY += 8;
            doc.setFont("Helvetica", "bold");
            doc.text("Tanggal Publikasi", 20, currentY);
            doc.setFont("Helvetica", "normal");
            doc.text(`:  ${p.project_date}`, 60, currentY);
            
            // Kalimat Penutup
            currentY += 15;
            doc.text("Demikian surat pengesahan ini diterbitkan secara digital melalui Sistem Informasi EduProjex", 14, currentY);
            doc.text("untuk dapat dipergunakan secara sah sebagai bukti validitas kelulusan praktikum.", 14, currentY + 5);
            
            // 4. Blok Tanda Tangan
            currentY += 25;
            doc.text("Mengetahui,", 135, currentY);
            doc.text("Dosen Penguji / Administrator,", 135, currentY + 5);
            
            // Menyisipkan gambar TTD base64 jika tersedia
            if (p.signature) {
                try {
                    doc.addImage(p.signature, 'PNG', 135, currentY + 10, 45, 18);
                } catch (e) {
                    console.error("Gagal menempelkan TTD pada PDF: ", e);
                }
            } else {
                doc.setFont("Helvetica", "italic");
                doc.setFontSize(8);
                doc.setTextColor(130, 130, 130);
                doc.text("(Belum Ditandatangani)", 135, currentY + 18);
                doc.setTextColor(0, 0, 0); // Kembalikan warna
                doc.setFontSize(10);
                doc.setFont("Helvetica", "normal");
            }
            
            // Nama Terang Penguji
            currentY += 34;
            doc.setFont("Helvetica", "bold");
            doc.text("TIM EVALUATOR EDUPROJEX", 135, currentY);
            
            // Download PDF hasil generate
            doc.save(`Sertifikat_Pengesahan_${p.student_nim}.pdf`);
            showToast('PDF Berhasil Dibuat', `Surat pengesahan untuk NIM ${p.student_nim} berhasil diunduh.`);
        };

        // Mulai periksa autentikasi session saat pertama kali dimuat
        window.onload = checkSession;
    </script>
</body>
</html>
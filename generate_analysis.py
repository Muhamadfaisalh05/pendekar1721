from docx import Document
from docx.shared import Pt, RGBColor, Inches, Cm
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml.ns import qn
from docx.oxml import OxmlElement
import datetime

doc = Document()

# ─── Page margins ─────────────────────────────────────────────────
for section in doc.sections:
    section.top_margin    = Cm(2.5)
    section.bottom_margin = Cm(2.5)
    section.left_margin   = Cm(3)
    section.right_margin  = Cm(2.5)

# ─── Helper: set cell background color ────────────────────────────
def set_cell_bg(cell, hex_color):
    tc   = cell._tc
    tcPr = tc.get_or_add_tcPr()
    shd  = OxmlElement('w:shd')
    shd.set(qn('w:val'),   'clear')
    shd.set(qn('w:color'), 'auto')
    shd.set(qn('w:fill'),  hex_color)
    tcPr.append(shd)

def set_cell_borders(cell):
    tc   = cell._tc
    tcPr = tc.get_or_add_tcPr()
    tcBorders = OxmlElement('w:tcBorders')
    for border_name in ['top','left','bottom','right']:
        border = OxmlElement(f'w:{border_name}')
        border.set(qn('w:val'),   'single')
        border.set(qn('w:sz'),    '4')
        border.set(qn('w:space'), '0')
        border.set(qn('w:color'), 'CCCCCC')
        tcBorders.append(border)
    tcPr.append(tcBorders)

# ─── Title ─────────────────────────────────────────────────────────
title = doc.add_heading('', level=0)
title.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = title.add_run('LAPORAN ANALISIS PERBANDINGAN KODE')
run.font.size  = Pt(18)
run.font.bold  = True
run.font.color.rgb = RGBColor(0x1A, 0x56, 0xDB)

sub = doc.add_paragraph()
sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
r = sub.add_run('Pendekar_old  ·  Pendekar_old2  ·  pendekar1721 (Versi Terbaru)')
r.font.size  = Pt(12)
r.font.color.rgb = RGBColor(0x6B, 0x72, 0x80)

date_p = doc.add_paragraph()
date_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
dr = date_p.add_run(f'Tanggal: {datetime.date.today().strftime("%d %B %Y")}')
dr.font.size  = Pt(10)
dr.font.color.rgb = RGBColor(0x9C, 0xA3, 0xAF)

doc.add_paragraph()

# ─── Section helper ───────────────────────────────────────────────
def section_heading(text):
    h = doc.add_heading('', level=1)
    r = h.add_run(text)
    r.font.size  = Pt(14)
    r.font.bold  = True
    r.font.color.rgb = RGBColor(0x1A, 0x56, 0xDB)

def body(text, bold=False, color=None):
    p = doc.add_paragraph()
    r = p.add_run(text)
    r.font.size = Pt(11)
    r.font.bold = bold
    if color:
        r.font.color.rgb = color
    return p

def bullet(text):
    p = doc.add_paragraph(style='List Bullet')
    r = p.add_run(text)
    r.font.size = Pt(11)

# ─── 1. Pendahuluan ───────────────────────────────────────────────
section_heading('1. Pendahuluan')
body(
    'Dokumen ini menyajikan hasil analisis perbandingan antara tiga versi kode sistem '
    'PENDEKAR1721, yaitu Pendekar_old (versi awal), Pendekar_old2 (salinan backup), '
    'dan pendekar1721 (versi produksi terkini). Tujuan analisis adalah untuk '
    'mendokumentasikan seluruh perbedaan fitur, struktur kode, dan kapabilitas sistem '
    'agar tim pengembang dapat memahami evolusi aplikasi secara menyeluruh.'
)

# ─── 2. Struktur Direktori ────────────────────────────────────────
doc.add_paragraph()
section_heading('2. Perbandingan Struktur Direktori')

headers = ['Lokasi', 'Isi (Versi Lama)', 'Isi (Versi Terbaru – pendekar1721)', 'Perbedaan Fitur Utama']
rows = [
    ['app',
     'Hanya kerangka Laravel standar (tanpa folder Modules, tanpa resource Filament tambahan)',
     'Aplikasi lengkap – Enums, Filament, Http, Models, Modules, Providers, Services, Support',
     'Basis kode diperluas dengan modul, widget, resource, dan layanan tambahan'],
    ['app/Modules',
     'Tidak ada (folder tidak ada)',
     'Modul Absensi (attendance)',
     'Fitur Absensi baru: dashboard widgets, halaman, API'],
    ['app/Filament/Resources',
     'Hanya resource Master* + User (total 7 resources)',
     'Ditambah AnakResource & KegiatanResource → total 9 resources',
     'UI manajemen kini mencakup data anak & kegiatan'],
    ['routes/web.php',
     '2 route (home, profil)',
     '~55 route (auth, storage, program, profil, fallback)',
     'Autentikasi, katalog program, rate limiting, fallback routing ditambahkan'],
    ['app/Http/Controllers/Front/HomeController.php',
     'Menangani filtrasi daftar pengguna & statistik',
     'Fungsi yang sama dipertahankan',
     'Tidak ada perubahan fungsional'],
    ['app/Http/Controllers/Front/UserProfileController.php',
     'Kemungkinan tidak ada',
     'Ada; menyajikan halaman profil pengguna',
     'Fitur profil pengguna ditambahkan'],
    ['app/Providers/Filament',
     'Hanya AppServiceProvider.php & folder Filament (tanpa custom panel)',
     'Custom AdminPanelProvider.php: widget, halaman, navigasi',
     'Kustomisasi UI Filament menjadi fitur baru'],
    ['app/Providers',
     'AppServiceProvider.php saja',
     'Provider tambahan untuk Filament & admin panel kustom',
     'Logika service-provider diperluas'],
    ['Pendekar_old2/production',
     'Salinan penuh proyek lama (duplikat Pendekar_old + file macOS "._")',
     'Tidak ada; hanya arsip',
     'Tidak ada kode baru – hanya backup'],
]

tbl = doc.add_table(rows=1 + len(rows), cols=4)
tbl.style = 'Table Grid'
tbl.alignment = WD_TABLE_ALIGNMENT.CENTER

col_widths = [Cm(3.5), Cm(5), Cm(5), Cm(5)]
for i, hdr in enumerate(headers):
    cell = tbl.rows[0].cells[i]
    cell.width = col_widths[i]
    set_cell_bg(cell, '1A56DB')
    set_cell_borders(cell)
    cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
    p = cell.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run(hdr)
    r.font.bold  = True
    r.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
    r.font.size  = Pt(10)

for ri, row_data in enumerate(rows):
    row = tbl.rows[ri + 1]
    bg  = 'F9FAFB' if ri % 2 == 0 else 'FFFFFF'
    for ci, text in enumerate(row_data):
        cell = row.cells[ci]
        cell.width = col_widths[ci]
        set_cell_bg(cell, bg)
        set_cell_borders(cell)
        cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        p = cell.paragraphs[0]
        r = p.add_run(text)
        r.font.size = Pt(9.5)
        if ci == 0:
            r.font.bold = True

# ─── 3. Perbandingan Fitur Rinci ──────────────────────────────────
doc.add_paragraph()
section_heading('3. Perbandingan Fitur Rinci')

feat_headers = ['Fitur', 'Pendekar_old', 'Pendekar_old2', 'pendekar1721 (Terbaru)', 'Perubahan / Penambahan']
feat_rows = [
    ['Autentikasi',
     'Tidak ada route login/logout, tidak ada middleware auth',
     'Sama',
     'Route login (GET/POST) & logout (POST) dengan throttle:login dan middleware auth',
     'Sistem login lengkap dengan rate-limiting dan logout'],
    ['Fallback Penyimpanan Publik',
     'Tidak ada',
     'Tidak ada',
     'Route /storage/{path} melayani file bila symlink public/storage tidak ada',
     'Penanganan symlink storage yang hilang'],
    ['Halaman Program',
     'Tidak ada route program',
     'Tidak ada',
     '/program/menjahit, /program/bimbingan-sosial, /program/{program} (whitelist)',
     'UI katalog program publik baru'],
    ['UI Filament',
     'Hanya resource master-data (MasterCity, MasterEducationDegree, MasterEthnicGroup, MasterReligion, MasterSkill, MasterTraining, User)',
     'Sama',
     'Ditambah AnakResource & KegiatanResource + provider admin kustom dengan widget',
     'Dashboard admin diperluas – resource & widget baru'],
    ['Modul',
     'Tidak ada folder app/Modules',
     'Sama',
     'Modul Absensi (controller, resource, halaman sendiri)',
     'Fungsi absensi diperkenalkan'],
    ['Widget Dashboard',
     'Tidak ada widget Filament',
     'Tidak ada',
     'AdminStatsOverview, BinaanPerAngkatanChart, DataAnakTerbaruWidget, PerluTindakanWidget',
     'Dashboard kaya statistik & diagram'],
    ['Routing',
     '2 route (home, profil)',
     'Sama',
     '~55 route: auth, storage, program, profil, fallback',
     'Lapisan routing jauh lebih kaya'],
    ['Model Eloquent',
     'User, Master*, UserExperience, UserProfile',
     'Sama',
     'Model sama, tambahan relasi untuk modul baru (Absensi)',
     'Definisi model tidak berubah; modul baru memanfaatkan model yang ada'],
    ['View',
     'welcome.blade.php (HomeController)',
     'Sama',
     'View utama sama + halaman Filament & widget baru',
     'UI diperkaya lewat Filament'],
    ['Env / Config',
     '.env standar (tanpa konfigurasi khusus)',
     'Sama',
     'Sama, mungkin menambah konfigurasi Filament & auth',
     'Tidak ada perubahan signifikan'],
    ['Backup (Pendekar_old2)',
     'Salinan kode lama (duplikat Pendekar_old)',
     '—',
     '—',
     'Hanya arsip, tidak dipakai dalam pengembangan aktif'],
]

tbl2 = doc.add_table(rows=1 + len(feat_rows), cols=5)
tbl2.style = 'Table Grid'
tbl2.alignment = WD_TABLE_ALIGNMENT.CENTER

col2_widths = [Cm(2.8), Cm(3.5), Cm(2.5), Cm(4), Cm(4)]
for i, hdr in enumerate(feat_headers):
    cell = tbl2.rows[0].cells[i]
    cell.width = col2_widths[i]
    set_cell_bg(cell, '1A56DB')
    set_cell_borders(cell)
    cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
    p = cell.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run(hdr)
    r.font.bold  = True
    r.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
    r.font.size  = Pt(10)

for ri, row_data in enumerate(feat_rows):
    row = tbl2.rows[ri + 1]
    bg  = 'F9FAFB' if ri % 2 == 0 else 'FFFFFF'
    for ci, text in enumerate(row_data):
        cell = row.cells[ci]
        cell.width = col2_widths[ci]
        set_cell_bg(cell, bg)
        set_cell_borders(cell)
        cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        p = cell.paragraphs[0]
        r = p.add_run(text)
        r.font.size = Pt(9.5)
        if ci == 0:
            r.font.bold = True

# ─── 4. Ringkasan Perbedaan ───────────────────────────────────────
doc.add_paragraph()
section_heading('4. Ringkasan Perbedaan Utama')

sum_headers = ['Kategori', 'Versi Lama', 'Versi Terbaru (pendekar1721)', 'Dampak']
sum_rows = [
    ['Autentikasi', 'Tidak ada', 'Login, logout, rate-limiting login', 'Akses aman, redirect berdasar peran'],
    ['Katalog Program', 'Tidak ada', 'Route /program/* & halaman detail program', 'Katalog program publik baru'],
    ['Penanganan Storage Publik', 'Tidak ada', 'Route fallback untuk symlink yang hilang', 'Meningkatkan ketahanan saat symlink tidak ada'],
    ['Dashboard Filament', 'Hanya resource master-data', 'Resource Anak & Kegiatan + widget & dashboard kustom', 'Manajemen data lebih granular & analitik visual'],
    ['Modul', 'Tidak ada folder Modules', 'Modul Absensi dengan resource Filament sendiri', 'Area fungsional baru untuk mencatat kehadiran'],
    ['Routing', '2 route sederhana', '~55 route: auth, storage, program, profil, fallback', 'Navigasi & permukaan API jauh lebih kaya'],
    ['Widget / UI', 'Tidak ada widget', 'Widget statistik, chart, tabel terbaru di dashboard admin', 'UX admin ditingkatkan'],
    ['Backup (Pendekar_old2)', 'Duplikat kode lama', 'Disimpan sebagai backup statis', 'Tidak berperan fungsional, hanya arsip'],
]

tbl3 = doc.add_table(rows=1 + len(sum_rows), cols=4)
tbl3.style = 'Table Grid'
tbl3.alignment = WD_TABLE_ALIGNMENT.CENTER

col3_widths = [Cm(4), Cm(4), Cm(5), Cm(5)]
for i, hdr in enumerate(sum_headers):
    cell = tbl3.rows[0].cells[i]
    cell.width = col3_widths[i]
    set_cell_bg(cell, '1A56DB')
    set_cell_borders(cell)
    cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
    p = cell.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run(hdr)
    r.font.bold  = True
    r.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
    r.font.size  = Pt(10)

for ri, row_data in enumerate(sum_rows):
    row = tbl3.rows[ri + 1]
    bg  = 'F9FAFB' if ri % 2 == 0 else 'FFFFFF'
    for ci, text in enumerate(row_data):
        cell = row.cells[ci]
        cell.width = col3_widths[ci]
        set_cell_bg(cell, bg)
        set_cell_borders(cell)
        cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        p = cell.paragraphs[0]
        r = p.add_run(text)
        r.font.size = Pt(9.5)
        if ci == 0:
            r.font.bold = True

# ─── 5. Implikasi & Rekomendasi ───────────────────────────────────
doc.add_paragraph()
section_heading('5. Implikasi dan Rekomendasi Pengembangan')

points = [
    ('Ekspansi Fitur',
     'Versi terbaru adalah portal admin penuh dengan autentikasi, penjelajahan program, '
     'dan modul absensi — semuanya tidak ada pada versi lama.'),
    ('Peningkatan UI/UX',
     'Filament menghadirkan dashboard yang lebih kaya (chart, statistik, tabel data terbaru) '
     'untuk pengguna admin.'),
    ('Routing & Keamanan',
     'Route baru menghadirkan login terbatas rate, logout terlindungi, serta fallback penanganan file statis.'),
    ('Pemeliharaan Kode',
     'Folder Pendekar_old dan Pendekar_old2 hanyalah snapshot legacy. '
     'Semua pengembangan aktif harus dilakukan di root pendekar1721.'),
    ('Pengembangan Modul Baru',
     'Gunakan pola yang sama dengan modul Absensi saat menambahkan fitur baru: '
     'buat modul di app/Modules dan integrasikan ke Filament via resource & widget.'),
    ('Pengujian',
     'Pastikan semua route baru (login, program, storage fallback) '
     'diuji secara unit maupun integrasi sebelum deploy ke produksi.'),
]

for title_txt, desc_txt in points:
    p = doc.add_paragraph()
    r1 = p.add_run(f'• {title_txt}: ')
    r1.font.bold = True
    r1.font.size = Pt(11)
    r1.font.color.rgb = RGBColor(0x1A, 0x56, 0xDB)
    r2 = p.add_run(desc_txt)
    r2.font.size = Pt(11)

# ─── Footer note ──────────────────────────────────────────────────
doc.add_paragraph()
note = doc.add_paragraph()
note.alignment = WD_ALIGN_PARAGRAPH.CENTER
rn = note.add_run('Dokumen dibuat secara otomatis oleh PENDEKAR1721 Analysis Tool  ·  ' +
                  datetime.datetime.now().strftime('%d %B %Y, %H:%M'))
rn.font.size  = Pt(9)
rn.font.color.rgb = RGBColor(0x9C, 0xA3, 0xAF)
rn.font.italic = True

# ─── Save ─────────────────────────────────────────────────────────
output_path = r'c:\laragon\www\Dinsos\pendekar1721\Analisis_Pendekar1721.docx'
doc.save(output_path)
print(f'[OK] File berhasil dibuat: {output_path}')

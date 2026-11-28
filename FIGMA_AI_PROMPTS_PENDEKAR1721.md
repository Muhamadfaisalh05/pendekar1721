# FIGMA AI PROMPTS — PENDEKAR1721
### Sistem Informasi Pembinaan Anak — UPTD PPSGBR · Dinas Sosial Provinsi Jawa Barat

> **Cara pakai:** Buka Figma → klik tombol ✦ (Figma AI / Figma Make) → paste salah satu prompt di bawah → tekan Enter.
> Setiap prompt sudah lengkap dan berdiri sendiri. Tidak perlu modifikasi tambahan.

---

## ═══════════════════════════════════════════════
## BAGIAN 1 — DESIGN SYSTEM / UI KIT
## ═══════════════════════════════════════════════

### PROMPT 1.1 — Design System Foundations

Create a complete Design System / UI Kit for a government web application called "PENDEKAR1721" built for UPTD PPSGBR · Dinas Sosial Provinsi Jawa Barat (West Java Provincial Social Service). This system has TWO distinct visual themes: Admin Panel and Public/Client Panel.

─── FRAME SETUP ───
Create one large Figma page named "🎨 Design System — PENDEKAR1721".
Organize everything in clearly labeled auto-layout frames at 1440px wide each.

─── COLOR TOKENS ───

ADMIN PANEL COLORS:
• --admin-sidebar:       #082947   (deep navy sidebar background)
• --admin-nav-active:    #14538a   (active nav item highlight)
• --admin-primary:       #0b3765   (primary action buttons, links)
• --admin-page-bg:       #f5f8fb   (main content area background)
• --admin-card:          #ffffff   (card/panel background)
• --admin-border:        #e2e8f0   (borders, dividers)
• --admin-table-head:    #eaf1f8   (table header background)
• --admin-text-primary:  #1e293b   (body text)
• --admin-text-muted:    #64748b   (muted/secondary text)
• --admin-danger:        #ef4444   (delete, error states)
• --admin-success:       #22c55e   (success states)
• --admin-warning:       #f59e0b   (warning states)

PUBLIC/CLIENT PANEL COLORS:
• --pub-navy:            #083668   (primary brand, hero backgrounds)
• --pub-navy-dark:       #052a52   (hover states, deeper accents)
• --pub-white:           #ffffff   (card backgrounds)
• --pub-bg:              #f0f4f8   (page background)
• --pub-text:            #1e293b   (body text)
• --pub-muted:           #64748b   (secondary text)

SEMARAK (ATTENDANCE) MODULE COLORS:
• --sem-gradient-start:  #5b4ce2   (purple, left side of gradient)
• --sem-gradient-end:    #3977ee   (blue, right side of gradient)
• --sem-page-bg:         #f5f6ff   (light lavender page background)
• --sem-card:            #ffffff   (white card surfaces)
• --sem-border:          #e0e7ff   (soft indigo borders)

─── STATUS BADGE COLORS ───
• Draft:       background #fef9c3, text #854d0e, border #fde047
• Published:   background #dcfce7, text #166534, border #86efac
• Archived:    background #f1f5f9, text #475569, border #cbd5e1
• Valid:       background #dcfce7, text #166534, border #86efac
• Duplicate:   background #fef3c7, text #92400e, border #fcd34d
• Error:       background #fee2e2, text #991b1b, border #fca5a5
• Hadir:       background #dcfce7, text #166534  (attendance: present)
• Izin:        background #fef3c7, text #92400e  (attendance: excused)
• Alfa:        background #fee2e2, text #991b1b  (attendance: absent)
• Sakit:       background #dbeafe, text #1e40af  (attendance: sick)

─── TYPOGRAPHY ───

ADMIN PANEL — Font: "Plus Jakarta Sans" (Google Fonts)
• H1 Admin:    32px / Bold 700 / color #1e293b
• H2 Admin:    24px / SemiBold 600 / color #1e293b
• H3 Admin:    18px / SemiBold 600 / color #1e293b
• Body Admin:  14px / Regular 400 / color #1e293b
• Small Admin: 12px / Regular 400 / color #64748b
• Label Admin: 13px / Medium 500 / color #374151

PUBLIC/CLIENT PANEL — Font: "Inter" (Google Fonts)
• H1 Public:   36px / Bold 700 / color #083668
• H2 Public:   28px / SemiBold 600 / color #083668
• H3 Public:   20px / SemiBold 600 / color #1e293b
• Body Public: 16px / Regular 400 / color #1e293b
• Small Public:13px / Regular 400 / color #64748b

─── SPACING & RADIUS ───
• Spacing scale: 4, 8, 12, 16, 20, 24, 32, 40, 48, 64px
• Border radius: 4px (inputs), 8px (cards/buttons), 12px (modals/panels), 16px (hero cards), 50% (avatars)
• Card shadow: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04)
• Modal shadow: 0 20px 60px rgba(0,0,0,0.15)

─── COMPONENTS TO CREATE ───
Create each component as a Figma Component with proper variants:

1. BUTTONS
   • Primary (bg: #0b3765, text: white, radius 8px, h: 40px, px: 16px)
   • Secondary (border: #0b3765, text: #0b3765, bg: transparent)
   • Danger (bg: #ef4444, text: white)
   • Ghost (no border, text: #64748b)
   • States: Default / Hover / Disabled / Loading (with spinner)

2. FORM INPUTS
   • Text input: 100% width, h: 40px, border: 1px solid #e2e8f0, radius: 6px, focus ring: #0b3765
   • Select/Dropdown: same dimensions + chevron icon
   • Search bar: left icon (magnifier), placeholder "Cari data..."
   • Textarea: min-height 80px
   • File upload zone: dashed border #e2e8f0, dashed pattern, centered icon + text

3. STATUS BADGES (pill shape, radius: 50px, px: 8px, py: 2px, font: 12px SemiBold)
   • Draft / Published / Archived / Valid / Duplicate / Error
   • Hadir / Izin / Alfa / Sakit

4. DATA TABLE ROW
   • Columns: Checkbox | No. | Data columns | Aksi buttons
   • Header bg: #eaf1f8, font: Plus Jakarta Sans 13px Medium #374151
   • Row bg: white, hover: #f8fafc
   • Row height: 56px, border-bottom: 1px solid #f1f5f9

5. STAT CARD (Admin Dashboard)
   • White card, radius: 12px, shadow: standard card shadow
   • Left: large number (36px Bold #0b3765), label below (14px #64748b)
   • Right: circle icon bg (#eaf1f8), icon color #0b3765
   • Width: 260px, height: 110px

6. SIDEBAR NAV ITEM
   • Width: 240px (collapsed: 64px), height: 44px per item
   • Active: bg #14538a, left accent bar 3px #3b82f6, text white
   • Inactive: text #94a3b8, hover bg: rgba(255,255,255,0.08)
   • Icon 20px + Label (14px Medium)

7. TOP NAVIGATION BAR (Admin)
   • Height: 64px, bg: white, border-bottom: 1px solid #e2e8f0
   • Left: hamburger menu + breadcrumb
   • Right: notification bell + avatar + name + dropdown chevron

8. MODAL / DIALOG
   • Overlay: rgba(0,0,0,0.5)
   • Card: white, radius: 12px, max-width: 560px, padding: 24px
   • Header: title (18px SemiBold) + close X button
   • Footer: action buttons right-aligned

9. PAGINATION
   • Previous / 1 / 2 / 3 / ... / N / Next
   • Active page: bg #0b3765, text white, radius: 6px
   • Per-page dropdown: "10 per halaman"

10. ALERT/NOTIFICATION BANNER
    • Success: bg #dcfce7, left border 4px #22c55e, icon checkmark, text
    • Error:   bg #fee2e2, left border 4px #ef4444, icon X, text
    • Warning: bg #fef3c7, left border 4px #f59e0b, icon warning, text
    • Info:    bg #dbeafe, left border 4px #3b82f6, icon info, text

─── LOGO & BRANDING ───
Show institutional branding in the design system:
• Primary logo area: "PENDEKAR1721" wordmark in Plus Jakarta Sans Bold, color #0b3765
• Sub-brand: "SEMARAK" badge in gradient (#5b4ce2 to #3977ee), white text
• Institution line: "UPTD PPSGBR · Dinas Sosial Provinsi Jawa Barat" in 12px Regular
• Favicon placeholder: shield icon in #0b3765

─── ICON SYSTEM ───
Use Heroicons (outline style, 20px × 20px) for all icons:
• Dashboard: home icon
• Pengguna (Users): user-group icon
• Data Anak: users icon
• Kegiatan (Programs): calendar icon
• Absensi: clipboard-list icon
• Import Data: cloud-upload icon
• Laporan (Reports): document-chart-bar icon
• Logout: arrow-right-on-rectangle icon


---

### PROMPT 1.2 — Icon & Illustration Library

Add an Icon & Illustration Library section to the PENDEKAR1721 design system Figma page.

─── ICON LIBRARY ───
Create a grid of all navigation and action icons used in this government app.
Style: Heroicons Outline, 24px × 24px, stroke color #64748b (default), #0b3765 (active).

Navigation icons (label each):
1. home → Dashboard
2. user-group → Pengguna
3. users → Data Anak
4. calendar → Kegiatan
5. clipboard-document-list → Absensi
6. cloud-arrow-up → Import Data
7. document-chart-bar → Laporan
8. cog-6-tooth → Pengaturan
9. arrow-right-on-rectangle → Keluar

Action icons (label each):
10. pencil-square → Edit
11. trash → Hapus
12. eye → Lihat Detail
13. plus → Tambah
14. magnifying-glass → Cari
15. funnel → Filter
16. arrow-down-tray → Unduh / Export
17. document-duplicate → Duplikat
18. check-circle → Setujui
19. x-circle → Tolak
20. chevron-down → Dropdown
21. bars-3 → Menu Toggle
22. bell → Notifikasi
23. x-mark → Tutup Modal

─── EMPTY STATE ILLUSTRATIONS ───
Create 3 simple vector illustrations (200px × 200px each) with navy + light blue palette:
1. "Data tidak ditemukan" — magnifying glass over empty folder, caption below
2. "Belum ada data" — empty clipboard with checklist, caption below
3. "File berhasil diimpor" — document with upward arrow and checkmark, success green accent

─── LOADING STATES ───
Create skeleton loader variants:
1. Table row skeleton: 5 columns of gray rounded rectangles, animated shimmer
2. Stat card skeleton: large number rect + label rect + icon circle
3. Full page loader: centered PENDEKAR1721 logo + spinning ring in #0b3765


---

## ═══════════════════════════════════════════════
## BAGIAN 2 — LOW-FIDELITY WIREFRAMES (GRAYSCALE)
## ═══════════════════════════════════════════════

> Semua wireframe: warna abu-abu saja (#111827, #374151, #6b7280, #d1d5db, #f3f4f6, #ffffff). Tanpa warna branding.

---

### PROMPT 2.1 — Wireframe: Halaman Login

Create a low-fidelity wireframe (grayscale only, no color, no images) for the PENDEKAR1721 unified login page.

─── FRAME ───
Name: "WF-01 — Login"
Size: 1440 × 900px

─── LAYOUT ───
Split the frame into TWO columns:
LEFT column (600px wide): Illustration placeholder
  • Large gray rectangle (#d1d5db) for illustration area
  • Below: placeholder text "Ilustrasi Pembinaan Anak" (centered, gray)
  • Bottom corner: institutional text placeholder lines

RIGHT column (840px wide): Login form card
  • Centered vertically and horizontally
  • White card, 400px wide, border radius 8px, 2px border #d1d5db

─── FORM CARD CONTENT (top to bottom) ───
1. Logo area: gray rectangle 48×48px + "PENDEKAR1721" text placeholder (H1, dark gray)
2. Sub-label: gray text line "Sistem Informasi Pembinaan Anak"
3. Divider line
4. Label "Email / Username" + input box (100% width, h:40px, border #d1d5db)
5. Label "Kata Sandi" + input box with eye-toggle icon placeholder on right
6. Checkbox + "Ingat saya" text
7. CTA Button: full-width, h:44px, dark gray fill, white text "Masuk"
8. Small text below: "Lupa kata sandi?"
9. Footer text: "© 2025 UPTD PPSGBR · Dinas Sosial Provinsi Jawa Barat"

─── ANNOTATIONS ───
Add numbered callout circles (1, 2, 3, 4...) to key areas with brief labels:
(1) Institutional branding area
(2) Credential input fields
(3) Primary login CTA
(4) Password recovery link

─── NOTES ───
All elements grayscale. Use hatched pattern for image placeholders. Font: system default (no custom fonts in wireframe).


---

### PROMPT 2.2 — Wireframe: Admin Dashboard

Create a low-fidelity wireframe (grayscale only) for the PENDEKAR1721 Admin Dashboard main page.

─── FRAME ───
Name: "WF-02 — Admin Dashboard"
Size: 1440 × 900px

─── SHELL LAYOUT ───
• Left sidebar: 240px wide, full height, dark gray fill (#374151)
  - Top: logo placeholder block (48px tall)
  - Sidebar nav items: 8 stacked rows, each 44px tall, left icon placeholder (20×20 circle) + text line
  - Active item: lighter gray background (#6b7280)
  - Bottom: logout nav item

• Top bar: 1200px wide, 64px tall, white bg, light border bottom
  - Left: hamburger icon + breadcrumb text "Dashboard"
  - Right: bell icon + avatar circle + name text

• Main content area: 1200px wide, padding 24px

─── MAIN CONTENT (top to bottom) ───
ROW 1 — Page title: "Dashboard" H1 + "Selamat datang, [nama]" subtitle

ROW 2 — Stat Cards (4 cards in a row, equal width, 16px gap):
  Card 1: large number "---" + label "Total Pengguna" + icon circle
  Card 2: large number "---" + label "Total Anak Binaan" + icon circle
  Card 3: large number "---" + label "Kegiatan Aktif" + icon circle
  Card 4: large number "---" + label "Total Angkatan" + icon circle

ROW 3 — Two-column layout (60/40 split, 24px gap):
  LEFT panel (white card):
    - Title "Grafik Data Anak" 
    - Large hatched rectangle placeholder (chart area)
    - X-axis labels: Angkatan 1, 2, 3... 
    - Y-axis labels: 0, 10, 20...

  RIGHT panel (white card):
    - Title "Perlu Tindakan"
    - 3–4 list rows, each row: gray avatar + name line + status badge placeholder + action button
    - "Lihat semua →" link at bottom

ROW 4 — Full-width table panel:
  - Title "Data Anak Terbaru"
  - Table: header row (gray bg) + 5 data rows
  - Columns: No. | Nama | Angkatan | Status | Aksi
  - Pagination bar below

─── ANNOTATIONS ───
Add callout circles for:
(1) Sidebar navigation
(2) Stat summary cards
(3) Data visualization chart area
(4) Action required section ("Perlu Tindakan")
(5) Recent data table


---

### PROMPT 2.3 — Wireframe: Import Data / Bulk Upload

Create a low-fidelity wireframe (grayscale only) for the PENDEKAR1721 "Import Data" bulk upload page.

─── FRAME ───
Name: "WF-03 — Import Data"
Size: 1440 × 1024px

─── SHELL LAYOUT ───
Same sidebar (240px, dark gray) and top bar as WF-02.

─── MAIN CONTENT ───
ROW 1 — Page header:
  - Title "Import Data Anak" (H1)
  - Subtitle "Unggah file Excel (.xlsx) atau Word (.docx) untuk menambahkan data massal"
  - "Unduh Template" button (outline style, right-aligned)

ROW 2 — Upload Zone (full-width card, 180px tall):
  - Dashed border rectangle (thick dashed, #d1d5db)
  - Centered: cloud-upload icon placeholder (40×40 gray circle) 
  - Text below icon: "Seret dan lepas file di sini, atau klik untuk memilih"
  - Sub-text: "Format yang didukung: .xlsx, .docx — Maks 10MB"
  - Browse button: small gray outlined button

ROW 3 — Upload Progress (shown after file selected, two states):
  State A — Uploading:
    - File name + size text
    - Full-width progress bar (gray fill + moving indicator)
    - Percentage label
  
  State B — Processed:
    - Success banner: gray bg + checkmark circle + "File berhasil diproses: 45 data"
    - Summary row: "Valid: 40" | "Duplikat: 3" | "Error: 2"

ROW 4 — Preview Table (shown after processing):
  Title: "Pratinjau Data" + filter tabs [Semua | Valid | Duplikat | Error]
  
  Table header row (gray bg):
  No. | Nama Lengkap | NIK | Tanggal Lahir | Angkatan | Status | Keterangan
  
  Data rows (5 rows):
  - Row 1: status badge "Valid" placeholder (small rounded rect)
  - Row 2: status badge "Duplikat" placeholder
  - Row 3: status badge "Error" placeholder
  - Row 4: status badge "Valid" placeholder
  - Row 5: status badge "Valid" placeholder

ROW 5 — Action Bar (card, right-aligned buttons):
  "Batal" button (ghost) | "Simpan Data Valid (40)" button (primary filled)

─── ANNOTATIONS ───
(1) File type and size constraints
(2) Drag-and-drop zone
(3) Real-time processing feedback
(4) Validation status preview table
(5) Bulk save action


---

## ═══════════════════════════════════════════════
## BAGIAN 3 — HIGH-FIDELITY MOCKUPS
## ═══════════════════════════════════════════════

> Semua mockup menggunakan warna branding asli, font asli, dan detail visual lengkap.

---

### PROMPT 3.1 — Hifi Desktop: Halaman Login

Design a high-fidelity desktop mockup (1440×900px) for the PENDEKAR1721 government web application login page. This is a unified login for all roles: admin, admin_absensi, and client (Anak Binaan).

─── FRAME ───
Name: "HF-01-D — Login (Desktop)"
Size: 1440 × 900px

─── LAYOUT ───
Split vertically into two halves:

LEFT HALF (600px):
• Full-height background with deep navy gradient: top-left #083668 to bottom-right #0b3765
• Center: a large semi-transparent card (rgba(255,255,255,0.1)) containing:
  - Shield icon in white (40×40px) at top
  - White bold heading: "PENDEKAR1721"
  - White subtitle: "Sistem Informasi Pembinaan Anak"
  - White body text paragraph: "Mendukung proses pembinaan, monitoring, dan evaluasi anak binaan UPTD PPSGBR Dinas Sosial Provinsi Jawa Barat secara digital dan terintegrasi."
  - Three icon+text feature rows (white icons + white text 14px):
    - Manajemen Data Terpadu
    - Monitoring Kegiatan Real-time  
    - Laporan Digital Terintegrasi
• Bottom of left panel: "© 2025 UPTD PPSGBR · Dinas Sosial Provinsi Jawa Barat" in white 12px

RIGHT HALF (840px):
• Background: #f5f8fb (light blue-gray)
• Center: white login card, 420px wide, padding 40px, border-radius 16px, box-shadow 0 20px 60px rgba(0,0,0,0.12)

CARD CONTENT (top to bottom, 24px gap between sections):
1. Logo row: 44×44px shield icon in #0b3765 + "PENDEKAR1721" text 24px Bold Plus Jakarta Sans #0b3765
2. Subtitle: "Masuk ke akun Anda" — 16px Regular #64748b
3. Divider: 1px line #e2e8f0

4. Form section:
   Label "Email atau Username" — 13px Medium #374151, margin-bottom 6px
   Input: full-width, h: 42px, border 1.5px #e2e8f0, radius 8px, placeholder "nama@dinsos.go.id", font 14px Inter
   
   Label "Kata Sandi" — 13px Medium #374151, margin-bottom 6px
   Input: full-width, h: 42px, border 1.5px #e2e8f0, radius 8px, placeholder "••••••••"
   Eye icon (Heroicons) on the right of password field, color #94a3b8
   
5. Options row: 
   Left: Checkbox (checked, blue) + "Ingat saya" 13px #374151
   Right: Link "Lupa kata sandi?" 13px #0b3765 underline
   
6. CTA Button: 
   Full-width, h: 46px, background #0b3765, hover #082947, border-radius 8px
   Text: "Masuk" 15px SemiBold white, with arrow-right icon on right

7. Divider with text "atau masuk sebagai"
8. Quick login chip: outlined chip "Anak Binaan (Client)" with user icon, border #e2e8f0

─── TYPOGRAPHY ───
Font: Plus Jakarta Sans throughout.
All text: crisp, anti-aliased.

─── VISUAL DETAILS ───
• The left panel uses a subtle diagonal stripe texture overlay at 5% opacity
• The card has a very subtle inner glow on top edge
• Input fields show focus state on "Email" field: border-color #0b3765, shadow 0 0 0 3px rgba(11,55,101,0.12)
• Password field shows the hide-password state (dots visible)
• Browser tab: show favicon (shield icon) + "Masuk — PENDEKAR1721"


---

### PROMPT 3.2 — Hifi Desktop: Admin Dashboard

Design a high-fidelity desktop mockup (1440×900px) for the PENDEKAR1721 Admin Dashboard main page, using the full Filament v3-inspired admin panel layout.

─── FRAME ───
Name: "HF-02-D — Admin Dashboard (Desktop)"
Size: 1440 × 900px

─── SIDEBAR (240px × 900px) ───
Background: #082947 (deep navy)
Top 64px: logo area
  • 32×32px shield icon in white + "PENDEKAR1721" text 16px Bold white
  • "UPTD PPSGBR" text below 10px Regular #94a3b8

Navigation groups with section labels:
Section label "MENU UTAMA" — 11px uppercase tracking-widest #64748b, margin-top 24px

Nav items (each 44px tall, px: 12px, gap: 4px):
1. Dashboard     (ACTIVE: bg #14538a, left accent bar 3px #3b82f6, text white)
2. Pengguna      (inactive: text #94a3b8)
3. Data Anak     (inactive: text #94a3b8)
4. Kegiatan      (inactive: text #94a3b8)

Section label "MODUL SEMARAK" — 11px uppercase #64748b, margin-top 16px

5. Absensi       (inactive — shows SEMARAK sub-brand pill)
6. Laporan       (inactive)

Section label "SISTEM" — 11px uppercase #64748b, margin-top 16px

7. Import Data   (inactive)
8. Pengaturan    (inactive)

Bottom of sidebar:
• User avatar (32px circle, initials bg #14538a) + name "Admin PPSGBR" + role badge "Super Admin" 10px
• Logout link with arrow icon, text #94a3b8

─── TOP BAR (1200px × 64px) ───
Background: white, border-bottom: 1px solid #e2e8f0
• Left: hamburger icon (20px #374151) + breadcrumb: "Dashboard" (14px #374151)
• Right: bell icon (badge "3" in red) + avatar 36px + "Admin PPSGBR" 14px + chevron-down

─── MAIN CONTENT (1200px, padding: 24px, bg: #f5f8fb) ───

ROW 1 — Header (margin-bottom 24px):
• H1 "Dashboard" — 24px Bold Plus Jakarta Sans #1e293b
• Subtitle "Selamat datang kembali, Admin. Berikut ringkasan data terkini." — 14px #64748b

ROW 2 — STAT CARDS (4 cards, auto-layout row, gap: 16px):

Card 1 "Total Pengguna":
  bg white, radius 12px, padding 20px, shadow standard
  Left: "128" — 32px Bold #0b3765 | "Total Pengguna" — 13px #64748b
  Right: circle 48px bg #eaf1f8, user-group icon 24px #0b3765
  Bottom: trend text "+5 bulan ini" 12px #22c55e with upward arrow

Card 2 "Data Anak Binaan":
  Same structure: "2.847" | "Data Anak Binaan" | users icon

Card 3 "Kegiatan Aktif":
  Same structure: "12" | "Kegiatan Aktif" | calendar icon

Card 4 "Total Angkatan":
  Same structure: "24" | "Total Angkatan" | academic-cap icon

ROW 3 — Two columns (gap 16px):

LEFT CARD (flex 1.5) "Distribusi Anak per Angkatan":
  bg white, radius 12px, padding 24px
  Title: "Distribusi Anak per Angkatan" 16px SemiBold #1e293b
  Subtitle: "Data keseluruhan binaan" 13px #64748b
  Chart area: bar chart visualization (bars in #0b3765 gradient, labeled Angkatan 1–8)
  X-axis labels, Y-axis numbers, light grid lines #f1f5f9

RIGHT CARD (flex 1) "Perlu Tindakan":
  bg white, radius 12px, padding 24px
  Title: "Perlu Tindakan" 16px SemiBold #1e293b
  Badge: "3 item" pill bg #fee2e2 text #991b1b
  
  3 list items (each row: avatar + info + badge + button):
  Item 1: avatar "BK" purple | "Budi Kusuma" 14px Bold | "NIK belum diverifikasi" 12px #64748b | badge "Perlu Verifikasi" #fef3c7 | button "Lihat" small
  Item 2: avatar "SR" blue   | "Sari Rahayu"  | "Data tidak lengkap" | badge "Peringatan"
  Item 3: avatar "DN" green  | "Dani Nugraha" | "Angkatan belum ditentukan" | badge "Draft"
  
  "Lihat semua →" link 13px #0b3765 at bottom

ROW 4 — Full-width card "Data Anak Terbaru":
  bg white, radius 12px, padding 24px
  Header row: Title "Data Anak Terbaru" + "Lihat Semua" button outline right
  
  Table:
  Header (bg #eaf1f8, 13px Medium #374151, h: 44px):
  | No. | Nama Lengkap | NIK | Angkatan | Status | Tanggal Input | Aksi |
  
  5 data rows (h: 56px, border-bottom #f1f5f9):
  Row 1: 1 | Andi Firmansyah | 32******* | Angkatan 24 | badge "Valid" green | 15 Jan 2025 | [View Edit Delete]
  Row 2: 2 | Bagas Pratama   | 32******* | Angkatan 24 | badge "Valid" green | 15 Jan 2025 | buttons
  Row 3: 3 | Candra Wulandari| 32******* | Angkatan 23 | badge "Draft" yellow | 14 Jan 2025 | buttons
  Row 4: 4 | Dewi Lestari    | 32******* | Angkatan 23 | badge "Valid" green | 14 Jan 2025 | buttons
  Row 5: 5 | Eko Saputra     | 32******* | Angkatan 22 | badge "Duplikat" orange | 13 Jan 2025 | buttons
  
  Pagination: showing "1–5 dari 2.847 data" | Prev 1 2 3 … Next | "10 per halaman" dropdown

─── VISUAL POLISH ───
• Sidebar gradient subtle: #082947 at top to #071f3a at bottom
• Active nav item glows slightly with #14538a
• Stat cards have hover state: subtle shadow increase
• Chart bars have rounded tops (radius 4px)
• All text is crisp Plus Jakarta Sans


---

### PROMPT 3.3 — Hifi Desktop: Import Data

Design a high-fidelity desktop mockup (1440×1100px) for the PENDEKAR1721 "Import Data" bulk upload page — the page where admins upload Excel or Word files to bulk-import child beneficiary (Anak Binaan) records.

─── FRAME ───
Name: "HF-03-D — Import Data (Desktop)"
Size: 1440 × 1100px

─── SHELL ───
Same sidebar (#082947, 240px) and top bar (white, 64px) as Admin Dashboard.
Breadcrumb: "Dashboard / Import Data"
Main content bg: #f5f8fb, padding 24px.

─── MAIN CONTENT ───

HEADER SECTION:
• H1: "Import Data Anak" — 24px Bold Plus Jakarta Sans #1e293b
• Subtitle: "Unggah file Excel (.xlsx) atau Word (.docx) untuk menambahkan data anak binaan secara massal. Unduh template terlebih dahulu jika belum punya format yang tepat."
• Right-aligned: "Unduh Template Excel" button (outline, border #0b3765, text #0b3765)
              + "Unduh Template Word" button (outline)

STEP INDICATOR (3 steps, full width, margin-top 24px):
Step 1 "Pilih File"     — Active: circle #0b3765, text #0b3765 Bold
Step 2 "Pratinjau Data" — Inactive: circle #e2e8f0, text #94a3b8
Step 3 "Simpan"         — Inactive
Connecting lines between steps: 1px dashed #e2e8f0

UPLOAD ZONE CARD (white, radius 12px, padding 24px, shadow std):
• Large dashed border area (2px dashed #e2e8f0, radius 12px, min-height 180px, bg #fafbff)
• Center content:
  - Cloud-arrow-up icon: 48×48px, color #0b3765 (light bg circle #eaf1f8 behind icon)
  - Heading: "Seret dan lepas file di sini" 16px SemiBold #1e293b
  - Sub: "atau" 14px #94a3b8
  - "Pilih File" button: filled #0b3765, white text, 44px height, radius 8px
  - Fine print: "Format: .xlsx, .docx • Ukuran maksimum: 10 MB" 12px #94a3b8

INFO CARDS ROW (3 cards, 16px gap, margin-top 16px):
Card A — bg #eaf1f8:
  Icon: table-cells #0b3765 | "Format Excel (.xlsx)" SemiBold | "Cocok untuk data tabular terstruktur" 13px
Card B — bg #f0fdf4:
  Icon: document-text #22c55e | "Format Word (.docx)" SemiBold | "Mendukung dokumen teks berformat"
Card C — bg #fefce8:
  Icon: exclamation-triangle #f59e0b | "Perhatian" SemiBold | "Pastikan header kolom sesuai template"

PREVIEW SECTION (shown after file upload — show in a "processed" state):

SUCCESS BANNER:
• bg #dcfce7, left border 4px #22c55e, radius 8px
• Checkmark icon (green circle) + "File berhasil diproses: data_anak_angkatan24.xlsx"
• Stats row: "40 Valid" (green) | "3 Duplikat" (orange) | "2 Error" (red)

FILTER TABS: [Semua (45)] [Valid (40)] [Duplikat (3)] [Error (2)]
Active tab: border-bottom 2px #0b3765, text #0b3765 Bold

PREVIEW TABLE (white card, radius 12px):
Header (bg #eaf1f8, 13px Medium Plus Jakarta Sans #374151):
| Checkbox | No. | Nama Lengkap | NIK | Tgl. Lahir | Angkatan | Status | Keterangan |

Data rows (h: 52px, alternate row bg: white / #fafbff):
1. checked | 1 | Andi Firmansyah   | 3273**** | 15-05-2005 | 24 | Valid    | —
2. checked | 2 | Bagas Santoso     | 3273**** | 22-07-2004 | 24 | Valid    | —
3. unchecked | 3 | Candra Purnama  | 3273**** | 03-02-2005 | 24 | Duplikat | NIK sudah ada (Angkatan 23)
4. checked | 4 | Dewi Rahayu      | 3273**** | 11-11-2004 | 24 | Valid    | —
5. unchecked | 5 | Eko Nurhidayat  | —        | —          | 24 | Error    | NIK tidak valid

ACTION BAR (sticky bottom, white bg, border-top #e2e8f0, padding 16px 24px):
Left: "Batalkan" ghost button
Right: "Simpan 40 Data Valid" filled #0b3765 button with checkmark icon (44px height)

─── VISUAL POLISH ───
• The dashed upload zone has a subtle blue tint on hover (#f0f7ff)
• Error rows have a very subtle pink-tinted row background #fff5f5
• Duplicate rows have a subtle yellow tint #fffbeb
• Valid rows: white
• Status badges use pill shape with matching colors from the design system
• All numbers in the success banner are bold


---

### PROMPT 3.4 — Hifi Desktop: Absensi / SEMARAK

Design a high-fidelity desktop mockup (1440×960px) for the "Absensi" attendance module of PENDEKAR1721, branded as "SEMARAK" (Sistem Evaluasi dan Monitoring Anak Binaan). This module has its OWN distinct visual theme: purple-blue gradient branding.

─── FRAME ───
Name: "HF-04-D — Absensi SEMARAK (Desktop)"
Size: 1440 × 960px

─── SHELL ───
Same sidebar (#082947, 240px). "Absensi" nav item is ACTIVE.
In the sidebar, next to "Absensi", show a small gradient pill badge "SEMARAK" with gradient text (#5b4ce2 to #3977ee).
Top bar breadcrumb: "Dashboard / Absensi"
Main content background: #f5f6ff (light lavender — SEMARAK theme, different from normal #f5f8fb)

─── PAGE HEADER ───
Gradient header banner (full-width, h: 120px, radius 12px):
• Background: linear-gradient(135deg, #5b4ce2 0%, #3977ee 100%)
• Left content:
  - "SEMARAK" — 20px Bold white, with sparkle/star icon
  - "Sistem Evaluasi dan Monitoring Anak Binaan" — 14px white opacity 0.85
  - "Absensi Harian · Senin, 20 Januari 2025" — 13px white opacity 0.7
• Right content:
  - Today's summary pills (white card, small):
    "Hadir 38" (green dot) | "Izin 4" (yellow dot) | "Alfa 2" (red dot) | "Sakit 1" (blue dot)
  - "Tambah Absensi" button: white bg, text #5b4ce2, 40px height, radius 8px Bold

─── FILTER ROW (margin-top 20px) ───
Left group:
• Dropdown "Angkatan 24" (white bg, border #e0e7ff, 160px wide, font 14px)
• Dropdown "Januari 2025" (same style, 160px)
• Dropdown "Semua Status" (same style)
• Search input: "Cari nama anak..." (white bg, border #e0e7ff, 240px)

Right:
• "Export Excel" button (outline, border #5b4ce2, text #5b4ce2)
• "Export PDF" button (outline)

─── ATTENDANCE TABLE (white card, radius 12px, padding 0, shadow std) ───

Totals summary bar (bg #f5f6ff, border-bottom #e0e7ff, padding 12px 24px):
4 colored summary chips:
• "Hadir: 38" bg #dcfce7, text #166534
• "Izin: 4"   bg #fef3c7, text #92400e
• "Alfa: 2"   bg #fee2e2, text #991b1b
• "Sakit: 1"  bg #dbeafe, text #1e40af

Table header (bg: white, border-bottom 2px #e0e7ff, 13px Medium #5b4ce2):
| Checkbox | No. | Nama Lengkap | Angkatan | Tanggal | Keterangan | Status | Aksi |

Table rows (h: 56px, border-bottom 1px #f5f6ff):

Row 1: checked | 1 | Andi Firmansyah   | 24 | 20 Jan 2025 | — | "Hadir" badge (green) | [Edit] [Delete]
Row 2: checked | 2 | Bagas Santoso     | 24 | 20 Jan 2025 | Keperluan keluarga | "Izin" badge (yellow) | buttons
Row 3: checked | 3 | Candra Purnama    | 24 | 20 Jan 2025 | — | "Hadir" badge (green) | buttons
Row 4: checked | 4 | Dewi Rahayu      | 24 | 20 Jan 2025 | Tidak ada kabar | "Alfa" badge (red) | buttons
Row 5: checked | 5 | Eko Nurhidayat   | 24 | 20 Jan 2025 | Demam | "Sakit" badge (blue) | buttons
Row 6: checked | 6 | Fitri Anggraeni   | 24 | 20 Jan 2025 | — | "Hadir" badge (green) | buttons

Row on hover: bg #fafbff with subtle left border 3px #5b4ce2

Pagination bar (bg white, border-top #e0e7ff, padding 12px 24px):
Left: "Menampilkan 1–10 dari 45 data"
Right: Prev [1] [2] [3] [4] [5] Next  |  "10 per halaman" dropdown
Active page: bg gradient (#5b4ce2 to #3977ee), white text, radius 6px

─── QUICK ADD MODAL (floating, overlay shown) ───
Overlay: rgba(0,0,0,0.4)
Modal card: white, 480px wide, radius 16px, shadow 0 24px 80px rgba(91,76,226,0.25)
Header: "Tambah Absensi" 18px Bold #1e293b | close button
Gradient bar at top of modal: 4px height, full width, gradient #5b4ce2 to #3977ee

Form:
• Select "Nama Anak" with search: showing "Andi Firmansyah" selected
• Select "Tanggal": date picker showing "20 Januari 2025"
• Select "Status": radio button group styled as large pill buttons:
  [Hadir] [Izin] [Alfa] [Sakit] — Hadir selected with #22c55e active state
• Textarea "Keterangan" (optional): placeholder "Tambahkan catatan..."

Footer: "Batal" ghost | "Simpan Absensi" gradient button (#5b4ce2 to #3977ee), white text

─── VISUAL POLISH ───
• The SEMARAK module uses #f5f6ff as page bg (lavender tint vs admin's #f5f8fb)
• Table row borders use #f5f6ff (lavender) instead of #f1f5f9 (blue-gray)
• Active nav item in sidebar still uses #14538a (consistent with admin shell)
• Modal header gradient stripe adds the SEMARAK brand color
• Pagination active page uses the SEMARAK gradient


---

### PROMPT 3.5 — Hifi Mobile: Login

Design a high-fidelity mobile mockup (375×812px) for the PENDEKAR1721 login screen, optimized for iOS/Android form factor.

─── FRAME ───
Name: "HF-01-M — Login (Mobile 375px)"
Size: 375 × 812px

─── LAYOUT ───
Single column, full height.
No split layout. The entire screen is for the login form.

─── BACKGROUND ───
Full-height background: linear-gradient(180deg, #083668 0%, #0b3765 50%, #f5f8fb 50%, #f5f8fb 100%)
Top half: deep navy
Bottom half: light blue-gray #f5f8fb

─── TOP SECTION (navy area, padding 48px 24px 32px) ───
• Shield icon 40×40px white, centered
• "PENDEKAR1721" 22px Bold white, centered, font Plus Jakarta Sans
• "UPTD PPSGBR" 12px white opacity 0.75, centered
• "Dinas Sosial Provinsi Jawa Barat" 11px white opacity 0.6, centered

─── LOGIN CARD (white, lifted from center, overlapping the split) ───
• bg white, border-radius 20px top-only, padding 28px 24px
• Box shadow: 0 -4px 24px rgba(0,0,0,0.1)
• Positioned to overlap the navy/gray split

CARD CONTENT:
1. "Masuk" — 22px Bold Plus Jakarta Sans #1e293b, text-align left
2. "Silakan masuk dengan akun Anda" — 14px Regular #64748b

3. Form fields (gap: 16px):
   Label "Email / Username" 13px Medium #374151
   Input: full-width, h: 50px (larger for touch), border 1.5px #e2e8f0, radius 10px
   
   Label "Kata Sandi" 13px Medium #374151
   Input: full-width, h: 50px, with eye icon 24px on right, touch-friendly

4. Options row:
   "Lupa kata sandi?" link right-aligned, 13px #0b3765

5. CTA Button:
   Full-width, h: 52px, bg #0b3765, text "Masuk" 16px SemiBold white, radius 10px
   Below button: subtle arrow icon on right side of button text

6. Divider "— atau —" 12px #94a3b8

7. Client login chip: 
   Full-width outlined button, h: 50px, border #e2e8f0, radius 10px
   "Masuk sebagai Anak Binaan" 14px #374151

─── BOTTOM ───
• Below card: "© 2025 UPTD PPSGBR" 11px #94a3b8, centered, margin-top 20px

─── VISUAL POLISH ───
• Card shadow creates depth over the two-tone background
• Inputs have rounded 10px radius for a modern mobile feel
• All tap targets minimum 50px height
• Font Inter for form elements, Plus Jakarta Sans for headings
• Navy-to-gray diagonal wave/curve using SVG path at the split point for organic feel
• Keyboard safe area padding at bottom (home indicator space)


---

### PROMPT 3.6 — Hifi Mobile: Client Dashboard (Anak Binaan)

Design a high-fidelity mobile mockup (375×812px) for the PENDEKAR1721 Client Dashboard — the self-service portal seen by "Anak Binaan" (child beneficiaries) after login. This is the PUBLIC/CLIENT panel, not the admin panel.

─── FRAME ───
Name: "HF-02-M — Client Dashboard (Mobile 375px)"
Size: 375 × 812px

─── THEME ───
Font: Inter throughout (public/client panel)
Primary: #083668 (navy)
Page bg: #f0f4f8
Card bg: white

─── TOP NAVIGATION ───
Height: 60px, bg #083668 (solid navy)
• Left: hamburger icon (white)
• Center: shield icon 24px white + "PENDEKAR1721" 16px Bold white
• Right: bell icon white + avatar circle 32px (user initials, bg #14538a)

─── HERO SECTION (bg #083668, padding 20px 20px 32px, no radius) ───
"Halo, Andi Firmansyah" — 18px SemiBold white, Inter
"Anak Binaan · Angkatan 24" — 13px white opacity 0.75
"UPTD PPSGBR" — 11px white opacity 0.6

Profile completion bar:
"Kelengkapan Profil: 75%" — 12px white opacity 0.8, margin-top 12px
Full-width bar: bg rgba(255,255,255,0.2), filled 75% bg white, h: 6px, radius 3px

─── QUICK INFO CARDS (3 cards, horizontal scroll, padding 16px 20px) ───
Extend slightly into the page bg with negative margin-top -16px
Each card: white, radius 12px, shadow 0 4px 16px rgba(0,0,0,0.08), width 140px, padding 16px

Card 1: 
  "24" — 24px Bold #083668
  "Angkatan" — 12px #64748b
  Calendar icon 20px #083668

Card 2:
  "2 Jan 2025" — 14px Bold #083668
  "Tanggal Masuk" — 12px #64748b
  Clock icon

Card 3:
  "Lengkap" badge or "Belum Lengkap" badge
  "Status Profil" — 12px #64748b
  Check-circle icon

─── PROFILE SECTION CARD (white card, mx 20px, radius 12px, padding 20px) ───
Section title: "Profil Saya" 16px SemiBold #1e293b | "Edit" link #083668 right

Profile row (centered):
  Avatar: 64px circle, bg gradient #083668 to #14538a, initials "AF" 24px white Bold
  Below: "Andi Firmansyah" 18px SemiBold #1e293b
  "andi.firmansyah@gmail.com" 13px #64748b
  "No. HP: 081234567890" 13px #64748b

Divider line 1px #f1f5f9

Data rows (each 44px, left icon + label + value):
NIK               | 3273****2005
Tanggal Lahir     | 15 Mei 2005
Nama Orang Tua    | Budi Firmansyah
Asal Daerah       | Bandung, Jawa Barat
Pendidikan Terakhir | SMP
Suku              | Sunda

─── PROGRAM/KEGIATAN SECTION (white card, mx 20px, mt 16px, radius 12px, padding 20px) ───
Title: "Kegiatan Saya" 16px SemiBold #1e293b | "Lihat Semua" link

2 program items (each row):
Item 1:
  Left: colored icon bg (blue circle 40px) with book icon white
  Title: "Pelatihan Komputer" 14px SemiBold #1e293b
  Sub: "Angkatan 24 · 20 Jan 2025" 12px #64748b
  Right: badge "Aktif" bg #dcfce7 text #166534

Item 2:
  Left: orange circle + tool icon white
  Title: "Pelatihan Menjahit" 14px SemiBold #1e293b
  Sub: "Angkatan 24 · 18 Jan 2025" 12px #64748b
  Right: badge "Selesai" bg #f1f5f9 text #475569

─── BOTTOM NAVIGATION BAR ───
Height: 64px, bg white, border-top 1px #e2e8f0, shadow 0 -4px 16px rgba(0,0,0,0.06)
4 tabs (each 25% width, centered icon + label):
1. Beranda   — ACTIVE: icon+text #083668
2. Profil    — inactive: icon+text #94a3b8
3. Kegiatan  — inactive
4. Menu      — inactive

─── HOME INDICATOR ───
iOS home indicator bar at very bottom (black pill, 134px wide, centered)

─── VISUAL POLISH ───
• The hero section bleeds edge-to-edge (no side padding on the navy bg)
• Quick info cards float above the content area with the negative margin trick
• Avatar uses a gradient circle for a premium feel
• All touch targets at least 44px
• Data rows use very subtle alternating backgrounds (white / #fafbff)
• Profile completion bar gives a gamified feel to encourage data completion
• Smooth rounded corners throughout (12px for cards, 10px for inputs)
• The bottom nav uses a hairline border + subtle shadow for depth


---

## ═══════════════════════════════════════════════
## TIPS PENGGUNAAN DI FIGMA
## ═══════════════════════════════════════════════

### Urutan yang direkomendasikan:

1. **Mulai dari Bagian 1** — Buat Design System dulu (Prompt 1.1 dan 1.2)
2. **Lanjut ke Bagian 2** — Buat wireframe untuk mendiskusikan layout (Prompt 2.1 → 2.2 → 2.3)
3. **Finish dengan Bagian 3** — Buat mockup hi-fi setelah wireframe disetujui (Prompt 3.1 → 3.6)

### Cara pakai Figma AI / Figma Make:
1. Buka Figma Desktop atau Browser
2. Buat New File → pilih Frame 1440×900 (atau sesuai prompt)
3. Klik tombol **✦ Ask AI** di toolbar atas, atau gunakan **Figma Make** (beta)
4. Paste salah satu prompt di atas → Enter
5. Figma AI akan generate frame, components, dan layout secara otomatis
6. Lakukan iterasi dengan menambahkan instruksi lanjutan jika diperlukan

### Catatan penting:
- **E-Certificate / QR Code**: Fitur ini TIDAK ADA di aplikasi dan TIDAK boleh dimasukkan ke desain
- **Font**: Import "Plus Jakarta Sans" dan "Inter" dari Google Fonts di Figma sebelum generate
- **Warna**: Set color tokens di Figma sesuai Prompt 1.1 sebelum membuat mockup hi-fi
- **Naming**: Gunakan nama frame persis seperti yang tertulis di prompt untuk mempermudah organisasi

---

*Generated by Antigravity AI · Based on PENDEKAR1721 codebase audit · UPTD PPSGBR Dinas Sosial Provinsi Jawa Barat*

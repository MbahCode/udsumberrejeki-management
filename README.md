# 🧂 SISTEM MANAJEMEN GARAM - UD SUMBER REJEKI

Sistem informasi manajemen lengkap untuk usaha pengolahan dan distribusi garam, dari panen petani hingga penjualan ke customer, dengan fitur keuangan yang komprehensif.

## 🎯 Fitur Utama

### 📦 Manajemen Stok
- **Garam Krosok** - Tracking panen petani & pembelian dari supplier
- **Produksi** - Konversi krosok ke Garam Kotak (pcs) & Garam Halus (ball) dengan traceability lengkap
- **Kartu Stok Real-Time** - Setiap transaksi tercatat dengan saldo running
- **Low Stock Alert** - Notifikasi otomatis jika stok di bawah minimum

### 💰 Transaksi Bisnis
- **Panen Petani** - Input panen dengan sistem "ngebon" (hutang otomatis)
- **Pembelian Krosok** - Dari supplier dengan pilihan tunai/transfer/utang
- **Penjualan** - Multi payment method: tunai, transfer, utang, campuran (DP + sisa)
- **Auto Invoice Code** - Generate otomatis: INV-20261008-001

### 💳 Keuangan
- **Piutang & Pelunasan** - Support cicilan, tracking per customer
- **Hutang & Pelunasan** - Ke petani & supplier, support cicilan
- **Piutang Aging** - Breakdown umur: 0-30, 31-60, 61-90, >90 hari
- **Cashbook** - Kas & Bank terpisah dengan running balance

### 📊 Laporan
- Stok Krosok (kartu stok per periode)
- Produksi (detail batch + output)
- Stok Produk Jadi
- Penjualan (per periode)
- Piutang Aging (per customer)
- Hutang (petani & supplier)
- Kas Harian

## 🏗️ Teknologi

- **Backend**: Laravel 11 (PHP 8.3)
- **Frontend**: Blade + Tailwind CSS v4
- **Database**: MySQL/MariaDB
- **Architecture**: Service Layer Pattern
- **Features**: 
  - Repository Pattern via Eloquent
  - DB Transactions untuk data integrity
  - Form Validation
  - Soft Deletes
  - Auto Code Generation

## 📁 Struktur Database

### Master Data
- `users` - User sistem dengan role
- `petanis` - Data petani garam
- `suppliers` - Supplier krosok eksternal
- `customers` - Sales/agen/distributor
- `products` - Produk jadi (Garam Kotak & Halus)

### Garam Krosok
- `krosok_harvests` - Panen dari petani
- `krosok_purchases` - Pembelian dari supplier
- `krosok_stock_movements` - Kartu stok krosok

### Produksi
- `productions` - Batch produksi
- `production_krosok_items` - Traceability sumber krosok
- `production_outputs` - Output produk jadi per batch

### Penjualan
- `sales` - Invoice penjualan
- `sale_items` - Detail item per invoice
- `product_stock_movements` - Kartu stok produk jadi

### Keuangan
- `payables` - Hutang usaha (petani & supplier)
- `receivables` - Piutang usaha (customer)
- `payments` - Histori pembayaran
- `cash_transactions` - Cashbook (kas & bank)

## 🚀 Instalasi

### Prerequisites
- PHP >= 8.3
- Composer
- Node.js & NPM
- MySQL/MariaDB

### Langkah Instalasi

```bash
# 1. Clone repository (atau sudah ada di folder ini)
cd D:\PROJECT_ALFIN\UD_SUMBER_REJEKI

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ud_sumber_rejeki
DB_USERNAME=root
DB_PASSWORD=

# 5. Migrasi database (sudah selesai!)
php artisan migrate

# 6. (Optional) Seed data sample
php artisan db:seed

# 7. Build assets
npm run build

# 8. Jalankan server
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 📋 Alur Kerja Sistem

### 1. Setup Master Data
1. Input **Petani** (kode auto: PTN-202610-001)
2. Input **Supplier** (kode auto: SUP-001)
3. Input **Customer** (kode auto: CUST-001)
4. Input **Produk** (kode auto: PROD-001)
   - Garam Kotak (satuan: pcs)
   - Garam Halus (satuan: ball)

### 2. Input Krosok Masuk
#### a. Panen Petani
- Pilih petani
- Input qty (kg & zak terpisah, fleksibel)
- Input harga per kg & per zak
- Otomatis: 
  - Total harga terhitung
  - Stok krosok bertambah
  - Hutang ke petani tercatat (status: belum_dibayar)

#### b. Pembelian dari Supplier
- Pilih supplier
- Input qty & harga
- Pilih metode bayar: tunai/transfer/utang
- Otomatis:
  - Stok krosok bertambah
  - Kas/bank berkurang (jika tunai/transfer)
  - Hutang tercatat (jika utang)

### 3. Produksi
- Pilih sumber krosok (list panen/pembelian yang masih ada saldo)
- Input kg yang dipakai per sumber (multi-source OK)
- Input hasil produksi:
  - Garam Kotak: X pcs
  - Garam Halus: Y ball
- Input susut (kg) - manual, sesuai kondisi lapangan
- Otomatis:
  - Stok krosok berkurang
  - Stok produk jadi bertambah
  - Traceability tersimpan (bisa dilacak dari panen/pembelian mana)

### 4. Penjualan
- Pilih customer
- Tambah item (produk, qty, harga) - bisa multiple items
- Input diskon (per item & global)
- Pilih metode bayar:
  - **Tunai** → Kas bertambah, status lunas
  - **Transfer** → Bank bertambah, status lunas
  - **Utang** → Piutang tercatat, status belum_lunas
  - **Campuran** → Input DP + sisanya jadi piutang
- Otomatis:
  - Invoice code generate (INV-20261008-001)
  - Stok produk berkurang
  - Receivable/cash transaction tercatat

### 5. Pelunasan
#### Piutang (dari Customer)
- Menu Keuangan → Piutang
- Klik tombol "Bayar" pada invoice belum lunas
- Input jumlah bayar (bisa kurang = cicilan)
- Pilih metode: tunai/transfer
- Otomatis:
  - Status piutang update (sebagian/lunas)
  - Kas/bank bertambah
  - Histori payment tersimpan

#### Hutang (ke Petani/Supplier)
- Menu Keuangan → Hutang
- Klik tombol "Bayar"
- Input jumlah bayar (bisa cicilan)
- Pilih metode: tunai/transfer
- Otomatis:
  - Status hutang update
  - Kas/bank berkurang
  - Histori payment tersimpan

## 🔧 Konfigurasi

### Role User (Sederhana)
Edit langsung di database `users.role`:
- `admin` - Full access
- `kasir` - Input penjualan, lihat stok
- `keuangan` - Kelola piutang, hutang, kas
- `gudang` - Input panen, pembelian, produksi

### Kode Otomatis
Format kode ada di `app/Services/CodeGeneratorService.php`:
- Petani: `PTN-YYYYMM-XXX` (reset per bulan)
- Supplier: `SUP-XXX` (increment)
- Customer: `CUST-XXX` (increment)
- Produk: `PROD-XXX` (increment)
- Invoice: `INV-YYYYMMDD-XXX` (reset per hari)
- Batch Produksi: `BATCH-YYYYMMDD-XXX` (reset per hari)

## 🎨 UI/UX Highlights

- **Sidebar Navigation** - Terkelompok: Dashboard, Master, Krosok, Produk Jadi, Penjualan, Keuangan, Laporan
- **Cards Dashboard** - Stok krosok, penjualan hari ini, total piutang, saldo kas
- **Live Calculation** - Total harga auto hitung pas input qty & harga
- **Badge Status** - Warna berbeda: lunas (green), sebagian (amber), belum lunas (red)
- **Responsive** - Desktop first, tetap usable di laptop
- **Clean & Modern** - Tailwind CSS dengan color palette konsisten

## 📖 Dokumentasi Kode

### Services (Business Logic)
```php
// Generate kode otomatis
CodeGeneratorService::generateInvoiceCode()

// Kelola stok krosok
StockKrosokService::addStock($refType, $refId, $qtyKg, $keterangan, $tanggal)
StockKrosokService::reduceStock(...) // + validasi stok cukup

// Kelola stok produk
StockProductService::getCurrentStock($productId)
StockProductService::getAllProductStocks() // + low stock alert

// Buat produksi
ProductionService::createProduction($data)

// Buat penjualan
SalesService::createSale($data)

// Keuangan
FinanceService::payReceivable($receivableId, $data) // cicilan OK
FinanceService::payPayable($payableId, $data)
FinanceService::getReceivableAging($customerId) // 0-30, 31-60, 61-90, >90
```

### Models (Eloquent Relations)
Semua model punya relasi lengkap. Contoh:
```php
$sale = Sale::with(['customer', 'items.product', 'receivable'])->find($id);
$production = Production::with(['krosokItems', 'outputs.product'])->find($id);
```

## 🐛 Troubleshooting

### Error saat migrate
```bash
php artisan migrate:fresh  # Reset database
```

### Stok minus/nggak match
Cek kartu stok:
- `/krosok/stok` untuk krosok
- `/produk-jadi/stok` untuk produk jadi

### Role menu nggak muncul
Untuk sementara semua menu visible. Nanti bisa tambahin middleware role.

## 🔐 Security

- **CSRF Protection** - Laravel default
- **SQL Injection** - Eloquent ORM + prepared statements
- **XSS Protection** - Blade auto-escape
- **DB Transaction** - Data integrity terjaga
- **Soft Deletes** - Data nggak bener-bener kehapus

## 📝 TODO / Future Enhancement

- [ ] Export laporan ke Excel
- [ ] Cetak nota PDF
- [ ] Grafik/chart penjualan di dashboard
- [ ] Role-based access control (middleware)
- [ ] Activity log
- [ ] WhatsApp notification untuk piutang jatuh tempo
- [ ] Barcode untuk produk
- [ ] Multi-warehouse
- [ ] Approval workflow

## 👥 Tim Pengembangan

- **Developer**: AI Assistant + User
- **Client**: UD Sumber Rejeki
- **Tanggal**: Oktober 2026

## 📄 License

Proprietary - UD Sumber Rejeki

---

**Catatan**: Database sudah siap, tinggal jalankan `php artisan serve` dan mulai input data master!

Butuh bantuan? Cek file `PROGRESS.md` untuk detail teknis lengkap.

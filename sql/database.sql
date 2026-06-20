-- =====================================================
-- E-PROCUREMENT DATABASE - PASSWORD PLAIN TEXT
-- PASSWORD: 12345
-- =====================================================

DROP DATABASE IF EXISTS eprocurement;
CREATE DATABASE eprocurement;
USE eprocurement;

-- =====================================================
-- 1. TABEL USERS & ROLES
-- =====================================================

CREATE TABLE IF NOT EXISTS roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) NOT NULL,
    permissions TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(50) NOT NULL, -- PLAIN TEXT
    fullname VARCHAR(100),
    email VARCHAR(100),
    role_id INT,
    department VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL
);

-- =====================================================
-- 2. TABEL VENDOR
-- =====================================================

CREATE TABLE IF NOT EXISTS vendors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    vendor_code VARCHAR(50) UNIQUE,
    company_name VARCHAR(200) NOT NULL,
    pic_name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    legal_document VARCHAR(255),
    status ENUM('pending','verified','active','blacklist') DEFAULT 'pending',
    kpi_score DECIMAL(5,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 3. TABEL CATALOG
-- =====================================================

CREATE TABLE IF NOT EXISTS catalogs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(200) NOT NULL,
    category VARCHAR(100),
    vendor_id INT,
    price DECIMAL(15,2) DEFAULT 0,
    stock_available INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE SET NULL
);

-- =====================================================
-- 4. TABEL PURCHASE REQUISITION
-- =====================================================

CREATE TABLE IF NOT EXISTS purchase_requisitions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pr_number VARCHAR(50) UNIQUE,
    user_id INT,
    department VARCHAR(100),
    description TEXT,
    estimated_budget DECIMAL(15,2) DEFAULT 0,
    required_date DATE,
    status ENUM('draft','pending','approved','rejected','procured') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- 5. TABEL APPROVALS
-- =====================================================

CREATE TABLE IF NOT EXISTS approvals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    module_type VARCHAR(50),
    record_id INT,
    approver_id INT,
    approval_level INT DEFAULT 1,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    remarks TEXT,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (approver_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- 6. TABEL TENDERS / RFQ
-- =====================================================

CREATE TABLE IF NOT EXISTS tenders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tender_number VARCHAR(50) UNIQUE,
    title VARCHAR(200),
    description TEXT,
    budget DECIMAL(15,2) DEFAULT 0,
    start_date DATE,
    end_date DATE,
    status ENUM('draft','open','closed','awarded') DEFAULT 'draft',
    winning_vendor_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (winning_vendor_id) REFERENCES vendors(id) ON DELETE SET NULL
);

-- =====================================================
-- 7. TABEL BIDS
-- =====================================================

CREATE TABLE IF NOT EXISTS bids (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tender_id INT,
    vendor_id INT,
    bid_amount DECIMAL(15,2) DEFAULT 0,
    bid_document VARCHAR(255),
    status ENUM('pending','accepted','rejected') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tender_id) REFERENCES tenders(id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE CASCADE
);

-- =====================================================
-- 8. TABEL PURCHASE ORDER
-- =====================================================

CREATE TABLE IF NOT EXISTS purchase_orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    po_number VARCHAR(50) UNIQUE,
    pr_id INT,
    vendor_id INT,
    total_amount DECIMAL(15,2) DEFAULT 0,
    issue_date DATE,
    delivery_date DATE,
    status ENUM('draft','issued','confirmed','shipped','delivered','cancelled') DEFAULT 'draft',
    pdf_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pr_id) REFERENCES purchase_requisitions(id) ON DELETE SET NULL,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE SET NULL
);

-- =====================================================
-- 9. TABEL GOODS RECEIPT
-- =====================================================

CREATE TABLE IF NOT EXISTS goods_receipts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    gr_number VARCHAR(50) UNIQUE,
    po_id INT,
    received_date DATE,
    quantity_received INT DEFAULT 0,
    condition_good ENUM('yes','no','partial') DEFAULT 'yes',
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (po_id) REFERENCES purchase_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- 10. TABEL INVOICES
-- =====================================================

CREATE TABLE IF NOT EXISTS invoices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    invoice_number VARCHAR(50) UNIQUE,
    po_id INT,
    gr_id INT,
    vendor_id INT,
    amount DECIMAL(15,2) DEFAULT 0,
    invoice_file VARCHAR(255),
    status ENUM('pending','matched','mismatched','paid') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (po_id) REFERENCES purchase_orders(id) ON DELETE SET NULL,
    FOREIGN KEY (gr_id) REFERENCES goods_receipts(id) ON DELETE SET NULL,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE SET NULL
);

-- =====================================================
-- 11. TABEL CONTRACTS
-- =====================================================

CREATE TABLE IF NOT EXISTS contracts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contract_number VARCHAR(50) UNIQUE,
    vendor_id INT,
    title VARCHAR(200),
    contract_value DECIMAL(15,2) DEFAULT 0,
    start_date DATE,
    end_date DATE,
    contract_file VARCHAR(255),
    reminder_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE SET NULL
);

-- =====================================================
-- 12. TABEL APPROVAL RULES
-- =====================================================

CREATE TABLE IF NOT EXISTS approval_rules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    module_type VARCHAR(50) DEFAULT 'PR',
    min_amount DECIMAL(15,2) DEFAULT 0,
    max_amount DECIMAL(15,2) DEFAULT 0,
    approver_role_id INT,
    approval_level INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (approver_role_id) REFERENCES roles(id) ON DELETE SET NULL
);

-- =====================================================
-- 13. TABEL AUDIT LOGS
-- =====================================================

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100),
    table_name VARCHAR(50),
    record_id INT,
    old_value TEXT,
    new_value TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- 14. INSERT DATA ROLES
-- =====================================================

INSERT INTO roles (role_name, permissions, description) VALUES
('Super Admin', 'all', 'Akses penuh ke semua modul'),
('Procurement Manager', 'view_pr,approve_pr,create_po,view_report,manage_vendors,manage_tender,manage_contract', 'Mengelola proses procurement'),
('Staff Procurement', 'create_pr,view_po,create_rfx,view_tender,view_vendor', 'Staff operasional procurement'),
('Department User', 'create_pr,view_pr_status', 'User departemen yang mengajukan PR'),
('Finance', 'view_invoice,approve_payment,view_report', 'Mengelola pembayaran dan invoice'),
('Vendor', 'view_tender,submit_bid,view_po', 'Akses untuk vendor/supplier');

-- =====================================================
-- 15. INSERT DATA USERS (PASSWORD: 12345 - PLAIN TEXT)
-- =====================================================

INSERT INTO users (username, password, fullname, email, role_id, department) VALUES
('admin', '12345', 'Administrator', 'admin@eprocurement.com', 1, 'IT'),
('procmanager', '12345', 'Siti Rahayu', 'siti@eprocurement.com', 2, 'Procurement'),
('procstaff', '12345', 'Agus Wijaya', 'agus@eprocurement.com', 3, 'Procurement'),
('deptuser', '12345', 'Dewi Lestari', 'dewi@eprocurement.com', 4, 'IT'),
('finance', '12345', 'Hendra Gunawan', 'hendra@eprocurement.com', 5, 'Finance'),
('vita', '12345', 'Vita Kusuma', 'vita@eprocurement.com', 4, 'R&D'),
('david', '12345', 'David Hermawan', 'david@eprocurement.com', 4, 'Marketing');

-- =====================================================
-- 16. INSERT DATA VENDORS
-- =====================================================

INSERT INTO vendors (vendor_code, company_name, pic_name, email, phone, address, legal_document, status, kpi_score) VALUES
('VND001', 'PT. Bumi Nusantara Sejahtera', 'Bambang Priyono', 'bambang@buminusantara.co.id', '021-7890123', 'Jl. Sudirman No. 45, Jakarta Pusat', 'legal_vnd001.pdf', 'active', 92.5),
('VND002', 'CV. Karya Mandiri Jaya', 'Susi Indrawati', 'susi@karyamandiri.co.id', '022-4567890', 'Jl. Soekarno-Hatta No. 88, Bandung', 'legal_vnd002.pdf', 'active', 87.0),
('VND003', 'PT. Global Teknologi Solusi', 'Rudi Hartono', 'rudi@globaltekno.com', '031-5678901', 'Jl. Raya Surabaya No. 123, Surabaya', 'legal_vnd003.pdf', 'active', 95.0),
('VND004', 'UD. Makmur Sentosa', 'Ahmad Fauzi', 'ahmad@makmursentosa.com', '041-3456789', 'Jl. Ahmad Yani No. 67, Makassar', 'legal_vnd004.pdf', 'active', 78.5),
('VND005', 'PT. Indah Karya Perkasa', 'Maria Simbolon', 'maria@indahkarya.com', '021-8765432', 'Jl. Gatot Subroto No. 56, Jakarta Selatan', 'legal_vnd005.pdf', 'verified', 0),
('VND006', 'CV. Berkah Abadi', 'Ridwan Kamil', 'ridwan@berkahabadi.co.id', '022-9876543', 'Jl. Diponegoro No. 34, Bandung', 'legal_vnd006.pdf', 'active', 82.0),
('VND007', 'PT. Mitra Sejati Utama', 'Yuliana Sari', 'yuliana@mitrasejati.com', '031-6543210', 'Jl. Raya Darmo No. 78, Surabaya', 'legal_vnd007.pdf', 'active', 90.0),
('VND008', 'UD. Sumber Rejeki', 'Fatimah Zahra', 'fatimah@sumberrejeki.com', '041-2345678', 'Jl. Urip Sumoharjo No. 90, Makassar', 'legal_vnd008.pdf', 'pending', 0),
('VND009', 'PT. Cipta Karya Mandiri', 'Sutrisno Hadi', 'sutrisno@ciptakarya.com', '021-5432109', 'Jl. Kuningan Barat No. 12, Jakarta Selatan', 'legal_vnd009.pdf', 'active', 88.5),
('VND010', 'CV. Prima Lestari', 'Nina Zuliana', 'nina@primalestari.co.id', '022-7654321', 'Jl. Cihampelas No. 45, Bandung', 'legal_vnd010.pdf', 'blacklist', 45.0);

-- =====================================================
-- 17. INSERT DATA CATALOGS
-- =====================================================

INSERT INTO catalogs (product_name, category, vendor_id, price, stock_available, is_active) VALUES
('Laptop Dell XPS 13 Plus', 'Elektronik & IT', 3, 18500000, 25, 1),
('Monitor LG 24" Full HD', 'Elektronik & IT', 3, 2750000, 50, 1),
('Printer Epson L3210', 'Elektronik & IT', 1, 3450000, 30, 1),
('Kertas HVS A4 80gr (Box)', 'ATK', 1, 450000, 200, 1),
('Tinta Printer Epson 664', 'ATK', 1, 125000, 150, 1),
('Bola Lampu LED 12W', 'Elektrikal', 2, 45000, 500, 1),
('Kabel NYY 3x2.5mm', 'Elektrikal', 2, 175000, 100, 1),
('Semen Gresik 50kg', 'Material Bangunan', 4, 78000, 1000, 1),
('Besi Beton 10mm', 'Material Bangunan', 4, 125000, 800, 1),
('Cat Tembok Vinilex 5kg', 'Material Bangunan', 6, 185000, 300, 1),
('AC Daikin 1.5 PK', 'Elektronik & IT', 7, 5750000, 15, 1),
('TV Samsung 55" Smart', 'Elektronik & IT', 7, 8750000, 10, 1),
('Meja Kantor Kayu Jati', 'Furniture', 6, 2850000, 20, 1),
('Kursi Kantor Ergonomis', 'Furniture', 6, 1750000, 35, 1),
('Komputer HP ProDesk', 'Elektronik & IT', 3, 15500000, 18, 1),
('Flashdisk 64GB', 'ATK', 1, 185000, 200, 1),
('Mouse Wireless Logitech', 'ATK', 1, 225000, 100, 1),
('Pipa PVC 4"', 'Material Bangunan', 4, 85000, 500, 1),
('Keramik 40x40', 'Material Bangunan', 6, 95000, 600, 1),
('Karpet Kantor 2x3m', 'Furniture', 6, 750000, 25, 1);

-- =====================================================
-- 18. INSERT DATA PURCHASE REQUISITIONS
-- =====================================================

INSERT INTO purchase_requisitions (pr_number, user_id, department, description, estimated_budget, required_date, status) VALUES
('PR202401001', 4, 'IT', 'Pengadaan 10 unit Laptop Dell XPS 13 Plus untuk staff IT', 185000000, '2024-02-28', 'approved'),
('PR202401002', 6, 'R&D', 'Pembelian 5 unit TV Samsung 55" untuk ruang presentasi', 43750000, '2024-02-15', 'approved'),
('PR202401003', 7, 'Marketing', 'Cetak brosur dan spanduk untuk campaign Q1', 28000000, '2024-02-10', 'approved'),
('PR202401004', 4, 'IT', 'Renovasi ruang server dan pemasangan AC baru', 95000000, '2024-03-15', 'pending'),
('PR202401005', 6, 'R&D', 'Pembelian peralatan lab dan bahan kimia', 65000000, '2024-02-28', 'approved'),
('PR202401006', 7, 'Marketing', 'Pengadaan 20 unit meja dan kursi kantor', 92500000, '2024-03-01', 'approved'),
('PR202401007', 4, 'IT', 'Pengadaan 50 unit monitor LG 24"', 137500000, '2024-03-10', 'pending'),
('PR202401008', 6, 'R&D', 'Pembelian software lisensi dan tools', 45000000, '2024-02-20', 'rejected'),
('PR202401009', 7, 'Marketing', 'Pengadaan printer dan consumables', 18500000, '2024-03-05', 'approved'),
('PR202401010', 4, 'IT', 'Pengadaan 100 unit flashdisk untuk karyawan', 18500000, '2024-03-01', 'procured'),
('PR202401011', 6, 'R&D', 'Pembelian cat tembok dan material renovasi lab', 32500000, '2024-03-20', 'procured'),
('PR202401012', 7, 'Marketing', 'Pengadaan 5 unit printer untuk divisi marketing', 17250000, '2024-03-15', 'procured');

-- =====================================================
-- 19. INSERT DATA APPROVALS
-- =====================================================

INSERT INTO approvals (module_type, record_id, approver_id, approval_level, status, remarks, approved_at) VALUES
('PR', 1, 2, 1, 'approved', 'Setuju, budget sesuai rencana', '2024-01-16 09:00:00'),
('PR', 1, 1, 2, 'approved', 'Disetujui untuk anggaran IT', '2024-01-17 10:00:00'),
('PR', 2, 2, 1, 'approved', 'Setuju untuk R&D', '2024-01-19 09:00:00'),
('PR', 3, 2, 1, 'approved', 'Disetujui untuk campaign', '2024-01-21 10:00:00'),
('PR', 4, 2, 1, 'pending', NULL, NULL),
('PR', 5, 2, 1, 'approved', 'Setuju untuk peralatan lab', '2024-01-29 09:00:00'),
('PR', 6, 2, 1, 'approved', 'Setuju untuk furniture', '2024-02-02 10:00:00'),
('PR', 7, 2, 1, 'pending', NULL, NULL),
('PR', 8, 2, 1, 'rejected', 'Budget tidak tersedia untuk Q1', '2024-02-09 09:00:00'),
('PR', 9, 2, 1, 'approved', 'Setuju untuk printer', '2024-02-11 10:00:00'),
('PR', 10, 2, 1, 'approved', 'Setuju untuk flashdisk', '2024-02-13 09:00:00'),
('PR', 11, 2, 1, 'approved', 'Setuju untuk renovasi lab', '2024-02-16 10:00:00'),
('PR', 12, 2, 1, 'approved', 'Setuju untuk printer marketing', '2024-02-19 09:00:00');

-- =====================================================
-- 20. INSERT DATA TENDERS
-- =====================================================

INSERT INTO tenders (tender_number, title, description, budget, start_date, end_date, status, winning_vendor_id) VALUES
('TND202402001', 'Pengadaan Laptop untuk Staff IT', 'Pengadaan 10 unit laptop dengan spesifikasi minimal: Intel i7, RAM 16GB, SSD 512GB', 185000000, '2024-02-01', '2024-02-15', 'awarded', 3),
('TND202402002', 'Pengadaan TV untuk Ruang Presentasi', 'Pengadaan 5 unit TV Smart 55" untuk ruang presentasi', 43750000, '2024-02-05', '2024-02-20', 'awarded', 7),
('TND202402003', 'Pengadaan Material Renovasi Kantor', 'Pengadaan material bangunan untuk renovasi kantor pusat', 32500000, '2024-02-10', '2024-02-25', 'open', NULL),
('TND202402004', 'Pengadaan Furniture Kantor', 'Pengadaan 20 set meja dan kursi kantor ergonomis', 92500000, '2024-02-15', '2024-03-01', 'open', NULL);

-- =====================================================
-- 21. INSERT DATA BIDS
-- =====================================================

INSERT INTO bids (tender_id, vendor_id, bid_amount, bid_document, status, submitted_at) VALUES
(1, 3, 175000000, 'bid_tnd001_v3.pdf', 'accepted', '2024-02-03 09:00:00'),
(1, 1, 182000000, 'bid_tnd001_v1.pdf', 'rejected', '2024-02-04 10:00:00'),
(1, 7, 180000000, 'bid_tnd001_v7.pdf', 'rejected', '2024-02-05 11:00:00'),
(2, 7, 42500000, 'bid_tnd002_v7.pdf', 'accepted', '2024-02-07 09:00:00'),
(2, 3, 43000000, 'bid_tnd002_v3.pdf', 'rejected', '2024-02-08 10:00:00'),
(3, 4, 31000000, 'bid_tnd003_v4.pdf', 'pending', '2024-02-12 09:00:00'),
(3, 6, 32000000, 'bid_tnd003_v6.pdf', 'pending', '2024-02-13 10:00:00'),
(4, 6, 88000000, 'bid_tnd004_v6.pdf', 'pending', '2024-02-17 09:00:00'),
(4, 9, 90000000, 'bid_tnd004_v9.pdf', 'pending', '2024-02-18 10:00:00');

-- =====================================================
-- 22. INSERT DATA PURCHASE ORDERS
-- =====================================================

INSERT INTO purchase_orders (po_number, pr_id, vendor_id, total_amount, issue_date, delivery_date, status, pdf_path) VALUES
('PO202402001', 1, 3, 175000000, '2024-02-05', '2024-02-25', 'delivered', 'po_PO202402001.pdf'),
('PO202402002', 2, 7, 42500000, '2024-02-10', '2024-02-28', 'delivered', 'po_PO202402002.pdf'),
('PO202402003', 6, 6, 88000000, '2024-02-15', '2024-03-05', 'shipped', 'po_PO202402003.pdf'),
('PO202402004', 10, 1, 17500000, '2024-02-20', '2024-03-01', 'delivered', 'po_PO202402004.pdf'),
('PO202402005', 11, 4, 31000000, '2024-02-22', '2024-03-10', 'issued', 'po_PO202402005.pdf'),
('PO202402006', 12, 1, 16500000, '2024-02-25', '2024-03-15', 'issued', 'po_PO202402006.pdf');

-- =====================================================
-- 23. INSERT DATA GOODS RECEIPTS
-- =====================================================

INSERT INTO goods_receipts (gr_number, po_id, received_date, quantity_received, condition_good, notes, created_by) VALUES
('GR202402001', 1, '2024-02-24', 10, 'yes', 'Semua laptop dalam kondisi baik, lengkap dengan aksesoris', 3),
('GR202402002', 2, '2024-02-27', 5, 'yes', 'TV dalam kondisi baik, terpasang dengan benar', 3),
('GR202402003', 4, '2024-02-29', 100, 'yes', 'Flashdisk diterima lengkap 100 unit', 3),
('GR202402004', 3, '2024-03-04', 18, 'partial', 'Meja lengkap 20 unit, kursi baru 15 unit dari 20', 3);

-- =====================================================
-- 24. INSERT DATA INVOICES
-- =====================================================

INSERT INTO invoices (invoice_number, po_id, gr_id, vendor_id, amount, invoice_file, status) VALUES
('INV202402001', 1, 1, 3, 175000000, 'inv_po001.pdf', 'paid'),
('INV202402002', 2, 2, 7, 42500000, 'inv_po002.pdf', 'paid'),
('INV202402003', 4, 3, 1, 17500000, 'inv_po004.pdf', 'matched'),
('INV202402004', 3, 4, 6, 88000000, 'inv_po003.pdf', 'pending'),
('INV202402005', 5, NULL, 4, 31000000, 'inv_po005.pdf', 'pending');

-- =====================================================
-- 25. INSERT DATA CONTRACTS
-- =====================================================

INSERT INTO contracts (contract_number, vendor_id, title, contract_value, start_date, end_date, contract_file, reminder_sent) VALUES
('CTR20240001', 3, 'Kontrak Pengadaan Laptop & PC', 350000000, '2024-01-01', '2024-12-31', 'ctr_001.pdf', 0),
('CTR20240002', 7, 'Kontrak Pengadaan TV & AC', 250000000, '2024-01-15', '2024-12-15', 'ctr_002.pdf', 0),
('CTR20240003', 1, 'Kontrak Pengadaan ATK & Printer', 150000000, '2024-02-01', '2024-12-31', 'ctr_003.pdf', 0),
('CTR20240004', 6, 'Kontrak Pengadaan Furniture', 200000000, '2024-02-15', '2024-11-15', 'ctr_004.pdf', 0),
('CTR20240005', 4, 'Kontrak Pengadaan Material Bangunan', 300000000, '2024-01-10', '2024-06-30', 'ctr_005.pdf', 1);

-- =====================================================
-- 26. INSERT DATA APPROVAL RULES
-- =====================================================

INSERT INTO approval_rules (module_type, min_amount, max_amount, approver_role_id, approval_level) VALUES
('PR', 0, 10000000, 2, 1),
('PR', 10000001, 100000000, 2, 1),
('PR', 100000001, 999999999999, 1, 2);

-- =====================================================
-- 27. INSERT DATA AUDIT LOGS
-- =====================================================

INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address) VALUES
(1, 'login', 'users', 1, '192.168.1.100'),
(4, 'create_pr', 'purchase_requisitions', 1, '192.168.1.101'),
(2, 'approve_pr', 'purchase_requisitions', 1, '192.168.1.102'),
(1, 'approve_pr', 'purchase_requisitions', 1, '192.168.1.103'),
(3, 'create_po', 'purchase_orders', 1, '192.168.1.104'),
(3, 'create_gr', 'goods_receipts', 1, '192.168.1.105'),
(5, 'pay_invoice', 'invoices', 1, '192.168.1.106'),
(4, 'create_pr', 'purchase_requisitions', 10, '192.168.1.107'),
(3, 'create_po', 'purchase_orders', 4, '192.168.1.108'),
(3, 'create_gr', 'goods_receipts', 3, '192.168.1.109');

-- =====================================================
-- 28. CREATE VIEWS
-- =====================================================

CREATE VIEW v_pr_approval_status AS
SELECT 
    pr.id,
    pr.pr_number,
    pr.department,
    pr.estimated_budget,
    pr.status as pr_status,
    COUNT(a.id) as total_approvals,
    SUM(CASE WHEN a.status = 'approved' THEN 1 ELSE 0 END) as approved_count,
    SUM(CASE WHEN a.status = 'pending' THEN 1 ELSE 0 END) as pending_count
FROM purchase_requisitions pr
LEFT JOIN approvals a ON pr.id = a.record_id AND a.module_type = 'PR'
GROUP BY pr.id;

CREATE VIEW v_vendor_performance AS
SELECT 
    v.id,
    v.company_name,
    v.kpi_score,
    COUNT(DISTINCT po.id) as total_po,
    COUNT(DISTINCT gr.id) as total_gr,
    SUM(CASE WHEN gr.condition_good = 'yes' THEN 1 ELSE 0 END) as good_gr,
    COUNT(DISTINCT i.id) as total_invoices,
    COALESCE(SUM(i.amount), 0) as total_spend
FROM vendors v
LEFT JOIN purchase_orders po ON v.id = po.vendor_id
LEFT JOIN goods_receipts gr ON po.id = gr.po_id
LEFT JOIN invoices i ON po.id = i.po_id AND i.status = 'paid'
GROUP BY v.id;

CREATE VIEW v_monthly_spend AS
SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as invoice_count,
    SUM(amount) as total_amount
FROM invoices
WHERE status = 'paid'
GROUP BY month
ORDER BY month DESC;

-- =====================================================
-- 29. SUMMARY
-- =====================================================

SELECT '========================================' as '';
SELECT 'DATABASE E-PROCUREMENT BERHASIL DIBUAT!' as 'STATUS';
SELECT '========================================' as '';
SELECT 'SEMUA PASSWORD: 12345' as '';
SELECT '========================================' as '';
SELECT CONCAT('Users: ', COUNT(*)) as 'Total' FROM users;
SELECT CONCAT('Vendors: ', COUNT(*)) as 'Total' FROM vendors;
SELECT '========================================' as '';
SELECT 'Username: admin' as '';
SELECT 'Username: procmanager' as '';
SELECT 'Username: procstaff' as '';
SELECT 'Username: deptuser' as '';
SELECT 'Username: finance' as '';
SELECT 'Username: vita' as '';
SELECT 'Username: david' as '';
SELECT '========================================' as '';
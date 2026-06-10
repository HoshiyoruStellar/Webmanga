# 🍣 ShokuX - Restaurant Ordering System
## Panduan Presentasi & Demonstrasi

---

## 📊 FLOW SISTEM SHOKUX

### **Arsitektur Umum**
```
┌─────────────────────────────────────────────────────────────┐
│                     ShokuX Ordering System                  │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  CUSTOMER SIDE (Frontend)          ADMIN SIDE (Backend)      │
│  ─────────────────────────         ────────────────────     │
│  • Landing Page (Home)             • Login Admin             │
│  • Browse Menu (Shop)              • Dashboard               │
│  • Add to Cart                     • Order Management        │
│  • Checkout (No Login Needed)      • Update Order Status    │
│  • Optional: Customer Login        • View Customer Details  │
│  • Order Promo/History (Auth)      • Revenue Reports        │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔐 LOGIN SYSTEM - PERBEDAAN ADMIN vs CUSTOMER

### **1. ADMIN LOGIN** 
**URL**: `http://localhost:8000/backend/login`

**Requirements:**
- Email: Admin account (role = 'admin')
- Password: Admin password
- Status: Must be active (status = 1)

**Flow:**
```
Admin Login Page
    ↓
Input email + password
    ↓
Validate: role === 'admin' ?
    ├─ NO → ❌ "Akses ditolak. Hanya admin yang bisa login di sini."
    └─ YES ↓
Validate: status === 1 (active) ?
    ├─ NO → ❌ "Akun belum diaktifkan"
    └─ YES ↓
✓ Redirect to Dashboard (backend/beranda)
```

**Redirect After Login:** `http://localhost:8000/backend/beranda`

---

### **2. CUSTOMER LOGIN** (Optional)
**URL**: `http://localhost:8000/login`

**Requirements:**
- Email: Customer account (role = 'customer' or 'user')
- Password: Customer password

**Notes:**
- ⚠️ **Customer TIDAK perlu login untuk pesan!**
- Login hanya untuk access Promo & Order History
- Checkout dapat dilakukan tanpa login (Guest Checkout)

**Flow:**
```
Home Page
    ├─ Klik "Menu" → Shop (No login needed)
    ├─ Klik "Login" → Customer Login (Optional)
    ├─ Klik "Checkout" → Bayar Sekarang (No login needed)
    └─ Klik "Promo/Order History" → Harus login
```

---

## 🎬 SKENARIO PRESENTASI LENGKAP

### **DEMO 1: Customer Journey (Guest Checkout)**
**Duration:** ~5 menit

**Steps:**
```
1. OPEN HOME PAGE
   URL: http://localhost:8000/
   → Show hero section + feature cards
   → Explain: Home = Info tentang restoran
   
2. BROWSE MENU
   Click: "📋 Menu" or button di home
   URL: http://localhost:8000/shop
   → Show product grid (Ramen, Sushi, Platters, Drinks)
   → Explain: Sidebar navigation + category filter + cart badge
   → Explain: Cart ini localStorage (persist across pages)
   
3. VIEW PRODUCT DETAIL
   Click: "Detail" button pada salah satu menu (misal: Spicy Tori Paitan)
   URL: http://localhost:8000/shop/spicy-tori-paitan
   → Show: Gambar produk, harga, deskripsi
   → Show: Available add-ons (Onsen Egg, Karage, Wakame, Gyoza)
   → Explain: Add-ons tidak dikustomisasi di sini
   → Explain: Quantity selector untuk memilih jumlah
   
4. ADD TO CART
   → Set quantity ke 2
   → Click: "🛒 Tambah ke Keranjang"
   → Show: Success notification (✓ Ditambahkan!)
   → Back to shop (click button)
   
5. ADD MORE ITEMS
   → Add 1 menu lagi (misal: Salmon Avocado Sushi)
   → Quantity 1
   → Click "Tambah ke Keranjang"
   
6. GO TO CHECKOUT
   → Click: "Bayar Sekarang" button (bottom right cart summary)
   URL: http://localhost:8000/checkout
   → Show: Struktur baru dengan ADD-ONS customization
   
7. CUSTOMIZE ADD-ONS (NEW!)
   → Untuk Spicy Tori Paitan (x2):
      - ☑ Onsen Egg → +Rp 8.000 x2
      - ☑ Karage → +Rp 15.000 x2
   → Untuk Salmon Avocado Sushi (x1):
      - ☑ Miso Soup → +Rp 12.000 x1
   → Show: Real-time calculation di sidebar
   
8. SELECT DELIVERY LOCATION
   → Show: Google Map (Leaflet)
   → Click on map: Bandung area (default already set)
   → Explain: Klik map = set lokasi pengiriman
   
9. INPUT DELIVERY INFO
   → Phone: 08123456789
   → Location: (Auto from map) "Lat: -6.9271, Lng: 107.6062"
   → Notes (optional): "Jangan pedes, extra saus"
   
10. SUBMIT ORDER
    → Click: "✓ Konfirmasi & Kirim Pesanan"
    → Show: Success message: "Pesanan #ID berhasil dikirim!"
    → Explain: Data tersimpan di database
```

---

### **DEMO 2: Admin Dashboard & Order Management**
**Duration:** ~5 menit

**Steps:**
```
1. GO TO ADMIN LOGIN
   URL: http://localhost:8000/backend/login
   
2. LOGIN AS ADMIN
   Email: admin@shokux.com
   Password: password123
   → Explain: Hanya admin bisa login di sini
   → Try: Login dengan email customer → ❌ "Akses ditolak"
   
3. ADMIN DASHBOARD
   URL: http://localhost:8000/backend/beranda
   → Show: Statistics (Total Orders, Revenue, Products)
   → Show: Recent Orders table dari DATABASE (real data)
   → Explain: Data dari transaksi customer yg baru dibuat
   
4. VIEW ORDER LIST
   Click: "Backend → Order List" (or direct link)
   URL: http://localhost:8000/backend/order
   → Show: Tabel semua pesanan
   → Show: Order #ID yang baru kita buat tadi (status: pending)
   → Show: Phone number (masked), location, total, status
   
5. VIEW ORDER DETAIL
   Click: Order yang baru tadi (#ID)
   → Show: Full details
      - WA number
      - Location lengkap
      - Rincian cart dengan add-ons yg kita customize
      - Total breakdown (Subtotal + Delivery Fee)
      - Sidebar: WA link, order count untuk customer ini
      
6. UPDATE ORDER STATUS
   → Show: Status dropdown (Pending → Confirmed → Preparing → etc)
   → Change: Pending → Confirmed
   → Click: "✓ Update Status"
   → Show: Success message + status updated di table
   
7. SHOW API ENDPOINTS
   → Bonus: Show API versioning
   → GET /api/v1/orders (basic)
   → GET /api/v2/orders (advanced with filters)
```

---

## 💾 DATABASE VERIFICATION

**Show**: Orders table struktur
```sql
SELECT * FROM orders WHERE id = {latest_order_id};

Columns:
- id: Order ID (auto increment)
- phone: Customer WA number
- location: Delivery address
- notes: Special requests
- cart: JSON data (items + addons)
- total: Total price (Rp)
- status: Order status (pending/confirmed/...)
- created_at: Order timestamp
- updated_at: Last update timestamp
```

---

## 🎯 KEY POINTS UNTUK HIGHLIGHT SAAT PRESENTASI

### **1. LOGIN DIFFERENTIATION**
- ✅ Admin login punya role checking (role = 'admin')
- ✅ Admin login punya status checking (must be active)
- ✅ Customer login opsional (guest checkout support)
- ✅ Tidak bisa login as admin dengan customer account (dan sebaliknya)

### **2. CHECKOUT EXPERIENCE**
- ✅ Guest bisa checkout tanpa login
- ✅ Customization add-ons dilakukan di checkout (not in detail)
- ✅ Google Map integration untuk lokasi
- ✅ Real-time total calculation

### **3. DATA PERSISTENCE**
- ✅ Order data saved to database
- ✅ Admin bisa lihat semua transaksi
- ✅ Status dapat di-update oleh admin
- ✅ Customer details (WA, location) tersimpan

### **4. ARCHITECTURE**
- ✅ Route versioning (v1, v2 API)
- ✅ Clear separation: Frontend (user) vs Backend (admin)
- ✅ Middleware protection (auth + role checking)
- ✅ RESTful API endpoints

---

## 📝 TEST DATA UNTUK DEMO

### **Admin Account** (for backend login)
```
Email: admin@shokux.com
Password: password123
Role: admin
Status: 1 (active)
```

### **Customer Account** (optional frontend login)
```
Email: customer@shokux.com
Password: password123
Role: customer
Status: 1 (active)
```

### **Sample Products** (already in system)
1. Spicy Tori Paitan - Rp 89,000
2. Salmon Avocado Sushi - Rp 72,000
3. Miso Shoyu Ramen - Rp 82,000
4. (+ 5 more items)

---

## ✅ CHECKLIST SEBELUM PRESENTASI

- [ ] Database sudah running (MySQL aktif)
- [ ] Laravel server running (`php artisan serve`)
- [ ] Test login admin (verify role checking works)
- [ ] Test guest checkout flow
- [ ] Verify order appears in admin dashboard
- [ ] Test order status update
- [ ] Check API endpoints (optional bonus)
- [ ] Prepare test phone number (misal: 08123456789)
- [ ] Internet connection untuk map (Leaflet CDN)

---

## 🔗 QUICK LINKS

| Feature | URL |
|---------|-----|
| Home | http://localhost:8000/ |
| Menu | http://localhost:8000/shop |
| Checkout | http://localhost:8000/checkout |
| Customer Login | http://localhost:8000/login |
| Admin Login | http://localhost:8000/backend/login |
| Admin Dashboard | http://localhost:8000/backend/beranda |
| Order List | http://localhost:8000/backend/order |
| API v1 | http://localhost:8000/api/v1/orders |
| API v2 | http://localhost:8000/api/v2/orders |

---

## 🎤 PRESENTATION TIPS

1. **Mulai dari Home Page** - Jelaskan value proposition
2. **Flow Natural** - Home → Menu → Detail → Checkout → Success
3. **Highlight Innovation** - Add-ons di checkout, guest checkout, map
4. **Show Data Persistence** - Order terlihat di admin dashboard
5. **Explain Role Differentiation** - Admin vs Customer (security feature)
6. **Demo API (bonus)** - Show modern architecture dengan API versioning

---

**Total Demo Time: ~10-15 menit (comfortable pace)**

Selamat presentasi! 🚀

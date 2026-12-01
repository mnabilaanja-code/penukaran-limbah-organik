# Entity Relationship Diagram (ERD) & Skema Database

## 1. Visualisasi Relasi (Mermaid ERD)

```mermaid
erDiagram
    USERS ||--o{ WASTE_SUBMISSIONS : "mengajukan"
    USERS ||--o{ WASTE_SUBMISSIONS : "memverifikasi (admin)"
    USERS ||--o{ POINT_REDEMPTIONS : "menukar poin"
    USERS ||--o{ POINT_REDEMPTIONS : "memproses (admin)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, peserta"
        string phone
        integer total_points "default: 0"
        timestamps created_at_updated_at
    }

    WASTE_SUBMISSIONS {
        bigint id PK
        bigint user_id FK "ID Peserta"
        bigint verified_by FK "ID Admin (nullable)"
        enum category "botol, kaleng"
        integer quantity "Jumlah botol (pcs)"
        integer weight_grams "Berat kaleng (gram)"
        enum grade "A, B, C, D (nullable saat pending)"
        integer points_earned "default: 0"
        enum status "pending, approved, rejected"
        text notes "Catatan admin/peserta"
        timestamps created_at_updated_at
    }

    POINT_REDEMPTIONS {
        bigint id PK
        bigint user_id FK "ID Peserta"
        bigint processed_by FK "ID Admin (nullable)"
        integer points_used
        integer amount_idr "Nominal Rupiah"
        string payment_method "Tunai, DANA, Transfer, dll"
        string account_info "Nomor rekening/HP"
        enum status "pending, completed, rejected"
        timestamps created_at_updated_at
    }
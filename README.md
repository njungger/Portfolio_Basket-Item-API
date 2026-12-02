# Dokumentasi API: backend-test2 (Basket & Item)

Kumpulan request untuk menguji backend keranjang belanja: **basket (keranjang)** beserta **item (barang)** di dalamnya, termasuk proses checkout.

## Informasi Umum

- **Base URL:** `http://localhost:8000/api`
    
- **Header wajib:** `Accept: application/json`
    
- **Autentikasi:** Bearer Token (`Authorization: Bearer` ). Folder ini tidak memiliki request register/login, jadi token diambil dari folder lain yang berisi endpoint `/login`.
    
- **Format body:** JSON
    

## 1\. Basket

| Request | Method | Endpoint | Keterangan |
| --- | --- | --- | --- |
| basket-store | POST | `/baskets` | Membuat basket baru. Body: `{"title": "belanja"}` |
| basket-index | GET | `/baskets` | Daftar basket |
| basket-show{id} | GET | `/baskets/{id}` | Detail satu basket |
| basket-update{id} | PUT | `/baskets/{id}` | Mengubah basket. Body: `{"title": "baca (update)"}` |
| basket-checkout{id} | POST | `/baskets/{id}/checkout` | Checkout basket, tanpa body |
| basket-delete{id} | DELETE | `/baskets/{id}` | Menghapus basket |

## 2\. Item

| Request | Method | Endpoint | Keterangan |
| --- | --- | --- | --- |
| item-store | POST | `/baskets/{basketId}/items` | Menambah item ke basket. Body: `{"name": "sabun z", "price": 4000}` |
| item-index | GET | `/baskets/{basketId}/items` | Daftar item dalam basket |
| item-show{id} | GET | `/items/{id}` | Detail satu item |
| item-update{id} | PUT | `/items/{id}` | Mengubah item (field `name`, `price`) |
| item-delete{id} | DELETE | `/items/{id}` | Menghapus item |

## Alur Penggunaan yang Disarankan

1. Login (dari folder lain) dan simpan token.
    
2. `basket-store`, lalu `item-store` untuk mengisi basket.
    
3. `basket-index`, `basket-show{id}`, `item-index`, `item-show{id}` untuk melihat data.
    
4. `basket-update{id}`, `item-update{id}` untuk mengubah data.
    
5. `basket-checkout{id}` untuk checkout.
    
6. `item-delete{id}`, `basket-delete{id}` untuk menghapus data.

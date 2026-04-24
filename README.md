# Student Manager Plugin

Plugin WordPress quản lý sinh viên.

## Chức năng

- Tạo Custom Post Type: Sinh viên.
- Hỗ trợ title để nhập họ tên sinh viên.
- Hỗ trợ editor để nhập tiểu sử hoặc ghi chú.
- Thêm Meta Box gồm:
  - MSSV
  - Lớp/Chuyên ngành
  - Ngày sinh
- Lưu dữ liệu an toàn bằng Nonce và sanitize dữ liệu.
- Tạo shortcode `[danh_sach_sinh_vien]` để hiển thị danh sách sinh viên ở frontend.

## Cấu trúc thư mục

```text
student-manager/
├── student-manager.php
├── includes/
│   ├── class-student-cpt.php
│   ├── class-student-metabox.php
│   └── class-student-shortcode.php
├── assets/
│   └── student-manager.css
└── README.md
```

## Cách cài đặt

1. Nén thư mục `student-manager` thành file `.zip`.
2. Vào WordPress Admin.
3. Chọn Plugins > Add New > Upload Plugin.
4. Upload file `student-manager.zip`.
5. Bấm Install Now.
6. Bấm Activate Plugin.

## Cách sử dụng

1. Sau khi kích hoạt plugin, menu **Sinh viên** sẽ xuất hiện trong WordPress Admin.
2. Vào **Sinh viên > Thêm mới**.
3. Nhập:
   - Tiêu đề: Họ tên sinh viên.
   - Nội dung: Tiểu sử/Ghi chú.
   - MSSV.
   - Lớp/Chuyên ngành.
   - Ngày sinh.
4. Bấm **Đăng**.
5. Tạo một Page mới.
6. Chèn shortcode:

```text
[danh_sach_sinh_vien]
```

7. Xem Page ở frontend để thấy bảng danh sách sinh viên.

## Ảnh chụp kết quả

```md
![Menu Sinh viên](screenshots/admin-menu.png)
![Form nhập sinh viên](screenshots/student-form.png)
![Danh sách sinh viên](screenshots/frontend-table.png)
![Thông tin chi tiết sinh viên](screenshots/student-detail.png)
```

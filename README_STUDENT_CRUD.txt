STUDENT CRUD (Laravel) - เพิ่ม / แสดง / แก้ไข / ลบ
==================================================

วิธีใช้
1) แตกไฟล์ zip นี้ "ทับ" ในโฟลเดอร์โปรเจกต์ Laravel ของคุณ (โฟลเดอร์ที่มี artisan)
   - ไฟล์ routes/web.php และ app/Providers/AppServiceProvider.php จะถูกเขียนทับ
     (ถ้าคุณเคยแก้สองไฟล์นี้ ให้ Merge เองแทน)

2) ตั้งค่าฐานข้อมูลในไฟล์ .env  (ตัวอย่าง MySQL / XAMPP)
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=student_db
     DB_USERNAME=root
     DB_PASSWORD=
   แล้วสร้างฐานข้อมูลว่างชื่อ student_db (ผ่าน phpMyAdmin)

   หรือใช้ SQLite (ไม่ต้องลง MySQL):
     DB_CONNECTION=sqlite
     (ลบบรรทัด DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD ออก)
     แล้วสร้างไฟล์ว่าง database/database.sqlite

3) รันคำสั่งในโฟลเดอร์โปรเจกต์
     php artisan migrate
     php artisan serve

4) เปิดเบราว์เซอร์ http://127.0.0.1:8000  (จะเข้าหน้า /students ให้อัตโนมัติ)

ไฟล์ที่เพิ่ม
  app/Models/Student.php
  app/Http/Controllers/StudentController.php
  database/migrations/2026_12_02_000000_create_students_table.php
  resources/views/students/{layout,index,form,create,edit}.blade.php
  routes/web.php
  app/Providers/AppServiceProvider.php

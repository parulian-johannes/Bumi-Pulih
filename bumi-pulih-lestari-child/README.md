# Bumi Pulih Lestari Child Theme

Tema child untuk Hello Elementor yang menampilkan website satu halaman untuk Bumi Pulih Lestari.

## Fitur utama

- Sticky navbar transparan/solid saat scroll
- Hero section dengan video atau gambar latar
- About, Expertise, Projects, Why Choose Us, Insights, Clients, Contact, Footer
- Filter project tanpa reload
- Form kontak yang mengirim email ke alamat bisnis hosting
- Tombol WhatsApp global dan CTA cepat
- Custom post type untuk `Project` dan `Insight`

## Cara pakai

1. Upload folder `bumi-pulih-lestari-child` ke `wp-content/themes/`.
2. Pastikan theme induk `Hello Elementor` sudah terpasang.
3. Aktifkan tema child ini dari dashboard WordPress.
4. Isi menu `Primary` dan `Footer` di Appearance > Menus.
5. Isi data di Appearance > Customize:
   - Nama perusahaan
   - Email kontak bisnis
   - Nomor WhatsApp
   - Alamat kantor
   - Google Maps embed URL
   - URL hero image/video
   - Link sosial media

## Form kontak dan email bisnis

Form kontak memakai `wp_mail()` dan mengirim email ke alamat dari Customizer. Untuk deliverability yang stabil di hosting bisnis, sebaiknya aktifkan SMTP plugin seperti WP Mail SMTP dan pastikan SPF/DKIM domain sudah benar.

## Konten CMS

- Tambahkan proyek melalui menu `Projects`
- Tambahkan artikel/insight melalui menu `Insights`
- Setiap item bisa diberi featured image, excerpt, dan isi lengkap
- Homepage sudah membawa sample content fallback untuk proyek, insight, dan logo partner saat CMS masih kosong.

## Catatan Elementor

Tema ini sudah bisa dipakai langsung. Jika ingin section tertentu diedit lewat Elementor Pro, buat halaman biasa dan gunakan template dari theme builder untuk mengganti area tertentu sesuai kebutuhan.

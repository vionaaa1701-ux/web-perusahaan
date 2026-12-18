-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_perusahaan
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `pesan_kontak`
--

DROP TABLE IF EXISTS `pesan_kontak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pesan_kontak` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `keperluan` varchar(80) NOT NULL,
  `pesan` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesan_kontak`
--

LOCK TABLES `pesan_kontak` WRITE;
/*!40000 ALTER TABLE `pesan_kontak` DISABLE KEYS */;
INSERT INTO `pesan_kontak` VALUES (1,'Zaky Pratama','zaky@gmail.com','081234567890','Kerjasama','Tertarik diskusi layanan perusahaan.','2026-12-08 06:43:37'),(3,'Budi Santoso','budi@gmail.com','081298765432','Penawaran',NULL,'2026-12-10 02:31:16'),(4,'Budi Santoso','budi.santoso@gmail.com','081298765432','Penawaran','Mohon kirimkan proposal dan daftar harga layanan.','2026-12-10 02:35:00'),(5,'Siti Rahmawati','siti.rahma@yahoo.com','085611223344','Kerjasama','Tertarik menjalin kemitraan distribusi produk.','2026-12-10 02:40:00'),(6,'Andi Wijaya','andi.wijaya@gmail.com','081355667788','Konsultasi','Ingin diskusi kebutuhan sistem informasi perusahaan.','2026-12-10 02:45:00'),(7,'Dewi Lestari','dewi.lestari@outlook.com','087899001122','Dukungan Teknis','Butuh bantuan pengecekan akses akun portal.','2026-12-10 02:50:00'),(8,'Rizky Hidayat','rizky.hidayat@gmail.com','082144332211','Penawaran','Menanyakan jadwal presentasi layanan untuk tim kami.','2026-12-10 02:55:00'),(9,'Nadia Putri','nadia.putri@gmail.com','089677889900','Kerjasama','Ingin mengajukan kerja sama event tahun depan.','2026-12-10 03:00:00'),(10,'Fajar Nugroho','fajar.nugroho@gmail.com','081922334455','Konsultasi','Perlu rekomendasi paket solusi untuk cabang baru.','2026-12-10 03:05:00'),(11,'Maya Anggraini','maya.anggraini@gmail.com','085766554433','Lainnya','Informasi alamat kantor pusat dan jam operasional.','2026-12-10 03:10:00'),(12,'bagas Pratama','bagas.pratama@gmail.com','081122334455','Penawaran','Mohon penawaran harga untuk pengadaan perangkat kantor.','2026-12-10 03:15:00'),(13,'Citra Amelia','citra.amelia@yahoo.com','085233445566','Kerjasama','Tertarik kerja sama penyediaan logistik antar kota.','2026-12-10 03:20:00'),(14,'Dimas Saputra','dimas.saputra@gmail.com','081344556677','Konsultasi','Butuh konsultasi terkait integrasi sistem inventaris.','2026-12-10 03:25:00'),(15,'Eka Wulandari','eka.wulandari@outlook.com','087755667788','Dukungan Teknis','Mengalami kendala login saat mengakses dashboard laporan.','2026-12-10 03:30:00'),(16,'Farhan Maulana','farhan.maulana@gmail.com','082266778899','Penawaran','Ingin meminta katalog produk terbaru beserta diskon grosir.','2026-12-10 03:35:00'),(17,'Gita Permata','gita.permata@gmail.com','089877889900','Kerjasama','Mengajukan kolaborasi program pelatihan karyawan.','2026-12-10 03:40:00'),(18,'Hendra Gunawan','hendra.gunawan@gmail.com','081588990011','Konsultasi','Ingin berdiskusi mengenai efisiensi operasional gudang.','2026-12-10 03:45:00'),(19,'Intan Maharani','intan.maharani@yahoo.com','085899001122','Lainnya','Menanyakan prosedur pengajuan faktur pajak perusahaan.','2026-12-10 03:50:00'),(20,'Joko Susilo','joko.susilo@gmail.com','081200112233','Penawaran','Membutuhkan estimasi biaya langganan layanan tahunan.','2026-12-10 03:55:00'),(21,'Karina Safitri','karina.safitri@gmail.com','085311223344','Dukungan Teknis','Mohon bantuan pembaruan data kontak PIC perusahaan.','2026-12-10 04:00:00'),(22,'Lukman Hakim','lukman.hakim@outlook.com','081622334455','Kerjasama','Tertarik menjalin kerja sama vendor resmi daerah.','2026-12-10 04:05:00'),(23,'Mega Puspita','mega.puspita@gmail.com','087833445566','Konsultasi','Ingin konsultasi kebutuhan pengelolaan data pelanggan.','2026-12-10 04:10:00'),(24,'Naufal Rahman','naufal.rahman@gmail.com','082144556677','Penawaran','Mohon kirimkan detail paket layanan untuk perusahaan menengah.','2026-12-10 04:15:00'),(25,'Olivia Kusuma','olivia.kusuma@gmail.com','089555667788','Lainnya','Ingin mengetahui jadwal kunjungan ke kantor cabang.','2026-12-10 04:20:00'),(26,'Putra Firmansyah','putra.firmansyah@gmail.com','081966778899','Dukungan Teknis','Perlu pengecekan format export laporan bulanan.','2026-12-10 04:25:00'),(27,'Qori Ramadhan','qori.ramadhan@gmail.com','081177889900','Penawaran','Mohon kirimkan rincian harga paket bulanan untuk kantor.','2026-12-10 04:30:00'),(28,'Rina Marlina','rina.marlina@yahoo.com','085288990011','Kerjasama','Tertarik menjalin kerja sama penyediaan perlengkapan acara.','2026-12-10 04:35:00'),(29,'Surya Darmawan','surya.darmawan@gmail.com','081399001122','Konsultasi','Ingin berdiskusi mengenai alur pengelolaan data perusahaan.','2026-12-10 04:40:00'),(30,'Tania Kartika','tania.kartika@outlook.com','087700112233','Dukungan Teknis','Mohon bantuan pengecekan format unduhan laporan excel.','2026-12-10 04:45:00'),(31,'Umar Faruq','umar.faruq@gmail.com','082211223344','Penawaran','Menanyakan penawaran khusus untuk pemesanan dalam jumlah besar.','2026-12-10 04:50:00'),(32,'Vina Cahyani','vina.cahyani@gmail.com','089822334455','Kerjasama','Mengajukan kerja sama promosi layanan di wilayah Jawa Timur.','2026-12-10 04:55:00'),(33,'Wahyu Setiawan','wahyu.setiawan@gmail.com','081533445566','Konsultasi','Butuh saran teknis terkait penataan struktur data.','2026-12-10 05:00:00'),(34,'Xena Melati','xena.melati@yahoo.com','085844556677','Lainnya','Menanyakan jam layanan administrasi dan kontak resmi.','2026-12-10 05:05:00'),(35,'Yusuf Habibi','yusuf.habibi@gmail.com','081255667788','Penawaran','Ingin meminta penawaran resmi untuk kebutuhan tim proyek.','2026-12-10 05:10:00'),(36,'Zahra Aulia','zahra.aulia@gmail.com','085366778899','Dukungan Teknis','Mengalami kendala saat membuka halaman cetak laporan PDF.','2026-12-10 05:15:00'),(37,'Adit Pratama','adit.pratama@outlook.com','081677889900','Kerjasama','Tertarik diskusi peluang kemitraan jangka panjang.','2026-12-10 05:20:00'),(38,'Bella Oktavia','bella.oktavia@gmail.com','087888990011','Konsultasi','Ingin konsultasi kebutuhan sistem pencatatan pesan masuk.','2026-12-10 05:25:00'),(39,'Candra Wijaya','candra.wijaya@gmail.com','082199001122','Penawaran','Mohon informasi skema pembayaran dan kontrak layanan.','2026-12-10 05:30:00'),(40,'Dina Mariana','dina.mariana@gmail.com','089500112233','Lainnya','Konfirmasi jadwal pertemuan dengan bagian operasional.','2026-12-10 05:35:00'),(41,'Edo Kurniawan','edo.kurniawan@gmail.com','081911223344','Dukungan Teknis','Perlu bantuan verifikasi data hasil pencarian di tabel.','2026-12-10 05:40:00'),(42,'Fitri Handayani','fitri.handayani@yahoo.com','085622334455','Penawaran','Meminta proposal layanan beserta estimasi waktu pengerjaan.','2026-12-10 05:45:00'),(43,'Gilang Ramadan','gilang.ramadan@gmail.com','081333445566','Kerjasama','Tertarik menjalin kerja sama pendukung kegiatan perusahaan.','2026-12-10 05:50:00'),(44,'Hana Pertiwi','hana.pertiwi@gmail.com','087744556677','Konsultasi','Ingin berdiskusi terkait kebutuhan laporan berkala.','2026-12-10 05:55:00'),(45,'Ilham Saputra','ilham.saputra@gmail.com','082255667788','Lainnya','Menanyakan prosedur pengiriman dokumen fisik ke kantor.','2026-12-10 06:00:00'),(46,'Julia Ananda','julia.ananda@outlook.com','089666778899','Dukungan Teknis','Mohon pengecekan tampilan tabel saat data berjumlah banyak.','2026-12-10 06:05:00'),(47,'Kevin Pratama','kevin.pratama@gmail.com','081111223399','Penawaran','Mohon kirimkan penawaran harga paket layanan korporat.','2026-12-10 06:10:00'),(48,'Larasati Putri','larasati.putri@yahoo.com','085222334488','Kerjasama','Tertarik menjalin kerja sama penyediaan konten digital.','2026-12-10 06:15:00'),(49,'Mario Santoso','mario.santoso@gmail.com','081333445577','Konsultasi','Ingin berdiskusi mengenai sistem rekap data pelanggan.','2026-12-10 06:20:00'),(50,'Nabila Rahma','nabila.rahma@outlook.com','087744556666','Dukungan Teknis','Mohon bantuan pengecekan hasil unduhan file laporan.','2026-12-10 06:25:00'),(51,'Oscar Wijaya','oscar.wijaya@gmail.com','082255667755','Penawaran','Menanyakan skema diskon untuk pembelian paket tahunan.','2026-12-10 06:30:00'),(52,'Petra Kusuma','petra.kusuma@gmail.com','089866778844','Kerjasama','Mengajukan kerja sama penyelenggaraan seminar bisnis.','2026-12-10 06:35:00'),(53,'Queenita Safira','queenita.safira@gmail.com','081577889933','Konsultasi','Butuh arahan teknis terkait pengembangan fitur lanjutan.','2026-12-10 06:40:00'),(54,'Rafi Akbar','rafi.akbar@yahoo.com','085888990022','Lainnya','Menanyakan alamat cabang dan jam layanan resmi.','2026-12-10 06:45:00'),(55,'Salma Azzahra','salma.azzahra@gmail.com','081299001111','Penawaran','Ingin meminta penawaran resmi untuk pengadaan sistem.','2026-12-10 06:50:00'),(56,'Tari Anggraini','tari.anggraini@gmail.com','085300112200','Dukungan Teknis','Mengalami kendala saat mencetak halaman laporan PDF.','2026-12-10 06:55:00'),(57,'Usman Hakim','usman.hakim@outlook.com','081611223388','Kerjasama','Tertarik diskusi peluang kerja sama distribusi daerah.','2026-12-10 07:00:00'),(58,'Vera Melani','vera.melani@gmail.com','087822334477','Konsultasi','Ingin konsultasi alur pengolahan data pesan kontak.','2026-12-10 07:05:00'),(59,'Wildan Pratama','wildan.pratama@gmail.com','082133445566','Penawaran','Mohon informasi harga layanan untuk tim operasional.','2026-12-10 07:10:00'),(60,'Xaviera Putri','xaviera.putri@gmail.com','089544556655','Lainnya','Konfirmasi jadwal pertemuan dengan tim perusahaan.','2026-12-10 07:15:00'),(61,'Yoga Permana','yoga.permana@gmail.com','081955667744','Dukungan Teknis','Perlu pengecekan akurasi hasil filter pencarian data.','2026-12-10 07:20:00'),(62,'Zalfa Maharani','zalfa.maharani@yahoo.com','085666778833','Penawaran','Meminta proposal layanan beserta rincian biaya proyek.','2026-12-10 07:25:00'),(63,'Aldo Saputra','aldo.saputra@gmail.com','081377889922','Kerjasama','Tertarik menjalin kerja sama pendukung acara resmi.','2026-12-10 07:30:00'),(64,'Bunga Lestari','bunga.lestari@gmail.com','087788990011','Konsultasi','Ingin berdiskusi terkait kebutuhan laporan bulanan.','2026-12-10 07:35:00'),(65,'Daffa Alfarizi','daffa.alfarizi@gmail.com','082299001100','Lainnya','Menanyakan prosedur pengiriman berkas ke kantor.','2026-12-10 07:40:00'),(66,'Elsa Oktaviani','elsa.oktaviani@outlook.com','089600112299','Dukungan Teknis','Mohon pengecekan performa tabel saat data banyak.','2026-12-10 07:45:00'),(67,'Fikri Ramadhan','fikri.ramadhan@gmail.com','081122334411','Penawaran','Mohon kirimkan daftar harga paket layanan terbaru.','2026-12-10 07:50:00'),(68,'Gina Octavia','gina.octavia@yahoo.com','085233445522','Kerjasama','Tertarik kerja sama penyediaan kebutuhan kantor.','2026-12-10 07:55:00'),(69,'Hafiz Nugraha','hafiz.nugraha@gmail.com','081344556633','Konsultasi','Butuh konsultasi terkait pengelolaan arsip data.','2026-12-10 08:00:00'),(70,'Indah Cahyani','indah.cahyani@gmail.com','087755667744','Lainnya','Menanyakan informasi kontak bagian administrasi.','2026-12-10 08:05:00'),(71,'Jefri Kurnia','jefri.kurnia@gmail.com','082266778855','Dukungan Teknis','Perlu bantuan pengecekan format ekspor data.','2026-12-10 08:10:00');
/*!40000 ALTER TABLE `pesan_kontak` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `foto_profil` varchar(255) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Perusahaan','admin@perusahaan.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','profil_1_1797302552_40ca7d40.jpg','2026-12-14 08:52:27'),(2,'User Biasa','user@perusahaan.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','user',NULL,'2026-12-14 08:52:27');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18  8:22:26

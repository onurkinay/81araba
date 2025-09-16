-- phpMyAdmin SQL Dump
-- version 4.1.8
-- http://www.phpmyadmin.net
--
-- Anamakine: localhost
-- Üretim Zamanı: 07 Mar 2014, 14:27:54
-- Sunucu sürümü: 5.5.36-cll
-- PHP Sürümü: 5.4.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Veritabanı: `arabacom_81`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin` varchar(255) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Tablo döküm verisi `admin`
--

INSERT INTO `admin` (`id`, `admin`, `sifre`) VALUES
(1, 'admin', '25f9e794323b453885f5181f1b624d0b');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `arac`
--

CREATE TABLE IF NOT EXISTS `arac` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `aracadi` varchar(255) NOT NULL,
  `fiyat` varchar(255) NOT NULL,
  `yil` varchar(255) NOT NULL,
  `vites` varchar(255) NOT NULL,
  `yakit` varchar(255) NOT NULL,
  `firma` int(11) NOT NULL,
  `il` varchar(255) NOT NULL,
  `teslim` varchar(255) NOT NULL,
  `hit` varchar(255) NOT NULL DEFAULT '0',
  `kat` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=181 ;

--
-- Tablo döküm verisi `arac`
--

INSERT INTO `arac` (`id`, `aracadi`, `fiyat`, `yil`, `vites`, `yakit`, `firma`, `il`, `teslim`, `hit`, `kat`) VALUES
(25, 'Citröen C-5', '150', '2012', 'OTOMATİK', 'DİZEL', 23, 'Batman', 'adrese', '17', 1),
(26, 'MERCEDES C180', '220', '2012', 'OTOMATİK', 'DİZEL', 23, 'Batman', 'adrese', '36', 2),
(27, 'BMW 520 D', '250', '2012', 'OTOMATİK', 'DİZEL', 23, 'Batman', 'adrese', '36', 2),
(28, 'PASSAT 1.6 TDİ DSG', '160', '2013', 'OTOMATİK', 'DİZEL', 23, 'Batman', 'adrese', '43', 1),
(29, 'KIA CEED', '140', '2013', 'OTOMATİK', 'DİZEL', 23, 'Batman', 'adrese', '40', 3),
(31, 'KIA SPORTAGE', '200', '2013', 'MANUEL', 'DİZEL', 23, 'Batman', 'adrese', '23', 3),
(32, 'PEJO 308 ', '120', '2013', 'MANUEL', 'DİZEL', 23, 'Batman', 'adrese', '63', 1),
(33, 'JETTA ', '120', '2010', 'MANUEL', 'LPG', 23, 'Batman', 'adrese', '22', 1),
(34, 'FORD FİESTA', '90', '2013', 'MANUEL', 'BENZİN', 23, 'Batman', 'adrese', '20', 1),
(35, 'FORD FOCUS', '120', '2012', 'MANUEL', 'DİZEL', 23, 'Batman', 'adrese', '19', 1),
(37, 'POLO', '100', '2012', 'MANUEL', 'BENZİN', 23, 'Batman', 'adrese', '73', 1),
(38, 'RENEULT CLİO', '80', '2012', 'MANUEL', 'DİZEL', 23, 'Batman', 'adrese', '38', 1),
(39, 'CHEVROLET AVEO', '90', '2013', 'MANUEL', 'DİZEL', 23, 'Batman', 'adrese', '38', 3),
(42, 'renault  clio symbol ', '70', '2013', 'manuel', 'benzin lpg', 27, 'Adıyaman', 'kendi', '102', 1),
(43, 'FORD FOCUS', '100', '2013', 'MANUEL', 'DİZEL', 31, 'Adana', 'adrese', '148', 1),
(68, 'Volkswagen Jetta', '180', '-', 'Düz Vites', 'Dizel', 45, 'Adana', 'adrese', '34', 1),
(69, 'Ford Fiesta', '80', '-', 'Düz Vites', 'Dizel', 45, 'Adana', 'kendi', '31', 1),
(70, 'Renault Clio', '80', '-', 'Düz Vites', 'Benzin', 45, 'Adana', 'kendi', '52', 1),
(71, 'Volkswagen Polo', '80', '-', 'Düz Vites', 'Dizel', 45, 'Adana', 'kendi', '30', 1),
(72, 'Mercedes Viano', '250', '-', 'Düz Vites', 'Dizel', 45, 'Adana', 'kendi', '29', 4),
(73, 'Renault - Symbol - 1.2', '63', '2012', 'Düz Vites', 'Benzin', 46, 'Afyon', 'kendi', '16', 1),
(74, 'Hyundai - Accent - ERA', '69', '2012', 'Düz Vites', 'Benzin', 46, 'Afyon', 'kendi', '11', 1),
(75, 'Renault - Fluence', '93', '2012', 'Düz Vites', 'Benzin', 46, 'Afyon', 'kendi', '31', 1),
(76, 'Fiat ALBEA', '82', '2012', 'Düz Vites', 'lpg', 47, 'Ağrı', 'kendi', '26', 1),
(77, 'Renault - Symbol', '80', '2012', 'Düz Vites', 'Benzin', 47, 'Ağrı', 'kendi', '22', 1),
(78, 'Renault Clio', '90', '2012', 'Otomatik', 'Benzin', 47, 'Ağrı', 'kendi', '7', 1),
(79, 'Fiat Doblo', '96', '-', 'Düz', 'Lpg', 47, 'Ağrı', 'kendi', '10', 1),
(80, 'Renault Clio 4', '100', '-', 'Düz Vites', 'Benzin', 48, 'Amasya', 'kendi', '10', 1),
(81, 'Chevrolet Aveo', '100', '-', 'Düz Vites', 'Benzin', 48, 'Amasya', 'kendi', '24', 1),
(82, 'Citroen C-Elysee', '100', '-', 'Düz Vites', 'Benzin', 48, 'Amasya', 'kendi', '24', 1),
(83, 'Peugeot 301', '100', '-', 'Düz Vites', 'Benzin', 48, 'Amasya', 'kendi', '17', 1),
(84, 'HYUNDAİ ACCENT', '60', '-', 'Düz Vites', 'Benzin', 49, 'Antalya', 'adrese', '11', 1),
(85, 'KİA CEED', '182', '-', 'Otomatik', 'Dizel', 49, 'Antalya', 'kendi', '12', 2),
(86, 'FİAT ALBEA', '60', '-', 'Düz Vites', 'Benzin', 49, 'Antalya', 'kendi', '8', 1),
(87, 'SUZUKİ SAMURAY', '190', '-', 'Düz Vites', 'Benzin', 49, 'Antalya', 'kendi', '28', 3),
(88, 'Volkswagen - Polo ', '100', '-', 'Düz', 'Benzin', 50, 'Artvin', 'kendi', '15', 1),
(89, 'Volkswagen - Golf ', '100', '-', 'Düz Vites', 'Benzin', 50, 'Artvin', 'kendi', '8', 1),
(90, 'Audi - A1', '100', '-', 'Otomatik', 'Benzin', 50, 'Artvin', 'kendi', '39', 2),
(91, 'Hyundai i20', '75', '-', '-', '-', 51, 'Aydın', 'adrese', '17', 1),
(92, 'Fiat Albea', '60', '-', '-', '-', 51, 'Aydın', 'adrese', '15', 1),
(93, 'Renault Symbol', '70', '-', '-', '-', 51, 'Aydın', 'kendi', '12', 1),
(94, 'Fiat Linea', '80', '-', '-', '-', 51, 'Aydın', 'kendi', '41', 1),
(95, 'MERCEDES C-180', '350', '-', 'Otomatik', 'Benzin', 52, 'Balıkesir', 'kendi', '10', 2),
(96, 'RENAULT YENİ CLİO', '120', '-', 'MANUEL', 'Benzin', 52, 'Balıkesir', 'kendi', '8', 1),
(97, 'VW. PASSAT 1.4 TSI', '250', '-', 'MANUEL', 'Benzin', 52, 'Balıkesir', 'adrese', '25', 2),
(98, 'MERCEDES-BENZ A 180', '250', '-', 'Otomatik', 'Benzin', 52, 'Balıkesir', 'adrese', '9', 2),
(99, 'Yeni Clio Sport', '120', '-', 'MANUEL', 'Benzin', 52, 'Balıkesir', 'adrese', '29', 1),
(100, 'KİA RİO', '120', '2012', 'MANUEL', 'Benzin', 53, 'Bilecik', 'kendi', '28', 1),
(101, 'SEAT IBİZA', '120', '2012', 'MANUEL', 'Benzin', 53, 'Bilecik', 'kendi', '33', 1),
(102, 'PEUGEOT 207', '120', '2012', 'MANUEL', 'Dizel', 53, 'Bilecik', 'adrese', '22', 1),
(103, 'Renault Symbol', '120', '-', 'MANUEL', 'Dizel', 54, 'Burdur', 'kendi', '9', 1),
(104, 'Hyundai Accent', '90', '-', 'MANUEL', 'Benzin', 54, 'Burdur', 'kendi', '30', 1),
(105, 'Fiat Linea', '120', '-', 'MANUEL', 'Dizel', 54, 'Burdur', 'adrese', '11', 1),
(106, 'Peugeot 301', '120', '-', 'MANUEL', 'Dizel', 54, 'Burdur', 'adrese', '27', 1),
(107, 'porsche panamera ', '1000', '2014', 'Otomatik', 'Dizel', 55, 'Bursa', 'adrese', '31', 2),
(108, 'porsche cayenne ', '550', '2014', 'Otomatik', 'Dizel', 55, 'Bursa', 'adrese', '8', 2),
(109, 'Audi A6 2.0 TDI', '350', '2014', 'Otomatik', 'Dizel', 55, 'Bursa', 'adrese', '9', 2),
(110, 'Mercedes E 250 Coupe', '350', '2014', 'Otomatik', 'Dizel', 55, 'Bursa', 'adrese', '23', 2),
(111, 'Renault Clio Symbol', '100', '2013', 'MANUEL', '-', 57, 'Çankırı', 'kendi', '25', 1),
(112, 'Fiat Albea', '80', '2007', 'MANUEL', '-', 57, 'Çankırı', 'kendi', '11', 1),
(113, 'Fiat Albea', '80', '2006', 'MANUEL', '-', 57, 'Çankırı', 'adrese', '10', 1),
(114, 'Renault Clio Symbol', '90', '2012', 'MANUEL', '-', 57, 'Çankırı', 'adrese', '9', 1),
(115, 'FIAT -PUNTO', '100', '-', 'MANUEL', 'Dizel', 58, 'Çorum', 'adrese', '33', 1),
(116, 'RENAULT SYMBOL-1.2', '100', '-', 'düz', 'Benzin', 58, 'Çorum', 'kendi', '32', 1),
(117, 'FİAT BRAVO-1.4', '120', '-', 'MANUEL', 'Benzin', 58, 'Çorum', 'adrese', '14', 1),
(118, 'HYUNDAİ-İ.20 AT', '120', '-', 'düz', 'Benzin', 58, 'Çorum', 'adrese', '28', 1),
(119, 'Ford Focus 1,6 TDCİ', '140', '-', 'MANUEL', 'Dizel', 59, 'Denizli', 'adrese', '25', 1),
(120, 'Peugeot 207 1.4 Hdi', '120', '-', '-', '-', 59, 'Denizli', 'adrese', '23', 1),
(121, 'Fiat Linea 1,3 Multijet', '120', '-', 'düz', '-', 59, 'Denizli', 'adrese', '15', 1),
(122, 'Mercedes C 180', '200', '-', '-', '-', 59, 'Denizli', 'adrese', '41', 2),
(124, 'Renault  Symbol ', '66', '-', 'Düz Vitez', 'Benzin', 61, 'Düzce', 'kendi', '10', 1),
(125, 'Hyundai Accent Era', '69', '-', 'Otomatik Vites', 'Benzin', 61, 'Düzce', 'kendi', '10', 1),
(126, 'Fiat Linea ', '100', '-', 'Düz Vitez', 'Dizel', 61, 'Düzce', 'kendi', '10', 1),
(127, 'Citroen Nemo', '90', '2012', 'Düz Vitez', 'Benzin', 62, 'Osmaniye', 'kendi', '7', 1),
(128, 'Fiat Linea ', '90', '-', 'Düz Vitez', 'Dizel', 62, 'Osmaniye', 'kendi', '6', 1),
(129, 'Volkswagen Jetta ', '120', '-', 'Düz Vitez', 'Benzin', 62, 'Osmaniye', 'adrese', '4', 1),
(130, 'Renault  Clio', '80', '-', 'Düz Vitez', 'Benzin', 62, 'Osmaniye', 'kendi', '23', 1),
(131, 'Dacia Lodgy ', '100', '2013', 'MANUEL', 'Dizel', 64, 'Aksaray', 'adrese', '7', 1),
(132, 'Fiat Yeni Linea', '90', '2012', 'düz', 'Dizel', 64, 'Aksaray', 'adrese', '22', 1),
(133, 'Ford Focus', '90', '2011', 'düz', 'Lpg-Benzin', 64, 'Aksaray', 'adrese', '5', 1),
(134, 'Renault Yeni Symbol', '80', '2013', 'düz', 'Benzin', 64, 'Aksaray', 'adrese', '20', 1),
(135, 'Renault Symbol', '80', '2012', 'MANUEL', 'Benzin', 65, 'Diyarbakır', 'adrese', '9', 1),
(136, 'Hyundai Accent Era', '80', '2012', 'MANUEL', 'Benzin', 65, 'Diyarbakır', 'adrese', '22', 1),
(137, 'Hyundai Getz', '80', '2011', 'MANUEL', 'Benzin', 65, 'Diyarbakır', 'adrese', '8', 1),
(138, 'Ford Fiesta', '80', '2011', 'MANUEL', 'Benzin', 65, 'Diyarbakır', 'adrese', '9', 1),
(139, 'Chevrolet Aveo', '90', '2012', 'MANUEL', 'Benzin', 65, 'Diyarbakır', 'adrese', '22', 1),
(142, 'Fiat Punto', '60', '-', 'Otomatik', 'Dizel', 66, 'Elazığ', 'adrese', '9', 1),
(143, 'Renault Megane', '90', '-', 'Otomatik', 'Dizel', 66, 'Elazığ', 'adrese', '22', 1),
(144, 'Toyota Coralla', '140', '-', 'Otomatik', 'Dizel', 66, 'Elazığ', 'adrese', '9', 1),
(145, 'opel 2006', '100', '-', 'MANUEL', 'Benzin', 66, 'Elazığ', 'adrese', '9', 1),
(146, 'Hyundai Elentra GLS', '130', '-', 'Otomatik', 'Benzin', 67, 'Erzincan', 'adrese', '4', 1),
(147, 'Hyundai i20', '100', '-', 'MANUEL', 'Benzin', 67, 'Erzincan', 'adrese', '18', 1),
(148, 'Hyundai i30', '100', '-', 'MANUEL', 'Benzin', 67, 'Erzincan', 'adrese', '26', 1),
(149, 'Hyundai Accent Blue', '100', '-', 'MANUEL', 'Benzin', 67, 'Erzincan', 'adrese', '17', 1),
(150, 'Hyundai Tucson', '125', '-', 'MANUEL', 'Dizel', 67, 'Erzincan', 'adrese', '5', 3),
(152, 'Fiat Albea', '80', '-', 'MANUEL', 'Dizel', 68, 'Eskişehir', 'adrese', '6', 1),
(153, 'Renault Fluence', '0', '-', '-', '-', 69, 'Gaziantep', 'adrese', '8', 1),
(154, 'Renault Megane Hb', '0', '-', '-', '-', 69, 'Gaziantep', 'adrese', '4', 1),
(155, 'RENAULT SYMBOL', '0', '-', '-', '-', 69, 'Gaziantep', 'adrese', '25', 1),
(156, 'Renault Duster', '0', '-', '-', '-', 69, 'Gaziantep', 'adrese', '24', 1),
(157, 'FİAT LİNEA 1.3 MULTİJET', '90', '-', '-', '-', 70, 'Giresun', 'adrese', '7', 1),
(158, 'RENAULT MEGANE 1.5', '100', '-', '-', '-', 70, 'Giresun', 'adrese', '5', 1),
(159, 'RENAULT CLİO SYMBOL', '90', '-', '-', '-', 70, 'Giresun', 'adrese', '5', 1),
(160, 'FİAT ALBEA 1.3', '85', '-', '-', '-', 70, 'Giresun', 'adrese', '19', 1),
(161, 'HYUNDAI ACCENT ERA', '80', '-', 'düz', 'Benzin', 71, 'Gümüşhane', 'adrese', '29', 1),
(162, 'FORD FİESTA DCİ', '90', '-', 'MANUEL', 'Dizel', 71, 'Gümüşhane', 'adrese', '8', 1),
(163, 'HYUNDAİ İ20 TROY', '90', '-', '-', '-', 71, 'Gümüşhane', 'adrese', '8', 1),
(164, 'FIAT ALBEA', '70', '-', '-', '-', 71, 'Gümüşhane', 'adrese', '7', 1),
(165, 'KIA RIO 2011', '80', '2011', '-', '-', 72, 'Isparta', 'adrese', '7', 1),
(166, 'FORD FOCUS DİZEL 2007', '100', '-', '-', '-', 72, 'Isparta', 'adrese', '8', 1),
(167, 'RENAULT MEGANE TÜPLÜ', '100', '-', '-', '-', 72, 'Isparta', 'adrese', '7', 1),
(168, 'HYUNDAI ERA TÜPLÜ 2008', '100', '-', '-', '-', 72, 'Isparta', 'adrese', '22', 1),
(169, 'HYUNDAI ERA 2008', '80', '-', '-', 'Benzin', 72, 'Isparta', 'adrese', '7', 1),
(170, 'Honda Cıvıc Elegance ', '120', '-', 'Triptonik Vites', '-', 73, 'istanbul(Asya)', 'adrese', '32', 1),
(171, 'Hyundaı Accent Era', '90', '-', '-', '-', 73, 'istanbul(Asya)', 'adrese', '32', 1),
(172, 'Mercedes C 180', '280', '-', '-', '-', 73, 'istanbul(Asya)', 'adrese', '13', 2),
(173, 'Kia Ceed Motion', '120', '-', 'Otomatik', 'Dizel', 73, 'istanbul(Asya)', 'adrese', '16', 1),
(174, 'DACIA SANDERO', '75', '2012', '-', '-', 74, 'Karabük', 'adrese', '20', 1),
(175, 'Hyundai Getz 2005', '70', '-', '-', '-', 74, 'Karabük', 'adrese', '15', 1),
(176, ' 2007 ford mondeo', '90', '-', '-', '-', 74, 'Karabük', 'adrese', '33', 1),
(177, '2010 chevrolet lacetti', '55', '-', '-', '-', 74, 'Karabük', 'adrese', '30', 1),
(178, 'Ford focus dizel 2013', '80', '2013', 'manuel', 'dizel', 30, 'Ankara', 'adrese', '37', 1),
(179, 'hyundai blue', '85', '2013', 'otomatik', 'dizel', 30, 'Ankara', 'adrese', '47', 1),
(180, 'fiat linea', '70', '2013', 'manuel', 'dizel', 30, 'Ankara', 'adrese', '24', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ayar`
--

CREATE TABLE IF NOT EXISTS `ayar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `desc` varchar(255) NOT NULL,
  `keywords` text NOT NULL,
  `anasayfa_yazi` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Tablo döküm verisi `ayar`
--

INSERT INTO `ayar` (`id`, `title`, `desc`, `keywords`, `anasayfa_yazi`) VALUES
(1, '81Araba Araç Oto Kiralama', '81araba.com Tüm türkiyede araç kiralama hizmeti sağlayan bir hizmettir.', 'araba kiralama, araç kiralama, oto kiralama, otomobil kiralama', '81araba.com');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `firma`
--

CREATE TABLE IF NOT EXISTS `firma` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kullanici_adi` varchar(255) NOT NULL,
  `adsoyad` varchar(255) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `firma_adi` varchar(255) NOT NULL,
  `adresi` text NOT NULL,
  `tel` varchar(255) NOT NULL,
  `gsm` varchar(255) NOT NULL,
  `il` varchar(255) NOT NULL,
  `onay` int(11) NOT NULL,
  `kod` varchar(255) NOT NULL,
  `smsonay` int(11) NOT NULL,
  `tarih` varchar(255) NOT NULL,
  `sms` int(11) NOT NULL,
  `smstarih` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=76 ;

--
-- Tablo döküm verisi `firma`
--

INSERT INTO `firma` (`id`, `kullanici_adi`, `adsoyad`, `sifre`, `firma_adi`, `adresi`, `tel`, `gsm`, `il`, `onay`, `kod`, `smsonay`, `tarih`, `sms`, `smstarih`) VALUES
(23, 'halitoğuz', '', '2fd060453409666d1e37dd24d672f8ed', 'park rent a car', 'd.bakır cad bahçıvan et lokantası yanı no:310 batman merkez', '0543 633 35 98', '5436333598', 'Batman', 1, '0e090c6f2c3f3b64efa228b0223f74ff', 1, '27-02-2015', 1, ''),
(27, 'çınar', '', 'd409d251f7c40bb37f36a37e5ffe416f', 'çınar rent acar', 'atatürk bul müze karşısı no.272', '04162141220', '', 'Adıyaman', 1, 'f0eaa1a3d280d0e1d77d2b41a84f6ef6', 1, '27-02-2015', 0, ''),
(28, 'ÇeçenRentacar', 'Caner ÇEÇEN', '4badaee57fed5610012a296273158f5f', 'Ağrı Çeçen Rent A Car', 'Kağızman Caddesi Bülbül Sok No: 58 AĞRI', '05320608081', '', 'Ağrı', 1, 'd0021582b1b4bce51bf3a07ac7dde4f4', 1, '27-02-2015', 0, ''),
(30, 'aysatur', 'şafak özgür', '997939b869e33c66c6e45ba24cd97aad', 'Diamond oto kiralama', '2468 sok. no:8/1 şaşmaz-Ankara', '03124430118', '5544972397', 'Ankara', 1, '6daeb156592e9b9dde818d5ef2dc906a', 1, '27-02-2015', 0, ''),
(31, 'MEHMET', 'DURAN', '81535df6dc8b1cd0c7f8652e8635ccd9', 'hedefotokiralama', 'emek mah barış blv 29/A havaalanı yolu SEYHAN / ADANA', '03224590123', '', '﻿Adana', 1, '73a6bcdbf79131d59bb2cf854d671cc4', 1, '27-02-2015', 0, ''),
(32, 'onur', 'Onur Kına', 'd4e7a887c652f58057b0607b251ad746', 'TeknoOnursasa', 'adresmnm', '02123333333', '5432520089', 'istanbul(Asya)', 1, '55596', 1, '27-02-2015', 1, '2014-04-04'),
(42, 'altın6969', 'ATİLLA ÖZALTUN', '487abba01312dd9b51c503f3697aa08c', 'ALTIN OTO KİRALAMA', 'MAHFESIĞMAZ MAH. T. ÖZAL BULV. MÜZEYYEN ÖZALTIN APT. NO:127/A ÇUKUROVA/ADANA', '03222333357', '5053046969', '﻿Adana', 1, '66001', 1, '03-03-2015', 0, ''),
(45, 'hesap1', 'burak karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Adana Oto Kiralama', 'adres kısmı yok', '05325880805-3224590123', '', '﻿Adana', 1, '79050', 1, '03-03-2015', 0, ''),
(46, 'hesap3', 'burak karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Otorento Rent A Car', '-', '4443009', '1111111111', 'Afyon', 1, '30872', 1, '03-03-2015', 0, ''),
(47, 'hesap4', 'burak karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Beyaz Rent A Car', '-', '5326832646', '1111111111', 'Ağrı', 1, '89680', 1, '03-03-2015', 0, ''),
(48, 'hesap5', 'burak karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Yt Group Rent A Car', '-', '05071155505', '1111111111', 'Amasya', 1, '90054', 1, '03-03-2015', 0, ''),
(49, 'hesap7', 'burak karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Antalya Airport Rent A Car', '-', '5324268866', '1111111111', 'Antalya', 1, '17974', 1, '03-03-2015', 0, ''),
(50, 'hesap8', 'burak karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Artvin Merkez Rent A Car', '-', '4443009', '1111111111', 'Artvin', 1, '91028', 1, '03-03-2015', 0, ''),
(51, 'hesap9', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Aydın Rent A Car', '-', '5414554799', '1111111111', 'Aydın', 1, '76775', 1, '03-03-2015', 0, ''),
(52, 'hesap10', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Balıkesir Oto', '-', '5077491010', '1111111111', 'Balıkesir', 1, '39044', 1, '03-03-2015', 0, ''),
(53, 'hesap11', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'DÜNDAR OTO KİRALAMA', 'İstiklala Mahallesi Teyfikbey Caddesi No:31 Bilecik / Merkez', '5073700277', '1111111111', 'Bilecik', 1, '89056', 1, '03-03-2015', 0, ''),
(54, 'hesap13', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Ece Oto Kiralama', '-', '5364998756', '1111111111', 'Burdur', 1, '88794', 1, '03-03-2015', 0, ''),
(55, 'hesap14', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Polat Oto Kiralama', '-', '02242250854', '1111111111', 'Bursa', 1, '49450', 1, '03-03-2015', 0, ''),
(57, 'hesap15', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Fatih Rent A Car', '-', '5327004588', '1111111111', 'Çankırı', 1, '82116', 1, '03-03-2015', 0, ''),
(58, 'hesap16', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Atlas Rent A Car', '-', '03642250424', '5432520089', 'Çorum', 1, '84996', 1, '03-03-2015', 0, ''),
(59, 'hesap17', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Sükrü oto kiralama', '-', '5335562662', '1111111111', 'Denizli', 1, '19944', 1, '03-03-2015', 0, ''),
(61, 'hesap81', 'Ramazan KAY', 'e10adc3949ba59abbe56e057f20f883e', 'Merkez Rent A Car', '-', '4443009', '1111111112', 'Düzce', 1, '83412', 1, '04-03-2015', 0, ''),
(62, 'hesap80', 'Ramazan KAY', 'e10adc3949ba59abbe56e057f20f883e', 'Nisa Rent A Car', '-', '4443009', '1111111112', 'Osmaniye', 1, '13162', 1, '04-03-2015', 0, ''),
(64, 'hesap20', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Arda Oto Kiralama', '-', '5353584080', '1111111111', 'Aksaray', 1, '19721', 1, '04-03-2015', 0, ''),
(65, 'hesap21', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'City Rent A Car', '-', '5434908328', '1111111111', 'Diyarbakır', 1, '79907', 1, '04-03-2015', 0, ''),
(66, 'hesap22', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Starr Rent a car', '-', '4242123687', '1111111111', 'Elazığ', 1, '16344', 1, '04-03-2015', 0, ''),
(67, 'hesap23', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Safahan rent a car', '-', '5337498224', '1111111111', 'Erzincan', 1, '70820', 1, '04-03-2015', 0, ''),
(68, 'hesap24', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Osmanlı Oto Kiralama', '-', '5321602234', '1111111111', 'Eskişehir', 1, '69798', 1, '04-03-2015', 0, ''),
(69, 'hesap25', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Ersun Oto Kiralama', '-', '5334815637', '1111111111', 'Gaziantep', 1, '74546', 1, '04-03-2015', 0, ''),
(70, 'hesap26', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Karaca Otomotiv', '-', '5334800727', '1111111111', 'Giresun', 1, '36745', 1, '04-03-2015', 0, ''),
(71, 'hesap27', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Genç Oto Kiralama', '-', '3124170161', '1111111111', 'Gümüşhane', 1, '85482', 1, '04-03-2015', 0, ''),
(72, 'hesap28', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Merve Rent A Car', '-', '5427882796', '1111111111', 'Isparta', 1, '13461', 1, '04-03-2015', 0, ''),
(73, 'hesap29', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Fuat Oto Kiralama', '-', '3800535', '1111111111', 'istanbul(Asya)', 1, '82618', 1, '04-03-2015', 0, ''),
(74, 'hesap30', 'Burak Karatepe', 'e10adc3949ba59abbe56e057f20f883e', 'Karalar Rent A Car', '-', '5414582877', '5432520089', 'Karabük', 1, '87765', 1, '04-03-2015', 0, ''),
(75, 'balgatoto', 'ahmet bulut', '6e2406e879f7c032759678dbf84bbf54', 'Balgat Oto Kiralama', 'Oğuzlar Mahallesi 1396 sok. 6/8 Balgat', '3122859111', '5432859111', 'Ankara', 0, '22253', 1, '06-06-2014', 0, '');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `il`
--

CREATE TABLE IF NOT EXISTS `il` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `adi` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=115 ;

--
-- Tablo döküm verisi `il`
--

INSERT INTO `il` (`id`, `adi`) VALUES
(1, 'Adana'),
(2, 'Adıyaman'),
(3, 'Afyon'),
(4, 'Ağrı'),
(5, 'Amasya'),
(6, 'Ankara'),
(7, 'Antalya'),
(8, 'Artvin'),
(9, 'Aydın'),
(10, 'Balıkesir'),
(11, 'Bilecik'),
(12, 'Bingöl'),
(13, 'Bitlis'),
(14, 'Bolu'),
(15, 'Burdur'),
(16, 'Bursa'),
(17, 'Çanakkale'),
(18, 'Çankırı'),
(19, 'Çorum'),
(20, 'Denizli'),
(21, 'Diyarbakır'),
(22, 'Edirne'),
(23, 'Elazığ'),
(24, 'Erzincan'),
(25, 'Erzurum'),
(26, 'Eskişehir'),
(27, 'Gaziantep'),
(28, 'Giresun'),
(29, 'Gümüşhane'),
(30, 'Hakkari'),
(31, 'Hatay'),
(32, 'Isparta'),
(33, 'Mersin'),
(34, 'istanbul(Avrupa)'),
(35, 'izmir'),
(36, 'Kars'),
(37, 'Kastamonu'),
(38, 'Kayseri'),
(39, 'Kırklareli'),
(40, 'Kırşehir'),
(41, 'Kocaeli'),
(42, 'Konya'),
(43, 'Kütahya'),
(44, 'Malatya'),
(45, 'Manisa'),
(46, 'K.Maraş'),
(47, 'Mardin'),
(48, 'Muğla'),
(49, 'Muş'),
(50, 'Nevşehir'),
(51, 'Niğde'),
(52, 'Ordu'),
(53, 'Rize'),
(54, 'Sakarya'),
(55, 'Samsun'),
(56, 'Siirt'),
(57, 'Sinop'),
(58, 'Sivas'),
(59, 'Tekirdağ'),
(60, 'Tokat'),
(61, 'Trabzon'),
(62, 'Tunceli'),
(63, 'Şanlıurfa'),
(64, 'Uşak'),
(65, 'Van'),
(66, 'Yozgat'),
(67, 'Zonguldak'),
(68, 'Aksaray'),
(69, 'Bayburt'),
(70, 'Karaman'),
(71, 'Kırıkkale'),
(72, 'Batman'),
(73, 'Şırnak'),
(74, 'Bartın'),
(75, 'Ardahan'),
(76, 'Iğdır'),
(77, 'Yalova'),
(78, 'Karabük'),
(79, 'Kilis'),
(80, 'Osmaniye'),
(81, 'Düzce'),
(82, 'istanbul(Asya)'),
(83, 'Bolu, Abant'),
(84, 'Antalya, Alanya'),
(87, 'Bartın, Amasra'),
(88, 'Yunanistan, Assos'),
(89, 'Nevşehir, Avanos'),
(90, 'Balıkesir, Ayvalık'),
(91, 'izmir, Bergama'),
(92, 'izmir, Bodrum'),
(93, 'izmir, Çeşme'),
(94, 'Aydın, Didim'),
(95, 'Balıkesir, Erdemit'),
(96, 'Muğla, Fethiye'),
(97, 'izmir, Foça'),
(98, 'Nevşehir, Göreme'),
(99, 'Bursa, İznik'),
(100, 'Nevşehir, Kapadokya'),
(101, 'Antalya, Kaş'),
(102, 'Antalya, Kemer'),
(103, 'Aydın, Kuşadası'),
(104, 'Antalya, Manavgat - Side'),
(105, 'Muğla, Marmaris'),
(106, 'Mardin, Midyat'),
(107, 'Adıyaman, Nemrut'),
(108, 'Yunanistan, Olimpos'),
(109, 'Denizli, Pamukkale'),
(110, 'Bartın, Amasra'),
(111, 'Karabük, Safranbolu'),
(112, 'izmir, Selçuk'),
(113, 'Bursa, Uludağ'),
(114, 'Nevşehir, Ürgüp');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kategoriler`
--

CREATE TABLE IF NOT EXISTS `kategoriler` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ad` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;

--
-- Tablo döküm verisi `kategoriler`
--

INSERT INTO `kategoriler` (`id`, `ad`) VALUES
(1, 'Ekonomik'),
(2, 'Lüks'),
(3, 'Jeep'),
(4, 'Minibüs');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mesajlar`
--

CREATE TABLE IF NOT EXISTS `mesajlar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ad` varchar(255) NOT NULL,
  `soyad` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `tel` varchar(255) NOT NULL,
  `firma` varchar(255) NOT NULL,
  `arac` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=36 ;

--
-- Tablo döküm verisi `mesajlar`
--

INSERT INTO `mesajlar` (`id`, `ad`, `soyad`, `email`, `tel`, `firma`, `arac`) VALUES
(26, 'Burak', 'Hayırlı işler abicim :D', '0', '5432520089', 'halitoğuz', 'JETTA '),
(27, 'ersin', 'yok', '0', '5432520089', 'onur', 'asasas'),
(28, 'ersin', 'blabla', '0', '11111111', 'onur', 'Ford'),
(29, 'ersin', 'soyad', '0', '11111111', 'onur', 'Fiat 500L'),
(30, 'adil', 'soy', '0', '5438013810', 'onur', 'Fiat 500L'),
(31, 'doruk', 'üzaydın', '0', '1111111111111', 'onur', 'Fiat 500L'),
(32, 'Burak', 'Karatepe', '0', '5438013810', 'hesap16', 'FIAT -PUNTO'),
(33, 'ad', 'soy', '0', '11111111111', 'hesap16', 'FIAT -PUNTO'),
(34, 'Taşkın', 'YİĞİT', '0', '05438541295', 'aysatur', 'Ford focus dizel 2013'),
(35, 'Taşkın', 'YİĞİT', '0', '05438541295', 'aysatur', 'hyundai blue');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `resim`
--

CREATE TABLE IF NOT EXISTS `resim` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `resim` varchar(255) NOT NULL,
  `arac` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=205 ;

--
-- Tablo döküm verisi `resim`
--

INSERT INTO `resim` (`id`, `resim`, `arac`) VALUES
(1, 'f3ccdd27d2000e3f9255a7e3e2c48800', 2),
(2, '4140ac07519d608ba3a8a58694db6021', 3),
(3, 'de846b6e10dfa9a29f7b7f09451c1fd2', 3),
(4, '3c5715a8813eab6d5057e0f64bd8280d', 3),
(5, '94808cba891161764b0a3572f1edd4f6', 3),
(6, 'f3ccdd27d2000e3f9255a7e3e2c48800', 4),
(7, '156005c5baf40ff51a327f1c34f2975b', 4),
(8, '799bad5a3b514f096e69bbc4a7896cd9', 4),
(9, 'd0096ec6c83575373e3a21d129ff8fef', 4),
(10, '032b2cc936860b03048302d991c3498f', 5),
(11, '799bad5a3b514f096e69bbc4a7896cd9', 7),
(12, '799bad5a3b514f096e69bbc4a7896cd9', 8),
(13, '156005c5baf40ff51a327f1c34f2975b', 9),
(14, 'f3ccdd27d2000e3f9255a7e3e2c48800', 10),
(15, '156005c5baf40ff51a327f1c34f2975b', 10),
(16, '799bad5a3b514f096e69bbc4a7896cd9', 10),
(17, 'f3ccdd27d2000e3f9255a7e3e2c48800', 11),
(18, '156005c5baf40ff51a327f1c34f2975b', 11),
(19, '156005c5baf40ff51a327f1c34f2975b', 12),
(20, 'f3ccdd27d2000e3f9255a7e3e2c48800', 12),
(21, 'f3ccdd27d2000e3f9255a7e3e2c48800', 13),
(22, '156005c5baf40ff51a327f1c34f2975b', 13),
(23, 'f3ccdd27d2000e3f9255a7e3e2c48800', 14),
(24, '156005c5baf40ff51a327f1c34f2975b', 14),
(25, 'f3ccdd27d2000e3f9255a7e3e2c48800', 15),
(26, '156005c5baf40ff51a327f1c34f2975b', 15),
(27, 'd41d8cd98f00b204e9800998ecf8427e', 16),
(30, 'd41d8cd98f00b204e9800998ecf8427e', 18),
(31, 'd41d8cd98f00b204e9800998ecf8427e', 18),
(32, 'd41d8cd98f00b204e9800998ecf8427e', 19),
(33, 'd41d8cd98f00b204e9800998ecf8427e', 19),
(34, 'd41d8cd98f00b204e9800998ecf8427e', 20),
(35, 'd41d8cd98f00b204e9800998ecf8427e', 20),
(36, '052e151dbcf0f7d3c73e95815a86e207', 21),
(39, '156005c5baf40ff51a327f1c34f2975b', 23),
(40, 'f3ccdd27d2000e3f9255a7e3e2c48800', 24),
(41, '156005c5baf40ff51a327f1c34f2975b', 24),
(42, '19b1a295449c2f0955513b9c6330e9f0', 25),
(43, 'd209402080d488bab39c32a95ca54e20', 26),
(44, '1246c3dd354fc9f82292af428360efc0', 27),
(45, 'eef3158b3aacf1d2182e31e8c392481f', 28),
(46, '36b53bd6a04a3989159630068c483abe', 29),
(47, '757494157b06467577a1a2652f87b45f', 31),
(48, '76aa6b073dbe588460092b537de46ff9', 32),
(49, 'e820862a7f547a006c897a7855e68fc9', 33),
(50, '86bcaf1df973decf3e7c841e337c722a', 34),
(51, '3bbfdeb4732f8035789766b780e44ef2', 35),
(52, 'db0f6c244f5f9f869f96e15599b4cdce', 36),
(53, 'db0f6c244f5f9f869f96e15599b4cdce', 37),
(54, '74fdedd9513af6e89aee44861c5fd091', 38),
(55, '780ae07d10caf45dd931dbeac7fb05ee', 39),
(62, 'e1176fd379275ac68909f135646480cf', 42),
(63, 'fb36982e07fafd78f1d45a8f8882befe', 42),
(64, '604ed8f40b2fd1b78b8b09d3e4045c21', 42),
(65, '751b71b9e4816e906b3ae2c7100d0b1a', 43),
(67, '5b743a95fa2c406ce1286cc8cdf928ee', 44),
(94, '222396945', 68),
(95, '664302424', 69),
(96, '221129164', 70),
(97, '62998067', 71),
(98, '308161840', 72),
(99, '783144633', 73),
(100, '17214729', 74),
(101, '99547766', 75),
(102, '897461006', 76),
(103, '692931448', 77),
(104, '973453072', 78),
(105, '548223862', 79),
(106, '163952946', 80),
(107, '614718975', 81),
(108, '230708836', 82),
(109, '402794077', 83),
(110, '446748802', 84),
(111, '526403089', 85),
(112, '223782228', 86),
(113, '491632421', 87),
(114, '317052284', 88),
(115, '212749631', 89),
(116, '765991055', 90),
(117, '627238227', 91),
(118, '333872952', 92),
(119, '351063411', 93),
(120, '929958095', 94),
(121, '564564918', 95),
(122, '443498321', 96),
(123, '190784848', 97),
(124, '205823171', 98),
(125, '652605855', 99),
(126, '856505251', 100),
(127, '530990191', 101),
(128, '699110834', 102),
(129, '225178842', 103),
(130, '946413229', 104),
(131, '287507916', 105),
(132, '13670473', 106),
(133, '16511100', 107),
(134, '830572480', 108),
(135, '906253002', 109),
(136, '428594160', 110),
(137, '256940508', 111),
(138, '270649087', 112),
(139, '742255840', 113),
(140, '684452342', 114),
(141, '331783633', 115),
(142, '990125359', 116),
(143, '703987465', 117),
(144, '158630713', 118),
(145, '740971061', 119),
(146, '954084461', 120),
(147, '274774556', 121),
(148, '574946784', 122),
(149, '737823472', 123),
(150, '185755829', 124),
(151, '117593046', 125),
(152, '423244385', 126),
(153, '518521712', 127),
(154, '295550521', 128),
(155, '356229123', 129),
(156, '85333864', 130),
(157, '910622111', 131),
(158, '928455826', 132),
(159, '212456531', 133),
(160, '272890241', 134),
(161, '926528615', 135),
(162, '664807711', 136),
(163, '826531743', 137),
(164, '259277774', 138),
(165, '110073535', 139),
(167, '842648588', 142),
(168, '204237865', 143),
(169, '87098907', 144),
(170, '320043965', 145),
(171, '560379577', 146),
(172, '799808893', 147),
(173, '859281953', 148),
(174, '870165789', 149),
(175, '491227265', 150),
(176, '539743276', 152),
(177, '140287595', 153),
(178, '607250079', 154),
(179, '676306860', 155),
(180, '915970620', 156),
(181, '900453782', 157),
(182, '969372147', 158),
(183, '672459927', 159),
(184, '228669135', 160),
(185, '459886373', 161),
(186, '395621298', 162),
(187, '294878471', 163),
(188, '261595938', 164),
(189, '206843720', 165),
(190, '902838296', 166),
(191, '845628886', 167),
(192, '562008280', 168),
(193, '495669276', 169),
(194, '211407100', 170),
(195, '285936251', 171),
(196, '110920037', 172),
(197, '184946440', 173),
(198, '332722716', 174),
(199, '877666346', 175),
(200, '889248988', 176),
(201, '689423487', 177),
(202, '597421414', 178),
(203, '337760103', 179),
(204, '474620420', 180);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

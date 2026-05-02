-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th4 25, 2026 lúc 03:57 AM
-- Phiên bản máy phục vụ: 8.4.3
-- Phiên bản PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `source-nasani-04-2026-v2-empty`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_city`
--

CREATE TABLE `table_city` (
  `id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` int NOT NULL DEFAULT '0',
  `numb` int NOT NULL DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_city`
--

INSERT INTO `table_city` (`id`, `name`, `code`, `numb`, `status`) VALUES
(1, 'Thành phố Hà Nội', 101, 34, 'hienthi'),
(2, 'Tỉnh Tuyên Quang', 211, 34, 'hienthi'),
(3, 'Tỉnh Cao Bằng', 203, 34, 'hienthi'),
(4, 'Tỉnh Thái Nguyên', 215, 34, 'hienthi'),
(5, 'Tỉnh Lào Cai', 213, 34, 'hienthi'),
(6, 'Tỉnh Điện Biên', 301, 34, 'hienthi'),
(7, 'Tỉnh Lai Châu', 302, 34, 'hienthi'),
(8, 'Tỉnh Sơn La', 303, 34, 'hienthi'),
(9, 'Tỉnh Phú Thọ', 217, 34, 'hienthi'),
(10, 'Tỉnh Lạng Sơn', 209, 34, 'hienthi'),
(11, 'Tỉnh Quảng Ninh', 225, 34, 'hienthi'),
(12, 'Tỉnh Bắc Ninh', 221, 34, 'hienthi'),
(13, 'Thành phố Hải Phòng', 103, 34, 'hienthi'),
(14, 'Tỉnh Hưng Yên', 109, 34, 'hienthi'),
(15, 'Tỉnh Ninh Bình', 117, 34, 'hienthi'),
(16, 'Tỉnh Thanh Hóa', 401, 34, 'hienthi'),
(17, 'Tỉnh Nghệ An', 403, 34, 'hienthi'),
(18, 'Tỉnh Hà Tĩnh', 405, 34, 'hienthi'),
(19, 'Tỉnh Quảng Trị', 407, 34, 'hienthi'),
(20, 'Thành phố Huế', 411, 34, 'hienthi'),
(21, 'Thành phố Đà Nẵng', 501, 34, 'hienthi'),
(22, 'Tỉnh Quảng Ngãi', 505, 34, 'hienthi'),
(23, 'Tỉnh Gia Lai', 507, 34, 'hienthi'),
(24, 'Tỉnh Đắk Lắk', 605, 34, 'hienthi'),
(25, 'Tỉnh Khánh Hòa', 511, 34, 'hienthi'),
(26, 'Tỉnh Lâm Đồng', 703, 34, 'hienthi'),
(27, 'Tỉnh Tây Ninh', 801, 34, 'hienthi'),
(28, 'Tỉnh Đồng Nai', 713, 34, 'hienthi'),
(29, 'Thành phố Hồ Chí Minh', 701, 1, 'hienthi'),
(30, 'Tỉnh Vĩnh Long', 809, 34, 'hienthi'),
(31, 'Tỉnh Đồng Tháp', 807, 34, 'hienthi'),
(32, 'Tỉnh An Giang', 813, 34, 'hienthi'),
(33, 'Thành phố Cần Thơ', 815, 2, 'hienthi'),
(34, 'Tỉnh Cà Mau', 823, 34, 'hienthi');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_color`
--

CREATE TABLE `table_color` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_show` tinyint(1) DEFAULT '0',
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_comment`
--

CREATE TABLE `table_comment` (
  `id` int NOT NULL,
  `id_parent` int DEFAULT '0',
  `id_variant` int DEFAULT '0',
  `star` int DEFAULT '0',
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fullname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `poster` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_posted` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_contact`
--

CREATE TABLE `table_contact` (
  `id` int UNSIGNED NOT NULL,
  `fullname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_attach` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `notes` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `address` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `numb` int DEFAULT '0',
  `type` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_counter`
--

CREATE TABLE `table_counter` (
  `id` int NOT NULL,
  `tm` int DEFAULT '0',
  `ip` varchar(39) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0.0.0.0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `os` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_counter`
--

INSERT INTO `table_counter` (`id`, `tm`, `ip`, `created_at`, `updated_at`, `os`, `browser`, `device`) VALUES
(1, 1776332429, '::1', NULL, NULL, 'windows', 'chrome', 'desktop'),
(2, 1776333396, '::1', NULL, NULL, 'windows', 'chrome', 'desktop'),
(3, 1776333402, '::1', NULL, NULL, 'androidos', 'chrome', 'phone'),
(4, 1776820219, '::1', NULL, NULL, 'windows', 'chrome', 'desktop'),
(5, 1776820819, '::1', NULL, NULL, 'androidos', 'chrome', 'phone'),
(6, 1777088049, '::1', NULL, NULL, 'windows', 'chrome', 'desktop'),
(7, 1777089003, '::1', NULL, NULL, 'windows', 'chrome', 'desktop');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_excel`
--

CREATE TABLE `table_excel` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_extensions`
--

CREATE TABLE `table_extensions` (
  `id` int UNSIGNED NOT NULL,
  `contentvi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contenten` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hotlinevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hotlineen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkvi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linken` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `contentcn` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hotlinecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkcn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Đang đổ dữ liệu cho bảng `table_extensions`
--

INSERT INTO `table_extensions` (`id`, `contentvi`, `contenten`, `namevi`, `nameen`, `hotlinevi`, `hotlineen`, `linkvi`, `linken`, `photo`, `options`, `type`, `status`, `updated_at`, `created_at`, `contentcn`, `namecn`, `hotlinecn`, `linkcn`) VALUES
(1, '', 'Khuyến mãi tháng 5', 'Popup', 'Khuyến mãi tháng 5', NULL, NULL, 'https://www.youtube.com/', '', 'snkr001groupdesktop-1767602105.webp', '{\"type\":\"1\",\"popup\":\"popup1\",\"fullname\":\"fullname\",\"hotline\":\"hotline\",\"address\":\"address\",\"email\":\"email\",\"content\":\"content\",\"background\":\"9ACD32\",\"color-title\":\"FFFFFF\",\"color-send\":\"FFFFFF\",\"background-send\":\"FF0000\"}', 'popup', '', '2026-01-05 08:41:46', NULL, NULL, NULL, NULL, NULL),
(2, NULL, NULL, 'Hotline', 'Hotline', '0909090909 - 0808080808', '0399413032', NULL, NULL, 'callphone-1726214231-1726620487.png', '{\"hotline\":\"hotline3\",\"background\":\"FF0002\",\"background-text\":\"FFAB34\",\"color\":\"FFFFFF\",\"destop\":{\"left\":\"10\",\"right\":\"0\",\"bottom\":\"50\"},\"mobile\":{\"left\":\"150\",\"right\":\"100\",\"bottom\":\"80\"}}', 'hotline', 'hienthi', '2026-04-10 09:48:07', '2024-05-03 01:50:01', NULL, NULL, NULL, NULL),
(4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"social1\":{\"status\":\"on\",\"background\":\"FFFFFF\",\"color\":\"000000\",\"destop\":{\"device\":\"on\",\"left\":\"0\",\"right\":\"20\",\"bottom\":\"150\"},\"mobile\":{\"left\":\"0\",\"right\":\"20\",\"bottom\":\"150\"}},\"social2\":{\"status\":\"on\",\"background\":\"FFFFFF\",\"color\":\"000000\",\"destop\":{\"left\":\"0\",\"right\":\"0\",\"bottom\":\"10\"},\"mobile\":{\"device\":\"on\",\"left\":\"0\",\"right\":\"0\",\"bottom\":\"0\"}}}', 'social', 'hienthi', '2026-04-25 03:46:54', '2024-05-06 08:25:52', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_gallery`
--

CREATE TABLE `table_gallery` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `id_properties` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hash` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_color` int DEFAULT '0',
  `file_attach` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_video` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_parent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `com` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_lang`
--

CREATE TABLE `table_lang` (
  `id` int UNSIGNED NOT NULL,
  `lang_define` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `langvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `langen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int UNSIGNED DEFAULT '0',
  `langcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_lang`
--

INSERT INTO `table_lang` (`id`, `lang_define`, `langvi`, `langen`, `numb`, `langcn`) VALUES
(5, 'trangchu', 'Trang chủ', 'Home', 1, NULL),
(6, 'gioithieu', 'Giới thiệu', 'About us', 2, NULL),
(8, 'tintuc', 'Tin tức', 'News', 4, NULL),
(9, 'lienhe', 'Liên hệ', 'Contact us', 5, NULL),
(34, 'motasanpham', 'Mô tả', 'Description', 5, NULL),
(46, 'sanpham', 'Sản phẩm', 'Product', 2, NULL),
(31, 'luotxem', 'Lượt xem', 'Views', 2, NULL),
(30, 'masp', 'Mã sản phẩm', 'Product code', 1, NULL),
(26, 'ngaydang', 'Ngày đăng', 'Date Submitted', 2, NULL),
(27, 'tintuckhac', 'Tin tức khác', 'Other news', 3, NULL),
(40, 'hotrotructuyen', 'Hổ trợ trực tuyến', 'Support Online', 1, NULL),
(50, 'dangonline', 'Đang online', 'Online', 1, NULL),
(51, 'tongtruycap', 'Tổng truy cập', 'Total', 2, NULL),
(52, 'diachi', 'Địa chỉ', 'Address', 3, NULL),
(53, 'thongtinlienhe', 'Thông tin liên hệ', 'Information Contact', 4, NULL),
(54, 'sodienthoai', 'Số điện thoại', 'Phone', 5, NULL),
(55, 'hovaten', 'Họ và tên', 'Full name', 1, NULL),
(56, 'chude', 'Chủ đề', 'Subject', 2, NULL),
(57, 'noidung', 'Nội dung', 'Content', 3, NULL),
(224, 'matkhaumoi', 'Mật khẩu mới', 'New password', 1, NULL),
(225, 'nhaplaimatkhaumoi', 'Nhập lại mật khẩu mới', 'Re-new password', 1, NULL),
(65, 'gui', 'Gửi', 'Send', 1, NULL),
(66, 'nhaplai', 'Nhập lại', 'Reset', 2, NULL),
(76, 'dangky', 'Đăng ký', 'Sign Up', 1, NULL),
(78, 'khongtimthayketqua', 'Không tìm thấy kết quả', 'No results found', 1, NULL),
(197, 'timduongdi', 'Tìm đường đi', 'Find a way', 1, NULL),
(198, 'dinhkemtaptin', 'Đính kèm file', 'Attachment file', 1, NULL),
(199, 'mabaomat', 'Mã bảo mật', 'Security code', 1, NULL),
(86, 'dichvu', 'Dịch vụ', 'Service', 1, NULL),
(87, 'timkiem', 'Tìm kiếm', 'Search', 1, NULL),
(226, 'capnhat', 'Cập nhật', 'Update', 1, NULL),
(227, 'boqua', 'Bỏ qua', 'Cancel', 1, NULL),
(228, 'phuongxa', 'Phường/xã', 'Ward', 1, NULL),
(92, 'truycapngay', 'Truy cập ngày', 'Today', 1, NULL),
(93, 'dangkynhantin', 'Đăng ký nhận tin', 'Sign up to get information', 0, NULL),
(218, 'quanhuyen', 'Quận/huyện', 'District', 1, NULL),
(302, 'vuilongchonquanhuyen', 'Vui lòng chọn quận huyện', 'Please select a district', 0, NULL),
(220, 'soluongqualon', 'Số lượng không được lớn hơn 999', 'Quantity is not greater than 999', 1, NULL),
(96, 'hoten', 'Họ tên', 'Full name', 1, NULL),
(97, 'chitietsanpham', 'Chi tiết sản phẩm', 'Product Details', 1, NULL),
(99, 'xemthem', 'Xem thêm', 'View more', 1, NULL),
(102, 'tuyendung', 'Tuyển dụng', 'Recruitment', 1, NULL),
(108, 'gia', 'Giá', 'Price', 1, NULL),
(221, 'thongtincanhan', 'Thông tin cá nhân', 'Information personal', 1, NULL),
(193, 'thuvienanh', 'Thư viện ảnh', 'Album', 1, NULL),
(194, 'sanphamnoibat', 'Sản phẩm nổi bật', 'Featured products', 1, NULL),
(112, 'ketquatimkiem', 'Kết quả tìm kiếm', 'Search results', 1, NULL),
(230, 'dathang', 'Đặt hàng', 'Add to cart', 1, NULL),
(223, 'matkhaucu', 'Mật khẩu cũ', 'Old password', 1, NULL),
(250, 'giohang', 'Giỏ hàng', 'My cart', 1, NULL),
(212, 'hinh', 'Hình', 'Picture', 1, NULL),
(213, 'soluong', 'Số lượng', 'Number', 1, NULL),
(214, 'thanhtien', 'Thành tiền', 'Amount', 1, NULL),
(216, 'tinhthanh', 'Tỉnh/thành phố', 'City', 1, NULL),
(128, 'nhaptukhoatimkiem', 'Nhập từ khóa cần tìm...', 'Enter the keyword...', 1, NULL),
(205, 'tinhtrang', 'Tình trạng', 'Status', 1, NULL),
(206, 'hethang', 'Hết hàng', 'Out of stock', 1, NULL),
(207, 'dangcapnhat', 'Đang cập nhật', 'Updating', 1, NULL),
(132, 'danhmucsanpham', 'Danh mục sản phẩm', 'Product portfolio', 1, NULL),
(134, 'trongtuan', 'Tuần', 'Week', 1, NULL),
(222, 'thaydoimatkhau', 'Thay đổi mật khẩu', 'Change password', 1, NULL),
(137, 'thongketruycap', 'Thống kê truy cập', 'Statistical access', 1, NULL),
(146, 'thongtinsanpham', 'Thông tin sản phẩm', 'Products Information', 1, NULL),
(303, 'vuilongchonphuongxa', 'Vui lòng chọn phường xã', 'Please select a ward', 0, NULL),
(156, 'traloi', 'Trả lời', 'Answer', 1, NULL),
(157, 'huy', 'Hủy', 'Cancel', 1, NULL),
(151, 'binhluanve', 'bình luận về', 'comments about', 1, NULL),
(152, 'moibanthaoluan', 'Mời bạn thảo luận. Vui lòng nhập Tiếng Việt có dấu, tối thiểu 10 ký tự.', 'Please discuss. Please enter Vietnamese accented, minimum 10 characters.', 1, NULL),
(200, 'co', 'Có', 'Have', 1, NULL),
(201, 'danhgia', 'Đánh giá', 'Review', 1, NULL),
(202, 'xacnhan', 'Xác nhận', 'Confirm', 1, NULL),
(203, 'sanphamcungloai', 'Sản phẩm cùng loại', 'Product Similar', 1, NULL),
(204, 'conhang', 'Còn hàng', 'Stocking', 1, NULL),
(165, 'thanhtoan', 'Thanh toán', 'Pay', 1, NULL),
(167, 'chonvideo', 'Chọn video', 'Choose video', 1, NULL),
(168, 'slogandangkynhantin', 'Để lại thông tin để nhận tin tức mới nhất từ chúng tôi', 'Leave information to receive the latest news from us', 1, NULL),
(208, 'giamoi', 'Giá mới', 'New price', 1, NULL),
(209, 'giacu', 'Giá cũ', 'Old price', 1, NULL),
(171, 'binhluan', 'Bình luận', 'Comment', 1, NULL),
(172, 'baivietkhac', 'Bài viết khác', 'Other news', 1, NULL),
(174, 'banmuonxoasanphamnay', 'Bạn muốn xóa sản phẩm này khỏi giỏ hàng ? ', 'Do you want to remove this product from your shopping cart?', 1, NULL),
(176, 'soluongkhongnhohonkhong', 'Số lượng đặt mua không được nhỏ hơn 0', 'Order quantity must not be less than 0', 1, NULL),
(178, 'muatiep', 'Mua tiếp', 'Buy more', 1, NULL),
(179, 'xoatatca', 'Xóa tất cả', 'Delete all', 1, NULL),
(181, 'kichthuoc', 'Kích thước', 'Size', 1, NULL),
(183, 'dangnhap', 'Đăng nhập', 'Login', 1, NULL),
(184, 'taikhoan', 'Tài khoản', 'Username', 1, NULL),
(185, 'matkhau', 'Mật khẩu', 'Password', 1, NULL),
(186, 'nhomatkhau', 'Nhớ mật khẩu', 'Remember password', 1, NULL),
(187, 'quenmatkhau', 'Quên mật khẩu', 'Forget password', 1, NULL),
(188, 'nhaplaimatkhau', 'Nhập lại mật khẩu', 'Confirm password', 1, NULL),
(189, 'dienthoai', 'Điện thoại', 'Phone', 1, NULL),
(190, 'banchuacotaikhoan', 'Bạn chưa có tài khoản ', 'You don\'t have a account', 1, NULL),
(192, 'laymatkhau', 'Lấy mật khẩu', 'Get password', 1, NULL),
(231, 'apdung', 'Áp dụng', 'Apply', 1, NULL),
(232, 'phivanchuyen', 'Phí vận chuyển', ' Transport fee', 1, NULL),
(296, 'tamtinh', 'Tạm tính', 'Provisional', 0, NULL),
(234, 'tongtien', 'Tổng tiền', 'Total price', 1, NULL),
(235, 'map', 'Bản đồ', 'Map', 1, NULL),
(236, 'donhang', 'Đơn hàng', 'Order', 1, NULL),
(237, 'lichsudonhang', 'Lịch sử đơn hàng', 'Order history', 1, NULL),
(238, 'trangdau', 'Trang đầu', 'First page', 1, NULL),
(239, 'trangcuoi', 'Trang cuối', 'Last page', 1, NULL),
(240, 'trangbantruycapkhongtontai', 'Trang bạn truy cập không tồn tại.', 'The page you visited does not exist.', 1, NULL),
(241, 'vetrangchu', 'Về trang chủ', 'Back to homepage', 1, NULL),
(242, 'chiase', 'Chia sẻ', 'Share', 1, NULL),
(244, 'xoa', 'Xóa', 'Delete', 1, NULL),
(245, 'mausac', 'Màu sắc', 'Color', 1, NULL),
(247, 'thongtingiaohang', 'Thông tin giao hàng', 'Shipment Details', 1, NULL),
(301, 'vuilongchontinhthanh', 'Vui lòng chọn tỉnh thành', 'Please select a province', 0, NULL),
(253, 'yeucaukhac', 'Yêu cầu khác (không bắt buộc)', 'Other (Optional)', 1, NULL),
(254, 'khongtontaisanphamtronggiohang', 'Không tồn tại sản phẩm nào trong giỏ hàng !', 'No products in your shopping cart !', 1, NULL),
(256, 'giohangcuaban', 'Giỏ hàng của bạn', 'Your cart', 1, NULL),
(257, 'vuilongchonsizevamau', 'Vui lòng chọn size và màu !', 'Please select size and color !', 1, NULL),
(258, 'dangkytaiday', 'Đăng ký', 'Sign up here', 1, NULL),
(259, 'nhaphoten', 'Nhập họ tên của bạn', 'Enter your full name', 1, NULL),
(260, 'nhaptaikhoan', 'Nhập tài khoản của bạn', 'Enter your account', 1, NULL),
(261, 'nhapmatkhau', 'Nhập mật khẩu (5-15 ký tự)', 'Choose password (5-15 chars)', 1, NULL),
(262, 'nhapemail', 'Nhập địa chỉ email của bạn', 'Enter your email address', 1, NULL),
(263, 'nhapdienthoai', 'Nhập số điện thoại', 'Enter your number phone', 1, NULL),
(264, 'nhapdiachi', 'Nhập địa chỉ của bạn', 'Enter your address', 1, NULL),
(265, 'nhapngaysinh', 'Nhập ngày sinh', 'Enter your birthday', 1, NULL),
(266, 'gioitinh', 'Giới tính', 'Gender', 1, NULL),
(267, 'nam', 'Nam', 'Male', 1, NULL),
(268, 'nu', 'Nữ', 'Female', 1, NULL),
(269, 'kichhoat', 'Kích hoạt', 'Active', 1, NULL),
(270, 'nhapmakichhoat', 'Nhập mã kích hoạt', 'Enter your active code', 1, NULL),
(271, 'nhapmatkhaucu', 'Nhập mật khẩu cũ', 'Enter old password', 1, NULL),
(272, 'nhapmatkhaumoi', 'Nhập mật khẩu mới', 'Enter new password', 1, NULL),
(273, 'thich', 'Thích', 'Like', 1, NULL),
(274, 'dathich', 'Đã thích', 'Liked', 1, NULL),
(275, 'taithembinhluan', 'Tải thêm bình luận', 'Get more comments', 1, NULL),
(276, 'trangke', 'Trang kế', 'Next page', 1, NULL),
(277, 'trangtruoc', 'Trang trước', 'Prev page', 1, NULL),
(279, 'hinhanh', 'Hình ảnh', 'Image', 0, NULL),
(280, 'tensanpham', 'Tên sản phẩm', 'Product name', 0, NULL),
(282, 'duong', 'Đường phố', 'Street', 1, NULL),
(283, 'hinhthucthanhtoan', 'Hình thức thanh toán', 'Payments', 0, NULL),
(284, 'vuilongnhaphoten', 'Vui lòng nhập họ và tên', 'Please enter your first and last name', 0, NULL),
(285, 'vuilongnhapsodienthoai', 'Vui lòng nhập số điện thoại', 'Please enter the phone number', 0, NULL),
(286, 'vuilongnhapdiachi', 'Vui lòng nhập địa chỉ', 'Please enter your address', 0, NULL),
(287, 'vuilongnhapdiachiemail', 'Vui lòng nhập địa chỉ email', 'Please enter email address', 0, NULL),
(288, 'vuilongnhapchude', 'Vui lòng nhập chủ đề', 'Please enter subject', 0, NULL),
(289, 'vuilongnhapnoidung', 'Vui lòng nhập nội dung', 'Please enter content', 0, NULL),
(290, 'chon', 'Chọn', 'Choose', 0, NULL),
(292, 'tieptucmuahang', 'Tiếp tục mua hàng', 'Continue shopping', 0, NULL),
(293, 'trongthang', 'Tháng', 'Month', 0, NULL),
(294, 'chinhsach', 'Chính sách hỗ trợ', 'Supporting policies', 0, NULL),
(295, 'thuonghieu', 'Thương hiệu', 'Brand', 0, NULL),
(304, 'vuilongnhaptaikhoan', 'Vui lòng nhập tài khoản', 'Please enter an account', 0, NULL),
(305, 'vuilongnhapmatkhau', 'Vui lòng nhập mật khẩu', 'Please enter a password', 0, NULL),
(306, 'vuilongnhaplaimatkhau', 'Vui lòng nhập lại mật khẩu', 'Please enter the password again', 0, NULL),
(307, 'vuilongnhapngaysinh', 'Vui lòng nhập ngày sinh', 'Please enter your birthday', 0, NULL),
(308, 'ngaysinh', 'Ngày sinh', 'Date of birth', 0, NULL),
(312, 'vuilongnhapmakichhoat', 'Vui lòng nhập mã kích hoạt', 'Please enter the activation code', 0, NULL),
(315, 'dangxuat', 'Đăng xuất', 'Logout', 0, NULL),
(316, 'homnay', 'Hôm nay', 'Today', 0, NULL),
(317, 'homqua', 'Hôm qua', 'Yesterday', 0, NULL),
(318, 'thongbao', 'Thông báo', 'Notify', 0, NULL),
(319, 'thoat', 'Thoát', 'Exit', 0, NULL),
(320, 'chuanhaptukhoatimkiem', 'Chưa nhập từ khóa tìm kiếm', 'No search keywords entered', 0, NULL),
(322, 'capnhatthongtin', 'Cập nhật thông tin', 'Update information', 0, NULL),
(323, 'noidungdangcapnhat', 'Nội dung đang cập nhật', 'Content is updating', 0, NULL),
(325, 'dangcapnhatdulieu', 'Đang cập nhật dữ liệu', 'Updating data', 0, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_link`
--

CREATE TABLE `table_link` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_parent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type_link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `numb` int DEFAULT '0',
  `table` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `field` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_link`
--

INSERT INTO `table_link` (`id`, `id_parent`, `slugvi`, `slugen`, `nameen`, `namevi`, `content`, `type`, `type_parent`, `type_link`, `link`, `status`, `date_created`, `created_at`, `updated_at`, `date_updated`, `numb`, `table`, `field`, `slugcn`, `namecn`) VALUES
(1504, 253, 'ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-250-251-252-253', NULL, NULL, 'Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 4', 'Top 7 công nghệ đệm giày tốt nhất của Nike', 'url', 'tin-tuc', 'href', 'https://thethao247.vn/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'news', 'contentvi', NULL, NULL),
(1503, 252, 'ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3', NULL, NULL, 'Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3', '<img alt=\"\" data-ll-status=\"loading\" src=\"https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg\" title=\"\"/>', 'url', 'tin-tuc', 'href', 'https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'news', 'contentvi', NULL, NULL),
(1502, 252, 'ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3', NULL, NULL, 'Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3', 'Top 7 công nghệ đệm giày tốt nhất của Nike', 'url', 'tin-tuc', 'href', 'https://thethao247.vn/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'news', 'contentvi', NULL, NULL),
(1501, 265, 'ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-250-251-252-253-263-265', NULL, NULL, 'Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 4-263-265', '<img alt=\"\" data-ll-status=\"loading\" src=\"https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg\" title=\"\"/>', 'url', 'tin-tuc', 'href', 'https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'news', 'contentvi', NULL, NULL),
(1500, 265, 'ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-250-251-252-253-263-265', NULL, NULL, 'Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 4-263-265', 'Top 7 công nghệ đệm giày tốt nhất của Nike', 'url', 'tin-tuc', 'href', 'https://thethao247.vn/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'news', 'contentvi', NULL, NULL),
(1499, 264, 'ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-250-251-252-253-263', NULL, NULL, 'Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 4-263', '<img alt=\"\" data-ll-status=\"loading\" src=\"https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg\" title=\"\"/>', 'url', 'tin-tuc', 'href', 'https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'news', 'contentvi', NULL, NULL),
(1497, 560, 'xe-yamaha-1-558-559-560', NULL, NULL, 'Xe yamaha 1-558-559-560', 'cho xem hình ảnh thứ hai', 'url', 'san-pham', 'href', 'http://company.com', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1498, 264, 'ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-250-251-252-253-263', NULL, NULL, 'Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 4-263', 'Top 7 công nghệ đệm giày tốt nhất của Nike', 'url', 'tin-tuc', 'href', 'https://thethao247.vn/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'news', 'contentvi', NULL, NULL),
(1495, 560, 'xe-yamaha-1-558-559-560', NULL, NULL, 'Xe yamaha 1-558-559-560', 'Sản phẩm test', 'url', 'san-pham', 'href', 'http://abc', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1496, 560, 'xe-yamaha-1-558-559-560', NULL, NULL, 'Xe yamaha 1-558-559-560', 'Hình ảnh', 'url', 'san-pham', 'href', '', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1493, 564, 'xe-yamaha-1-558-559-560-563-564', NULL, NULL, 'Xe yamaha 1-558-559-560-563-564', 'Hình ảnh', 'url', 'san-pham', 'href', '', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1494, 564, 'xe-yamaha-1-558-559-560-563-564', NULL, NULL, 'Xe yamaha 1-558-559-560-563-564', 'cho xem hình ảnh thứ hai', 'url', 'san-pham', 'href', 'http://company.com', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1491, 563, 'xe-yamaha-1-558-559-560-563', NULL, NULL, 'Xe yamaha 1-558-559-560-563', 'cho xem hình ảnh thứ hai', 'url', 'san-pham', 'href', 'http://company.com', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1492, 564, 'xe-yamaha-1-558-559-560-563-564', NULL, NULL, 'Xe yamaha 1-558-559-560-563-564', 'Sản phẩm test', 'url', 'san-pham', 'href', 'http://abc', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1489, 563, 'xe-yamaha-1-558-559-560-563', NULL, NULL, 'Xe yamaha 1-558-559-560-563', 'Sản phẩm test', 'url', 'san-pham', 'href', 'http://abc', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1490, 563, 'xe-yamaha-1-558-559-560-563', NULL, NULL, 'Xe yamaha 1-558-559-560-563', 'Hình ảnh', 'url', 'san-pham', 'href', '', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'product', 'contentvi', NULL, NULL),
(1505, 253, 'ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-250-251-252-253', NULL, NULL, 'Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 4', '<img alt=\"\" data-ll-status=\"loading\" src=\"https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg\" title=\"\"/>', 'url', 'tin-tuc', 'href', 'https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'news', 'contentvi', NULL, NULL),
(1506, 1, 'mitech-group', NULL, NULL, 'Về chúng tôi', 'Top 7 công nghệ đệm giày tốt nhất của Nike', 'url', 'gioi-thieu', 'href', 'https://thethao247.vn/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'static', 'contentvi', NULL, NULL),
(1507, 1, 'mitech-group', NULL, NULL, 'Về chúng tôi', '<img alt=\"\" data-ll-status=\"loading\" src=\"https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg\" title=\"\"/>', 'url', 'gioi-thieu', 'href', 'https://media.thethao247.vn/origin_850x0/upload/thanhtung/2019/04/08/air-max-1-nike-air-max.jpg', NULL, 0, '2026-03-12 03:56:38', '2026-03-12 03:56:38', 0, 0, 'static', 'contentvi', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_member`
--

CREATE TABLE `table_member` (
  `id` int UNSIGNED NOT NULL,
  `id_social` tinyint(1) DEFAULT '0',
  `username` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirm_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fullname` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` tinyint(1) DEFAULT '0',
  `login_session` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastlogin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birthday` int DEFAULT '0',
  `numb` int DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_news`
--

CREATE TABLE `table_news` (
  `id` int UNSIGNED NOT NULL,
  `id_list` int DEFAULT '0',
  `id_item` int DEFAULT '0',
  `id_cat` int DEFAULT '0',
  `id_sub` int DEFAULT '0',
  `id_parent` int NOT NULL DEFAULT '0',
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `view` int DEFAULT '0',
  `options2` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_news`
--

INSERT INTO `table_news` (`id`, `id_list`, `id_item`, `id_cat`, `id_sub`, `id_parent`, `photo`, `file`, `icon`, `options`, `slugvi`, `slugen`, `contenten`, `contentvi`, `descen`, `descvi`, `nameen`, `namevi`, `link`, `numb`, `date_publish`, `status`, `type`, `date_created`, `created_at`, `updated_at`, `date_updated`, `deleted_at`, `view`, `options2`, `slugcn`, `contentcn`, `desccn`, `namecn`) VALUES
(1, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, 'chinh-sach-bao-hanh', NULL, NULL, '', NULL, NULL, NULL, 'Chính sách bảo hành', NULL, 1, '2026-04-25 03:44:41', 'noibat,hienthi', 'chinh-sach', 1777088681, '2026-04-25 03:44:41', '2026-04-25 03:44:41', 0, NULL, 0, NULL, NULL, NULL, NULL, NULL),
(2, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, 'chinh-sach-doi-tra', NULL, NULL, '', NULL, NULL, NULL, 'Chính sách đổi trả', NULL, 2, '2026-04-25 03:45:16', 'noibat,hienthi', 'chinh-sach', 0, '2026-04-25 03:44:57', '2026-04-25 03:45:16', 1777088716, NULL, 0, NULL, NULL, NULL, NULL, NULL),
(3, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, 'chinh-sach-van-chuyen', NULL, NULL, '', NULL, NULL, NULL, 'Chính sách vận chuyển', NULL, 3, '2026-04-25 03:45:31', 'noibat,hienthi', 'chinh-sach', 0, '2026-04-25 03:44:59', '2026-04-25 03:45:31', 1777088731, NULL, 0, NULL, NULL, NULL, NULL, NULL),
(4, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, 'chinh-sach-khach-hang', NULL, NULL, '', NULL, NULL, NULL, 'Chính sách khách hàng', NULL, 4, '2026-04-25 03:45:46', 'noibat,hienthi', 'chinh-sach', 0, '2026-04-25 03:45:01', '2026-04-25 03:45:46', 1777088746, NULL, 0, NULL, NULL, NULL, NULL, NULL),
(5, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, 'tieu-de-bai-viet', NULL, NULL, '', NULL, 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', NULL, 'Tiêu đề bài viết', NULL, 1, '2026-04-25 03:46:29', 'noibat,hienthi', 'tin-tuc', 1777088789, '2026-04-25 03:46:29', '2026-04-25 03:46:29', 0, NULL, 0, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_newsletter`
--

CREATE TABLE `table_newsletter` (
  `id` int UNSIGNED NOT NULL,
  `fullname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_attach` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emailto` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `notes` varchar(1024) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirm_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `numb` int DEFAULT '0',
  `starred` int DEFAULT '0',
  `status` int DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_news_cat`
--

CREATE TABLE `table_news_cat` (
  `id` int UNSIGNED NOT NULL,
  `id_list` int DEFAULT '0',
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_news_item`
--

CREATE TABLE `table_news_item` (
  `id` int UNSIGNED NOT NULL,
  `id_list` int DEFAULT '0',
  `id_cat` int DEFAULT '0',
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_news_list`
--

CREATE TABLE `table_news_list` (
  `id` int UNSIGNED NOT NULL,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_news_sub`
--

CREATE TABLE `table_news_sub` (
  `id` int UNSIGNED NOT NULL,
  `id_list` int DEFAULT '0',
  `id_cat` int DEFAULT '0',
  `id_item` int DEFAULT '0',
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_news_tags`
--

CREATE TABLE `table_news_tags` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `id_tags` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_orders`
--

CREATE TABLE `table_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `id_product` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `info_user` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `id_user` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `order_payment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `temp_price` float DEFAULT NULL,
  `total_price` float DEFAULT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ship_price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_status` int DEFAULT '1',
  `requirements` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `order_detail` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `type` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_history`
--

CREATE TABLE `table_order_history` (
  `id` int NOT NULL,
  `id_order` int DEFAULT '0',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `order_status` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_status`
--

CREATE TABLE `table_order_status` (
  `id` int NOT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `class_order` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_order_status`
--

INSERT INTO `table_order_status` (`id`, `namevi`, `nameen`, `class_order`, `namecn`) VALUES
(1, 'Mới đặt', 'New order', 'text-primary', '新订单'),
(2, 'Đã xác nhận', 'Confirmed order', 'text-info', '已确认订单'),
(3, 'Đang giao hàng', 'Delivering order', 'text-warning', '订单配送'),
(4, 'Đã giao', 'Delivered order', 'text-success', '已送达订单'),
(5, 'Đã hủy', 'Canceled order', 'text-danger', '已取消订单');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_permissions`
--

CREATE TABLE `table_permissions` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_permissions`
--

INSERT INTO `table_permissions` (`id`, `name`, `created_at`, `updated_at`) VALUES
(24, 'products.san-pham.categories.list.man', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(25, 'products.san-pham.categories.cat.add', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(26, 'products.san-pham.categories.item.add', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(27, 'products.san-pham.categories.sub.man', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(28, 'products.san-pham.brand.add', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(29, 'products.san-pham.edit', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(30, 'products.san-pham.san-pham.gallery.edit', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(31, 'products.thuc-don.add', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(32, 'products.thuc-don.hinh-anh.gallery.man', '2024-05-13 02:30:50', '2024-05-13 02:30:50'),
(33, 'products.san-pham.categories.cat.man', '2024-05-13 03:03:47', '2024-05-13 03:03:47'),
(34, 'products.san-pham.categories.item.man', '2024-05-13 03:03:47', '2024-05-13 03:03:47'),
(35, 'products.san-pham.brand.man', '2024-05-13 03:03:47', '2024-05-13 03:03:47'),
(36, 'products.san-pham.man', '2024-05-13 03:03:47', '2024-05-13 03:03:47'),
(37, 'products.san-pham.san-pham.gallery.man', '2024-05-13 03:03:47', '2024-05-13 03:03:47'),
(38, 'products.thuc-don.brand.man', '2024-05-13 03:07:48', '2024-05-13 03:07:48'),
(39, 'products.thuc-don.man', '2024-05-13 03:07:48', '2024-05-13 03:07:48'),
(40, 'products.thuc-don.hinh-anh.gallery.add', '2024-05-13 03:07:48', '2024-05-13 03:07:48'),
(41, 'products.san-pham.categories.list.add', '2024-05-13 03:15:03', '2024-05-13 03:15:03'),
(42, 'products.san-pham.categories.sub.add', '2024-05-13 03:15:03', '2024-05-13 03:15:03'),
(43, 'products.san-pham.add', '2024-05-13 03:15:03', '2024-05-13 03:15:03'),
(44, 'products.san-pham.san-pham.gallery.add', '2024-05-13 03:15:03', '2024-05-13 03:15:03'),
(45, 'product.list.san-pham.man', '2024-08-19 06:40:33', '2024-08-19 06:40:33'),
(46, 'product.list.san-pham.add', '2024-08-19 06:40:33', '2024-08-19 06:40:33'),
(47, 'product.list.san-pham.edit', '2024-08-19 06:40:33', '2024-08-19 06:40:33'),
(48, 'product.san-pham.man', '2024-08-19 06:40:33', '2024-08-19 06:40:33'),
(49, 'product.san-pham.edit', '2024-08-19 06:40:33', '2024-08-19 06:40:33'),
(50, 'product.san-pham.delete', '2024-08-19 06:40:33', '2024-08-19 06:40:33'),
(51, 'product.san-pham.san-pham.gallery.man', '2024-08-19 06:40:33', '2024-08-19 06:40:33'),
(52, 'product.san-pham.san-pham.gallery.add', '2024-08-19 06:40:33', '2024-08-19 06:40:33'),
(53, 'product.brand.san-pham.man', '2024-08-19 08:00:31', '2024-08-19 08:00:31'),
(54, 'product.brand.san-pham.add', '2024-08-19 08:00:31', '2024-08-19 08:00:31'),
(55, 'product.brand.san-pham.edit', '2024-08-19 08:00:31', '2024-08-19 08:00:31'),
(56, 'product.cat.san-pham.man', '2024-08-19 08:06:33', '2024-08-19 08:06:33'),
(57, 'product.item.san-pham.man', '2024-08-19 08:06:33', '2024-08-19 08:06:33'),
(58, 'news.dich-vu-tien-ich.man', '2024-08-19 08:08:38', '2024-08-19 08:08:38'),
(59, 'news.dich-vu-tien-ich.add', '2024-08-19 08:08:38', '2024-08-19 08:08:38'),
(60, 'news.dich-vu-tien-ich.edit', '2024-08-19 08:08:38', '2024-08-19 08:08:38'),
(61, 'news.dich-vu-tien-ich.delete', '2024-08-19 08:08:38', '2024-08-19 08:08:38'),
(62, 'order.don-hang.man', '2024-08-19 08:20:49', '2024-08-19 08:20:49'),
(63, 'order.don-hang.edit', '2024-08-19 08:20:49', '2024-08-19 08:20:49'),
(64, 'order.don-hang.delete', '2024-08-19 08:20:49', '2024-08-19 08:20:49'),
(65, 'order.excel.don-hang.man', '2024-08-19 08:20:49', '2024-08-19 08:20:49'),
(66, 'properties.list.san-pham.man', '2024-08-19 08:58:51', '2024-08-19 08:58:51'),
(67, 'properties.san-pham.man', '2024-08-19 08:58:51', '2024-08-19 08:58:51'),
(68, 'static.gioi-thieu.man', '2024-08-19 09:06:46', '2024-08-19 09:06:46'),
(69, 'tags.san-pham.man', '2024-08-19 09:08:37', '2024-08-19 09:08:37'),
(70, 'comment.binh-luan.man', '2024-08-19 09:13:28', '2024-08-19 09:13:28'),
(71, 'photo.static.logo.man', '2024-08-19 09:15:17', '2024-08-19 09:15:17'),
(72, 'photo-album.slide.man', '2024-08-19 09:15:17', '2024-08-19 09:15:17'),
(73, 'photo.album.slide.man', '2024-08-19 09:27:01', '2024-08-19 09:27:01'),
(74, 'photo.album.slide.add', '2024-08-19 09:28:03', '2024-08-19 09:28:03'),
(75, 'photo.album.slide.edit', '2024-08-19 09:28:03', '2024-08-19 09:28:03'),
(76, 'photo.album.slide.delete', '2024-08-19 09:28:03', '2024-08-19 09:28:03'),
(77, 'photo.album.social.man', '2024-08-19 09:28:51', '2024-08-19 09:28:51'),
(78, 'photo.album.social.add', '2024-08-19 09:32:18', '2024-08-19 09:32:18'),
(79, 'photo.album.social.edit', '2024-08-19 09:32:18', '2024-08-19 09:32:18'),
(80, 'photo.album.social.delete', '2024-08-19 09:32:18', '2024-08-19 09:32:18'),
(81, 'newsletters.lien-he.man', '2024-08-19 09:36:00', '2024-08-19 09:36:00'),
(82, 'seopage.trang-chu.man', '2024-08-19 09:39:29', '2024-08-19 09:39:29'),
(83, 'seopage.san-pham.man', '2024-08-19 09:39:29', '2024-08-19 09:39:29'),
(84, 'setting.cau-hinh.man', '2024-08-19 09:44:18', '2024-08-19 09:44:18'),
(85, 'setting.dieu-huong.man', '2024-08-19 09:44:18', '2024-08-19 09:44:18'),
(86, 'product.list.san-pham.delete', '2024-08-19 09:47:11', '2024-08-19 09:47:11'),
(87, 'product.san-pham.add', '2024-08-20 03:57:51', '2024-08-20 03:57:51'),
(88, 'product.import.san-pham.man', '2024-08-20 04:06:15', '2024-08-20 04:06:15'),
(89, 'product.export.san-pham.man', '2024-08-20 04:06:15', '2024-08-20 04:06:15'),
(90, 'product.cat.san-pham.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(91, 'product.cat.san-pham.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(92, 'product.cat.san-pham.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(93, 'product.item.san-pham.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(94, 'product.item.san-pham.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(95, 'product.item.san-pham.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(96, 'product.brand.san-pham.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(97, 'product.san-pham.san-pham.gallery.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(98, 'product.san-pham.san-pham.gallery.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(99, 'properties.list.san-pham.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(100, 'properties.list.san-pham.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(101, 'properties.list.san-pham.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(102, 'properties.san-pham.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(103, 'properties.san-pham.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(104, 'properties.san-pham.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(105, 'news.khuyen-mai-san-pham.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(106, 'news.khuyen-mai-san-pham.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(107, 'news.khuyen-mai-san-pham.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(108, 'news.khuyen-mai-san-pham.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(109, 'news.uu-dai-san-pham.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(110, 'news.uu-dai-san-pham.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(111, 'news.uu-dai-san-pham.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(112, 'news.uu-dai-san-pham.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(113, 'news.ho-tro-san-pham.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(114, 'news.ho-tro-san-pham.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(115, 'news.ho-tro-san-pham.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(116, 'news.ho-tro-san-pham.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(117, 'comment.binh-luan.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(118, 'comment.binh-luan.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(119, 'comment.binh-luan.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(120, 'news.dich-vu-tien-ich.dich-vu-tien-ich.gallery.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(121, 'news.dich-vu-tien-ich.dich-vu-tien-ich.gallery.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(122, 'news.dich-vu-tien-ich.dich-vu-tien-ich.gallery.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(123, 'news.dich-vu-tien-ich.dich-vu-tien-ich.gallery.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(124, 'news.album.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(125, 'news.album.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(126, 'news.album.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(127, 'news.album.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(128, 'news.album.album.gallery.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(129, 'news.album.album.gallery.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(130, 'news.album.album.gallery.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(131, 'news.album.album.gallery.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(132, 'news.tin-tuc.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(133, 'news.tin-tuc.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(134, 'news.tin-tuc.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(135, 'news.tin-tuc.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(136, 'news.video.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(137, 'news.video.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(138, 'news.video.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(139, 'news.video.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(140, 'news.hinh-thuc-thanh-toan.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(141, 'news.hinh-thuc-thanh-toan.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(142, 'news.hinh-thuc-thanh-toan.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(143, 'news.hinh-thuc-thanh-toan.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(144, 'news.thong-bao-day.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(145, 'news.thong-bao-day.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(146, 'news.thong-bao-day.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(147, 'news.thong-bao-day.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(148, 'static.chuong-trinh-theo-tuan.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(149, 'static.lien-he.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(150, 'static.footer.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(151, 'photo.static.qc.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(152, 'photo.static.favicon.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(153, 'photo.static.watermark_product.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(154, 'photo.album.banner-top.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(155, 'photo.album.banner-top.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(156, 'photo.album.banner-top.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(157, 'photo.album.banner-top.delete', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(158, 'photo.album.doi-tac.man', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(159, 'photo.album.doi-tac.add', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(160, 'photo.album.doi-tac.edit', '2025-05-12 05:21:08', '2025-05-12 05:21:08'),
(161, 'photo.album.doi-tac.delete', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(162, 'newsletters.lien-he.add', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(163, 'newsletters.lien-he.edit', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(164, 'newsletters.lien-he.delete', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(165, 'tags.san-pham.add', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(166, 'tags.san-pham.edit', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(167, 'tags.san-pham.delete', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(168, 'seopage.hang.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(169, 'seopage.tin-tuc.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(170, 'seopage.khuyen-mai.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(171, 'extensions.popup.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(172, 'extensions.hotline.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(173, 'extensions.social.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(174, 'users.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(175, 'members.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(176, 'permission.man', '2025-05-12 05:21:09', '2025-05-12 05:21:09'),
(177, 'setting.chen-link-tu-khoa.man', '2026-03-11 01:15:51', '2026-03-11 01:15:51');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_photo`
--

CREATE TABLE `table_photo` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `link_video` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keyword` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `backlink` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `redirectvi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirecten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirectcn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `com` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `link_redirect` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `redirect` int DEFAULT '301',
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_photo`
--

INSERT INTO `table_photo` (`id`, `photo`, `contenten`, `contentvi`, `descen`, `descvi`, `nameen`, `namevi`, `link`, `link_video`, `keyword`, `backlink`, `redirectvi`, `redirecten`, `redirectcn`, `options`, `type`, `com`, `numb`, `status`, `date_created`, `created_at`, `updated_at`, `date_updated`, `deleted_at`, `link_redirect`, `redirect`, `contentcn`, `desccn`, `namecn`) VALUES
(1, 'photo/2026/04/16/logo-1767328039-1776332472.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'logo', 'photo-static', 0, '', 1776332472, NULL, NULL, 0, NULL, NULL, 301, NULL, NULL, NULL),
(2, 'photo/2026/04/16/hl-1739162057-1767341817-1776332826.png', NULL, NULL, NULL, NULL, NULL, 'Hotline', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'social', 'photo-album', 1, 'hienthi', 0, NULL, NULL, 1777088192, NULL, NULL, 301, NULL, NULL, NULL),
(3, 'photo/2026/04/16/mess-1739238024-1767341817-1776332826.png', NULL, NULL, NULL, NULL, NULL, 'Facebook', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'social', 'photo-album', 1, 'hienthi', 0, NULL, NULL, 1777088179, NULL, NULL, 301, NULL, NULL, NULL),
(4, 'photo/2026/04/16/zl-1739162009-1767341817-1776332826.png', NULL, NULL, NULL, NULL, NULL, 'Zalo', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'social', 'photo-album', 1, 'hienthi', 0, NULL, NULL, 1777088171, NULL, NULL, 301, NULL, NULL, NULL),
(5, 'photo/2026/04/16/play-1739162102-1767341817-1776332826.png', NULL, NULL, NULL, NULL, NULL, 'Youtube', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'social', 'photo-album', 1, 'hienthi', 0, NULL, NULL, 1777088159, NULL, NULL, 301, NULL, NULL, NULL),
(6, 'photo/2026/04/25/frame-1777088245.png', NULL, NULL, NULL, NULL, NULL, 'Hotline', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'social-footer', 'photo-album', 1, 'hienthi', 0, NULL, NULL, 0, NULL, NULL, 301, NULL, NULL, NULL),
(7, 'photo/2026/04/25/frame-1-1777088246.png', NULL, NULL, NULL, NULL, NULL, 'Tiktok', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'social-footer', 'photo-album', 1, 'hienthi,hienthi', 0, NULL, NULL, 0, NULL, NULL, 301, NULL, NULL, NULL),
(8, 'photo/2026/04/25/social-icons-1777088246.png', NULL, NULL, NULL, NULL, NULL, 'Facebook', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'social-footer', 'photo-album', 1, 'hienthi,hienthi,hienthi', 0, NULL, NULL, 0, NULL, NULL, 301, NULL, NULL, NULL),
(9, 'photo/2026/04/25/zalo-1-1777088246.png', NULL, NULL, NULL, NULL, NULL, 'Zalo', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'social-footer', 'photo-album', 1, 'hienthi,hienthi,hienthi,hienthi', 0, NULL, NULL, 0, NULL, NULL, 301, NULL, NULL, NULL),
(10, 'photo/2026/04/25/logo-1767328039-1776332472-1777088285.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'logo-footer', 'photo-static', 0, '', 1777088285, NULL, NULL, 0, NULL, NULL, 301, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product`
--

CREATE TABLE `table_product` (
  `id` int UNSIGNED NOT NULL,
  `id_list` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_item` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_cat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_sub` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_brand` int DEFAULT '0',
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `properties` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `list_properties` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `parametervi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `parameteren` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `incentivesvi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `incentivesen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `promotionvi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `promotionen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regular_price` double DEFAULT '0',
  `discount` double DEFAULT '0',
  `sale_price` double DEFAULT '0',
  `numb` int DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `view` int DEFAULT '0',
  `photo2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_publish` timestamp NULL DEFAULT NULL,
  `options2` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `parametercn` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `incentivescn` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `promotioncn` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_product`
--

INSERT INTO `table_product` (`id`, `id_list`, `id_item`, `id_cat`, `id_sub`, `id_brand`, `photo`, `icon`, `options`, `properties`, `list_properties`, `slugvi`, `slugen`, `contenten`, `contentvi`, `parametervi`, `parameteren`, `descen`, `descvi`, `incentivesvi`, `incentivesen`, `promotionvi`, `promotionen`, `nameen`, `namevi`, `code`, `regular_price`, `discount`, `sale_price`, `numb`, `status`, `type`, `date_created`, `created_at`, `updated_at`, `date_updated`, `deleted_at`, `view`, `photo2`, `date_publish`, `options2`, `slugcn`, `contentcn`, `parametercn`, `desccn`, `incentivescn`, `promotioncn`, `namecn`) VALUES
(1, '1', NULL, '1', NULL, 0, 'product/2026/04/25/logo-1767328039-1776332472-1777088285-1777089052.png', NULL, NULL, '', '', 'bai-viet-san-pham', NULL, NULL, '&lt;p&gt;Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.&lt;/p&gt;\r\n', NULL, NULL, NULL, 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', NULL, NULL, NULL, NULL, NULL, 'Bài viết sản phẩm', NULL, 1000000, 40, 600000, 1, 'noibat,hienthi', 'san-pham', 1777089052, '2026-04-25 03:50:52', '2026-04-25 03:50:52', 0, NULL, 0, NULL, '2026-04-25 03:50:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product_brand`
--

CREATE TABLE `table_product_brand` (
  `id` int NOT NULL,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_publish` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product_cat`
--

CREATE TABLE `table_product_cat` (
  `id` int UNSIGNED NOT NULL,
  `id_list` int DEFAULT '0',
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_product_cat`
--

INSERT INTO `table_product_cat` (`id`, `id_list`, `slugvi`, `slugen`, `contenten`, `contentvi`, `descen`, `descvi`, `nameen`, `namevi`, `photo`, `icon`, `options`, `numb`, `date_publish`, `status`, `type`, `date_created`, `date_updated`, `deleted_at`, `created_at`, `updated_at`, `slugcn`, `contentcn`, `desccn`, `namecn`) VALUES
(1, 1, 'san-pham-cap-2', NULL, NULL, '', NULL, '', NULL, 'Sản phẩm cấp 2', NULL, NULL, NULL, 1, NULL, 'hienthi', 'san-pham', 1777088859, 0, NULL, '2026-04-25 03:47:39', '2026-04-25 03:47:39', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product_item`
--

CREATE TABLE `table_product_item` (
  `id` int UNSIGNED NOT NULL,
  `id_list` int DEFAULT '0',
  `id_cat` int DEFAULT '0',
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product_list`
--

CREATE TABLE `table_product_list` (
  `id` int UNSIGNED NOT NULL,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `id_brand` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_product_list`
--

INSERT INTO `table_product_list` (`id`, `slugvi`, `slugen`, `contenten`, `contentvi`, `descen`, `descvi`, `nameen`, `namevi`, `photo`, `icon`, `options`, `numb`, `date_publish`, `status`, `type`, `date_created`, `date_updated`, `deleted_at`, `updated_at`, `created_at`, `id_brand`, `slugcn`, `contentcn`, `desccn`, `namecn`) VALUES
(1, 'san-pham-cap-1', NULL, NULL, '', NULL, '', NULL, 'Sản phẩm cấp 1', NULL, NULL, NULL, 1, NULL, 'hienthi', 'san-pham', 1777088838, 0, NULL, '2026-04-25 03:47:18', '2026-04-25 03:47:18', NULL, NULL, NULL, NULL, NULL),
(2, 'san-pham-cap-1-2', NULL, NULL, NULL, NULL, NULL, NULL, 'Sản phẩm cấp 1-2', NULL, NULL, NULL, 2, NULL, 'hienthi', 'san-pham', 0, 0, NULL, '2026-04-25 03:48:45', '2026-04-25 03:48:45', NULL, NULL, NULL, NULL, NULL),
(3, 'san-pham-cap-1-3', NULL, NULL, NULL, NULL, NULL, NULL, 'Sản phẩm cấp 1-3', NULL, NULL, NULL, 3, NULL, 'hienthi', 'san-pham', 0, 0, NULL, '2026-04-25 03:48:48', '2026-04-25 03:48:48', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product_properties`
--

CREATE TABLE `table_product_properties` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `id_properties` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regular_price` int DEFAULT '0',
  `sale_price` int DEFAULT '0',
  `number` int DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product_sale`
--

CREATE TABLE `table_product_sale` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `id_color` int DEFAULT '0',
  `id_size` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product_sub`
--

CREATE TABLE `table_product_sub` (
  `id` int UNSIGNED NOT NULL,
  `id_list` int DEFAULT '0',
  `id_cat` int DEFAULT '0',
  `id_item` int DEFAULT '0',
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_product_tags`
--

CREATE TABLE `table_product_tags` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `id_tags` int DEFAULT '0',
  `created_at` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_properties`
--

CREATE TABLE `table_properties` (
  `id` int NOT NULL,
  `id_list` int DEFAULT '0',
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_properties_list`
--

CREATE TABLE `table_properties_list` (
  `id` int NOT NULL,
  `id_list` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_pushonesignal`
--

CREATE TABLE `table_pushonesignal` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `date_created` int DEFAULT '0',
  `numb` int DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_roles`
--

CREATE TABLE `table_roles` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '1',
  `root` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_roles`
--

INSERT INTO `table_roles` (`id`, `name`, `created_at`, `updated_at`, `status`, `numb`, `root`) VALUES
(1, 'Quyền quản trị ', '2024-05-10 08:07:30', '2026-03-11 01:15:51', 'hienthi', 1, 0),
(4, 'Quyền Sản Phẩm', '2024-05-13 03:24:05', '2026-01-14 01:41:54', 'hienthi', 1, 0),
(5, 'Admin', '2024-05-13 03:24:05', '2024-05-13 03:24:05', 'hienthi', 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_role_has_permissions`
--

CREATE TABLE `table_role_has_permissions` (
  `role_id` int UNSIGNED NOT NULL,
  `permission_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_role_has_permissions`
--

INSERT INTO `table_role_has_permissions` (`role_id`, `permission_id`) VALUES
(4, 45),
(4, 46),
(1, 48),
(4, 48),
(1, 49),
(1, 50),
(4, 50),
(4, 62),
(4, 68),
(4, 71),
(4, 77),
(4, 78),
(4, 79),
(4, 80),
(4, 82),
(4, 83),
(1, 84),
(4, 84),
(1, 85),
(4, 85),
(4, 86),
(1, 87),
(4, 87),
(1, 171),
(1, 172),
(1, 173),
(1, 177);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_seo`
--

CREATE TABLE `table_seo` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `com` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `act` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titlevi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keywordsvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descriptionvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `titleen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keywordsen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descriptionen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `schemavi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `schemaen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `seo_focusvi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `seo_focusen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `options` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `titlecn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keywordscn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descriptioncn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `schemacn` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `seo_focuscn` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Đang đổ dữ liệu cho bảng `table_seo`
--

INSERT INTO `table_seo` (`id`, `id_parent`, `com`, `act`, `type`, `titlevi`, `keywordsvi`, `descriptionvi`, `titleen`, `keywordsen`, `descriptionen`, `schemavi`, `schemaen`, `seo_focusvi`, `seo_focusen`, `meta`, `options`, `titlecn`, `keywordscn`, `descriptioncn`, `schemacn`, `seo_focuscn`) VALUES
(1, 4, 'static', 'save', 'gioi-thieu', '', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 5, 'static', 'save', 'lien-he', '', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 1, 'news', 'save', 'chinh-sach', '', '', '', NULL, NULL, NULL, '', NULL, '', NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 2, 'news', 'save', 'chinh-sach', '', '', '', NULL, NULL, NULL, '', NULL, '', NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 3, 'news', 'save', 'chinh-sach', '', '', '', NULL, NULL, NULL, '', NULL, '', NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(7, 4, 'news', 'save', 'chinh-sach', '', '', '', NULL, NULL, NULL, '', NULL, '', NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(8, 5, 'news', 'save', 'tin-tuc', '', '', '', NULL, NULL, NULL, '', NULL, '', NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(9, 1, 'product-list', 'save', 'san-pham', '', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(10, 1, 'product-cat', 'save', 'san-pham', '', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL),
(11, 1, 'product', 'save', 'san-pham', '', '', '', NULL, NULL, NULL, '', NULL, '', NULL, '{\"metaindex\":\"index\",\"metaorder\":\"\"}', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_seopage`
--

CREATE TABLE `table_seopage` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titlevi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keywordsvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descriptionvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `titleen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keywordsen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descriptionen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `date_created` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_updated` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titlecn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keywordscn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descriptioncn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_setting`
--

CREATE TABLE `table_setting` (
  `id` int NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `mastertool` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `headjs` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `bodyjs` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `addressvi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `addressen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `analytics` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `security` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `addresscn` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_setting`
--

INSERT INTO `table_setting` (`id`, `options`, `mastertool`, `headjs`, `bodyjs`, `namevi`, `nameen`, `addressvi`, `addressen`, `analytics`, `type`, `security`, `updated_at`, `created_at`, `namecn`, `addresscn`) VALUES
(1, '{\"mailertype\":\"1\",\"ip_host\":\"120.72.119.29\",\"port_host\":\"25\",\"secure_host\":\"tls\",\"email_host\":\"no-replay@lucphat.com\",\"password_host\":\"KUV2GqzF\",\"host_gmail\":\"smtp.gmail.com\",\"port_gmail\":\"587\",\"secure_gmail\":\"tls\",\"email_gmail\":\"noreply28102001@gmail.com\",\"password_gmail\":\"abjyfvitmusulbhi\",\"lang_default\":\"vi\",\"email\":\"test@gmail.com\",\"hotline\":\"0909090909\",\"phone\":\"0909090909\",\"zalo\":\"0909090909\",\"oaidzalo\":\"\",\"website\":\"http:\\/\\/website.com.vn\\/\",\"fanpage\":\"https:\\/\\/www.facebook.com\\/MetaVietnam\\/\",\"coords\":\"10.824766792072863, 106.59491702801415\",\"link_googlemaps\":\"https:\\/\\/maps.app.goo.gl\\/u2hEG3nA32sFSdjY9\",\"worktime\":\"Th\\u1ee9 2 - Ch\\u1ee7 Nh\\u1eadt: 8:00 AM - 10:10 PM\",\"coords_iframe\":\"<iframe src=\\\"https:\\/\\/www.google.com\\/maps\\/embed?pb=!1m18!1m12!1m3!1d597106.8466226676!2d106.36557742816204!3d10.754618146682711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2sHo%20Chi%20Minh%20City%2C%20Vietnam!5e1!3m2!1sen!2s!4v1765958914817!5m2!1sen!2s\\\" width=\\\"600\\\" height=\\\"450\\\" style=\\\"border:0;\\\" allowfullscreen=\\\"\\\" loading=\\\"lazy\\\" referrerpolicy=\\\"no-referrer-when-downgrade\\\"><\\/iframe>\",\"admin_url\":\"admin\",\"login\":\"1\",\"keyai\":\"AIzaSyAiPBs9SpTp19u760YsvNmiuUCYRn0ybRY,AIzaSyBOt-HLgQaha-csNCovg_yYGRode47CXrI,AIzaSyCg6t3ZuJD_GcydOo-tzMCUzKP2YnsI63w,AIzaSyDqHkn-IYN1fGEuInDVy1VpQT76RUd2JVo,AIzaSyBset0xQFBIBo1QQoXgaN3YPc39HX_lu1g,AIzaSyCShW8A_ZLNbKRLTuE9Zj82Ff0ZL83RFO0,IzaSyB4eCfSPkmz2UIwCXz9UBoL9dfnLVLLIo8,AIzaSyCkrDeXKLelQA2Ghx2U-FrSUkUtGjtSEi8,AIzaSyBIhs1Stmh6OhvglTjl37l2iiK6tiukTkY,AIzaSyCdUFTbySpbS2RXdJDPruBmV4HnBgXYV6o,AIzaSyDbe3ujhkx7G_Nq9G48-I3tU2ppYNH8eTs,AIzaSyBVp77xKVIZs27rP_hRT77igJtJuMq0EQY,AIzaSyD-8GtNc1Yp4XvrgzBmW5g3Qjh97fvZ4GE\"}', '', '', '', 'Company Name', 'Company Name en', 'Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh', 'Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh', '', 'cau-hinh', 0, '2026-03-23 23:46:44', '2024-04-21 21:33:11', 'Company Name cn', 'Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_size`
--

CREATE TABLE `table_size` (
  `id` int UNSIGNED NOT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_slug`
--

CREATE TABLE `table_slug` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `com` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `act` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `controller` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_publish` timestamp NULL DEFAULT NULL,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Đang đổ dữ liệu cho bảng `table_slug`
--

INSERT INTO `table_slug` (`id`, `id_parent`, `namevi`, `nameen`, `slugvi`, `slugen`, `com`, `act`, `type`, `model`, `controller`, `created_at`, `updated_at`, `date_publish`, `namecn`, `slugcn`, `deleted_at`) VALUES
(370, 3, NULL, NULL, 'san-pham-cap-1-3', NULL, 'product-list', 'save', 'san-pham', '\\NASANICORE\\Models\\ProductListModel', '\\NASANICORE\\Controllers\\Web\\ProductController', '2026-04-25 03:48:48', '2026-04-25 03:48:48', NULL, NULL, NULL, NULL),
(371, 1, 'Bài viết sản phẩm', NULL, 'bai-viet-san-pham', NULL, 'product', 'save', 'san-pham', '\\NASANICORE\\Models\\ProductModel', '\\NASANICORE\\Controllers\\Web\\ProductController', '2026-04-25 03:50:52', '2026-04-25 03:50:52', NULL, NULL, NULL, NULL),
(369, 2, NULL, NULL, 'san-pham-cap-1-2', NULL, 'product-list', 'save', 'san-pham', '\\NASANICORE\\Models\\ProductListModel', '\\NASANICORE\\Controllers\\Web\\ProductController', '2026-04-25 03:48:45', '2026-04-25 03:48:45', NULL, NULL, NULL, NULL),
(368, 1, 'Sản phẩm cấp 2', NULL, 'san-pham-cap-2', NULL, 'product-cat', 'save', 'san-pham', '\\NASANICORE\\Models\\ProductCatModel', '\\NASANICORE\\Controllers\\Web\\ProductController', '2026-04-25 03:47:39', '2026-04-25 03:47:39', NULL, NULL, NULL, NULL),
(367, 1, 'Sản phẩm cấp 1', NULL, 'san-pham-cap-1', NULL, 'product-list', 'save', 'san-pham', '\\NASANICORE\\Models\\ProductListModel', '\\NASANICORE\\Controllers\\Web\\ProductController', '2026-04-25 03:47:18', '2026-04-25 03:47:18', NULL, NULL, NULL, NULL),
(365, 4, 'Chính sách khách hàng', NULL, 'chinh-sach-khach-hang', NULL, 'news', 'save', 'chinh-sach', '\\NASANICORE\\Models\\NewsModel', '\\NASANICORE\\Controllers\\Web\\NewsController', '2026-04-25 03:45:46', '2026-04-25 03:45:46', NULL, NULL, NULL, NULL),
(366, 5, 'Tiêu đề bài viết', NULL, 'tieu-de-bai-viet', NULL, 'news', 'save', 'tin-tuc', '\\NASANICORE\\Models\\NewsModel', '\\NASANICORE\\Controllers\\Web\\NewsController', '2026-04-25 03:46:29', '2026-04-25 03:46:29', NULL, NULL, NULL, NULL),
(364, 3, 'Chính sách vận chuyển', NULL, 'chinh-sach-van-chuyen', NULL, 'news', 'save', 'chinh-sach', '\\NASANICORE\\Models\\NewsModel', '\\NASANICORE\\Controllers\\Web\\NewsController', '2026-04-25 03:45:31', '2026-04-25 03:45:31', NULL, NULL, NULL, NULL),
(363, 2, 'Chính sách đổi trả', NULL, 'chinh-sach-doi-tra', NULL, 'news', 'save', 'chinh-sach', '\\NASANICORE\\Models\\NewsModel', '\\NASANICORE\\Controllers\\Web\\NewsController', '2026-04-25 03:45:16', '2026-04-25 03:45:16', NULL, NULL, NULL, NULL),
(359, 1, 'Chính sách bảo hành', NULL, 'chinh-sach-bao-hanh', NULL, 'news', 'save', 'chinh-sach', '\\NASANICORE\\Models\\NewsModel', '\\NASANICORE\\Controllers\\Web\\NewsController', '2026-04-25 03:44:41', '2026-04-25 03:44:41', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_static`
--

CREATE TABLE `table_static` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_attach` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `options2` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_static`
--

INSERT INTO `table_static` (`id`, `photo`, `options`, `slugvi`, `slugen`, `contenten`, `contentvi`, `descen`, `descvi`, `nameen`, `namevi`, `file_attach`, `type`, `status`, `date_created`, `created_at`, `updated_at`, `date_updated`, `deleted_at`, `options2`, `slugcn`, `contentcn`, `desccn`, `namecn`) VALUES
(1, NULL, NULL, NULL, NULL, NULL, '&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Địa chỉ: Công viên phần mềm Quang Trung, Phường Trung Mỹ Tây, Thành phố Hồ Chí Minh&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Hotline: 0999 999 999&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Email: Email@gmail.com&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;MST: 123444555&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Website: www.tenmiencuaban.com&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n', NULL, NULL, NULL, 'Thông tin liên hệ', NULL, 'footer', 'hienthi', 1776333006, '2026-04-16 09:50:06', '2026-04-25 03:40:57', 1777088457, NULL, NULL, NULL, NULL, NULL, NULL),
(2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'chào mừng bạn đến với website của chúng tôi', NULL, 'loi-gioi-thieu', 'hienthi', 1777088301, '2026-04-25 03:38:21', '2026-04-25 03:38:21', 0, NULL, NULL, NULL, NULL, NULL, NULL),
(3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'TEXT', NULL, 'BANNER HEADER', NULL, 'banner-header', 'hienthi', 1777088333, '2026-04-25 03:38:53', '2026-04-25 03:38:53', 0, NULL, NULL, NULL, NULL, NULL, NULL),
(4, NULL, NULL, NULL, NULL, NULL, '&lt;p&gt;Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.&lt;/p&gt;\r\n\r\n&lt;p&gt;Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.&lt;/p&gt;\r\n', NULL, 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', NULL, 'NAME INTRO', NULL, 'gioi-thieu', 'hienthi', 1777088504, '2026-04-25 03:41:44', '2026-04-25 03:41:44', 0, NULL, NULL, NULL, NULL, NULL, NULL),
(5, NULL, NULL, NULL, NULL, NULL, '&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Địa chỉ: Công viên phần mềm Quang Trung, Phường Trung Mỹ Tây, Thành phố Hồ Chí Minh&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Hotline: 0999 999 999&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Email: Email@gmail.com&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;MST: 123444555&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Website: www.tenmiencuaban.com&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n', NULL, NULL, NULL, 'NAME CONTACT', NULL, 'lien-he', 'hienthi', 1777088606, '2026-04-25 03:43:26', '2026-04-25 03:43:40', 1777088619, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_tags`
--

CREATE TABLE `table_tags` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `slugcn` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contentcn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desccn` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `namecn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user`
--

CREATE TABLE `table_user` (
  `id` int UNSIGNED NOT NULL,
  `id_permission` int DEFAULT '0',
  `username` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirm_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fullname` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` tinyint(1) DEFAULT '0',
  `login_session` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastlogin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` tinyint(1) DEFAULT '1',
  `secret_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birthday` int DEFAULT '0',
  `numb` int DEFAULT '0',
  `remember_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_user`
--

INSERT INTO `table_user` (`id`, `id_permission`, `username`, `password`, `confirm_code`, `avatar`, `fullname`, `phone`, `email`, `address`, `gender`, `login_session`, `user_token`, `lastlogin`, `status`, `role`, `secret_key`, `birthday`, `numb`, `remember_token`) VALUES
(1, 0, 'admin', '$2y$10$9LVOY7DyQ9wPimrbrbdFBOIy1J1XN.riLH0MWwQoMUMW/CMyjK8BK', '', '1776327274luffy-gear-5-vector-artwork-1-2993.jpg', 'Administrator', '0939513667', 'adzmin@gmail.com', '222 huỳnh thị na', 1, '7e4a4960f3cd5377dbf8df21bc657a00', '76ff5a5ad0ed6f33364e651ea473f12c', '1776820567', 'hienthi', 3, NULL, 1607446800, 1, ''),
(158, 0, 'admin-v2', '$2y$10$9LVOY7DyQ9wPimrbrbdFBOIy1J1XN.riLH0MWwQoMUMW/CMyjK8BK', '', '1723254922LOGO-DIEN-MAY-XANH-done-01-1400x647.png', 'Administrator', '0939513667', 'admin@gmail.com', '222 huỳnh thị na', 1, '4a62fe7220c731452c5d805c53bf4560', 'd14fc7deea18d000626336900a6216e1', '1774861640', 'hienthi', 3, NULL, 1607619600, 1, '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_has_permissions`
--

CREATE TABLE `table_user_has_permissions` (
  `permission_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_has_roles`
--

CREATE TABLE `table_user_has_roles` (
  `role_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_user_has_roles`
--

INSERT INTO `table_user_has_roles` (`role_id`, `user_id`) VALUES
(5, 1),
(5, 158);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_limit`
--

CREATE TABLE `table_user_limit` (
  `id` int NOT NULL,
  `login_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `login_attempts` int NOT NULL,
  `attempt_time` int NOT NULL,
  `locked_time` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_user_limit`
--

INSERT INTO `table_user_limit` (`id`, `login_ip`, `login_attempts`, `attempt_time`, `locked_time`) VALUES
(2, '::1', 0, 1768203429, 0),
(3, '113.161.89.144', 0, 1769763841, 0),
(4, '113.161.88.45', 0, 1772845577, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_log`
--

CREATE TABLE `table_user_log` (
  `id` int UNSIGNED NOT NULL,
  `id_user` int DEFAULT '0',
  `auditable_id` int NOT NULL DEFAULT '0',
  `model` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0.0.0.0',
  `timelog` int DEFAULT '0',
  `user_agent` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `login_session` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastlogin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `operation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_user_log`
--

INSERT INTO `table_user_log` (`id`, `id_user`, `auditable_id`, `model`, `data`, `ip`, `timelog`, `user_agent`, `login_session`, `lastlogin`, `operation`, `device`, `updated_at`, `created_at`) VALUES
(178, 1, 0, 'NASANICORE\\Models\\SettingModel', '{\"options\":\"{\\\"mailertype\\\":\\\"1\\\",\\\"ip_host\\\":\\\"120.72.119.29\\\",\\\"port_host\\\":\\\"25\\\",\\\"secure_host\\\":\\\"tls\\\",\\\"email_host\\\":\\\"no-replay@lucphat.com\\\",\\\"password_host\\\":\\\"KUV2GqzF\\\",\\\"host_gmail\\\":\\\"smtp.gmail.com\\\",\\\"port_gmail\\\":\\\"587\\\",\\\"secure_gmail\\\":\\\"tls\\\",\\\"email_gmail\\\":\\\"noreply28102001@gmail.com\\\",\\\"password_gmail\\\":\\\"abjyfvitmusulbhi\\\",\\\"lang_default\\\":\\\"vi\\\",\\\"email\\\":\\\"test@gmail.com\\\",\\\"hotline\\\":\\\"0909090909\\\",\\\"phone\\\":\\\"0909090909\\\",\\\"zalo\\\":\\\"0909090909\\\",\\\"oaidzalo\\\":\\\"\\\",\\\"website\\\":\\\"http:\\\\\\/\\\\\\/website.com.vn\\\\\\/\\\",\\\"fanpage\\\":\\\"https:\\\\\\/\\\\\\/www.facebook.com\\\\\\/MetaVietnam\\\\\\/\\\",\\\"coords\\\":\\\"10.824766792072863, 106.59491702801415\\\",\\\"link_googlemaps\\\":\\\"https:\\\\\\/\\\\\\/maps.app.goo.gl\\\\\\/u2hEG3nA32sFSdjY9\\\",\\\"worktime\\\":\\\"Th\\\\u1ee9 2 - Ch\\\\u1ee7 Nh\\\\u1eadt: 8:00 AM - 10:10 PM\\\",\\\"coords_iframe\\\":\\\"<iframe src=\\\\\\\"https:\\\\\\/\\\\\\/www.google.com\\\\\\/maps\\\\\\/embed?pb=!1m18!1m12!1m3!1d597106.8466226676!2d106.36557742816204!3d10.754618146682711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2sHo%20Chi%20Minh%20City%2C%20Vietnam!5e1!3m2!1sen!2s!4v1765958914817!5m2!1sen!2s\\\\\\\" width=\\\\\\\"600\\\\\\\" height=\\\\\\\"450\\\\\\\" style=\\\\\\\"border:0;\\\\\\\" allowfullscreen=\\\\\\\"\\\\\\\" loading=\\\\\\\"lazy\\\\\\\" referrerpolicy=\\\\\\\"no-referrer-when-downgrade\\\\\\\"><\\\\\\/iframe>\\\",\\\"admin_url\\\":\\\"admin\\\",\\\"login\\\":\\\"1\\\",\\\"keyai\\\":\\\"AIzaSyAiPBs9SpTp19u760YsvNmiuUCYRn0ybRY,AIzaSyBOt-HLgQaha-csNCovg_yYGRode47CXrI,AIzaSyCg6t3ZuJD_GcydOo-tzMCUzKP2YnsI63w,AIzaSyDqHkn-IYN1fGEuInDVy1VpQT76RUd2JVo,AIzaSyBset0xQFBIBo1QQoXgaN3YPc39HX_lu1g,AIzaSyCShW8A_ZLNbKRLTuE9Zj82Ff0ZL83RFO0,IzaSyB4eCfSPkmz2UIwCXz9UBoL9dfnLVLLIo8,AIzaSyCkrDeXKLelQA2Ghx2U-FrSUkUtGjtSEi8,AIzaSyBIhs1Stmh6OhvglTjl37l2iiK6tiukTkY,AIzaSyCdUFTbySpbS2RXdJDPruBmV4HnBgXYV6o,AIzaSyDbe3ujhkx7G_Nq9G48-I3tU2ppYNH8eTs,AIzaSyBVp77xKVIZs27rP_hRT77igJtJuMq0EQY,AIzaSyD-8GtNc1Yp4XvrgzBmW5g3Qjh97fvZ4GE\\\"}\",\"namevi\":\"Company Name\",\"addressvi\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"nameen\":\"Company Name en\",\"addressen\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"namecn\":\"Company Name cn\",\"addresscn\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"analytics\":\"\",\"mastertool\":\"\",\"headjs\":\"\",\"bodyjs\":\"\",\"security\":0}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Setting', 'desktop', '2026-03-07 01:53:47', '2026-03-07 01:53:47'),
(177, 1, 0, 'NASANICORE\\Models\\SettingModel', '{\"options\":\"{\\\"mailertype\\\":\\\"1\\\",\\\"ip_host\\\":\\\"120.72.119.29\\\",\\\"port_host\\\":\\\"25\\\",\\\"secure_host\\\":\\\"tls\\\",\\\"email_host\\\":\\\"no-replay@lucphat.com\\\",\\\"password_host\\\":\\\"KUV2GqzF\\\",\\\"host_gmail\\\":\\\"smtp.gmail.com\\\",\\\"port_gmail\\\":\\\"587\\\",\\\"secure_gmail\\\":\\\"tls\\\",\\\"email_gmail\\\":\\\"noreply28102001@gmail.com\\\",\\\"password_gmail\\\":\\\"abjyfvitmusulbhi\\\",\\\"lang_default\\\":\\\"cn\\\",\\\"email\\\":\\\"test@gmail.com\\\",\\\"hotline\\\":\\\"0909090909\\\",\\\"phone\\\":\\\"0909090909\\\",\\\"zalo\\\":\\\"0909090909\\\",\\\"oaidzalo\\\":\\\"\\\",\\\"website\\\":\\\"http:\\\\\\/\\\\\\/website.com.vn\\\\\\/\\\",\\\"fanpage\\\":\\\"https:\\\\\\/\\\\\\/www.facebook.com\\\\\\/MetaVietnam\\\\\\/\\\",\\\"coords\\\":\\\"10.824766792072863, 106.59491702801415\\\",\\\"link_googlemaps\\\":\\\"https:\\\\\\/\\\\\\/maps.app.goo.gl\\\\\\/u2hEG3nA32sFSdjY9\\\",\\\"worktime\\\":\\\"Th\\\\u1ee9 2 - Ch\\\\u1ee7 Nh\\\\u1eadt: 8:00 AM - 10:10 PM\\\",\\\"coords_iframe\\\":\\\"<iframe src=\\\\\\\"https:\\\\\\/\\\\\\/www.google.com\\\\\\/maps\\\\\\/embed?pb=!1m18!1m12!1m3!1d597106.8466226676!2d106.36557742816204!3d10.754618146682711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2sHo%20Chi%20Minh%20City%2C%20Vietnam!5e1!3m2!1sen!2s!4v1765958914817!5m2!1sen!2s\\\\\\\" width=\\\\\\\"600\\\\\\\" height=\\\\\\\"450\\\\\\\" style=\\\\\\\"border:0;\\\\\\\" allowfullscreen=\\\\\\\"\\\\\\\" loading=\\\\\\\"lazy\\\\\\\" referrerpolicy=\\\\\\\"no-referrer-when-downgrade\\\\\\\"><\\\\\\/iframe>\\\",\\\"admin_url\\\":\\\"admin\\\",\\\"login\\\":\\\"1\\\",\\\"keyai\\\":\\\"AIzaSyAiPBs9SpTp19u760YsvNmiuUCYRn0ybRY,AIzaSyBOt-HLgQaha-csNCovg_yYGRode47CXrI,AIzaSyCg6t3ZuJD_GcydOo-tzMCUzKP2YnsI63w,AIzaSyDqHkn-IYN1fGEuInDVy1VpQT76RUd2JVo,AIzaSyBset0xQFBIBo1QQoXgaN3YPc39HX_lu1g,AIzaSyCShW8A_ZLNbKRLTuE9Zj82Ff0ZL83RFO0,IzaSyB4eCfSPkmz2UIwCXz9UBoL9dfnLVLLIo8,AIzaSyCkrDeXKLelQA2Ghx2U-FrSUkUtGjtSEi8,AIzaSyBIhs1Stmh6OhvglTjl37l2iiK6tiukTkY,AIzaSyCdUFTbySpbS2RXdJDPruBmV4HnBgXYV6o,AIzaSyDbe3ujhkx7G_Nq9G48-I3tU2ppYNH8eTs,AIzaSyBVp77xKVIZs27rP_hRT77igJtJuMq0EQY,AIzaSyD-8GtNc1Yp4XvrgzBmW5g3Qjh97fvZ4GE\\\"}\",\"namevi\":\"Company Name\",\"addressvi\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"nameen\":\"Company Name en\",\"addressen\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"namecn\":\"Company Name cn\",\"addresscn\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"analytics\":\"\",\"mastertool\":\"\",\"headjs\":\"\",\"bodyjs\":\"\",\"security\":0}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Setting', 'desktop', '2026-03-07 01:52:38', '2026-03-07 01:52:38'),
(176, 1, 0, NULL, NULL, '113.161.88.45', 1772848155, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:49:15', '2026-03-07 01:49:15'),
(175, 1, 0, NULL, NULL, '113.161.88.45', 1772848011, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:46:51', '2026-03-07 01:46:51'),
(148, 1, 0, NULL, NULL, '113.161.88.45', 1772783577, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-06 07:52:57', '2026-03-06 07:52:57'),
(149, 1, 0, NULL, NULL, '113.161.84.147', 1772843455, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 00:30:55', '2026-03-07 00:30:55'),
(150, 1, 0, NULL, NULL, '113.161.88.45', 1772845547, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:05:48', '2026-03-07 01:05:48'),
(151, 1, 0, NULL, NULL, '113.161.89.144', 1772845550, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '94a343e2a011497bb1e5ea37fd34b75b', '1773192845', 'login', 'desktop', '2026-03-11 01:34:05', '2026-03-07 01:05:50'),
(152, 1, 0, NULL, NULL, '113.161.88.45', 1772845559, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '5f9fc669b6aa623014bd612157de3114', '1773191760', 'login', 'desktop', '2026-03-11 01:16:00', '2026-03-07 01:05:59'),
(153, 1, 0, NULL, NULL, '113.161.89.144', 1772845561, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:06:01', '2026-03-07 01:06:01'),
(154, 1, 0, NULL, NULL, '113.161.88.45', 1772845581, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:06:21', '2026-03-07 01:06:21'),
(155, 1, 0, NULL, NULL, '113.161.89.144', 1772845584, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:06:24', '2026-03-07 01:06:24'),
(156, 1, 0, NULL, NULL, '113.161.89.144', 1772845586, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:06:26', '2026-03-07 01:06:26'),
(157, 1, 0, NULL, NULL, '113.161.89.144', 1772845594, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'c37c51c1c2aa68692060055c2bb6a49f', '1773287703', 'login', 'desktop', '2026-03-12 03:55:03', '2026-03-07 01:06:34'),
(158, 1, 0, NULL, NULL, '113.161.89.144', 1772845637, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:07:17', '2026-03-07 01:07:17'),
(159, 1, 0, NULL, NULL, '113.161.89.144', 1772845659, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', NULL, NULL, 'login', 'desktop', '2026-03-07 01:07:39', '2026-03-07 01:07:39'),
(160, 1, 0, NULL, NULL, '113.161.88.45', 1772845719, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 01:08:39', '2026-03-07 01:08:39'),
(161, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":560,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"namevi\":\"Xe yamaha 1-558-559-560\",\"code\":\"sp001\",\"regular_price\":600000,\"discount\":67,\"sale_price\":200000,\"numb\":1,\"status\":\"\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:57.000000Z\",\"updated_at\":\"2026-03-04T04:13:15.000000Z\",\"date_updated\":1769223646,\"deleted_at\":null,\"view\":0,\"photo2\":null,\"date_publish\":\"2026-01-24 10:00:46\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-03-07 01:11:12', '2026-03-07 01:11:12'),
(162, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_created\":1772845896}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Tags', 'desktop', '2026-03-07 01:11:36', '2026-03-07 01:11:36'),
(163, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772845914}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 01:11:54', '2026-03-07 01:11:54'),
(164, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;Sản phẩm test test test test&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-07 08:14:40\",\"code\":\"sp001\",\"regular_price\":\"600000\",\"sale_price\":\"200000\",\"discount\":\"67\",\"status\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1772846080}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-07 01:14:40', '2026-03-07 01:14:40'),
(165, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"Tags vi\",\"nameen\":\"Tags en\",\"namecn\":\"Tags cn\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"tags-vi\",\"slugen\":\"tags-en\",\"slugcn\":\"tags-cn\",\"type\":\"san-pham\",\"date_updated\":1772846157}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 01:15:57', '2026-03-07 01:15:57'),
(166, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"Về chúng tôi\",\"descvi\":\"Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.\\r\\nNgay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.\\r\\nSản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.\",\"contentvi\":\"&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"about\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"\",\"desccn\":\"\",\"contentcn\":\"\",\"status\":\"\",\"type\":\"gioi-thieu\",\"date_updated\":1772846545}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-03-07 01:22:25', '2026-03-07 01:22:25'),
(167, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"Về chúng tôi\",\"descvi\":\"Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.\\r\\nNgay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.\\r\\nSản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.\",\"contentvi\":\"&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"about\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"\",\"desccn\":\"\",\"contentcn\":\"\",\"status\":\"\",\"type\":\"gioi-thieu\",\"date_updated\":1772846567}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-03-07 01:22:47', '2026-03-07 01:22:47'),
(168, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;Sản phẩm test test test test&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-07 08:23:28\",\"code\":\"sp001\",\"regular_price\":\"600000\",\"sale_price\":\"200000\",\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"13,17,21\",\"list_properties\":\"7,8\",\"date_updated\":1772846608}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-07 01:23:28', '2026-03-07 01:23:28'),
(169, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;Sản phẩm test test test test&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-07 08:23:50\",\"code\":\"sp001\",\"regular_price\":\"600000\",\"sale_price\":\"200000\",\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"21\",\"list_properties\":\"7\",\"date_updated\":1772846630}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-07 01:23:50', '2026-03-07 01:23:50'),
(170, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;Sản phẩm test test test test&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-07 08:24:08\",\"code\":\"sp001\",\"regular_price\":\"600000\",\"sale_price\":\"200000\",\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1772846648}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-07 01:24:08', '2026-03-07 01:24:08'),
(171, 1, 0, NULL, '\"\"', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', NULL, NULL, 'Delete folder /home/demonina/domains/demo.nasani.com.vn/public_html/source_lite/upload/news/2026', 'desktop', '2026-03-07 01:33:49', '2026-03-07 01:33:49'),
(172, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"dhfhdjh\",\"nameen\":\"kghjkhkl\",\"namecn\":\"lhjklhjl\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"dhfhdjh\",\"slugen\":\"kghjkhkl\",\"slugcn\":\"lhjklhjl\",\"type\":\"san-pham\",\"date_created\":1772847933}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Tags', 'desktop', '2026-03-07 01:45:33', '2026-03-07 01:45:33'),
(173, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"dhfhdjh\",\"nameen\":\"kghjkhkl\",\"namecn\":\"lhjklhjl\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"dhfhdjh\",\"slugen\":\"kghjkhkl\",\"slugcn\":\"lhjklhjl\",\"type\":\"san-pham\",\"date_updated\":1772847941}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 01:45:41', '2026-03-07 01:45:41'),
(174, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"id\":21,\"photo\":\"news\\/dv3.png\",\"options\":null,\"slugvi\":\"dhfhdjh\",\"slugen\":\"kghjkhkl\",\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":\"kghjkhkl\",\"namevi\":\"dhfhdjh\",\"numb\":1,\"type\":\"san-pham\",\"status\":\"noibat,hienthi\",\"date_created\":1772847933,\"created_at\":\"2026-03-07T01:45:33.000000Z\",\"updated_at\":\"2026-03-07T01:45:41.000000Z\",\"date_updated\":1772847941,\"date_publish\":null,\"slugcn\":\"lhjklhjl\",\"contentcn\":null,\"desccn\":null,\"namecn\":\"lhjklhjl\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Tags', 'desktop', '2026-03-07 01:45:50', '2026-03-07 01:45:50'),
(147, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":560,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"namevi\":\"Xe yamaha 1-558-559-560\",\"code\":\"sp001\",\"regular_price\":100000,\"discount\":50,\"sale_price\":50000,\"numb\":1,\"status\":\"\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:57.000000Z\",\"updated_at\":\"2026-01-24T03:00:46.000000Z\",\"date_updated\":1769223646,\"deleted_at\":null,\"view\":0,\"photo2\":null,\"date_publish\":\"2026-01-24 10:00:46\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-03-04 04:12:48', '2026-03-04 04:12:48'),
(146, 1, 0, NULL, NULL, '113.161.88.45', 1772597560, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-04 04:12:40', '2026-03-04 04:12:40'),
(145, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha 1 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-03 08:55:56\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1\",\"slugen\":\"xe-yamaha-1-en\",\"slugcn\":\"xe-yamaha-1-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1772502956}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-03 01:55:56', '2026-03-03 01:55:56'),
(144, 1, 0, NULL, NULL, '113.161.89.144', 1772502937, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-03 01:55:37', '2026-03-03 01:55:37'),
(190, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772850217}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:23:37', '2026-03-07 02:23:37'),
(197, 1, 0, NULL, NULL, '113.161.88.45', 1773018458, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-09 01:07:38', '2026-03-09 01:07:38'),
(362, 1, 0, NULL, NULL, '::1', 1775874980, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-04-11 02:36:20', '2026-04-11 02:36:20'),
(143, 1, 0, NULL, NULL, '113.161.88.45', 1772502905, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-03 01:55:05', '2026-03-03 01:55:05'),
(179, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772848523}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 01:55:23', '2026-03-07 01:55:23'),
(180, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772848532}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 01:55:32', '2026-03-07 01:55:32'),
(181, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772848549}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 01:55:49', '2026-03-07 01:55:49'),
(182, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772848556}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 01:55:56', '2026-03-07 01:55:56'),
(183, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772849224}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:07:04', '2026-03-07 02:07:04'),
(184, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772849349}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:09:09', '2026-03-07 02:09:09'),
(185, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772849361}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:09:21', '2026-03-07 02:09:21'),
(186, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772849381}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:09:41', '2026-03-07 02:09:41'),
(187, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772849399}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:09:59', '2026-03-07 02:09:59'),
(188, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772849793}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:16:33', '2026-03-07 02:16:33'),
(189, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772850039}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:20:39', '2026-03-07 02:20:39'),
(191, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772850278}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:24:38', '2026-03-07 02:24:38'),
(192, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772850423}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:27:03', '2026-03-07 02:27:03'),
(193, 1, 0, NULL, NULL, '113.161.89.144', 1772850423, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-07 02:27:03', '2026-03-07 02:27:03'),
(194, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772850496}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:28:16', '2026-03-07 02:28:16'),
(195, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772850533}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:28:53', '2026-03-07 02:28:53'),
(196, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"bfhdfhd\",\"nameen\":\"jghjg\",\"namecn\":\"ghg\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"slugcn\":\"ghg\",\"type\":\"san-pham\",\"date_updated\":1772850561}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Tags', 'desktop', '2026-03-07 02:29:21', '2026-03-07 02:29:21'),
(198, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-09 14:24:06\",\"code\":\"sp001\",\"regular_price\":\"50000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773041046}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-09 07:24:06', '2026-03-09 07:24:06'),
(199, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-09 14:24:50\",\"code\":\"sp001\",\"regular_price\":\"50000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773041090}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-09 07:24:50', '2026-03-09 07:24:50'),
(200, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;hình ảnh&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-09 14:25:25\",\"code\":\"sp001\",\"regular_price\":\"50000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773041125}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-09 07:25:25', '2026-03-09 07:25:25'),
(201, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-09 14:26:41\",\"code\":\"sp001\",\"regular_price\":\"50000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773041201}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-09 07:26:41', '2026-03-09 07:26:41'),
(202, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"san pham test\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;img alt=&quot;&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/mov_bbb.mp4&quot; \\/&gt;&lt;\\/p&gt;\\r\\n\",\"nameen\":\"san pham test en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"san pham test cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-09 14:34:58\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"san-pham-test\",\"slugen\":\"san-pham-test-en\",\"slugcn\":\"san-pham-test-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_created\":1773041698}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Product', 'desktop', '2026-03-09 07:34:58', '2026-03-09 07:34:58'),
(203, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"san pham test\",\"descvi\":\"\",\"contentvi\":\"&lt;div class=&quot;ckeditor-html5-video&quot; style=&quot;text-align: center;&quot;&gt;\\r\\n&lt;video src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/1719024720mov_bbb%20(1).mp4&quot;&gt; &lt;\\/video&gt;\\r\\n&lt;\\/div&gt;\\r\\n\\r\\n&lt;p&gt;&lt;img alt=&quot;&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/mov_bbb.mp4&quot; \\/&gt;&lt;\\/p&gt;\\r\\n\",\"nameen\":\"san pham test en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"san pham test cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-09 14:45:28\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"san-pham-test\",\"slugen\":\"san-pham-test-en\",\"slugcn\":\"san-pham-test-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773042328}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-09 07:45:28', '2026-03-09 07:45:28'),
(204, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"san pham test\",\"descvi\":\"\",\"contentvi\":\"&lt;div class=&quot;ckeditor-html5-video&quot; data-responsive=&quot;true&quot; style=&quot;text-align: center;&quot;&gt;\\r\\n&lt;video autoplay=&quot;autoplay&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/1719024720mov_bbb%20(1).mp4&quot; style=&quot;max-width: 100%; height: auto;&quot;&gt; &lt;\\/video&gt;\\r\\n&lt;\\/div&gt;\\r\\n\\r\\n&lt;p&gt;&lt;img alt=&quot;&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/mov_bbb.mp4&quot; \\/&gt;&lt;\\/p&gt;\\r\\n\",\"nameen\":\"san pham test en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"san pham test cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-09 14:46:25\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"san-pham-test\",\"slugen\":\"san-pham-test-en\",\"slugcn\":\"san-pham-test-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773042385}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-09 07:46:25', '2026-03-09 07:46:25'),
(205, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"san pham test\",\"descvi\":\"\",\"contentvi\":\"&lt;div class=&quot;ckeditor-html5-video&quot; data-responsive=&quot;true&quot; style=&quot;text-align: center;&quot;&gt;\\r\\n&lt;video autoplay=&quot;autoplay&quot; controls=&quot;controls&quot; loop=&quot;loop&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/1719024720mov_bbb%20(1).mp4&quot; style=&quot;max-width: 100%; height: auto;&quot;&gt; &lt;\\/video&gt;\\r\\n&lt;\\/div&gt;\\r\\n\\r\\n&lt;p&gt;&lt;img alt=&quot;&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/mov_bbb.mp4&quot; \\/&gt;&lt;\\/p&gt;\\r\\n\",\"nameen\":\"san pham test en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"san pham test cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-09 14:53:31\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"san-pham-test\",\"slugen\":\"san-pham-test-en\",\"slugcn\":\"san-pham-test-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773042811}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-09 07:53:31', '2026-03-09 07:53:31');
INSERT INTO `table_user_log` (`id`, `id_user`, `auditable_id`, `model`, `data`, `ip`, `timelog`, `user_agent`, `login_session`, `lastlogin`, `operation`, `device`, `updated_at`, `created_at`) VALUES
(206, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":561,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":null,\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"san-pham-test\",\"slugen\":\"san-pham-test-en\",\"contenten\":\"\",\"contentvi\":\"&lt;div class=&quot;ckeditor-html5-video&quot; data-responsive=&quot;true&quot; style=&quot;text-align: center;&quot;&gt;\\r\\n&lt;video autoplay=&quot;autoplay&quot; controls=&quot;controls&quot; loop=&quot;loop&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/1719024720mov_bbb%20(1).mp4&quot; style=&quot;max-width: 100%; height: auto;&quot;&gt; &lt;\\/video&gt;\\r\\n&lt;\\/div&gt;\\r\\n\\r\\n&lt;p&gt;&lt;img alt=&quot;&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/mov_bbb.mp4&quot; \\/&gt;&lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"san pham test en\",\"namevi\":\"san pham test\",\"code\":\"Sp01\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":1773041698,\"created_at\":\"2026-03-09T07:34:58.000000Z\",\"updated_at\":\"2026-03-09T07:53:34.000000Z\",\"date_updated\":1773042811,\"deleted_at\":null,\"view\":9,\"photo2\":null,\"date_publish\":\"2026-03-09 14:53:31\",\"options2\":null,\"slugcn\":\"san-pham-test-cn\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"san pham test cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-03-09 08:46:44', '2026-03-09 08:46:44'),
(207, 1, 0, NULL, NULL, '113.161.88.45', 1773049188, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-09 09:39:48', '2026-03-09 09:39:48'),
(208, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"id\":20,\"photo\":\"product\\/2026\\/03\\/07\\/thue-xe-tu-lai-bh-1772850561.jpg\",\"options\":null,\"slugvi\":\"bfhdfhd\",\"slugen\":\"jghjg\",\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":\"jghjg\",\"namevi\":\"bfhdfhd\",\"numb\":1,\"type\":\"san-pham\",\"status\":\"noibat,hienthi\",\"date_created\":1772845896,\"created_at\":\"2026-03-07T01:11:36.000000Z\",\"updated_at\":\"2026-03-07T02:29:21.000000Z\",\"date_updated\":1772850561,\"date_publish\":null,\"slugcn\":\"ghg\",\"contentcn\":null,\"desccn\":null,\"namecn\":\"ghg\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Tags', 'desktop', '2026-03-10 01:57:54', '2026-03-10 01:57:54'),
(209, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"Tags sản phẩm\",\"nameen\":\"Tags sản phẩm en\",\"namecn\":\"Tags sản phẩm cn\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"tags-san-pham\",\"slugen\":\"tags-san-pham-en\",\"slugcn\":\"tags-san-pham-cn\",\"type\":\"san-pham\",\"date_created\":1773107907}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Tags', 'desktop', '2026-03-10 01:58:28', '2026-03-10 01:58:28'),
(210, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"id\":22,\"photo\":null,\"options\":null,\"slugvi\":\"tags-san-pham\",\"slugen\":\"tags-san-pham-en\",\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":\"Tags sản phẩm en\",\"namevi\":\"Tags sản phẩm\",\"numb\":1,\"type\":\"san-pham\",\"status\":\"noibat,hienthi\",\"date_created\":1773107907,\"created_at\":\"2026-03-10T01:58:28.000000Z\",\"updated_at\":\"2026-03-10T01:58:28.000000Z\",\"date_updated\":0,\"date_publish\":null,\"slugcn\":\"tags-san-pham-cn\",\"contentcn\":null,\"desccn\":null,\"namecn\":\"Tags sản phẩm cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Tags', 'desktop', '2026-03-10 01:58:34', '2026-03-10 01:58:34'),
(211, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"test tags\",\"nameen\":\"test tags en\",\"namecn\":\"test tags cn\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"test-tags\",\"slugen\":\"test-tags-en\",\"slugcn\":\"test-tags-cn\",\"type\":\"san-pham\",\"date_created\":1773108079}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Tags', 'desktop', '2026-03-10 02:01:19', '2026-03-10 02:01:19'),
(212, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"test tags\",\"nameen\":\"test tags en\",\"namecn\":\"test tags cn\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"test-tags\",\"slugen\":\"test-tags-en\",\"slugcn\":\"test-tags-cn\",\"type\":\"san-pham\",\"date_created\":1773108153}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Tags', 'desktop', '2026-03-10 02:02:33', '2026-03-10 02:02:33'),
(213, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"id\":24,\"photo\":null,\"options\":null,\"slugvi\":\"test-tags\",\"slugen\":\"test-tags-en\",\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":\"test tags en\",\"namevi\":\"test tags\",\"numb\":1,\"type\":\"san-pham\",\"status\":\"noibat,hienthi\",\"date_created\":1773108153,\"created_at\":\"2026-03-10T02:02:33.000000Z\",\"updated_at\":\"2026-03-10T02:02:33.000000Z\",\"deleted_at\":null,\"date_updated\":0,\"date_publish\":null,\"slugcn\":\"test-tags-cn\",\"contentcn\":null,\"desccn\":null,\"namecn\":\"test tags cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Tags', 'desktop', '2026-03-10 02:03:10', '2026-03-10 02:03:10'),
(214, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"id\":23,\"photo\":null,\"options\":null,\"slugvi\":\"test-tags\",\"slugen\":\"test-tags-en\",\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":\"test tags en\",\"namevi\":\"test tags\",\"numb\":1,\"type\":\"san-pham\",\"status\":\"noibat,hienthi\",\"date_created\":1773108079,\"created_at\":\"2026-03-10T02:01:19.000000Z\",\"updated_at\":\"2026-03-10T02:01:19.000000Z\",\"deleted_at\":null,\"date_updated\":0,\"date_publish\":null,\"slugcn\":\"test-tags-cn\",\"contentcn\":null,\"desccn\":null,\"namecn\":\"test tags cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Tags', 'desktop', '2026-03-10 02:03:13', '2026-03-10 02:03:13'),
(215, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"tags test\",\"nameen\":\"tags test en\",\"namecn\":\"tags test cn\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"tags-test\",\"slugen\":\"tags-test-en\",\"slugcn\":\"tags-test-cn\",\"type\":\"san-pham\",\"date_created\":1773108216}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Tags', 'desktop', '2026-03-10 02:03:36', '2026-03-10 02:03:36'),
(216, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"id\":25,\"photo\":null,\"options\":null,\"slugvi\":\"tags-test\",\"slugen\":\"tags-test-en\",\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":\"tags test en\",\"namevi\":\"tags test\",\"numb\":1,\"type\":\"san-pham\",\"status\":\"noibat,hienthi\",\"date_created\":1773108216,\"created_at\":\"2026-03-10T02:03:36.000000Z\",\"updated_at\":\"2026-03-10T02:03:36.000000Z\",\"deleted_at\":null,\"date_updated\":0,\"date_publish\":null,\"slugcn\":\"tags-test-cn\",\"contentcn\":null,\"desccn\":null,\"namecn\":\"tags test cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Tags', 'desktop', '2026-03-10 02:03:44', '2026-03-10 02:03:44'),
(217, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"namevi\":\"Tags san pham 1\",\"nameen\":\"Tags san pham 1 en\",\"namecn\":\"Tags san pham 1 cn\",\"numb\":\"1\",\"status\":\"noibat,hienthi\",\"slugvi\":\"tags-san-pham-1\",\"slugen\":\"tags-san-pham-1-en\",\"slugcn\":\"tags-san-pham-1-cn\",\"type\":\"san-pham\",\"date_created\":1773108963}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Tags', 'desktop', '2026-03-10 02:16:03', '2026-03-10 02:16:03'),
(218, 1, 0, 'NASANICORE\\Models\\TagsModel', '{\"id\":26,\"photo\":null,\"options\":null,\"slugvi\":\"tags-san-pham-1\",\"slugen\":\"tags-san-pham-1-en\",\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":\"Tags san pham 1 en\",\"namevi\":\"Tags san pham 1\",\"numb\":1,\"type\":\"san-pham\",\"status\":\"noibat,hienthi\",\"date_created\":1773108963,\"created_at\":\"2026-03-10T02:16:03.000000Z\",\"updated_at\":\"2026-03-10T02:16:03.000000Z\",\"deleted_at\":null,\"date_updated\":0,\"date_publish\":null,\"slugcn\":\"tags-san-pham-1-cn\",\"contentcn\":null,\"desccn\":null,\"namecn\":\"Tags san pham 1 cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Tags', 'desktop', '2026-03-10 02:16:06', '2026-03-10 02:16:06'),
(219, 1, 0, 'NASANICORE\\Models\\OrdersModel', '1', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Order', 'desktop', '2026-03-10 02:21:22', '2026-03-10 02:21:22'),
(220, 1, 0, 'NASANICORE\\Models\\OrdersModel', '1', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Order', 'desktop', '2026-03-10 02:31:19', '2026-03-10 02:31:19'),
(221, 1, 0, NULL, '\"\"', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete folder product/2026/01/14', 'desktop', '2026-03-10 02:35:43', '2026-03-10 02:35:43'),
(222, 1, 0, NULL, '\"\"', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete folder, product/2026/01/13', 'desktop', '2026-03-10 02:37:28', '2026-03-10 02:37:28'),
(223, 1, 0, '', '\"trash\\/product\\/2026\\/01\\/12\"', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete folder', 'desktop', '2026-03-10 02:38:28', '2026-03-10 02:38:28'),
(224, 1, 0, NULL, NULL, '113.161.84.147', 1773136636, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-10 09:57:16', '2026-03-10 09:57:16'),
(225, 1, 0, NULL, NULL, '113.161.88.45', 1773191394, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:09:54', '2026-03-11 01:09:54'),
(226, 1, 0, 'NASANICORE\\Models\\UserModel', '152', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update User', 'desktop', '2026-03-11 01:11:55', '2026-03-11 01:11:55'),
(227, 1, 0, 'NASANICORE\\Models\\UserModel', '153', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update User', 'desktop', '2026-03-11 01:12:10', '2026-03-11 01:12:10'),
(228, 152, 0, NULL, NULL, '113.161.88.45', 1773191540, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:12:20', '2026-03-11 01:12:20'),
(229, 1, 0, NULL, NULL, '113.161.88.45', 1773191551, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:12:31', '2026-03-11 01:12:31'),
(230, 152, 0, NULL, NULL, '113.161.88.45', 1773191623, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:13:43', '2026-03-11 01:13:43'),
(231, 152, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":562,\"id_list\":null,\"id_item\":null,\"id_cat\":null,\"id_sub\":null,\"id_brand\":0,\"photo\":null,\"icon\":null,\"options\":null,\"properties\":null,\"list_properties\":null,\"slugvi\":\"san-pham-test-562\",\"slugen\":\"san-pham-test-en-562\",\"contenten\":null,\"contentvi\":\"&lt;div class=&quot;ckeditor-html5-video&quot; data-responsive=&quot;true&quot; style=&quot;text-align: center;&quot;&gt;\\r\\n&lt;video autoplay=&quot;autoplay&quot; controls=&quot;controls&quot; loop=&quot;loop&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/1719024720mov_bbb%20(1).mp4&quot; style=&quot;max-width: 100%; height: auto;&quot;&gt; &lt;\\/video&gt;\\r\\n&lt;\\/div&gt;\\r\\n\\r\\n&lt;p&gt;&lt;img alt=&quot;&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/mov_bbb.mp4&quot; \\/&gt;&lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":null,\"descvi\":null,\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"san pham test en-562\",\"namevi\":\"san pham test-562\",\"code\":\"Sp01\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":null,\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-03-11T01:13:49.000000Z\",\"updated_at\":\"2026-03-11T01:13:49.000000Z\",\"date_updated\":0,\"deleted_at\":null,\"view\":0,\"photo2\":null,\"date_publish\":null,\"options2\":null,\"slugcn\":\"san-pham-test-cn-562\",\"contentcn\":null,\"parametercn\":null,\"desccn\":null,\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"san pham test cn-562\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-03-11 01:14:00', '2026-03-11 01:14:00'),
(232, 1, 0, NULL, NULL, '113.161.88.45', 1773191693, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:14:53', '2026-03-11 01:14:53'),
(233, 152, 0, NULL, NULL, '113.161.88.45', 1773191760, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:16:00', '2026-03-11 01:16:00'),
(234, 1, 0, NULL, NULL, '113.161.88.45', 1773191807, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:16:47', '2026-03-11 01:16:47'),
(235, 1, 0, NULL, NULL, '113.161.88.45', 1773191839, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:17:19', '2026-03-11 01:17:19'),
(236, 1, 0, 'NASANICORE\\Models\\UserModel', '154', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update User', 'desktop', '2026-03-11 01:21:41', '2026-03-11 01:21:41'),
(237, 1, 0, 'NASANICORE\\Models\\UserModel', '155', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update User', 'desktop', '2026-03-11 01:22:37', '2026-03-11 01:22:37'),
(238, 1, 0, 'NASANICORE\\Models\\UserModel', '156', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update User', 'desktop', '2026-03-11 01:23:32', '2026-03-11 01:23:32'),
(239, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":561,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":null,\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"san-pham-test\",\"slugen\":\"san-pham-test-en\",\"contenten\":\"\",\"contentvi\":\"&lt;div class=&quot;ckeditor-html5-video&quot; data-responsive=&quot;true&quot; style=&quot;text-align: center;&quot;&gt;\\r\\n&lt;video autoplay=&quot;autoplay&quot; controls=&quot;controls&quot; loop=&quot;loop&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/1719024720mov_bbb%20(1).mp4&quot; style=&quot;max-width: 100%; height: auto;&quot;&gt; &lt;\\/video&gt;\\r\\n&lt;\\/div&gt;\\r\\n\\r\\n&lt;p&gt;&lt;img alt=&quot;&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/file\\/mov_bbb.mp4&quot; \\/&gt;&lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"san pham test en\",\"namevi\":\"san pham test\",\"code\":\"Sp01\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":1773041698,\"created_at\":\"2026-03-09T07:34:58.000000Z\",\"updated_at\":\"2026-03-10T10:31:20.000000Z\",\"date_updated\":1773042811,\"deleted_at\":null,\"view\":9,\"photo2\":null,\"date_publish\":\"2026-03-09 14:53:31\",\"options2\":null,\"slugcn\":\"san-pham-test-cn\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"san pham test cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-03-11 01:24:04', '2026-03-11 01:24:04'),
(240, 1, 0, NULL, NULL, '113.161.89.144', 1773192456, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:27:36', '2026-03-11 01:27:36'),
(241, 151, 0, NULL, NULL, '113.161.88.45', 1773192845, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 01:34:05', '2026-03-11 01:34:05'),
(242, 1, 0, NULL, '\"\"', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete folder abc', 'desktop', '2026-03-11 01:43:24', '2026-03-11 01:43:24'),
(243, 1, 0, NULL, NULL, '113.161.88.45', 1773197455, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 02:50:55', '2026-03-11 02:50:55'),
(244, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560-563\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560-563\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560-563\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-11 09:51:45\",\"code\":\"sp002\",\"regular_price\":\"700000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560-563\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773197505}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-11 02:51:45', '2026-03-11 02:51:45'),
(245, 1, 0, NULL, NULL, '113.161.89.144', 1773197645, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 02:54:05', '2026-03-11 02:54:05'),
(246, 1, 0, 'NASANICORE\\Models\\PropertiesListModel', '{\"namevi\":\"test thuoc tinh danh muc\",\"nameen\":\"test thuoc tinh danh muc en\",\"namecn\":\"test thuoc tinh danh muc cn\",\"numb\":\"1\",\"status\":\"hienthi,search,cart,photo\",\"slugvi\":\"test-thuoc-tinh-danh-muc\",\"slugen\":\"test-thuoc-tinh-danh-muc-en\",\"slugcn\":\"test-thuoc-tinh-danh-muc-cn\",\"id_list\":\"\",\"type\":\"san-pham\",\"date_created\":1773197668}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Properties', 'desktop', '2026-03-11 02:54:28', '2026-03-11 02:54:28'),
(247, 1, 0, 'NASANICORE\\Models\\PropertiesListModel', '1', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Properties', 'desktop', '2026-03-11 02:54:31', '2026-03-11 02:54:31'),
(248, 1, 0, 'NASANICORE\\Models\\PropertiesModel', '{\"id\":13,\"id_list\":8,\"slugvi\":\"vang\",\"slugen\":\"vang-en\",\"nameen\":\"Vàng en\",\"namevi\":\"Vàng\",\"photo\":null,\"numb\":1,\"status\":\"hienthi\",\"type\":\"san-pham\",\"date_created\":1722936544,\"date_updated\":1769073748,\"updated_at\":\"2026-01-22T09:22:28.000000Z\",\"created_at\":\"2024-08-06T09:29:04.000000Z\",\"slugcn\":\"vang-cn\",\"namecn\":\"Vàng cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Properties', 'desktop', '2026-03-11 02:56:23', '2026-03-11 02:56:23'),
(249, 1, 0, 'NASANICORE\\Models\\PropertiesModel', '{\"namevi\":\"test thuoc tinh\",\"nameen\":\"test thuoc tinh en\",\"namecn\":\"test thuoc tinh cn\",\"id_list\":\"0\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"test-thuoc-tinh\",\"slugen\":\"test-thuoc-tinh-en\",\"slugcn\":\"test-thuoc-tinh-cn\",\"type\":\"san-pham\",\"date_created\":1773197913}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Properties', 'desktop', '2026-03-11 02:58:34', '2026-03-11 02:58:34'),
(250, 1, 0, 'NASANICORE\\Models\\PropertiesModel', '{\"id\":26,\"id_list\":0,\"slugvi\":\"test-thuoc-tinh\",\"slugen\":\"test-thuoc-tinh-en\",\"nameen\":\"test thuoc tinh en\",\"namevi\":\"test thuoc tinh\",\"photo\":null,\"numb\":1,\"status\":\"hienthi\",\"type\":\"san-pham\",\"date_created\":1773197913,\"date_updated\":0,\"updated_at\":\"2026-03-11T02:58:33.000000Z\",\"created_at\":\"2026-03-11T02:58:33.000000Z\",\"deleted_at\":null,\"slugcn\":\"test-thuoc-tinh-cn\",\"namecn\":\"test thuoc tinh cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Properties', 'desktop', '2026-03-11 02:58:37', '2026-03-11 02:58:37'),
(251, 1, 0, 'NASANICORE\\Models\\PropertiesModel', '{\"id\":26,\"id_list\":0,\"slugvi\":\"test-thuoc-tinh\",\"slugen\":\"test-thuoc-tinh-en\",\"nameen\":\"test thuoc tinh en\",\"namevi\":\"test thuoc tinh\",\"photo\":null,\"numb\":1,\"status\":\"hienthi\",\"type\":\"san-pham\",\"date_created\":1773197913,\"date_updated\":0,\"updated_at\":\"2026-03-11T02:58:51.000000Z\",\"created_at\":\"2026-03-11T02:58:33.000000Z\",\"deleted_at\":null,\"slugcn\":\"test-thuoc-tinh-cn\",\"namecn\":\"test thuoc tinh cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Delete Properties', 'desktop', '2026-03-11 02:58:58', '2026-03-11 02:58:58'),
(252, 1, 0, NULL, NULL, '113.161.89.144', 1773198529, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 03:08:49', '2026-03-11 03:08:49'),
(253, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3\",\"descvi\":\"Là một item dễ mặc và tiện lợi trong việc sử dụng, các mẫu áo khoác nữ thường được chị em văn phòng sử dụng hàng ngày. \\r\\nCùng khám phá ngay những tips phối đồ với áo khoác công sở nữ để có được những set đồ thật thời thượng và thanh lịch khi đi làm nhé! \",\"contentvi\":\"&lt;blockquote&gt;\\r\\n&lt;p&gt;tiêu đề test web 1&lt;\\/p&gt;\\r\\n&lt;\\/blockquote&gt;\\r\\n\\r\\n&lt;ul&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n&lt;\\/ul&gt;\\r\\n\\r\\n&lt;table border=&quot;1&quot; cellpadding=&quot;1&quot; cellspacing=&quot;1&quot; style=&quot;width:100%;&quot;&gt;\\r\\n\\t&lt;tbody&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t&lt;\\/tbody&gt;\\r\\n&lt;\\/table&gt;\\r\\n\\r\\n&lt;h2 style=&quot;text-align: center;&quot;&gt;&lt;img alt=&quot;abc&quot; height=&quot;350&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/photo\\/2026\\/01\\/14\\/rectangle-62-1768298197-1768383816.png&quot; width=&quot;410&quot; \\/&gt;&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"4\",\"date_publish\":\"2026-03-11 10:11:51\",\"status\":\"noibat,hienthi\",\"slugvi\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3\",\"slugen\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-en\",\"slugcn\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-cn\",\"type\":\"tin-tuc\",\"date_updated\":1773198711}', '113.161.89.144', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-03-11 03:11:51', '2026-03-11 03:11:51'),
(254, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3\",\"descvi\":\"Là một item dễ mặc và tiện lợi trong việc sử dụng, các mẫu áo khoác nữ thường được chị em văn phòng sử dụng hàng ngày. \\r\\nCùng khám phá ngay những tips phối đồ với áo khoác công sở nữ để có được những set đồ thật thời thượng và thanh lịch khi đi làm nhé! \",\"contentvi\":\"&lt;blockquote&gt;\\r\\n&lt;p&gt;tiêu đề test web 1&lt;\\/p&gt;\\r\\n&lt;\\/blockquote&gt;\\r\\n\\r\\n&lt;ul&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n&lt;\\/ul&gt;\\r\\n\\r\\n&lt;ol&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;table border=&quot;1&quot; cellpadding=&quot;1&quot; cellspacing=&quot;1&quot; style=&quot;width:100%;&quot;&gt;\\r\\n\\t&lt;tbody&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t&lt;\\/tbody&gt;\\r\\n&lt;\\/table&gt;\\r\\n\\r\\n&lt;h2 style=&quot;text-align: center;&quot;&gt;&lt;img alt=&quot;abc&quot; height=&quot;350&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/photo\\/2026\\/01\\/14\\/rectangle-62-1768298197-1768383816.png&quot; width=&quot;410&quot; \\/&gt;&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"4\",\"date_publish\":\"2026-03-11 10:12:36\",\"status\":\"noibat,hienthi\",\"slugvi\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3\",\"slugen\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-en\",\"slugcn\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-cn\",\"type\":\"tin-tuc\",\"date_updated\":1773198756}', '113.161.89.144', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-03-11 03:12:36', '2026-03-11 03:12:36'),
(255, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3\",\"descvi\":\"Là một item dễ mặc và tiện lợi trong việc sử dụng, các mẫu áo khoác nữ thường được chị em văn phòng sử dụng hàng ngày. \\r\\nCùng khám phá ngay những tips phối đồ với áo khoác công sở nữ để có được những set đồ thật thời thượng và thanh lịch khi đi làm nhé! \",\"contentvi\":\"&lt;blockquote&gt;\\r\\n&lt;p&gt;tiêu đề test web 1&lt;\\/p&gt;\\r\\n&lt;\\/blockquote&gt;\\r\\n\\r\\n&lt;ul&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n&lt;\\/ul&gt;\\r\\n\\r\\n&lt;ol&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;table border=&quot;1&quot; cellpadding=&quot;1&quot; cellspacing=&quot;1&quot; style=&quot;width:100%;&quot;&gt;\\r\\n\\t&lt;tbody&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t&lt;\\/tbody&gt;\\r\\n&lt;\\/table&gt;\\r\\n\\r\\n&lt;h2 style=&quot;text-align: center;&quot;&gt;&lt;img alt=&quot;abc&quot; height=&quot;350&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/photo\\/2026\\/01\\/14\\/rectangle-62-1768298197-1768383816.png&quot; width=&quot;410&quot; \\/&gt;&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"4\",\"date_publish\":\"2026-03-11 10:13:14\",\"status\":\"noibat,hienthi\",\"slugvi\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3\",\"slugen\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-en\",\"slugcn\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-cn\",\"type\":\"tin-tuc\",\"date_updated\":1773198794}', '113.161.89.144', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-03-11 03:13:14', '2026-03-11 03:13:14'),
(256, 1, 0, NULL, NULL, '113.161.88.45', 1773198886, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:148.0) Gecko/20100101 Firefox/148.0', NULL, NULL, 'login', 'desktop', '2026-03-11 03:14:46', '2026-03-11 03:14:46'),
(257, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560-563-564\",\"descvi\":\"\",\"contentvi\":\"&lt;ol&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560-563-564\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560-563-564\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-11 10:17:51\",\"code\":\"sp002\",\"regular_price\":\"700000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560-563-564\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563-564\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563-564\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1773199071}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-11 03:17:51', '2026-03-11 03:17:51');
INSERT INTO `table_user_log` (`id`, `id_user`, `auditable_id`, `model`, `data`, `ip`, `timelog`, `user_agent`, `login_session`, `lastlogin`, `operation`, `device`, `updated_at`, `created_at`) VALUES
(258, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3\",\"descvi\":\"Là một item dễ mặc và tiện lợi trong việc sử dụng, các mẫu áo khoác nữ thường được chị em văn phòng sử dụng hàng ngày. \\r\\nCùng khám phá ngay những tips phối đồ với áo khoác công sở nữ để có được những set đồ thật thời thượng và thanh lịch khi đi làm nhé! \",\"contentvi\":\"&lt;blockquote&gt;\\r\\n&lt;p&gt;tiêu đề test web 1&lt;\\/p&gt;\\r\\n&lt;\\/blockquote&gt;\\r\\n\\r\\n&lt;ul&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n&lt;\\/ul&gt;\\r\\n\\r\\n&lt;ol&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;h2&gt;tiêu đề thẻ H&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;tiêu đề thẻ H&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h2&gt;tiêu đề thẻ H&lt;\\/h2&gt;\\r\\n\\r\\n&lt;table border=&quot;1&quot; cellpadding=&quot;1&quot; cellspacing=&quot;1&quot; style=&quot;width:100%;&quot;&gt;\\r\\n\\t&lt;tbody&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t&lt;\\/tbody&gt;\\r\\n&lt;\\/table&gt;\\r\\n\\r\\n&lt;h2 style=&quot;text-align: center;&quot;&gt;&lt;img alt=&quot;abc&quot; height=&quot;350&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/photo\\/2026\\/01\\/14\\/rectangle-62-1768298197-1768383816.png&quot; width=&quot;410&quot; \\/&gt;&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"4\",\"date_publish\":\"2026-03-11 10:19:14\",\"status\":\"noibat,hienthi\",\"slugvi\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3\",\"slugen\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-en\",\"slugcn\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-cn\",\"type\":\"tin-tuc\",\"date_updated\":1773199154}', '113.161.89.144', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-03-11 03:19:14', '2026-03-11 03:19:14'),
(259, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3\",\"descvi\":\"Là một item dễ mặc và tiện lợi trong việc sử dụng, các mẫu áo khoác nữ thường được chị em văn phòng sử dụng hàng ngày. \\r\\nCùng khám phá ngay những tips phối đồ với áo khoác công sở nữ để có được những set đồ thật thời thượng và thanh lịch khi đi làm nhé! \",\"contentvi\":\"&lt;blockquote&gt;\\r\\n&lt;p&gt;tiêu đề test web 1&lt;\\/p&gt;\\r\\n&lt;\\/blockquote&gt;\\r\\n\\r\\n&lt;ul&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n&lt;\\/ul&gt;\\r\\n\\r\\n&lt;ol&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;h2&gt;&lt;span style=&quot;font-size:22px;&quot;&gt;tiêu đề thẻ H&lt;\\/span&gt;&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;&lt;span style=&quot;font-size:20px;&quot;&gt;tiêu đề thẻ H&lt;\\/span&gt;&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h2&gt;tiêu đề thẻ H&lt;\\/h2&gt;\\r\\n\\r\\n&lt;table border=&quot;1&quot; cellpadding=&quot;1&quot; cellspacing=&quot;1&quot; style=&quot;width:100%;&quot;&gt;\\r\\n\\t&lt;tbody&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t&lt;\\/tbody&gt;\\r\\n&lt;\\/table&gt;\\r\\n\\r\\n&lt;h2 style=&quot;text-align: center;&quot;&gt;&lt;img alt=&quot;abc&quot; height=&quot;350&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/photo\\/2026\\/01\\/14\\/rectangle-62-1768298197-1768383816.png&quot; width=&quot;410&quot; \\/&gt;&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"4\",\"date_publish\":\"2026-03-11 10:22:03\",\"status\":\"noibat,hienthi\",\"slugvi\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3\",\"slugen\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-en\",\"slugcn\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-cn\",\"type\":\"tin-tuc\",\"date_updated\":1773199323}', '113.161.89.144', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-03-11 03:22:03', '2026-03-11 03:22:03'),
(260, 1, 0, NULL, NULL, '113.161.84.147', 1773209112, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 06:05:12', '2026-03-11 06:05:12'),
(261, 1, 0, 'NASANICORE\\Models\\SettingModel', '{\"options\":\"{\\\"mailertype\\\":\\\"1\\\",\\\"ip_host\\\":\\\"120.72.119.29\\\",\\\"port_host\\\":\\\"25\\\",\\\"secure_host\\\":\\\"tls\\\",\\\"email_host\\\":\\\"no-replay@lucphat.com\\\",\\\"password_host\\\":\\\"KUV2GqzF\\\",\\\"host_gmail\\\":\\\"smtp.gmail.com\\\",\\\"port_gmail\\\":\\\"587\\\",\\\"secure_gmail\\\":\\\"tls\\\",\\\"email_gmail\\\":\\\"noreply28102001@gmail.com\\\",\\\"password_gmail\\\":\\\"abjyfvitmusulbhi\\\",\\\"lang_default\\\":\\\"cn\\\",\\\"email\\\":\\\"test@gmail.com\\\",\\\"hotline\\\":\\\"0909090909\\\",\\\"phone\\\":\\\"0909090909\\\",\\\"zalo\\\":\\\"0909090909\\\",\\\"oaidzalo\\\":\\\"\\\",\\\"website\\\":\\\"http:\\\\\\/\\\\\\/website.com.vn\\\\\\/\\\",\\\"fanpage\\\":\\\"https:\\\\\\/\\\\\\/www.facebook.com\\\\\\/MetaVietnam\\\\\\/\\\",\\\"coords\\\":\\\"10.824766792072863, 106.59491702801415\\\",\\\"link_googlemaps\\\":\\\"https:\\\\\\/\\\\\\/maps.app.goo.gl\\\\\\/u2hEG3nA32sFSdjY9\\\",\\\"worktime\\\":\\\"Th\\\\u1ee9 2 - Ch\\\\u1ee7 Nh\\\\u1eadt: 8:00 AM - 10:10 PM\\\",\\\"coords_iframe\\\":\\\"<iframe src=\\\\\\\"https:\\\\\\/\\\\\\/www.google.com\\\\\\/maps\\\\\\/embed?pb=!1m18!1m12!1m3!1d597106.8466226676!2d106.36557742816204!3d10.754618146682711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2sHo%20Chi%20Minh%20City%2C%20Vietnam!5e1!3m2!1sen!2s!4v1765958914817!5m2!1sen!2s\\\\\\\" width=\\\\\\\"600\\\\\\\" height=\\\\\\\"450\\\\\\\" style=\\\\\\\"border:0;\\\\\\\" allowfullscreen=\\\\\\\"\\\\\\\" loading=\\\\\\\"lazy\\\\\\\" referrerpolicy=\\\\\\\"no-referrer-when-downgrade\\\\\\\"><\\\\\\/iframe>\\\",\\\"admin_url\\\":\\\"admin\\\",\\\"login\\\":\\\"1\\\",\\\"keyai\\\":\\\"AIzaSyAiPBs9SpTp19u760YsvNmiuUCYRn0ybRY,AIzaSyBOt-HLgQaha-csNCovg_yYGRode47CXrI,AIzaSyCg6t3ZuJD_GcydOo-tzMCUzKP2YnsI63w,AIzaSyDqHkn-IYN1fGEuInDVy1VpQT76RUd2JVo,AIzaSyBset0xQFBIBo1QQoXgaN3YPc39HX_lu1g,AIzaSyCShW8A_ZLNbKRLTuE9Zj82Ff0ZL83RFO0,IzaSyB4eCfSPkmz2UIwCXz9UBoL9dfnLVLLIo8,AIzaSyCkrDeXKLelQA2Ghx2U-FrSUkUtGjtSEi8,AIzaSyBIhs1Stmh6OhvglTjl37l2iiK6tiukTkY,AIzaSyCdUFTbySpbS2RXdJDPruBmV4HnBgXYV6o,AIzaSyDbe3ujhkx7G_Nq9G48-I3tU2ppYNH8eTs,AIzaSyBVp77xKVIZs27rP_hRT77igJtJuMq0EQY,AIzaSyD-8GtNc1Yp4XvrgzBmW5g3Qjh97fvZ4GE\\\"}\",\"namevi\":\"Company Name\",\"addressvi\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"nameen\":\"Company Name en\",\"addressen\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"namecn\":\"Company Name cn\",\"addresscn\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"analytics\":\"\",\"mastertool\":\"\",\"headjs\":\"\",\"bodyjs\":\"\",\"security\":0}', '113.161.89.144', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Setting', 'desktop', '2026-03-11 06:09:30', '2026-03-11 06:09:30'),
(262, 1, 0, 'NASANICORE\\Models\\SettingModel', '{\"options\":\"{\\\"mailertype\\\":\\\"1\\\",\\\"ip_host\\\":\\\"120.72.119.29\\\",\\\"port_host\\\":\\\"25\\\",\\\"secure_host\\\":\\\"tls\\\",\\\"email_host\\\":\\\"no-replay@lucphat.com\\\",\\\"password_host\\\":\\\"KUV2GqzF\\\",\\\"host_gmail\\\":\\\"smtp.gmail.com\\\",\\\"port_gmail\\\":\\\"587\\\",\\\"secure_gmail\\\":\\\"tls\\\",\\\"email_gmail\\\":\\\"noreply28102001@gmail.com\\\",\\\"password_gmail\\\":\\\"abjyfvitmusulbhi\\\",\\\"lang_default\\\":\\\"vi\\\",\\\"email\\\":\\\"test@gmail.com\\\",\\\"hotline\\\":\\\"0909090909\\\",\\\"phone\\\":\\\"0909090909\\\",\\\"zalo\\\":\\\"0909090909\\\",\\\"oaidzalo\\\":\\\"\\\",\\\"website\\\":\\\"http:\\\\\\/\\\\\\/website.com.vn\\\\\\/\\\",\\\"fanpage\\\":\\\"https:\\\\\\/\\\\\\/www.facebook.com\\\\\\/MetaVietnam\\\\\\/\\\",\\\"coords\\\":\\\"10.824766792072863, 106.59491702801415\\\",\\\"link_googlemaps\\\":\\\"https:\\\\\\/\\\\\\/maps.app.goo.gl\\\\\\/u2hEG3nA32sFSdjY9\\\",\\\"worktime\\\":\\\"Th\\\\u1ee9 2 - Ch\\\\u1ee7 Nh\\\\u1eadt: 8:00 AM - 10:10 PM\\\",\\\"coords_iframe\\\":\\\"<iframe src=\\\\\\\"https:\\\\\\/\\\\\\/www.google.com\\\\\\/maps\\\\\\/embed?pb=!1m18!1m12!1m3!1d597106.8466226676!2d106.36557742816204!3d10.754618146682711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2sHo%20Chi%20Minh%20City%2C%20Vietnam!5e1!3m2!1sen!2s!4v1765958914817!5m2!1sen!2s\\\\\\\" width=\\\\\\\"600\\\\\\\" height=\\\\\\\"450\\\\\\\" style=\\\\\\\"border:0;\\\\\\\" allowfullscreen=\\\\\\\"\\\\\\\" loading=\\\\\\\"lazy\\\\\\\" referrerpolicy=\\\\\\\"no-referrer-when-downgrade\\\\\\\"><\\\\\\/iframe>\\\",\\\"admin_url\\\":\\\"admin\\\",\\\"login\\\":\\\"1\\\",\\\"keyai\\\":\\\"AIzaSyAiPBs9SpTp19u760YsvNmiuUCYRn0ybRY,AIzaSyBOt-HLgQaha-csNCovg_yYGRode47CXrI,AIzaSyCg6t3ZuJD_GcydOo-tzMCUzKP2YnsI63w,AIzaSyDqHkn-IYN1fGEuInDVy1VpQT76RUd2JVo,AIzaSyBset0xQFBIBo1QQoXgaN3YPc39HX_lu1g,AIzaSyCShW8A_ZLNbKRLTuE9Zj82Ff0ZL83RFO0,IzaSyB4eCfSPkmz2UIwCXz9UBoL9dfnLVLLIo8,AIzaSyCkrDeXKLelQA2Ghx2U-FrSUkUtGjtSEi8,AIzaSyBIhs1Stmh6OhvglTjl37l2iiK6tiukTkY,AIzaSyCdUFTbySpbS2RXdJDPruBmV4HnBgXYV6o,AIzaSyDbe3ujhkx7G_Nq9G48-I3tU2ppYNH8eTs,AIzaSyBVp77xKVIZs27rP_hRT77igJtJuMq0EQY,AIzaSyD-8GtNc1Yp4XvrgzBmW5g3Qjh97fvZ4GE\\\"}\",\"namevi\":\"Company Name\",\"addressvi\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"nameen\":\"Company Name en\",\"addressen\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"namecn\":\"Company Name cn\",\"addresscn\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"analytics\":\"\",\"mastertool\":\"\",\"headjs\":\"\",\"bodyjs\":\"\",\"security\":0}', '113.161.89.144', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Update Setting', 'desktop', '2026-03-11 06:09:45', '2026-03-11 06:09:45'),
(263, 1, 0, NULL, NULL, '113.161.88.45', 1773212768, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-11 07:06:08', '2026-03-11 07:06:08'),
(264, 1, 0, NULL, NULL, '113.161.88.45', 1773285943, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-12 03:25:43', '2026-03-12 03:25:43'),
(265, 1, 0, NULL, NULL, '113.161.88.45', 1773287663, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-12 03:54:23', '2026-03-12 03:54:23'),
(266, 157, 0, NULL, NULL, '113.161.88.45', 1773287703, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-12 03:55:03', '2026-03-12 03:55:03'),
(267, 1, 0, NULL, NULL, '113.161.88.45', 1773287772, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-12 03:56:12', '2026-03-12 03:56:12'),
(268, 1, 0, NULL, NULL, '113.161.88.45', 1773306342, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-12 09:05:42', '2026-03-12 09:05:42'),
(269, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"Về chúng tôi\",\"descvi\":\"Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.\\r\\nNgay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.\\r\\nSản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.\",\"contentvi\":\"&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"about\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"\",\"desccn\":\"\",\"contentcn\":\"\",\"status\":\"\",\"type\":\"gioi-thieu\",\"date_updated\":1773308783}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-03-12 09:46:23', '2026-03-12 09:46:23'),
(270, 1, 0, NULL, NULL, '113.161.88.45', 1773366417, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-13 01:46:57', '2026-03-13 01:46:57'),
(271, 1, 0, NULL, NULL, '113.161.88.45', 1773991331, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-20 07:22:11', '2026-03-20 07:22:11'),
(272, 1, 0, 'NASANICORE\\Models\\PropertiesListModel', '1', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Properties', 'desktop', '2026-03-20 07:22:51', '2026-03-20 07:22:51'),
(273, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:24:03\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773991443}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:24:03', '2026-03-20 07:24:03'),
(274, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:34:48\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773992088}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:34:48', '2026-03-20 07:34:48'),
(275, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:40:11\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773992411}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:40:11', '2026-03-20 07:40:11'),
(276, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:41:34\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773992494}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:41:34', '2026-03-20 07:41:34'),
(277, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:42:26\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773992546}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:42:26', '2026-03-20 07:42:26'),
(278, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:43:09\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773992589}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:43:09', '2026-03-20 07:43:09'),
(279, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:43:48\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773992628}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:43:48', '2026-03-20 07:43:48'),
(280, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:50:28\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773993028}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:50:28', '2026-03-20 07:50:28'),
(281, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:51:47\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773993107}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:51:47', '2026-03-20 07:51:47'),
(282, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 14:54:01\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773993241}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 07:54:01', '2026-03-20 07:54:01'),
(283, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:08:29\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773994109}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:08:29', '2026-03-20 08:08:29'),
(284, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:09:14\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773994154}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:09:14', '2026-03-20 08:09:14'),
(285, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:16:20\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773994580}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:16:20', '2026-03-20 08:16:20'),
(286, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:17:41\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773994661}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:17:41', '2026-03-20 08:17:41'),
(287, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:21:52\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773994912}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:21:52', '2026-03-20 08:21:52'),
(288, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:22:16\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773994936}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:22:16', '2026-03-20 08:22:16'),
(289, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:29:39\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773995379}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:29:39', '2026-03-20 08:29:39'),
(290, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:30:36\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773995436}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:30:36', '2026-03-20 08:30:36'),
(291, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:31:10\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773995470}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:31:10', '2026-03-20 08:31:10'),
(292, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:33:47\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773995627}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:33:47', '2026-03-20 08:33:47'),
(293, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:35:17\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773995717}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:35:17', '2026-03-20 08:35:17'),
(294, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:37:46\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773995866}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:37:46', '2026-03-20 08:37:46'),
(295, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:39:36\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773995976}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:39:36', '2026-03-20 08:39:36'),
(296, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:46:59\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773996419}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:46:59', '2026-03-20 08:46:59'),
(297, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:51:04\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773996664}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:51:04', '2026-03-20 08:51:04'),
(298, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:52:13\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773996733}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:52:13', '2026-03-20 08:52:13'),
(299, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:52:29\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773996749}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:52:29', '2026-03-20 08:52:29'),
(300, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:53:06\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773996786}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:53:06', '2026-03-20 08:53:06');
INSERT INTO `table_user_log` (`id`, `id_user`, `auditable_id`, `model`, `data`, `ip`, `timelog`, `user_agent`, `login_session`, `lastlogin`, `operation`, `device`, `updated_at`, `created_at`) VALUES
(301, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:53:43\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773996823}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:53:43', '2026-03-20 08:53:43'),
(302, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:53:57\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773996837}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:53:57', '2026-03-20 08:53:57'),
(303, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 15:56:51\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773997011}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 08:56:51', '2026-03-20 08:56:51'),
(304, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 16:00:50\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773997250}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 09:00:50', '2026-03-20 09:00:50'),
(305, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 16:08:10\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1773997690}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 09:08:10', '2026-03-20 09:08:10'),
(306, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-20 16:08:48\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22,23\",\"list_properties\":\"7,8\",\"date_updated\":1773997728}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-20 09:08:48', '2026-03-20 09:08:48'),
(307, 1, 0, 'NASANICORE\\Models\\ProductListModel', '{\"namevi\":\"Giày nữ\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Giày nữ en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Giày nữ cn\",\"desccn\":\"\",\"contentcn\":\"\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"giay-nu\",\"type\":\"san-pham\",\"date_updated\":1774326564}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-24 04:29:24', '2026-03-24 04:29:24'),
(308, 1, 0, 'NASANICORE\\Models\\SeoPageModel', '{\"titlevi\":\"trang chu\",\"keywordsvi\":\"trang chu\",\"descriptionvi\":\"trang chu\",\"titleen\":\"trang chu en\",\"keywordsen\":\"trang chu en\",\"descriptionen\":\"trang chu en\",\"titlecn\":\"trang chu cn\",\"keywordscn\":\"trang chu cn\",\"descriptioncn\":\"trang chu cn\",\"type\":\"trang-chu\",\"date_created\":1774327110}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Create Seopage', 'desktop', '2026-03-24 04:38:30', '2026-03-24 04:38:30'),
(309, 1, 0, 'NASANICORE\\Models\\SettingModel', '{\"options\":\"{\\\"mailertype\\\":\\\"1\\\",\\\"ip_host\\\":\\\"120.72.119.29\\\",\\\"port_host\\\":\\\"25\\\",\\\"secure_host\\\":\\\"tls\\\",\\\"email_host\\\":\\\"no-replay@lucphat.com\\\",\\\"password_host\\\":\\\"KUV2GqzF\\\",\\\"host_gmail\\\":\\\"smtp.gmail.com\\\",\\\"port_gmail\\\":\\\"587\\\",\\\"secure_gmail\\\":\\\"tls\\\",\\\"email_gmail\\\":\\\"noreply28102001@gmail.com\\\",\\\"password_gmail\\\":\\\"abjyfvitmusulbhi\\\",\\\"lang_default\\\":\\\"en\\\",\\\"email\\\":\\\"test@gmail.com\\\",\\\"hotline\\\":\\\"0909090909\\\",\\\"phone\\\":\\\"0909090909\\\",\\\"zalo\\\":\\\"0909090909\\\",\\\"oaidzalo\\\":\\\"\\\",\\\"website\\\":\\\"http:\\\\\\/\\\\\\/website.com.vn\\\\\\/\\\",\\\"fanpage\\\":\\\"https:\\\\\\/\\\\\\/www.facebook.com\\\\\\/MetaVietnam\\\\\\/\\\",\\\"coords\\\":\\\"10.824766792072863, 106.59491702801415\\\",\\\"link_googlemaps\\\":\\\"https:\\\\\\/\\\\\\/maps.app.goo.gl\\\\\\/u2hEG3nA32sFSdjY9\\\",\\\"worktime\\\":\\\"Th\\\\u1ee9 2 - Ch\\\\u1ee7 Nh\\\\u1eadt: 8:00 AM - 10:10 PM\\\",\\\"coords_iframe\\\":\\\"<iframe src=\\\\\\\"https:\\\\\\/\\\\\\/www.google.com\\\\\\/maps\\\\\\/embed?pb=!1m18!1m12!1m3!1d597106.8466226676!2d106.36557742816204!3d10.754618146682711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2sHo%20Chi%20Minh%20City%2C%20Vietnam!5e1!3m2!1sen!2s!4v1765958914817!5m2!1sen!2s\\\\\\\" width=\\\\\\\"600\\\\\\\" height=\\\\\\\"450\\\\\\\" style=\\\\\\\"border:0;\\\\\\\" allowfullscreen=\\\\\\\"\\\\\\\" loading=\\\\\\\"lazy\\\\\\\" referrerpolicy=\\\\\\\"no-referrer-when-downgrade\\\\\\\"><\\\\\\/iframe>\\\",\\\"admin_url\\\":\\\"admin\\\",\\\"login\\\":\\\"1\\\",\\\"keyai\\\":\\\"AIzaSyAiPBs9SpTp19u760YsvNmiuUCYRn0ybRY,AIzaSyBOt-HLgQaha-csNCovg_yYGRode47CXrI,AIzaSyCg6t3ZuJD_GcydOo-tzMCUzKP2YnsI63w,AIzaSyDqHkn-IYN1fGEuInDVy1VpQT76RUd2JVo,AIzaSyBset0xQFBIBo1QQoXgaN3YPc39HX_lu1g,AIzaSyCShW8A_ZLNbKRLTuE9Zj82Ff0ZL83RFO0,IzaSyB4eCfSPkmz2UIwCXz9UBoL9dfnLVLLIo8,AIzaSyCkrDeXKLelQA2Ghx2U-FrSUkUtGjtSEi8,AIzaSyBIhs1Stmh6OhvglTjl37l2iiK6tiukTkY,AIzaSyCdUFTbySpbS2RXdJDPruBmV4HnBgXYV6o,AIzaSyDbe3ujhkx7G_Nq9G48-I3tU2ppYNH8eTs,AIzaSyBVp77xKVIZs27rP_hRT77igJtJuMq0EQY,AIzaSyD-8GtNc1Yp4XvrgzBmW5g3Qjh97fvZ4GE\\\"}\",\"namevi\":\"Company Name\",\"addressvi\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"nameen\":\"Company Name en\",\"addressen\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"namecn\":\"Company Name cn\",\"addresscn\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"analytics\":\"\",\"mastertool\":\"\",\"headjs\":\"\",\"bodyjs\":\"\",\"security\":0}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Setting', 'desktop', '2026-03-24 06:04:31', '2026-03-24 06:04:31'),
(310, 1, 0, 'NASANICORE\\Models\\SettingModel', '{\"options\":\"{\\\"mailertype\\\":\\\"1\\\",\\\"ip_host\\\":\\\"120.72.119.29\\\",\\\"port_host\\\":\\\"25\\\",\\\"secure_host\\\":\\\"tls\\\",\\\"email_host\\\":\\\"no-replay@lucphat.com\\\",\\\"password_host\\\":\\\"KUV2GqzF\\\",\\\"host_gmail\\\":\\\"smtp.gmail.com\\\",\\\"port_gmail\\\":\\\"587\\\",\\\"secure_gmail\\\":\\\"tls\\\",\\\"email_gmail\\\":\\\"noreply28102001@gmail.com\\\",\\\"password_gmail\\\":\\\"abjyfvitmusulbhi\\\",\\\"lang_default\\\":\\\"vi\\\",\\\"email\\\":\\\"test@gmail.com\\\",\\\"hotline\\\":\\\"0909090909\\\",\\\"phone\\\":\\\"0909090909\\\",\\\"zalo\\\":\\\"0909090909\\\",\\\"oaidzalo\\\":\\\"\\\",\\\"website\\\":\\\"http:\\\\\\/\\\\\\/website.com.vn\\\\\\/\\\",\\\"fanpage\\\":\\\"https:\\\\\\/\\\\\\/www.facebook.com\\\\\\/MetaVietnam\\\\\\/\\\",\\\"coords\\\":\\\"10.824766792072863, 106.59491702801415\\\",\\\"link_googlemaps\\\":\\\"https:\\\\\\/\\\\\\/maps.app.goo.gl\\\\\\/u2hEG3nA32sFSdjY9\\\",\\\"worktime\\\":\\\"Th\\\\u1ee9 2 - Ch\\\\u1ee7 Nh\\\\u1eadt: 8:00 AM - 10:10 PM\\\",\\\"coords_iframe\\\":\\\"<iframe src=\\\\\\\"https:\\\\\\/\\\\\\/www.google.com\\\\\\/maps\\\\\\/embed?pb=!1m18!1m12!1m3!1d597106.8466226676!2d106.36557742816204!3d10.754618146682711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2sHo%20Chi%20Minh%20City%2C%20Vietnam!5e1!3m2!1sen!2s!4v1765958914817!5m2!1sen!2s\\\\\\\" width=\\\\\\\"600\\\\\\\" height=\\\\\\\"450\\\\\\\" style=\\\\\\\"border:0;\\\\\\\" allowfullscreen=\\\\\\\"\\\\\\\" loading=\\\\\\\"lazy\\\\\\\" referrerpolicy=\\\\\\\"no-referrer-when-downgrade\\\\\\\"><\\\\\\/iframe>\\\",\\\"admin_url\\\":\\\"admin\\\",\\\"login\\\":\\\"1\\\",\\\"keyai\\\":\\\"AIzaSyAiPBs9SpTp19u760YsvNmiuUCYRn0ybRY,AIzaSyBOt-HLgQaha-csNCovg_yYGRode47CXrI,AIzaSyCg6t3ZuJD_GcydOo-tzMCUzKP2YnsI63w,AIzaSyDqHkn-IYN1fGEuInDVy1VpQT76RUd2JVo,AIzaSyBset0xQFBIBo1QQoXgaN3YPc39HX_lu1g,AIzaSyCShW8A_ZLNbKRLTuE9Zj82Ff0ZL83RFO0,IzaSyB4eCfSPkmz2UIwCXz9UBoL9dfnLVLLIo8,AIzaSyCkrDeXKLelQA2Ghx2U-FrSUkUtGjtSEi8,AIzaSyBIhs1Stmh6OhvglTjl37l2iiK6tiukTkY,AIzaSyCdUFTbySpbS2RXdJDPruBmV4HnBgXYV6o,AIzaSyDbe3ujhkx7G_Nq9G48-I3tU2ppYNH8eTs,AIzaSyBVp77xKVIZs27rP_hRT77igJtJuMq0EQY,AIzaSyD-8GtNc1Yp4XvrgzBmW5g3Qjh97fvZ4GE\\\"}\",\"namevi\":\"Company Name\",\"addressvi\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"nameen\":\"Company Name en\",\"addressen\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"namecn\":\"Company Name cn\",\"addresscn\":\"Địa chỉ A, Phường B, Quận C, TP. Hồ Chí Minh\",\"analytics\":\"\",\"mastertool\":\"\",\"headjs\":\"\",\"bodyjs\":\"\",\"security\":0}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Setting', 'desktop', '2026-03-24 06:46:44', '2026-03-24 06:46:44'),
(311, 1, 0, 'NASANICORE\\Models\\SeoPageModel', '{\"titlevi\":\"Sản phẩm\",\"keywordsvi\":\"Sản phẩm\",\"descriptionvi\":\"Sản phẩm\",\"titleen\":\"Sản phẩm vi\",\"keywordsen\":\"Sản phẩm vi\",\"descriptionen\":\"Sản phẩm vi\",\"titlecn\":\"Sản phẩm en\",\"keywordscn\":\"Sản phẩm en\",\"descriptioncn\":\"Sản phẩm en\",\"type\":\"san-pham\",\"date_updated\":1774335477}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Seopage', 'desktop', '2026-03-24 06:57:57', '2026-03-24 06:57:57'),
(312, 1, 0, 'NASANICORE\\Models\\SeoPageModel', '{\"titlevi\":\"Sản phẩm\",\"keywordsvi\":\"Sản phẩm\",\"descriptionvi\":\"Sản phẩm\",\"titleen\":\"Sản phẩm en\",\"keywordsen\":\"Sản phẩm en\",\"descriptionen\":\"Sản phẩm en\",\"titlecn\":\"Sản phẩm cn\",\"keywordscn\":\"Sản phẩm cn\",\"descriptioncn\":\"Sản phẩm cn\",\"type\":\"san-pham\",\"date_updated\":1774335518}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Seopage', 'desktop', '2026-03-24 06:58:38', '2026-03-24 06:58:38'),
(313, 1, 0, NULL, NULL, '113.161.88.45', 1774424364, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-25 07:39:24', '2026-03-25 07:39:24'),
(314, 1, 0, NULL, NULL, '113.161.88.45', 1774845154, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', NULL, NULL, 'login', 'desktop', '2026-03-30 04:32:34', '2026-03-30 04:32:34'),
(315, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560-563-564\",\"descvi\":\"\",\"contentvi\":\"&lt;ol&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560-563-564\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560-563-564\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-03-30 11:32:55\",\"code\":\"sp002\",\"regular_price\":\"700000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560-563-564\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563-564\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563-564\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1774845175}', '113.161.88.45', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', NULL, NULL, 'Update Product', 'desktop', '2026-03-30 04:32:55', '2026-03-30 04:32:55'),
(316, 1, 0, NULL, NULL, '113.161.88.45', 1774850483, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-03-30 06:01:23', '2026-03-30 06:01:23'),
(317, 1, 0, 'NASANICORE\\Models\\ProductListModel', '{\"namevi\":\"Giày nữ\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Giày nữ en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Giày nữ cn\",\"desccn\":\"\",\"contentcn\":\"\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"giay-nu\",\"slugen\":\"giay-nu-en\",\"slugcn\":\"giay-nu-cn\",\"type\":\"san-pham\",\"date_updated\":1774850498}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-03-30 06:01:38', '2026-03-30 06:01:38'),
(318, 1, 0, NULL, NULL, '113.161.88.45', 1774861640, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:149.0) Gecko/20100101 Firefox/149.0', NULL, NULL, 'login', 'desktop', '2026-03-30 09:07:20', '2026-03-30 09:07:20'),
(319, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560-563-564\",\"descvi\":\"\",\"contentvi\":\"&lt;ol&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560-563-564\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560-563-564\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 09:24:09\",\"code\":\"sp002\",\"regular_price\":\"700000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560-563-564\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563-564\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563-564\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775442249}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 02:24:09', '2026-04-06 02:24:09'),
(320, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":564,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560-563-564\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563-564\",\"contenten\":\"\",\"contentvi\":\"&lt;ol&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560-563-564\",\"namevi\":\"Xe yamaha 1-558-559-560-563-564\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-03-11T02:51:53.000000Z\",\"updated_at\":\"2026-04-06T02:24:09.000000Z\",\"date_updated\":1775442249,\"deleted_at\":null,\"view\":56,\"photo2\":null,\"date_publish\":\"2026-04-06 09:24:09\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563-564\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560-563-564\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 02:24:14', '2026-04-06 02:24:14'),
(321, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560-563-564\",\"descvi\":\"\",\"contentvi\":\"&lt;ol&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560-563-564\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560-563-564\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 09:48:20\",\"code\":\"sp002\",\"regular_price\":\"700000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560-563-564\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563-564\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563-564\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775443700}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 02:48:20', '2026-04-06 02:48:20'),
(322, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":564,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560-563-564\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563-564\",\"contenten\":\"\",\"contentvi\":\"&lt;ol&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560-563-564\",\"namevi\":\"Xe yamaha 1-558-559-560-563-564\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-03-11T02:51:53.000000Z\",\"updated_at\":\"2026-04-06T02:48:22.000000Z\",\"date_updated\":1775443700,\"deleted_at\":null,\"view\":57,\"photo2\":null,\"date_publish\":\"2026-04-06 09:48:20\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563-564\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560-563-564\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 02:48:27', '2026-04-06 02:48:27'),
(323, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":564,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560-563-564\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563-564\",\"contenten\":\"\",\"contentvi\":\"&lt;ol&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560-563-564\",\"namevi\":\"Xe yamaha 1-558-559-560-563-564\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-03-11T02:51:53.000000Z\",\"updated_at\":\"2026-04-06T02:48:52.000000Z\",\"date_updated\":1775443700,\"deleted_at\":null,\"view\":58,\"photo2\":null,\"date_publish\":\"2026-04-06 09:48:20\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563-564\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560-563-564\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 02:49:18', '2026-04-06 02:49:18'),
(324, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":563,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560-563\",\"slugen\":\"xe-yamaha-1-en-558-559-560-563\",\"contenten\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560-563\",\"namevi\":\"Xe yamaha 1-558-559-560-563\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-03-11T02:51:03.000000Z\",\"updated_at\":\"2026-04-06T02:48:55.000000Z\",\"date_updated\":1773197505,\"deleted_at\":null,\"view\":27,\"photo2\":null,\"date_publish\":\"2026-03-11 09:51:45\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560-563\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560-563\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 02:50:12', '2026-04-06 02:50:12'),
(325, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":560,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"contenten\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"namevi\":\"Xe yamaha 1-558-559-560\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:57.000000Z\",\"updated_at\":\"2026-03-25T06:43:36.000000Z\",\"date_updated\":1773041201,\"deleted_at\":null,\"view\":17,\"photo2\":null,\"date_publish\":\"2026-03-09 14:26:41\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 02:50:43', '2026-04-06 02:50:43'),
(326, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 11:11:14\",\"code\":\"sp002\",\"regular_price\":\"700000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775448674}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 04:11:14', '2026-04-06 04:11:14'),
(327, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":560,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"contenten\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"namevi\":\"Xe yamaha 1-558-559-560\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:57.000000Z\",\"updated_at\":\"2026-04-06T04:11:14.000000Z\",\"date_updated\":1775448674,\"deleted_at\":null,\"view\":17,\"photo2\":null,\"date_publish\":\"2026-04-06 11:11:14\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:11:28', '2026-04-06 04:11:28'),
(328, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":560,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"contenten\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"namevi\":\"Xe yamaha 1-558-559-560\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:57.000000Z\",\"updated_at\":\"2026-04-06T04:14:55.000000Z\",\"date_updated\":1775448674,\"deleted_at\":null,\"view\":17,\"photo2\":null,\"date_publish\":\"2026-04-06 11:11:14\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:15:04', '2026-04-06 04:15:04'),
(329, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 11:16:18\",\"code\":\"sp002\",\"regular_price\":\"700000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775448978}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 04:16:18', '2026-04-06 04:16:18'),
(330, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559-560\",\"descvi\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559-560\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 11:17:04\",\"code\":\"sp002\",\"regular_price\":\"700000\",\"sale_price\":0,\"discount\":\"67\",\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775449024}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 04:17:04', '2026-04-06 04:17:04'),
(331, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":560,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"contenten\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"namevi\":\"Xe yamaha 1-558-559-560\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:57.000000Z\",\"updated_at\":\"2026-04-06T04:17:04.000000Z\",\"date_updated\":1775449024,\"deleted_at\":null,\"view\":17,\"photo2\":null,\"date_publish\":\"2026-04-06 11:17:04\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:17:26', '2026-04-06 04:17:26'),
(332, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":560,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"contenten\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"namevi\":\"Xe yamaha 1-558-559-560\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:57.000000Z\",\"updated_at\":\"2026-04-06T04:19:25.000000Z\",\"date_updated\":1775449024,\"deleted_at\":null,\"view\":17,\"photo2\":null,\"date_publish\":\"2026-04-06 11:17:04\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:19:50', '2026-04-06 04:19:50'),
(333, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":560,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559-560\",\"slugen\":\"xe-yamaha-1-en-558-559-560\",\"contenten\":\"\",\"contentvi\":\"&lt;p&gt;&lt;a href=&quot;http:\\/\\/abc&quot;&gt;&lt;b&gt;Sản phẩm test&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a&gt;&lt;b&gt;Hình ảnh&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;b&gt;cho xem hình ảnh thứ nhất&lt;\\/b&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a href=&quot;http:\\/\\/company.com&quot;&gt;&lt;b&gt;cho xem hình ảnh thứ hai&lt;\\/b&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt; &lt;\\/p&gt;\\r\\n\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559-560\",\"namevi\":\"Xe yamaha 1-558-559-560\",\"code\":\"sp002\",\"regular_price\":700000,\"discount\":67,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:57.000000Z\",\"updated_at\":\"2026-04-06T04:20:12.000000Z\",\"date_updated\":1775449024,\"deleted_at\":null,\"view\":17,\"photo2\":null,\"date_publish\":\"2026-04-06 11:17:04\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559-560\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559-560\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:21:49', '2026-04-06 04:21:49'),
(334, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558-559\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha 1 en-558-559\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558-559\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 11:29:05\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat\",\"slugvi\":\"xe-yamaha-1-558-559\",\"slugen\":\"xe-yamaha-1-en-558-559\",\"slugcn\":\"xe-yamaha-1-cn-558-559\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775449745}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 04:29:05', '2026-04-06 04:29:05'),
(335, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":559,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558-559\",\"slugen\":\"xe-yamaha-1-en-558-559\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558-559\",\"namevi\":\"Xe yamaha 1-558-559\",\"code\":\"\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:55.000000Z\",\"updated_at\":\"2026-04-06T04:29:05.000000Z\",\"date_updated\":1775449745,\"deleted_at\":null,\"view\":0,\"photo2\":null,\"date_publish\":\"2026-04-06 11:29:05\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558-559\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558-559\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:29:10', '2026-04-06 04:29:10'),
(336, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha 1-558\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha 1 en-558\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha 1 cn-558\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 11:30:59\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat\",\"slugvi\":\"xe-yamaha-1-558\",\"slugen\":\"xe-yamaha-1-en-558\",\"slugcn\":\"xe-yamaha-1-cn-558\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775449859}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 04:30:59', '2026-04-06 04:30:59'),
(337, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":558,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557157.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1-558\",\"slugen\":\"xe-yamaha-1-en-558\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en-558\",\"namevi\":\"Xe yamaha 1-558\",\"code\":\"\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat\",\"type\":\"san-pham\",\"date_created\":0,\"created_at\":\"2026-01-23T10:05:41.000000Z\",\"updated_at\":\"2026-04-06T04:30:59.000000Z\",\"date_updated\":1775449859,\"deleted_at\":null,\"view\":0,\"photo2\":null,\"date_publish\":\"2026-04-06 11:30:59\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn-558\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn-558\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:31:19', '2026-04-06 04:31:19'),
(338, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":555,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"news\\/image%205.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1\",\"slugen\":\"xe-yamaha-1-en\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en\",\"namevi\":\"Xe yamaha 1\",\"code\":\"\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":1768557157,\"created_at\":\"2026-01-16T09:52:37.000000Z\",\"updated_at\":\"2026-03-31T01:15:00.000000Z\",\"date_updated\":1772502956,\"deleted_at\":null,\"view\":28,\"photo2\":null,\"date_publish\":\"2026-03-03 08:55:56\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:33:38', '2026-04-06 04:33:38');
INSERT INTO `table_user_log` (`id`, `id_user`, `auditable_id`, `model`, `data`, `ip`, `timelog`, `user_agent`, `login_session`, `lastlogin`, `operation`, `device`, `updated_at`, `created_at`) VALUES
(339, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":555,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"news\\/image%205.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1\",\"slugen\":\"xe-yamaha-1-en\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en\",\"namevi\":\"Xe yamaha 1\",\"code\":\"\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":1768557157,\"created_at\":\"2026-01-16T09:52:37.000000Z\",\"updated_at\":\"2026-04-06T04:35:12.000000Z\",\"date_updated\":1772502956,\"deleted_at\":null,\"view\":29,\"photo2\":null,\"date_publish\":\"2026-03-03 08:55:56\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:35:17', '2026-04-06 04:35:17'),
(340, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":555,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"news\\/image%205.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-yamaha-1\",\"slugen\":\"xe-yamaha-1-en\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha 1 en\",\"namevi\":\"Xe yamaha 1\",\"code\":\"\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":1768557157,\"created_at\":\"2026-01-16T09:52:37.000000Z\",\"updated_at\":\"2026-04-06T04:35:32.000000Z\",\"date_updated\":1772502956,\"deleted_at\":null,\"view\":30,\"photo2\":null,\"date_publish\":\"2026-03-03 08:55:56\",\"options2\":null,\"slugcn\":\"xe-yamaha-1-cn\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha 1 cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:35:38', '2026-04-06 04:35:38'),
(341, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"xe oto 1\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"xe oto 1 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"xe oto 1 vi\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 11:38:04\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-oto-1\",\"slugen\":\"xe-oto-1-en\",\"slugcn\":\"xe-oto-1-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775450284}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 04:38:04', '2026-04-06 04:38:04'),
(342, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":554,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv3-1768557132.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-oto-1\",\"slugen\":\"xe-oto-1-en\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"xe oto 1 en\",\"namevi\":\"xe oto 1\",\"code\":\"\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":1768557132,\"created_at\":\"2026-01-16T09:52:12.000000Z\",\"updated_at\":\"2026-04-06T04:38:04.000000Z\",\"date_updated\":1775450284,\"deleted_at\":null,\"view\":1,\"photo2\":null,\"date_publish\":\"2026-04-06 11:38:04\",\"options2\":null,\"slugcn\":\"xe-oto-1-cn\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"xe oto 1 vi\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:41:10', '2026-04-06 04:41:10'),
(343, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":553,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/01\\/16\\/dv1-1768557103.png\",\"icon\":null,\"options\":null,\"properties\":\"\",\"list_properties\":\"\",\"slugvi\":\"xe-may-1\",\"slugen\":\"xe-may-1-en\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe may 1 en\",\"namevi\":\"Xe may 1\",\"code\":\"\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":1768557103,\"created_at\":\"2026-01-16T09:51:43.000000Z\",\"updated_at\":\"2026-03-09T09:40:37.000000Z\",\"date_updated\":0,\"deleted_at\":null,\"view\":3,\"photo2\":null,\"date_publish\":\"2026-01-16 16:51:43\",\"options2\":null,\"slugcn\":null,\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe may 1 cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:43:39', '2026-04-06 04:43:39'),
(344, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Xe yamaha\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Xe yamaha en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Xe yamaha cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 11:47:01\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"slugcn\":\"xe-yamaha-cn\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"date_updated\":1775450821}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 04:47:01', '2026-04-06 04:47:01'),
(345, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"id\":552,\"id_list\":\"0\",\"id_item\":\"0\",\"id_cat\":\"0\",\"id_sub\":\"0\",\"id_brand\":0,\"photo\":\"product\\/2026\\/03\\/20\\/product20260320dv2-1773996837.png\",\"icon\":null,\"options\":null,\"properties\":\"17,18,21,22\",\"list_properties\":\"7,8\",\"slugvi\":\"xe-yamaha\",\"slugen\":\"xe-yamaha-en\",\"contenten\":\"\",\"contentvi\":\"\",\"parametervi\":null,\"parameteren\":null,\"descen\":\"\",\"descvi\":\"\",\"incentivesvi\":null,\"incentivesen\":null,\"promotionvi\":null,\"promotionen\":null,\"nameen\":\"Xe yamaha en\",\"namevi\":\"Xe yamaha\",\"code\":\"\",\"regular_price\":0,\"discount\":0,\"sale_price\":0,\"numb\":1,\"status\":\"noibat,hienthi\",\"type\":\"san-pham\",\"date_created\":1768557073,\"created_at\":\"2026-01-16T09:51:13.000000Z\",\"updated_at\":\"2026-04-06T04:47:01.000000Z\",\"date_updated\":1775450821,\"deleted_at\":null,\"view\":22,\"photo2\":null,\"date_publish\":\"2026-04-06 11:47:01\",\"options2\":null,\"slugcn\":\"xe-yamaha-cn\",\"contentcn\":\"\",\"parametercn\":null,\"desccn\":\"\",\"incentivescn\":null,\"promotioncn\":null,\"namecn\":\"Xe yamaha cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-06 04:49:17', '2026-04-06 04:49:17'),
(346, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Tivi Samsung\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Tivi Samsung en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Tivi Samsung cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 13:29:08\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"tivi-samsung\",\"slugen\":\"tivi-samsung-en\",\"slugcn\":\"tivi-samsung-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775456948}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 06:29:08', '2026-04-06 06:29:08'),
(347, 1, 0, 'NASANICORE\\Models\\ProductListModel', '{\"namevi\":\"Giày nữ\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Giày nữ en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Giày nữ cn\",\"desccn\":\"\",\"contentcn\":\"\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"giay-nu\",\"slugen\":\"giay-nu-en\",\"slugcn\":\"giay-nu-cn\",\"type\":\"san-pham\",\"date_updated\":1775457821}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 06:43:41', '2026-04-06 06:43:41'),
(348, 1, 0, 'NASANICORE\\Models\\ProductCatModel', '{\"namevi\":\"Dép lê\",\"nameen\":\"Dép lê en\",\"namecn\":\"Dép lê cn\",\"id_list\":\"42\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"dep-le\",\"slugen\":\"dep-le-en\",\"slugcn\":\"dep-le-cn\",\"type\":\"san-pham\",\"date_updated\":1775458058}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 06:47:38', '2026-04-06 06:47:38'),
(349, 1, 0, 'NASANICORE\\Models\\ProductItemModel', '{\"namevi\":\"Danh mục cấp 3\",\"descvi\":\"\",\"nameen\":\"Danh mục cấp en\",\"descen\":\"\",\"namecn\":\"Danh mục cấp 3 cn\",\"desccn\":\"\",\"id_list\":\"42\",\"id_cat\":\"24\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"danh-muc-cap-3\",\"slugen\":\"danh-muc-cap-en\",\"slugcn\":\"danh-muc-cap-3-cn\",\"type\":\"san-pham\",\"date_updated\":1775458083}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 06:48:03', '2026-04-06 06:48:03'),
(350, 1, 0, 'NASANICORE\\Models\\ProductSubModel', '{\"namevi\":\"Danh mục cấp 4\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Danh mục cấp 4 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Danh mục cấp 4 vi\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"42\",\"id_cat\":\"24\",\"id_item\":\"12\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"danh-muc-cap-4\",\"slugen\":\"danh-muc-cap-4-en\",\"slugcn\":\"danh-muc-cap-4-vi\",\"type\":\"san-pham\",\"date_updated\":1775458114}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 06:48:34', '2026-04-06 06:48:34'),
(351, 1, 0, 'NASANICORE\\Models\\OrdersModel', '1', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Order', 'desktop', '2026-04-06 07:02:23', '2026-04-06 07:02:23'),
(352, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Tivi Samsung\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Tivi Samsung en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Tivi Samsung cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"id_brand\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 14:03:07\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"tivi-samsung\",\"slugen\":\"tivi-samsung-en\",\"slugcn\":\"tivi-samsung-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775458987}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 07:03:07', '2026-04-06 07:03:07'),
(353, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Tivi Samsung\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Tivi Samsung en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Tivi Samsung cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"id_brand\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 14:04:00\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"tivi-samsung\",\"slugen\":\"tivi-samsung-en\",\"slugcn\":\"tivi-samsung-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775459040}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 07:04:00', '2026-04-06 07:04:00'),
(354, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Tivi Samsung\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Tivi Samsung en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Tivi Samsung cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"id_brand\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 14:08:48\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"tivi-samsung\",\"slugen\":\"tivi-samsung-en\",\"slugcn\":\"tivi-samsung-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775459328}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 07:08:48', '2026-04-06 07:08:48'),
(355, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Tivi Samsung\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Tivi Samsung en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Tivi Samsung cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"id_brand\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 14:08:54\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"tivi-samsung\",\"slugen\":\"tivi-samsung-en\",\"slugcn\":\"tivi-samsung-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775459334}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 07:08:54', '2026-04-06 07:08:54'),
(356, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Tivi Samsung\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Tivi Samsung en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Tivi Samsung cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"id_brand\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 14:14:48\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"tivi-samsung\",\"slugen\":\"tivi-samsung-en\",\"slugcn\":\"tivi-samsung-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775459688}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 07:14:48', '2026-04-06 07:14:48'),
(357, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Tivi Samsung\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Tivi Samsung en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Tivi Samsung cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"id_brand\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 14:17:24\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"tivi-samsung\",\"slugen\":\"tivi-samsung-en\",\"slugcn\":\"tivi-samsung-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775459844}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 07:17:24', '2026-04-06 07:17:24'),
(358, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Tivi Samsung\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"Tivi Samsung en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Tivi Samsung cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"id_brand\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-06 14:18:16\",\"code\":\"\",\"regular_price\":0,\"sale_price\":0,\"discount\":0,\"status\":\"noibat,hienthi\",\"slugvi\":\"tivi-samsung\",\"slugen\":\"tivi-samsung-en\",\"slugcn\":\"tivi-samsung-cn\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1775459896}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-06 07:18:16', '2026-04-06 07:18:16'),
(359, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Chính sách bảo hành\",\"contentvi\":\"\",\"nameen\":\"Chính sách bảo hành en\",\"contenten\":\"\",\"namecn\":\"Chính sách bảo hành vi\",\"contentcn\":\"\",\"numb\":\"3\",\"date_publish\":\"2026-04-06 14:18:47\",\"status\":\"hienthi\",\"slugvi\":\"chinh-sach-bao-hanh\",\"slugen\":\"chinh-sach-bao-hanh-en\",\"slugcn\":\"chinh-sach-bao-hanh-vi\",\"type\":\"chinh-sach\",\"date_updated\":1775459927}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-04-06 07:18:47', '2026-04-06 07:18:47'),
(360, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3\",\"descvi\":\"Là một item dễ mặc và tiện lợi trong việc sử dụng, các mẫu áo khoác nữ thường được chị em văn phòng sử dụng hàng ngày. \\r\\nCùng khám phá ngay những tips phối đồ với áo khoác công sở nữ để có được những set đồ thật thời thượng và thanh lịch khi đi làm nhé! \",\"contentvi\":\"&lt;blockquote&gt;\\r\\n&lt;p&gt;tiêu đề test web 1&lt;\\/p&gt;\\r\\n&lt;\\/blockquote&gt;\\r\\n\\r\\n&lt;ul&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n&lt;\\/ul&gt;\\r\\n\\r\\n&lt;ol&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề test web 1&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n\\t&lt;li&gt;tiêu đề dùng ul dạng số&lt;\\/li&gt;\\r\\n&lt;\\/ol&gt;\\r\\n\\r\\n&lt;h2&gt;&lt;span style=&quot;font-size:22px;&quot;&gt;tiêu đề thẻ H&lt;\\/span&gt;&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;&lt;span style=&quot;font-size:20px;&quot;&gt;tiêu đề thẻ H&lt;\\/span&gt;&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h2&gt;tiêu đề thẻ H&lt;\\/h2&gt;\\r\\n\\r\\n&lt;table border=&quot;1&quot; cellpadding=&quot;1&quot; cellspacing=&quot;1&quot; style=&quot;width:100%;&quot;&gt;\\r\\n\\t&lt;tbody&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t\\t&lt;tr&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t\\t&lt;td&gt;a&lt;\\/td&gt;\\r\\n\\t\\t&lt;\\/tr&gt;\\r\\n\\t&lt;\\/tbody&gt;\\r\\n&lt;\\/table&gt;\\r\\n\\r\\n&lt;h2 style=&quot;text-align: center;&quot;&gt;&lt;img alt=&quot;abc&quot; height=&quot;350&quot; src=&quot;https:\\/\\/demo.nasani.com.vn\\/source_lite\\/upload\\/photo\\/2026\\/01\\/14\\/rectangle-62-1768298197-1768383816.png&quot; width=&quot;410&quot; \\/&gt;&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h2&gt;Frank Rudy là người đầu tiên có ý tưởng đặt đệm khí vào một chiếc giày.&lt;\\/h2&gt;\\r\\n\\r\\n&lt;h3&gt;Nguồn cảm hứng của anh đến từ những thiết kế bộ đêm của tàu vũ trụ tại NASA - nơi anh làm việc hằng ngày.&lt;\\/h3&gt;\\r\\n\\r\\n&lt;h4&gt;Ngay sau khi nảy ra ý tưởng này, anh lập tức tiếp cận với bộ phận phát triển của Nike. Nhận thấy tiềm năng của công nghệ, Nike đã thử áp dụng thử với sản phẩm giày của mình là Nike Tailwind và năm 1978.&lt;\\/h4&gt;\\r\\n\\r\\n&lt;p&gt;Sản phẩm này có đệm khí ở bên trong. Tuy nhiên, lớp đệm khí này lại ẩn hoàn toàn trong giày. Sau khi ra đời, sản phẩm này không nhận được nhiều sự thành công cho lắm do đó nhanh chóng bị lãng quên.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Xem thêm: &lt;a href=&quot;https:\\/\\/thethao247.vn\\/318-top-7-cong-nghe-dem-giay-ti-do-cua-nike-d177270.html&quot; rel=&quot;dofollow&quot; target=&quot;_blank&quot;&gt;Top 7 công nghệ đệm giày tốt nhất của Nike&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;1987, Nike Air Max 1, đôi giày Air Max đầu tiên ra đời&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;&lt;a data-at-1366=&quot;https:\\/\\/media.thethao247.vn\\/origin_1366x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-1920=&quot;https:\\/\\/media.thethao247.vn\\/origin_1920x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-450=&quot;https:\\/\\/media.thethao247.vn\\/origin_450x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-at-800=&quot;https:\\/\\/media.thethao247.vn\\/origin_800x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; data-caption=&quot;&quot; href=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot;&gt;&lt;img alt=&quot;&quot; data-ll-status=&quot;loading&quot; src=&quot;https:\\/\\/media.thethao247.vn\\/origin_850x0\\/upload\\/thanhtung\\/2019\\/04\\/08\\/air-max-1-nike-air-max.jpg&quot; title=&quot;&quot; \\/&gt;&lt;\\/a&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;h2&gt;Nike Air Max 1 (ảnh: sneakerfreaker.com)&lt;\\/h2&gt;\\r\\n\\r\\n&lt;p&gt;Tinker Hatfield - nhà thiết kế chính của Nike, được coi là cha đẻ của Air Max và là người đưa những bộ đệm này trở nên có thể nhìn thấy được.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Ông nảy ra ý tưởng đưa lớp đệm Air có thể nhìn thấy được quan sát những lớp kính của Trung tâm triển lãm Pompidou Centre tại Paris. Ngày sau khi trở về Mỹ ông bắt tay vào thiết kế bộ đệm với càng nhiều không khí càng tốt. Từ đây, thuật ngữ &quot;không khí tối đa&quot; Maximum Air được gọi tắt là Air Max ra đời.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Năm 1987, sản phẩm Nike Air Max 1 ra đời. Với bộ đệm khí có thể nhìn thấy ở đế giày. Ngay lập tức đôi giày đem lại sự chú ý của thị trường và bán rất chạy.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Trong những năm sau đó, Nike tiếp tục nỗ lực để cải tiến bộ đệm này với mục tiêu đệm càng nhiều khí càng tốt. 3 phiên bản Air Max ra đời trong thời gian này là Air Max 90 (1990), Air Max 180 (1991), Air Max 93 (1993).&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Tuy nhiên tại thời điểm này, tất cả các mẫu đều có bộ đệm khí chỉ có thể được đặt ở phần gót giày. Điều đồng nghĩa với phần mũi và giữa bàn chân vẫn chưa được bảo vệ với đệm không khí.&lt;\\/p&gt;\\r\\n\",\"nameen\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 en\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"Áo khoác công sở nữ ghi điểm phong cách tại nơi làm việc 3 cn\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"0\",\"id_cat\":\"0\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"4\",\"date_publish\":\"2026-04-06 14:19:14\",\"status\":\"noibat,hienthi\",\"slugvi\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3\",\"slugen\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-en\",\"slugcn\":\"ao-khoac-cong-so-nu-ghi-diem-phong-cach-tai-noi-lam-viec-3-cn\",\"type\":\"tin-tuc\",\"date_updated\":1775459954}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-04-06 07:19:14', '2026-04-06 07:19:14'),
(361, 1, 0, 'NASANICORE\\Models\\ProductListModel', '{\"id\":43,\"slugvi\":\"giay-nu\",\"slugen\":\"giay-nu-en\",\"contenten\":\"\",\"contentvi\":\"\",\"descen\":\"\",\"descvi\":\"\",\"nameen\":\"Giày nữ en\",\"namevi\":\"Giày nữ\",\"photo\":\"product\\/2026\\/04\\/06\\/khoan-gieng-cong-nghip-gia-re-1775457821.jpg\",\"icon\":null,\"options\":null,\"numb\":1,\"date_publish\":null,\"status\":\"hienthi\",\"type\":\"san-pham\",\"date_created\":1766398485,\"date_updated\":1775457821,\"deleted_at\":null,\"updated_at\":\"2026-04-06T06:43:41.000000Z\",\"created_at\":\"2025-12-22T10:14:46.000000Z\",\"id_brand\":null,\"slugcn\":\"giay-nu-cn\",\"contentcn\":\"\",\"desccn\":\"\",\"namecn\":\"Giày nữ cn\"}', '113.161.88.45', 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Delete Product', 'desktop', '2026-04-08 08:55:53', '2026-04-08 08:55:53'),
(363, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-11 02:37:38', '2026-04-11 02:37:38'),
(364, 1, 0, NULL, NULL, '::1', 1776325947, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-04-16 07:52:27', '2026-04-16 07:52:27'),
(365, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Album 1\",\"nameen\":\"Album 1 en\",\"namecn\":\"Album 1 cn\",\"numb\":\"1\",\"date_publish\":\"2026-04-16 14:52:51\",\"status\":\"hienthi\",\"slugvi\":\"album-1\",\"slugen\":\"album-1-en\",\"slugcn\":\"album-1-cn\",\"type\":\"thu-vien-anh\",\"date_updated\":1776325971}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-04-16 07:52:51', '2026-04-16 07:52:51'),
(366, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"id\":268,\"id_list\":0,\"id_item\":0,\"id_cat\":0,\"id_sub\":0,\"id_parent\":0,\"photo\":\"45953712822738226496372944234533517231534889n-1767597794-8250.jpg\",\"file\":null,\"icon\":null,\"options\":null,\"slugvi\":\"video-1-262-268\",\"slugen\":null,\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":null,\"namevi\":\"Video 1-262-268\",\"link\":null,\"numb\":1,\"date_publish\":null,\"status\":null,\"type\":\"video\",\"date_created\":0,\"created_at\":\"2026-04-16T08:05:43.000000Z\",\"updated_at\":\"2026-04-16T08:05:43.000000Z\",\"date_updated\":0,\"deleted_at\":null,\"view\":0,\"options2\":null,\"slugcn\":null,\"contentcn\":null,\"desccn\":null,\"namecn\":null}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Delete photo', 'desktop', '2026-04-16 08:07:15', '2026-04-16 08:07:15'),
(367, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"id\":269,\"id_list\":0,\"id_item\":0,\"id_cat\":0,\"id_sub\":0,\"id_parent\":0,\"photo\":\"45953712822738226496372944234533517231534889n-1767597794-8250.jpg\",\"file\":null,\"icon\":null,\"options\":null,\"slugvi\":\"video-1-262-269\",\"slugen\":null,\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":null,\"namevi\":\"Video 1-262-269\",\"link\":null,\"numb\":1,\"date_publish\":null,\"status\":\"hienthi\",\"type\":\"video\",\"date_created\":0,\"created_at\":\"2026-04-16T08:07:21.000000Z\",\"updated_at\":\"2026-04-16T08:07:23.000000Z\",\"date_updated\":0,\"deleted_at\":null,\"view\":1,\"options2\":null,\"slugcn\":null,\"contentcn\":null,\"desccn\":null,\"namecn\":null}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Delete photo', 'desktop', '2026-04-16 08:07:43', '2026-04-16 08:07:43'),
(368, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Video 1-262\",\"nameen\":\"\",\"namecn\":\"\",\"options2\":{\"link-youtube\":\"https:\\/\\/www.youtube.com\\/watch?v=Baz5keyF2yY\"},\"numb\":\"1\",\"date_publish\":\"2026-04-16 15:08:46\",\"status\":\"hienthi\",\"slugvi\":\"video-1-262\",\"slugen\":\"video-1-262\",\"slugcn\":\"video-1-262\",\"type\":\"video\",\"date_updated\":1776326926}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-04-16 08:08:46', '2026-04-16 08:08:46'),
(369, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"id\":270,\"id_list\":0,\"id_item\":0,\"id_cat\":0,\"id_sub\":0,\"id_parent\":0,\"photo\":\"45953712822738226496372944234533517231534889n-1767597794-8250.jpg\",\"file\":null,\"icon\":null,\"options\":null,\"slugvi\":\"video-1-262-270\",\"slugen\":\"video-1-262-270\",\"contenten\":null,\"contentvi\":null,\"descen\":null,\"descvi\":null,\"nameen\":\"-270\",\"namevi\":\"Video 1-262-270\",\"link\":null,\"numb\":1,\"date_publish\":null,\"status\":\"hienthi\",\"type\":\"video\",\"date_created\":0,\"created_at\":\"2026-04-16T08:09:00.000000Z\",\"updated_at\":\"2026-04-16T08:09:00.000000Z\",\"date_updated\":0,\"deleted_at\":null,\"view\":0,\"options2\":null,\"slugcn\":\"video-1-262-270\",\"contentcn\":null,\"desccn\":null,\"namecn\":\"-270\"}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Delete photo', 'desktop', '2026-04-16 08:09:58', '2026-04-16 08:09:58'),
(370, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Sản phẩm mới-567\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"42\",\"id_cat\":\"23\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-16 15:33:26\",\"code\":\"Ma002\",\"regular_price\":\"120000\",\"sale_price\":\"90000\",\"discount\":\"25\",\"status\":\"noibat,hienthi\",\"slugvi\":\"san-pham-moi-567\",\"slugen\":\"san-pham-moi-567\",\"slugcn\":\"san-pham-moi-567\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1776328406}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-16 08:33:26', '2026-04-16 08:33:26'),
(371, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Sản phẩm mới-567\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"42\",\"id_cat\":\"23\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-17 15:33:00\",\"code\":\"Ma002\",\"regular_price\":\"120000\",\"sale_price\":\"90000\",\"discount\":\"25\",\"status\":\"noibat,hienthi\",\"slugvi\":\"san-pham-moi-567\",\"slugen\":\"san-pham-moi-567\",\"slugcn\":\"san-pham-moi-567\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1776328436}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-16 08:33:56', '2026-04-16 08:33:56'),
(372, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Sản phẩm mới-567\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"42\",\"id_cat\":\"23\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-16 15:34:00\",\"code\":\"Ma002\",\"regular_price\":\"120000\",\"sale_price\":\"90000\",\"discount\":\"25\",\"status\":\"noibat,hienthi\",\"slugvi\":\"san-pham-moi-567\",\"slugen\":\"san-pham-moi-567\",\"slugcn\":\"san-pham-moi-567\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_updated\":1776328469}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-16 08:34:29', '2026-04-16 08:34:29'),
(373, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Sản phẩm mới-567\",\"descvi\":\"\",\"contentvi\":\"\",\"nameen\":\"\",\"descen\":\"\",\"contenten\":\"\",\"namecn\":\"\",\"desccn\":\"\",\"contentcn\":\"\",\"id_list\":\"42\",\"id_cat\":\"23\",\"id_item\":\"0\",\"id_sub\":\"0\",\"numb\":\"1\",\"date_publish\":\"2026-04-16 15:41:54\",\"code\":\"Ma002\",\"regular_price\":\"120000\",\"sale_price\":\"90000\",\"discount\":\"25\",\"status\":\"noibat,hienthi\",\"slugvi\":\"san-pham-moi-567\",\"slugen\":\"san-pham-moi-567\",\"slugcn\":\"san-pham-moi-567\",\"type\":\"san-pham\",\"properties\":\"17,18,21,22,23\",\"list_properties\":\"7,8\",\"date_updated\":1776328914}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update Product', 'desktop', '2026-04-16 08:41:54', '2026-04-16 08:41:54'),
(374, 1, 0, 'NASANICORE\\Models\\PhotoModel', '{\"status\":\"\",\"type\":\"logo\",\"com\":\"photo-static\",\"date_created\":1776332472}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update photo', 'desktop', '2026-04-16 09:41:12', '2026-04-16 09:41:12'),
(375, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-16 09:47:06', '2026-04-16 09:47:06'),
(376, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-16 09:47:06', '2026-04-16 09:47:06'),
(377, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-16 09:47:06', '2026-04-16 09:47:06'),
(378, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-16 09:47:06', '2026-04-16 09:47:06'),
(379, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"Demo NASANI\",\"contentvi\":\"&lt;p&gt;Địa chỉ: Công viên phần mềm Quang Trung, Phường Trung Mỹ Tây, Thành phố Hồ Chí Minh&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Hotline: 0999 999 999&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Email: Email@gmail.com&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;MST: 123444555&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Website: www.tenmiencuaban.com&lt;\\/p&gt;\\r\\n\",\"status\":\"\",\"type\":\"footer\",\"date_created\":1776333006}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-04-16 09:50:06', '2026-04-16 09:50:06'),
(380, 1, 0, NULL, NULL, '::1', 1776820567, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'login', 'desktop', '2026-04-22 01:16:07', '2026-04-22 01:16:07'),
(381, 1, 0, 'NASANICORE\\Models\\PhotoModel', '{\"namevi\":\"Youtube\",\"link\":\"\",\"numb\":\"1\",\"status\":\"hienthi\",\"type\":\"social\",\"com\":\"photo-album\",\"date_updated\":1777088159}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update photo', 'desktop', '2026-04-25 03:35:59', '2026-04-25 03:35:59'),
(382, 1, 0, 'NASANICORE\\Models\\PhotoModel', '{\"namevi\":\"Zalo\",\"link\":\"\",\"numb\":\"1\",\"status\":\"hienthi\",\"type\":\"social\",\"com\":\"photo-album\",\"date_updated\":1777088171}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update photo', 'desktop', '2026-04-25 03:36:11', '2026-04-25 03:36:11'),
(383, 1, 0, 'NASANICORE\\Models\\PhotoModel', '{\"namevi\":\"Facebook\",\"link\":\"\",\"numb\":\"1\",\"status\":\"hienthi\",\"type\":\"social\",\"com\":\"photo-album\",\"date_updated\":1777088179}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update photo', 'desktop', '2026-04-25 03:36:19', '2026-04-25 03:36:19'),
(384, 1, 0, 'NASANICORE\\Models\\PhotoModel', '{\"namevi\":\"Hotline\",\"link\":\"\",\"numb\":\"1\",\"status\":\"hienthi\",\"type\":\"social\",\"com\":\"photo-album\",\"date_updated\":1777088192}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update photo', 'desktop', '2026-04-25 03:36:32', '2026-04-25 03:36:32'),
(385, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-25 03:37:25', '2026-04-25 03:37:25'),
(386, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-25 03:37:26', '2026-04-25 03:37:26'),
(387, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-25 03:37:26', '2026-04-25 03:37:26'),
(388, 1, 0, 'NASANICORE\\Models\\PhotoModel', 'null', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create photo', 'desktop', '2026-04-25 03:37:26', '2026-04-25 03:37:26'),
(389, 1, 0, 'NASANICORE\\Models\\PhotoModel', '{\"status\":\"\",\"type\":\"logo-footer\",\"com\":\"photo-static\",\"date_created\":1777088285}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update photo', 'desktop', '2026-04-25 03:38:05', '2026-04-25 03:38:05'),
(390, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"chào mừng bạn đến với website của chúng tôi\",\"status\":\"hienthi\",\"type\":\"loi-gioi-thieu\",\"date_created\":1777088301}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-04-25 03:38:21', '2026-04-25 03:38:21'),
(391, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"BANNER HEADER\",\"descvi\":\"TEXT\",\"status\":\"hienthi\",\"type\":\"banner-header\",\"date_created\":1777088333}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-04-25 03:38:53', '2026-04-25 03:38:53'),
(392, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"Thông tin liên hệ\",\"contentvi\":\"&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Địa chỉ: Công viên phần mềm Quang Trung, Phường Trung Mỹ Tây, Thành phố Hồ Chí Minh&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Hotline: 0999 999 999&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Email: Email@gmail.com&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;MST: 123444555&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Website: www.tenmiencuaban.com&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\",\"status\":\"hienthi\",\"type\":\"footer\",\"date_updated\":1777088457}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-04-25 03:40:57', '2026-04-25 03:40:57'),
(393, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"NAME INTRO\",\"descvi\":\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.\",\"contentvi\":\"&lt;p&gt;Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.&lt;\\/p&gt;\\r\\n\",\"status\":\"hienthi\",\"type\":\"gioi-thieu\",\"date_created\":1777088504}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-04-25 03:41:44', '2026-04-25 03:41:44'),
(394, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"NAME CONTACT\",\"contentvi\":\"&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Địa chỉ: Công viên phần mềm Quang Trung, Phường Trung Mỹ Tây, Thành phố Hồ Chí Minh&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Hotline: 0999 999 999&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Email: Email@gmail.com&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;MST: 123444555&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Website: www.tenmiencuaban.com&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\",\"status\":\"hienthi\",\"type\":\"lien-he\",\"date_created\":1777088606}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-04-25 03:43:26', '2026-04-25 03:43:26'),
(395, 1, 0, 'NASANICORE\\Models\\StaticModel', '{\"namevi\":\"NAME CONTACT\",\"contentvi\":\"&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Địa chỉ: Công viên phần mềm Quang Trung, Phường Trung Mỹ Tây, Thành phố Hồ Chí Minh&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Hotline: 0999 999 999&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Email: Email@gmail.com&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;MST: 123444555&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\\r\\n&lt;p&gt;&lt;span style=&quot;line-height:2;&quot;&gt;&lt;span style=&quot;font-family:Verdana,Geneva,sans-serif;&quot;&gt;&lt;span style=&quot;font-size:14px;&quot;&gt;Website: www.tenmiencuaban.com&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/span&gt;&lt;\\/p&gt;\\r\\n\",\"status\":\"hienthi\",\"type\":\"lien-he\",\"date_updated\":1777088619}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Static', 'desktop', '2026-04-25 03:43:40', '2026-04-25 03:43:40'),
(396, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Chính sách bảo hành\",\"contentvi\":\"\",\"numb\":\"1\",\"date_publish\":\"2026-04-25 10:44:41\",\"status\":\"noibat,hienthi\",\"slugvi\":\"chinh-sach-bao-hanh\",\"type\":\"chinh-sach\",\"date_created\":1777088681}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create News', 'desktop', '2026-04-25 03:44:41', '2026-04-25 03:44:41'),
(397, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Chính sách đổi trả\",\"contentvi\":\"\",\"numb\":\"2\",\"date_publish\":\"2026-04-25 10:45:16\",\"status\":\"noibat,hienthi\",\"slugvi\":\"chinh-sach-doi-tra\",\"type\":\"chinh-sach\",\"date_updated\":1777088716}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-04-25 03:45:16', '2026-04-25 03:45:16'),
(398, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Chính sách vận chuyển\",\"contentvi\":\"\",\"numb\":\"3\",\"date_publish\":\"2026-04-25 10:45:31\",\"status\":\"noibat,hienthi\",\"slugvi\":\"chinh-sach-van-chuyen\",\"type\":\"chinh-sach\",\"date_updated\":1777088731}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-04-25 03:45:31', '2026-04-25 03:45:31');
INSERT INTO `table_user_log` (`id`, `id_user`, `auditable_id`, `model`, `data`, `ip`, `timelog`, `user_agent`, `login_session`, `lastlogin`, `operation`, `device`, `updated_at`, `created_at`) VALUES
(399, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Chính sách khách hàng\",\"contentvi\":\"\",\"numb\":\"4\",\"date_publish\":\"2026-04-25 10:45:46\",\"status\":\"noibat,hienthi\",\"slugvi\":\"chinh-sach-khach-hang\",\"type\":\"chinh-sach\",\"date_updated\":1777088746}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Update News', 'desktop', '2026-04-25 03:45:46', '2026-04-25 03:45:46'),
(400, 1, 0, 'NASANICORE\\Models\\NewsModel', '{\"namevi\":\"Tiêu đề bài viết\",\"descvi\":\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.\",\"contentvi\":\"\",\"numb\":\"1\",\"date_publish\":\"2026-04-25 10:46:29\",\"status\":\"noibat,hienthi\",\"slugvi\":\"tieu-de-bai-viet\",\"type\":\"tin-tuc\",\"date_created\":1777088789}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create News', 'desktop', '2026-04-25 03:46:29', '2026-04-25 03:46:29'),
(401, 1, 0, 'NASANICORE\\Models\\ProductListModel', '{\"namevi\":\"Sản phẩm cấp 1\",\"descvi\":\"\",\"contentvi\":\"\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"san-pham-cap-1\",\"type\":\"san-pham\",\"date_created\":1777088838}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Product', 'desktop', '2026-04-25 03:47:18', '2026-04-25 03:47:18'),
(402, 1, 0, 'NASANICORE\\Models\\ProductCatModel', '{\"namevi\":\"Sản phẩm cấp 2\",\"descvi\":\"\",\"contentvi\":\"\",\"id_list\":\"1\",\"numb\":\"1\",\"status\":\"hienthi\",\"slugvi\":\"san-pham-cap-2\",\"type\":\"san-pham\",\"date_created\":1777088859}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Product', 'desktop', '2026-04-25 03:47:39', '2026-04-25 03:47:39'),
(403, 1, 0, 'NASANICORE\\Models\\ProductModel', '{\"namevi\":\"Bài viết sản phẩm\",\"descvi\":\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.\",\"contentvi\":\"&lt;p&gt;Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.&lt;\\/p&gt;\\r\\n\",\"id_list\":\"1\",\"id_cat\":\"1\",\"numb\":\"1\",\"date_publish\":\"2026-04-25 10:50:52\",\"regular_price\":\"1000000\",\"sale_price\":\"600000\",\"discount\":\"40\",\"status\":\"noibat,hienthi\",\"slugvi\":\"bai-viet-san-pham\",\"type\":\"san-pham\",\"properties\":\"\",\"list_properties\":\"\",\"date_created\":1777089052}', '::1', 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, NULL, 'Create Product', 'desktop', '2026-04-25 03:50:52', '2026-04-25 03:50:52');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_online`
--

CREATE TABLE `table_user_online` (
  `session` char(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time` int DEFAULT '0',
  `ip` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_user_online`
--

INSERT INTO `table_user_online` (`session`, `time`, `ip`) VALUES
('k52vdnkuu5ohi13k71aoslar3a', 1777089003, '::1');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_wards`
--

CREATE TABLE `table_wards` (
  `id` int NOT NULL,
  `id_city` int NOT NULL DEFAULT '0',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` int NOT NULL DEFAULT '0',
  `numb` int NOT NULL DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `table_wards`
--

INSERT INTO `table_wards` (`id`, `id_city`, `name`, `code`, `numb`, `status`) VALUES
(1, 101, 'Phường Sơn Tây', 10129087, 0, 'hienthi'),
(2, 101, 'Phường Tùng Thiện', 10129088, 0, 'hienthi'),
(3, 101, 'Xã Đoài Phương', 10129089, 0, 'hienthi'),
(4, 101, 'Xã Phúc Lộc', 10131091, 0, 'hienthi'),
(5, 101, 'Xã Phúc Thọ', 10131090, 0, 'hienthi'),
(6, 101, 'Xã Hát Môn', 10131092, 0, 'hienthi'),
(7, 101, 'Xã Minh Châu', 10151079, 0, 'hienthi'),
(8, 101, 'Xã Quảng Oai', 10151080, 0, 'hienthi'),
(9, 101, 'Xã Vật Lại', 10151081, 0, 'hienthi'),
(10, 101, 'Xã Cổ Đô', 10151082, 0, 'hienthi'),
(11, 101, 'Xã Bất Bạt', 10151083, 0, 'hienthi'),
(12, 101, 'Xã Suối Hai', 10151084, 0, 'hienthi'),
(13, 101, 'Xã Ba Vì', 10151085, 0, 'hienthi'),
(14, 101, 'Xã Yên Bài', 10151086, 0, 'hienthi'),
(15, 101, 'Xã Đan Phượng', 10133106, 0, 'hienthi'),
(16, 101, 'Xã Ô Diên', 10133107, 0, 'hienthi'),
(17, 101, 'Xã Liên Minh', 10133108, 0, 'hienthi'),
(18, 101, 'Xã Thư Lâm', 10117113, 0, 'hienthi'),
(19, 101, 'Xã Đông Anh', 10117114, 0, 'hienthi'),
(20, 101, 'Xã Phúc Thịnh', 10117115, 0, 'hienthi'),
(21, 101, 'Xã Thiên Lộc', 10117116, 0, 'hienthi'),
(22, 101, 'Xã Vĩnh Thanh', 10117117, 0, 'hienthi'),
(23, 101, 'Xã Gia Lâm', 10119109, 0, 'hienthi'),
(24, 101, 'Xã Thuận An', 10119110, 0, 'hienthi'),
(25, 101, 'Xã Bát Tràng', 10119111, 0, 'hienthi'),
(26, 101, 'Xã Phù Đổng', 10119112, 0, 'hienthi'),
(27, 101, 'Xã Hoài Đức', 10137102, 0, 'hienthi'),
(28, 101, 'Xã Dương Hòa', 10137103, 0, 'hienthi'),
(29, 101, 'Xã Sơn Đồng', 10137104, 0, 'hienthi'),
(30, 101, 'Xã An Khánh', 10137105, 0, 'hienthi'),
(31, 101, 'Xã Thanh Trì', 10123048, 0, 'hienthi'),
(32, 101, 'Xã Đại Thanh', 10123049, 0, 'hienthi'),
(33, 101, 'Xã Nam Phù', 10123050, 0, 'hienthi'),
(34, 101, 'Xã Ngọc Hồi', 10123051, 0, 'hienthi'),
(35, 101, 'Phường Thanh Liệt', 10123052, 0, 'hienthi'),
(36, 101, 'Xã Sóc Sơn', 10115122, 0, 'hienthi'),
(37, 101, 'Xã Đa Phúc', 10115123, 0, 'hienthi'),
(38, 101, 'Xã Nội Bài', 10115124, 0, 'hienthi'),
(39, 101, 'Xã Trung Giã', 10115125, 0, 'hienthi'),
(40, 101, 'Xã Kim Anh', 10115126, 0, 'hienthi'),
(41, 101, 'Xã Mê Linh', 10125118, 0, 'hienthi'),
(42, 101, 'Xã Yên Lãng', 10125119, 0, 'hienthi'),
(43, 101, 'Xã Tiến Thắng', 10125120, 0, 'hienthi'),
(44, 101, 'Xã Quang Minh', 10125121, 0, 'hienthi'),
(45, 101, 'Xã Thạch Thất', 10135093, 0, 'hienthi'),
(46, 101, 'Xã Hạ Bằng', 10135094, 0, 'hienthi'),
(47, 101, 'Xã Tây Phương', 10135095, 0, 'hienthi'),
(48, 101, 'Xã Hòa Lạc', 10135096, 0, 'hienthi'),
(49, 101, 'Xã Yên Xuân', 10135097, 0, 'hienthi'),
(50, 101, 'Xã Quốc Oai', 10139098, 0, 'hienthi'),
(51, 101, 'Xã Hưng Đạo', 10139099, 0, 'hienthi'),
(52, 101, 'Xã Kiều Phú', 10139100, 0, 'hienthi'),
(53, 101, 'Xã Phú Cát', 10139101, 0, 'hienthi'),
(54, 101, 'Xã Thanh Oai', 10141061, 0, 'hienthi'),
(55, 101, 'Xã Bình Minh', 10141062, 0, 'hienthi'),
(56, 101, 'Xã Tam Hưng', 10141063, 0, 'hienthi'),
(57, 101, 'Xã Dân Hòa', 10141064, 0, 'hienthi'),
(58, 101, 'Phường Chương Mỹ', 10153073, 0, 'hienthi'),
(59, 101, 'Xã Phú Nghĩa', 10153074, 0, 'hienthi'),
(60, 101, 'Xã Xuân Mai', 10153075, 0, 'hienthi'),
(61, 101, 'Xã Trần Phú', 10153076, 0, 'hienthi'),
(62, 101, 'Xã Hòa Phú', 10153077, 0, 'hienthi'),
(63, 101, 'Xã Quảng Bị', 10153078, 0, 'hienthi'),
(64, 101, 'Xã Thường Tín', 10143054, 0, 'hienthi'),
(65, 101, 'Xã Thượng Phúc', 10143053, 0, 'hienthi'),
(66, 101, 'Xã Chương Dương', 10143055, 0, 'hienthi'),
(67, 101, 'Xã Hồng Vân', 10143056, 0, 'hienthi'),
(68, 101, 'Xã Phú Xuyên', 10149057, 0, 'hienthi'),
(69, 101, 'Xã Phượng Dực', 10149058, 0, 'hienthi'),
(70, 101, 'Xã Chuyên Mỹ', 10149059, 0, 'hienthi'),
(71, 101, 'Xã Đại Xuyên', 10149060, 0, 'hienthi'),
(72, 101, 'Xã Vân Đình', 10147065, 0, 'hienthi'),
(73, 101, 'Xã Ứng Thiên', 10147066, 0, 'hienthi'),
(74, 101, 'Xã Hòa Xá', 10147067, 0, 'hienthi'),
(75, 101, 'Xã Ứng Hòa', 10147068, 0, 'hienthi'),
(76, 101, 'Xã Mỹ Đức', 10145069, 0, 'hienthi'),
(77, 101, 'Xã Hồng Sơn', 10145070, 0, 'hienthi'),
(78, 101, 'Xã Phúc Sơn', 10145071, 0, 'hienthi'),
(79, 101, 'Xã Hương Sơn', 10145072, 0, 'hienthi'),
(80, 101, 'Phường Ba Đình', 10101003, 0, 'hienthi'),
(81, 101, 'Phường Ngọc Hà', 10101004, 0, 'hienthi'),
(82, 101, 'Phường Giảng Võ', 10101005, 0, 'hienthi'),
(83, 101, 'Phường Tây Tựu', 10157030, 0, 'hienthi'),
(84, 101, 'Phường Phú Diễn', 10157031, 0, 'hienthi'),
(85, 101, 'Phường Xuân Đỉnh', 10157032, 0, 'hienthi'),
(86, 101, 'Phường Đông Ngạc', 10157033, 0, 'hienthi'),
(87, 101, 'Phường Thượng Cát', 10157034, 0, 'hienthi'),
(88, 101, 'Phường Cầu Giấy', 10113025, 0, 'hienthi'),
(89, 101, 'Phường Nghĩa Đô', 10113026, 0, 'hienthi'),
(90, 101, 'Phường Yên Hòa', 10113027, 0, 'hienthi'),
(91, 101, 'Phường Đống Đa', 10109009, 0, 'hienthi'),
(92, 101, 'Phường Kim Liên', 10109010, 0, 'hienthi'),
(93, 101, 'Phường Văn Miếu - Quốc Tử Giám', 10109011, 0, 'hienthi'),
(94, 101, 'Phường Láng', 10109012, 0, 'hienthi'),
(95, 101, 'Phường Ô Chợ Dừa', 10109013, 0, 'hienthi'),
(96, 101, 'Phường Hà Đông', 10127043, 0, 'hienthi'),
(97, 101, 'Phường Dương Nội', 10127044, 0, 'hienthi'),
(98, 101, 'Phường Yên Nghĩa', 10127045, 0, 'hienthi'),
(99, 101, 'Phường Phú Lương', 10127046, 0, 'hienthi'),
(100, 101, 'Phường Kiến Hưng', 10127047, 0, 'hienthi'),
(101, 101, 'Phường Hai Bà Trưng', 10107006, 0, 'hienthi'),
(102, 101, 'Phường Bạch Mai', 10107008, 0, 'hienthi'),
(103, 101, 'Phường Vĩnh Tuy', 10107007, 0, 'hienthi'),
(104, 101, 'Phường Hoàn Kiếm', 10105001, 0, 'hienthi'),
(105, 101, 'Phường Cửa Nam', 10105002, 0, 'hienthi'),
(106, 101, 'Phường Lĩnh Nam', 10108015, 0, 'hienthi'),
(107, 101, 'Phường Hoàng Mai', 10108016, 0, 'hienthi'),
(108, 101, 'Phường Vĩnh Hưng', 10108017, 0, 'hienthi'),
(109, 101, 'Phường Tương Mai', 10108018, 0, 'hienthi'),
(110, 101, 'Phường Định Công', 10108019, 0, 'hienthi'),
(111, 101, 'Phường Hoàng Liệt', 10108020, 0, 'hienthi'),
(112, 101, 'Phường Yên Sở', 10108021, 0, 'hienthi'),
(113, 101, 'Phường Long Biên', 10106039, 0, 'hienthi'),
(114, 101, 'Phường Bồ Đề', 10106040, 0, 'hienthi'),
(115, 101, 'Phường Việt Hưng', 10106041, 0, 'hienthi'),
(116, 101, 'Phường Phúc Lợi', 10106042, 0, 'hienthi'),
(117, 101, 'Phường Từ Liêm', 10155035, 0, 'hienthi'),
(118, 101, 'Phường Xuân Phương', 10155036, 0, 'hienthi'),
(119, 101, 'Phường Tây Mỗ', 10155037, 0, 'hienthi'),
(120, 101, 'Phường Đại Mỗ', 10155038, 0, 'hienthi'),
(121, 101, 'Phường Tây Hồ', 10103028, 0, 'hienthi'),
(122, 101, 'Phường Phú Thượng', 10103029, 0, 'hienthi'),
(123, 101, 'Phường Hồng Hà', 10103014, 0, 'hienthi'),
(124, 101, 'Phường Thanh Xuân', 10111022, 0, 'hienthi'),
(125, 101, 'Phường Khương Đình', 10111023, 0, 'hienthi'),
(126, 101, 'Phường Phương Liệt', 10111024, 0, 'hienthi'),
(127, 103, 'Phường Đồ Sơn', 10309019, 0, 'hienthi'),
(128, 103, 'Phường Nam Đồ Sơn', 10309018, 0, 'hienthi'),
(129, 103, 'Xã Kiến Thụy', 10317030, 0, 'hienthi'),
(130, 103, 'Xã Kiến Minh', 10317031, 0, 'hienthi'),
(131, 103, 'Xã Kiến Hải', 10317032, 0, 'hienthi'),
(132, 103, 'Xã Kiến Hưng', 10317033, 0, 'hienthi'),
(133, 103, 'Xã Nghi Dương', 10317034, 0, 'hienthi'),
(134, 103, 'Đặc khu Bạch Long Vĩ', 10325050, 0, 'hienthi'),
(135, 103, 'Đặc khu Cát Hải', 10323049, 0, 'hienthi'),
(136, 103, 'Phường Ngô Quyền', 10303010, 0, 'hienthi'),
(137, 103, 'Phường Gia Viên', 10303011, 0, 'hienthi'),
(138, 103, 'Phường Hải An', 10304014, 0, 'hienthi'),
(139, 103, 'Phường Đông Hải', 10304015, 0, 'hienthi'),
(140, 103, 'Phường Thủy Nguyên', 10311001, 0, 'hienthi'),
(141, 103, 'Phường Thiên Hương', 10311002, 0, 'hienthi'),
(142, 103, 'Phường Hòa Bình', 10311003, 0, 'hienthi'),
(143, 103, 'Phường Nam Triệu', 10311004, 0, 'hienthi'),
(144, 103, 'Phường Bạch Đằng', 10311005, 0, 'hienthi'),
(145, 103, 'Phường Lưu Kiếm', 10311006, 0, 'hienthi'),
(146, 103, 'Phường Lê Ích Mộc', 10311007, 0, 'hienthi'),
(147, 103, 'Xã Việt Khê', 10311048, 0, 'hienthi'),
(148, 103, 'Phường Hồng Bàng', 10301008, 0, 'hienthi'),
(149, 103, 'Phường Hồng An', 10301009, 0, 'hienthi'),
(150, 103, 'Phường An Dương', 10313022, 0, 'hienthi'),
(151, 103, 'Phường An Hải', 10313023, 0, 'hienthi'),
(152, 103, 'Phường An Phong', 10313024, 0, 'hienthi'),
(153, 103, 'Phường Kiến An', 10307016, 0, 'hienthi'),
(154, 103, 'Phường Phù Liễn', 10307017, 0, 'hienthi'),
(155, 103, 'Xã An Hưng', 10315025, 0, 'hienthi'),
(156, 103, 'Xã An Khánh', 10315026, 0, 'hienthi'),
(157, 103, 'Xã An Quang', 10315027, 0, 'hienthi'),
(158, 103, 'Xã An Trường', 10315028, 0, 'hienthi'),
(159, 103, 'Xã An Lão', 10315029, 0, 'hienthi'),
(160, 103, 'Phường Lê Chân', 10305012, 0, 'hienthi'),
(161, 103, 'Phường An Biên', 10305013, 0, 'hienthi'),
(162, 103, 'Phường Hưng Đạo', 10327020, 0, 'hienthi'),
(163, 103, 'Phường Dương Kinh', 10327021, 0, 'hienthi'),
(164, 103, 'Xã Vĩnh Am', 10321043, 0, 'hienthi'),
(165, 103, 'Xã Vĩnh Hải', 10321044, 0, 'hienthi'),
(166, 103, 'Xã Nguyễn Bỉnh Khiêm', 10321042, 0, 'hienthi'),
(167, 103, 'Xã Vĩnh Bảo', 10321041, 0, 'hienthi'),
(168, 103, 'Xã Vĩnh Hòa', 10321045, 0, 'hienthi'),
(169, 103, 'Xã Vĩnh Thịnh', 10321046, 0, 'hienthi'),
(170, 103, 'Xã Vĩnh Thuận', 10321047, 0, 'hienthi'),
(171, 103, 'Xã Quyết Thắng', 10319035, 0, 'hienthi'),
(172, 103, 'Xã Tiên Lãng', 10319036, 0, 'hienthi'),
(173, 103, 'Xã Tân Minh', 10319037, 0, 'hienthi'),
(174, 103, 'Xã Tiên Minh', 10319038, 0, 'hienthi'),
(175, 103, 'Xã Chấn Hưng', 10319039, 0, 'hienthi'),
(176, 103, 'Xã Hùng Thắng', 10319040, 0, 'hienthi'),
(177, 103, 'Xã Bình Giang', 10719088, 0, 'hienthi'),
(178, 103, 'Xã Kẻ Sặt', 10719087, 0, 'hienthi'),
(179, 103, 'Xã Đường An', 10719089, 0, 'hienthi'),
(180, 103, 'Xã Thượng Hồng', 10719090, 0, 'hienthi'),
(181, 103, 'Xã Cẩm Giàng', 10717086, 0, 'hienthi'),
(182, 103, 'Xã Mao Điền', 10717085, 0, 'hienthi'),
(183, 103, 'Xã Cẩm Giang', 10717083, 0, 'hienthi'),
(184, 103, 'Xã Tuệ Tĩnh', 10717084, 0, 'hienthi'),
(185, 103, 'Xã Thanh Miện', 10721106, 0, 'hienthi'),
(186, 103, 'Xã Bắc Thanh Miện', 10721107, 0, 'hienthi'),
(187, 103, 'Xã Hải Hưng', 10721108, 0, 'hienthi'),
(188, 103, 'Xã Nguyễn Lương Bằng', 10721109, 0, 'hienthi'),
(189, 103, 'Xã Nam Thanh Miện', 10721110, 0, 'hienthi'),
(190, 103, 'Xã Tứ Kỳ', 10715095, 0, 'hienthi'),
(191, 103, 'Xã Tân Kỳ', 10715096, 0, 'hienthi'),
(192, 103, 'Xã Đại Sơn', 10715097, 0, 'hienthi'),
(193, 103, 'Xã Chí Minh', 10715098, 0, 'hienthi'),
(194, 103, 'Xã Lạc Phượng', 10715099, 0, 'hienthi'),
(195, 103, 'Xã Nguyên Giáp', 10715100, 0, 'hienthi'),
(196, 103, 'Xã Gia Lộc', 10713091, 0, 'hienthi'),
(197, 103, 'Xã Yết Kiêu', 10713092, 0, 'hienthi'),
(198, 103, 'Xã Gia Phúc', 10713093, 0, 'hienthi'),
(199, 103, 'Xã Trường Tân', 10713094, 0, 'hienthi'),
(200, 103, 'Xã Ninh Giang', 10723101, 0, 'hienthi'),
(201, 103, 'Xã Vĩnh Lại', 10723102, 0, 'hienthi'),
(202, 103, 'Xã Khúc Thừa Dụ', 10723103, 0, 'hienthi'),
(203, 103, 'Xã Tân An', 10723104, 0, 'hienthi'),
(204, 103, 'Xã Hồng Châu', 10723105, 0, 'hienthi'),
(205, 103, 'Phường Chu Văn An', 10703060, 0, 'hienthi'),
(206, 103, 'Phường Chí Linh', 10703061, 0, 'hienthi'),
(207, 103, 'Phường Trần Hưng Đạo', 10703062, 0, 'hienthi'),
(208, 103, 'Phường Nguyễn Trãi', 10703063, 0, 'hienthi'),
(209, 103, 'Phường Trần Nhân Tông', 10703064, 0, 'hienthi'),
(210, 103, 'Phường Lê Đại Hành', 10703065, 0, 'hienthi'),
(211, 103, 'Phường Kinh Môn', 10709066, 0, 'hienthi'),
(212, 103, 'Phường Nguyễn Đại Năng', 10709067, 0, 'hienthi'),
(213, 103, 'Phường Trần Liễu', 10709068, 0, 'hienthi'),
(214, 103, 'Phường Bắc An Phụ', 10709069, 0, 'hienthi'),
(215, 103, 'Phường Nhị Chiểu', 10709071, 0, 'hienthi'),
(216, 103, 'Phường Phạm Sư Mạnh', 10709070, 0, 'hienthi'),
(217, 103, 'Xã Nam An Phụ', 10709072, 0, 'hienthi'),
(218, 103, 'Xã Kim Thành', 10711114, 0, 'hienthi'),
(219, 103, 'Xã An Thành', 10711113, 0, 'hienthi'),
(220, 103, 'Xã Lai Khê', 10711112, 0, 'hienthi'),
(221, 103, 'Xã Phú Thái', 10711111, 0, 'hienthi'),
(222, 103, 'Phường Hải Dương', 10701051, 0, 'hienthi'),
(223, 103, 'Phường Lê Thanh Nghị', 10701052, 0, 'hienthi'),
(224, 103, 'Phường Việt Hòa', 10701053, 0, 'hienthi'),
(225, 103, 'Phường Thành Đông', 10701054, 0, 'hienthi'),
(226, 103, 'Phường Nam Đồng', 10701055, 0, 'hienthi'),
(227, 103, 'Phường Tân Hưng', 10701056, 0, 'hienthi'),
(228, 103, 'Phường Thạch Khôi', 10701057, 0, 'hienthi'),
(229, 103, 'Phường Tứ Minh', 10701058, 0, 'hienthi'),
(230, 103, 'Phường Ái Quốc', 10701059, 0, 'hienthi'),
(231, 103, 'Xã Nam Sách', 10705073, 0, 'hienthi'),
(232, 103, 'Xã Thái Tân', 10705074, 0, 'hienthi'),
(233, 103, 'Xã Trần Phú', 10705076, 0, 'hienthi'),
(234, 103, 'Xã Hợp Tiến', 10705075, 0, 'hienthi'),
(235, 103, 'Xã An Phú', 10705077, 0, 'hienthi'),
(236, 103, 'Xã Thanh Hà', 10707078, 0, 'hienthi'),
(237, 103, 'Xã Hà Tây', 10707079, 0, 'hienthi'),
(238, 103, 'Xã Hà Bắc', 10707080, 0, 'hienthi'),
(239, 103, 'Xã Hà Nam', 10707081, 0, 'hienthi'),
(240, 103, 'Xã Hà Đông', 10707082, 0, 'hienthi'),
(241, 109, 'Xã Yên Mỹ', 10919029, 0, 'hienthi'),
(242, 109, 'Xã Việt Yên', 10919030, 0, 'hienthi'),
(243, 109, 'Xã Hoàn Long', 10919031, 0, 'hienthi'),
(244, 109, 'Xã Nguyễn Văn Linh', 10919032, 0, 'hienthi'),
(245, 109, 'Xã Ân Thi', 10907019, 0, 'hienthi'),
(246, 109, 'Xã Xuân Trúc', 10907020, 0, 'hienthi'),
(247, 109, 'Xã Phạm Ngũ Lão', 10907021, 0, 'hienthi'),
(248, 109, 'Xã Nguyễn Trãi', 10907022, 0, 'hienthi'),
(249, 109, 'Xã Hồng Quang', 10907023, 0, 'hienthi'),
(250, 109, 'Phường Phố Hiến', 10901001, 0, 'hienthi'),
(251, 109, 'Phường Sơn Nam', 10901002, 0, 'hienthi'),
(252, 109, 'Phường Hồng Châu', 10901003, 0, 'hienthi'),
(253, 109, 'Xã Tân Hưng', 10901007, 0, 'hienthi'),
(254, 109, 'Xã Lương Bằng', 10909015, 0, 'hienthi'),
(255, 109, 'Xã Nghĩa Dân', 10909016, 0, 'hienthi'),
(256, 109, 'Xã Hiệp Cường', 10909017, 0, 'hienthi'),
(257, 109, 'Xã Đức Hợp', 10909018, 0, 'hienthi'),
(258, 109, 'Xã Hoàng Hoa Thám', 10913008, 0, 'hienthi'),
(259, 109, 'Xã Tiên Lữ', 10913009, 0, 'hienthi'),
(260, 109, 'Xã Tiên Hoa', 10913010, 0, 'hienthi'),
(261, 109, 'Xã Quang Hưng', 10911011, 0, 'hienthi'),
(262, 109, 'Xã Đoàn Đào', 10911012, 0, 'hienthi'),
(263, 109, 'Xã Tiên Tiến', 10911013, 0, 'hienthi'),
(264, 109, 'Xã Tống Trân', 10911014, 0, 'hienthi'),
(265, 109, 'Xã Nghĩa Trụ', 10915036, 0, 'hienthi'),
(266, 109, 'Xã Phụng Công', 10915037, 0, 'hienthi'),
(267, 109, 'Xã Văn Giang', 10915038, 0, 'hienthi'),
(268, 109, 'Xã Mễ Sở', 10915039, 0, 'hienthi'),
(269, 109, 'Xã Khoái Châu', 10905024, 0, 'hienthi'),
(270, 109, 'Xã Triệu Việt Vương', 10905025, 0, 'hienthi'),
(271, 109, 'Xã Việt Tiến', 10905026, 0, 'hienthi'),
(272, 109, 'Xã Chí Minh', 10905027, 0, 'hienthi'),
(273, 109, 'Xã Châu Ninh', 10905028, 0, 'hienthi'),
(274, 109, 'Phường Mỹ Hào', 10903004, 0, 'hienthi'),
(275, 109, 'Phường Đường Hào', 10903005, 0, 'hienthi'),
(276, 109, 'Phường Thượng Hồng', 10903006, 0, 'hienthi'),
(277, 109, 'Xã Như Quỳnh', 10917033, 0, 'hienthi'),
(278, 109, 'Xã Lạc Đạo', 10917034, 0, 'hienthi'),
(279, 109, 'Xã Đại Đồng', 10917035, 0, 'hienthi'),
(280, 109, 'Xã Thái Thụy', 11507045, 0, 'hienthi'),
(281, 109, 'Xã Đông Thụy Anh', 11507046, 0, 'hienthi'),
(282, 109, 'Xã Bắc Thụy Anh', 11507047, 0, 'hienthi'),
(283, 109, 'Xã Thụy Anh', 11507048, 0, 'hienthi'),
(284, 109, 'Xã Nam Thụy Anh', 11507049, 0, 'hienthi'),
(285, 109, 'Xã Bắc Thái Ninh', 11507050, 0, 'hienthi'),
(286, 109, 'Xã Thái Ninh', 11507051, 0, 'hienthi'),
(287, 109, 'Xã Tây Thái Ninh', 11507054, 0, 'hienthi'),
(288, 109, 'Xã Đông Thái Ninh', 11507052, 0, 'hienthi'),
(289, 109, 'Xã Nam Thái Ninh', 11507053, 0, 'hienthi'),
(290, 109, 'Xã Tây Thụy Anh', 11507055, 0, 'hienthi'),
(291, 109, 'Xã Đông Hưng', 11509081, 0, 'hienthi'),
(292, 109, 'Xã Bắc Tiên Hưng', 11509082, 0, 'hienthi'),
(293, 109, 'Xã Đông Tiên Hưng', 11509083, 0, 'hienthi'),
(294, 109, 'Xã Nam Đông Hưng', 11509084, 0, 'hienthi'),
(295, 109, 'Xã Bắc Đông Quan', 11509085, 0, 'hienthi'),
(296, 109, 'Xã Bắc Đông Hưng', 11509086, 0, 'hienthi'),
(297, 109, 'Xã Đông Quan', 11509087, 0, 'hienthi'),
(298, 109, 'Xã Nam Tiên Hưng', 11509088, 0, 'hienthi'),
(299, 109, 'Xã Tiên Hưng', 11509089, 0, 'hienthi'),
(300, 109, 'Xã Quỳnh Phụ', 11503064, 0, 'hienthi'),
(301, 109, 'Xã Minh Thọ', 11503065, 0, 'hienthi'),
(302, 109, 'Xã Nguyễn Du', 11503066, 0, 'hienthi'),
(303, 109, 'Xã Quỳnh An', 11503067, 0, 'hienthi'),
(304, 109, 'Xã Ngọc Lâm', 11503068, 0, 'hienthi'),
(305, 109, 'Xã Đồng Bằng', 11503069, 0, 'hienthi'),
(306, 109, 'Xã A Sào', 11503070, 0, 'hienthi'),
(307, 109, 'Xã Phụ Dực', 11503071, 0, 'hienthi'),
(308, 109, 'Xã Tân Tiến', 11503072, 0, 'hienthi'),
(309, 109, 'Xã Hưng Hà', 11505073, 0, 'hienthi'),
(310, 109, 'Xã Tiên La', 11505074, 0, 'hienthi'),
(311, 109, 'Xã Lê Quý Đôn', 11505075, 0, 'hienthi'),
(312, 109, 'Xã Hồng Minh', 11505076, 0, 'hienthi'),
(313, 109, 'Xã Thần Khê', 11505077, 0, 'hienthi'),
(314, 109, 'Xã Diên Hà', 11505078, 0, 'hienthi'),
(315, 109, 'Xã Ngự Thiên', 11505079, 0, 'hienthi'),
(316, 109, 'Xã Long Hưng', 11505080, 0, 'hienthi'),
(317, 109, 'Phường Thái Bình', 11501040, 0, 'hienthi'),
(318, 109, 'Phường Trần Lãm', 11501041, 0, 'hienthi'),
(319, 109, 'Phường Trần Hưng Đạo', 11501042, 0, 'hienthi'),
(320, 109, 'Phường Trà Lý', 11501043, 0, 'hienthi'),
(321, 109, 'Phường Vũ Phúc', 11501044, 0, 'hienthi'),
(322, 109, 'Xã Vũ Thư', 11511099, 0, 'hienthi'),
(323, 109, 'Xã Thư Trì', 11511100, 0, 'hienthi'),
(324, 109, 'Xã Tân Thuận', 11511101, 0, 'hienthi'),
(325, 109, 'Xã Thư Vũ', 11511102, 0, 'hienthi'),
(326, 109, 'Xã Vũ Tiên', 11511103, 0, 'hienthi'),
(327, 109, 'Xã Vạn Xuân', 11511104, 0, 'hienthi'),
(328, 109, 'Xã Tiền Hải', 11515056, 0, 'hienthi'),
(329, 109, 'Xã Tây Tiền Hải', 11515057, 0, 'hienthi'),
(330, 109, 'Xã Ái Quốc', 11515058, 0, 'hienthi'),
(331, 109, 'Xã Đồng Châu', 11515059, 0, 'hienthi'),
(332, 109, 'Xã Đông Tiền Hải', 11515060, 0, 'hienthi'),
(333, 109, 'Xã Nam Cường', 11515061, 0, 'hienthi'),
(334, 109, 'Xã Hưng Phú', 11515062, 0, 'hienthi'),
(335, 109, 'Xã Nam Tiền Hải', 11515063, 0, 'hienthi'),
(336, 109, 'Xã Kiến Xương', 11513091, 0, 'hienthi'),
(337, 109, 'Xã Lê Lợi', 11513090, 0, 'hienthi'),
(338, 109, 'Xã Quang Lịch', 11513092, 0, 'hienthi'),
(339, 109, 'Xã Vũ Quý', 11513093, 0, 'hienthi'),
(340, 109, 'Xã Bình Thanh', 11513094, 0, 'hienthi'),
(341, 109, 'Xã Bình Định', 11513095, 0, 'hienthi'),
(342, 109, 'Xã Hồng Vũ', 11513096, 0, 'hienthi'),
(343, 109, 'Xã Bình Nguyên', 11513097, 0, 'hienthi'),
(344, 109, 'Xã Trà Giang', 11513098, 0, 'hienthi'),
(345, 117, 'Phường Hoa Lư', 11709099, 0, 'hienthi'),
(346, 117, 'Phường Tây Hoa Lư', 11709098, 0, 'hienthi'),
(347, 117, 'Phường Đông Hoa Lư', 11709101, 0, 'hienthi'),
(348, 117, 'Phường Nam Hoa Lư', 11709100, 0, 'hienthi'),
(349, 117, 'Phường Tam Điệp', 11703102, 0, 'hienthi'),
(350, 117, 'Phường Yên Sơn', 11703103, 0, 'hienthi'),
(351, 117, 'Phường Trung Sơn', 11703104, 0, 'hienthi'),
(352, 117, 'Phường Yên Thắng', 11703105, 0, 'hienthi'),
(353, 117, 'Xã Yên Mô', 11711020, 0, 'hienthi'),
(354, 117, 'Xã Yên Mạc', 11711022, 0, 'hienthi'),
(355, 117, 'Xã Yên Từ', 11711021, 0, 'hienthi'),
(356, 117, 'Xã Đồng Thái', 11711023, 0, 'hienthi'),
(357, 117, 'Xã Kim Sơn', 11715025, 0, 'hienthi'),
(358, 117, 'Xã Quang Thiện', 11715026, 0, 'hienthi'),
(359, 117, 'Xã Phát Diệm', 11715027, 0, 'hienthi'),
(360, 117, 'Xã Lai Thành', 11715028, 0, 'hienthi'),
(361, 117, 'Xã Định Hóa', 11715029, 0, 'hienthi'),
(362, 117, 'Xã Bình Minh', 11715030, 0, 'hienthi'),
(363, 117, 'Xã Kim Đông', 11715031, 0, 'hienthi'),
(364, 117, 'Xã Chất Bình', 11715024, 0, 'hienthi'),
(365, 117, 'Xã Yên Khánh', 11713015, 0, 'hienthi'),
(366, 117, 'Xã Khánh Nhạc', 11713016, 0, 'hienthi'),
(367, 117, 'Xã Khánh Thiện', 11713017, 0, 'hienthi'),
(368, 117, 'Xã Khánh Hội', 11713018, 0, 'hienthi'),
(369, 117, 'Xã Khánh Trung', 11713019, 0, 'hienthi'),
(370, 117, 'Xã Nho Quan', 11705007, 0, 'hienthi'),
(371, 117, 'Xã Gia Lâm', 11705008, 0, 'hienthi'),
(372, 117, 'Xã Gia Tường', 11705009, 0, 'hienthi'),
(373, 117, 'Xã Phú Sơn', 11705010, 0, 'hienthi'),
(374, 117, 'Xã Cúc Phương', 11705011, 0, 'hienthi'),
(375, 117, 'Xã Phú Long', 11705012, 0, 'hienthi'),
(376, 117, 'Xã Thanh Sơn', 11705013, 0, 'hienthi'),
(377, 117, 'Xã Quỳnh Lưu', 11705014, 0, 'hienthi'),
(378, 117, 'Xã Gia Viễn', 11707001, 0, 'hienthi'),
(379, 117, 'Xã Đại Hoàng', 11707002, 0, 'hienthi'),
(380, 117, 'Xã Gia Hưng', 11707003, 0, 'hienthi'),
(381, 117, 'Xã Gia Phong', 11707004, 0, 'hienthi'),
(382, 117, 'Xã Gia Vân', 11707005, 0, 'hienthi'),
(383, 117, 'Xã Gia Trấn', 11707006, 0, 'hienthi'),
(384, 117, 'Phường Duy Tiên', 11103111, 0, 'hienthi'),
(385, 117, 'Phường Duy Tân', 11103112, 0, 'hienthi'),
(386, 117, 'Phường Đồng Văn', 11103113, 0, 'hienthi'),
(387, 117, 'Phường Duy Hà', 11103114, 0, 'hienthi'),
(388, 117, 'Phường Tiên Sơn', 11103115, 0, 'hienthi'),
(389, 117, 'Xã Lý Nhân', 11107042, 0, 'hienthi'),
(390, 117, 'Xã Nam Xang', 11107043, 0, 'hienthi'),
(391, 117, 'Xã Bắc Lý', 11107044, 0, 'hienthi'),
(392, 117, 'Xã Vĩnh Trụ', 11107045, 0, 'hienthi'),
(393, 117, 'Xã Trần Thương', 11107046, 0, 'hienthi'),
(394, 117, 'Xã Nhân Hà', 11107047, 0, 'hienthi'),
(395, 117, 'Xã Nam Lý', 11107048, 0, 'hienthi'),
(396, 117, 'Xã Liêm Hà', 11109037, 0, 'hienthi'),
(397, 117, 'Xã Tân Thanh', 11109038, 0, 'hienthi'),
(398, 117, 'Xã Thanh Bình', 11109039, 0, 'hienthi'),
(399, 117, 'Xã Thanh Lâm', 11109040, 0, 'hienthi'),
(400, 117, 'Xã Thanh Liêm', 11109041, 0, 'hienthi'),
(401, 117, 'Xã Bình Lục', 11111032, 0, 'hienthi'),
(402, 117, 'Xã Bình Mỹ', 11111033, 0, 'hienthi'),
(403, 117, 'Xã Bình An', 11111034, 0, 'hienthi'),
(404, 117, 'Xã Bình Giang', 11111035, 0, 'hienthi'),
(405, 117, 'Xã Bình Sơn', 11111036, 0, 'hienthi'),
(406, 117, 'Phường Hà Nam', 11101106, 0, 'hienthi'),
(407, 117, 'Phường Phù Vân', 11101108, 0, 'hienthi'),
(408, 117, 'Phường Châu Sơn', 11101109, 0, 'hienthi'),
(409, 117, 'Phường Phủ Lý', 11101107, 0, 'hienthi'),
(410, 117, 'Phường Liêm Tuyền', 11101110, 0, 'hienthi'),
(411, 117, 'Phường Lê Hồ', 11105116, 0, 'hienthi'),
(412, 117, 'Phường Nguyễn Úy', 11105117, 0, 'hienthi'),
(413, 117, 'Phường Lý Thường Kiệt', 11105118, 0, 'hienthi'),
(414, 117, 'Phường Kim Thanh', 11105119, 0, 'hienthi'),
(415, 117, 'Phường Tam Chúc', 11105120, 0, 'hienthi'),
(416, 117, 'Phường Kim Bảng', 11105121, 0, 'hienthi'),
(417, 117, 'Xã Hải Hậu', 11319076, 0, 'hienthi'),
(418, 117, 'Xã Hải Anh', 11319077, 0, 'hienthi'),
(419, 117, 'Xã Hải Tiến', 11319078, 0, 'hienthi'),
(420, 117, 'Xã Hải Hưng', 11319079, 0, 'hienthi'),
(421, 117, 'Xã Hải An', 11319080, 0, 'hienthi'),
(422, 117, 'Xã Hải Quang', 11319081, 0, 'hienthi'),
(423, 117, 'Xã Hải Xuân', 11319082, 0, 'hienthi'),
(424, 117, 'Xã Hải Thịnh', 11319083, 0, 'hienthi'),
(425, 117, 'Xã Nghĩa Hưng', 11317092, 0, 'hienthi'),
(426, 117, 'Xã Đồng Thịnh', 11317091, 0, 'hienthi'),
(427, 117, 'Xã Nghĩa Sơn', 11317093, 0, 'hienthi'),
(428, 117, 'Xã Hồng Phong', 11317094, 0, 'hienthi'),
(429, 117, 'Xã Nghĩa Lâm', 11317096, 0, 'hienthi'),
(430, 117, 'Xã Quỹ Nhất', 11317095, 0, 'hienthi'),
(431, 117, 'Xã Rạng Đông', 11317097, 0, 'hienthi'),
(432, 117, 'Phường Nam Định', 11301122, 0, 'hienthi'),
(433, 117, 'Phường Thiên Trường', 11301123, 0, 'hienthi'),
(434, 117, 'Phường Đông A', 11301124, 0, 'hienthi'),
(435, 117, 'Phường Vị Khê', 11301125, 0, 'hienthi'),
(436, 117, 'Phường Thành Nam', 11301126, 0, 'hienthi'),
(437, 117, 'Phường Trường Thi', 11301127, 0, 'hienthi'),
(438, 117, 'Phường Hồng Quang', 11301128, 0, 'hienthi'),
(439, 117, 'Phường Mỹ Lộc', 11301129, 0, 'hienthi'),
(440, 117, 'Xã Ý Yên', 11307058, 0, 'hienthi'),
(441, 117, 'Xã Yên Đồng', 11307059, 0, 'hienthi'),
(442, 117, 'Xã Yên Cường', 11307060, 0, 'hienthi'),
(443, 117, 'Xã Vạn Thắng', 11307061, 0, 'hienthi'),
(444, 117, 'Xã Vũ Dương', 11307062, 0, 'hienthi'),
(445, 117, 'Xã Tân Minh', 11307063, 0, 'hienthi'),
(446, 117, 'Xã Phong Doanh', 11307064, 0, 'hienthi'),
(447, 117, 'Xã Vụ Bản', 11303056, 0, 'hienthi'),
(448, 117, 'Xã Minh Tân', 11303054, 0, 'hienthi'),
(449, 117, 'Xã Hiển Khánh', 11303055, 0, 'hienthi'),
(450, 117, 'Xã Liên Minh', 11303057, 0, 'hienthi'),
(451, 117, 'Xã Nam Trực', 11309049, 0, 'hienthi'),
(452, 117, 'Xã Nam Minh', 11309050, 0, 'hienthi'),
(453, 117, 'Xã Nam Đồng', 11309051, 0, 'hienthi'),
(454, 117, 'Xã Nam Ninh', 11309052, 0, 'hienthi'),
(455, 117, 'Xã Nam Hồng', 11309053, 0, 'hienthi'),
(456, 117, 'Xã Trực Ninh', 11311068, 0, 'hienthi'),
(457, 117, 'Xã Cổ Lễ', 11311065, 0, 'hienthi'),
(458, 117, 'Xã Ninh Giang', 11311066, 0, 'hienthi'),
(459, 117, 'Xã Cát Thành', 11311067, 0, 'hienthi'),
(460, 117, 'Xã Quang Hưng', 11311069, 0, 'hienthi'),
(461, 117, 'Xã Minh Thái', 11311070, 0, 'hienthi'),
(462, 117, 'Xã Ninh Cường', 11311071, 0, 'hienthi'),
(463, 117, 'Xã Xuân Trường', 11313072, 0, 'hienthi'),
(464, 117, 'Xã Xuân Hưng', 11313073, 0, 'hienthi'),
(465, 117, 'Xã Xuân Giang', 11313074, 0, 'hienthi'),
(466, 117, 'Xã Xuân Hồng', 11313075, 0, 'hienthi'),
(467, 117, 'Xã Giao Thủy', 11315086, 0, 'hienthi'),
(468, 117, 'Xã Giao Minh', 11315084, 0, 'hienthi'),
(469, 117, 'Xã Giao Hòa', 11315085, 0, 'hienthi'),
(470, 117, 'Xã Giao Phúc', 11315087, 0, 'hienthi'),
(471, 117, 'Xã Giao Hưng', 11315088, 0, 'hienthi'),
(472, 117, 'Xã Giao Bình', 11315089, 0, 'hienthi'),
(473, 117, 'Xã Giao Ninh', 11315090, 0, 'hienthi'),
(474, 203, 'Phường Thục Phán', 20301001, 0, 'hienthi'),
(475, 203, 'Phường Tân Giang', 20301003, 0, 'hienthi'),
(476, 203, 'Phường Nùng Trí Cao', 20301002, 0, 'hienthi'),
(477, 203, 'Xã Minh Khai', 20321035, 0, 'hienthi'),
(478, 203, 'Xã Canh Tân', 20321036, 0, 'hienthi'),
(479, 203, 'Xã Kim Đồng', 20321037, 0, 'hienthi'),
(480, 203, 'Xã Thạch An', 20321038, 0, 'hienthi'),
(481, 203, 'Xã Đông Khê', 20321039, 0, 'hienthi'),
(482, 203, 'Xã Đức Long', 20321040, 0, 'hienthi'),
(483, 203, 'Xã Quảng Lâm', 20323004, 0, 'hienthi'),
(484, 203, 'Xã Nam Quang', 20323005, 0, 'hienthi'),
(485, 203, 'Xã Lý Bôn', 20323006, 0, 'hienthi'),
(486, 203, 'Xã Bảo Lâm', 20323007, 0, 'hienthi'),
(487, 203, 'Xã Yên Thổ', 20323008, 0, 'hienthi'),
(488, 203, 'Xã Sơn Lộ', 20303009, 0, 'hienthi'),
(489, 203, 'Xã Hưng Đạo', 20303010, 0, 'hienthi'),
(490, 203, 'Xã Bảo Lạc', 20303011, 0, 'hienthi'),
(491, 203, 'Xã Cốc Pàng', 20303012, 0, 'hienthi'),
(492, 203, 'Xã Cô Ba', 20303013, 0, 'hienthi'),
(493, 203, 'Xã Khánh Xuân', 20303014, 0, 'hienthi'),
(494, 203, 'Xã Xuân Trường', 20303015, 0, 'hienthi'),
(495, 203, 'Xã Huy Giáp', 20303016, 0, 'hienthi'),
(496, 203, 'Xã Quang Hán', 20311046, 0, 'hienthi'),
(497, 203, 'Xã Trà Lĩnh', 20311047, 0, 'hienthi'),
(498, 203, 'Xã Quang Trung', 20311048, 0, 'hienthi'),
(499, 203, 'Xã Đoài Dương', 20311049, 0, 'hienthi'),
(500, 203, 'Xã Trùng Khánh', 20311050, 0, 'hienthi'),
(501, 203, 'Xã Đàm Thủy', 20311051, 0, 'hienthi'),
(502, 203, 'Xã Đình Phong', 20311052, 0, 'hienthi'),
(503, 203, 'Xã Hạ Lang', 20319054, 0, 'hienthi'),
(504, 203, 'Xã Lý Quốc', 20319053, 0, 'hienthi'),
(505, 203, 'Xã Vinh Quý', 20319055, 0, 'hienthi'),
(506, 203, 'Xã Quang Long', 20319056, 0, 'hienthi'),
(507, 203, 'Xã Phục Hòa', 20317041, 0, 'hienthi'),
(508, 203, 'Xã Bế Văn Đàn', 20317042, 0, 'hienthi'),
(509, 203, 'Xã Độc Lập', 20317043, 0, 'hienthi'),
(510, 203, 'Xã Quảng Uyên', 20317044, 0, 'hienthi'),
(511, 203, 'Xã Hạnh Phúc', 20317045, 0, 'hienthi'),
(512, 203, 'Xã Nam Tuấn', 20315031, 0, 'hienthi'),
(513, 203, 'Xã Hòa An', 20315032, 0, 'hienthi'),
(514, 203, 'Xã Bạch Đằng', 20315033, 0, 'hienthi'),
(515, 203, 'Xã Nguyễn Huệ', 20315034, 0, 'hienthi'),
(516, 203, 'Xã Thanh Long', 20305024, 0, 'hienthi'),
(517, 203, 'Xã Cần Yên', 20305025, 0, 'hienthi'),
(518, 203, 'Xã Thông Nông', 20305026, 0, 'hienthi'),
(519, 203, 'Xã Trường Hà', 20305027, 0, 'hienthi'),
(520, 203, 'Xã Hà Quảng', 20305028, 0, 'hienthi'),
(521, 203, 'Xã Lũng Nặm', 20305029, 0, 'hienthi'),
(522, 203, 'Xã Tổng Cọt', 20305030, 0, 'hienthi'),
(523, 203, 'Xã Ca Thành', 20313017, 0, 'hienthi'),
(524, 203, 'Xã Phan Thanh', 20313018, 0, 'hienthi'),
(525, 203, 'Xã Thành Công', 20313019, 0, 'hienthi'),
(526, 203, 'Xã Tam Kim', 20313021, 0, 'hienthi'),
(527, 203, 'Xã Nguyên Bình', 20313022, 0, 'hienthi'),
(528, 203, 'Xã Tĩnh Túc', 20313020, 0, 'hienthi'),
(529, 203, 'Xã Minh Tâm', 20313023, 0, 'hienthi'),
(530, 209, 'Xã Chi Lăng', 20917052, 0, 'hienthi'),
(531, 209, 'Xã Quan Sơn', 20917055, 0, 'hienthi'),
(532, 209, 'Xã Chiến Thắng', 20917054, 0, 'hienthi'),
(533, 209, 'Xã Nhân Lý', 20917053, 0, 'hienthi'),
(534, 209, 'Xã Bằng Mạc', 20917056, 0, 'hienthi'),
(535, 209, 'Xã Vạn Linh', 20917057, 0, 'hienthi'),
(536, 209, 'Xã Hữu Lũng', 20921044, 0, 'hienthi'),
(537, 209, 'Xã Tuấn Sơn', 20921045, 0, 'hienthi'),
(538, 209, 'Xã Tân Thành', 20921046, 0, 'hienthi'),
(539, 209, 'Xã Vân Nham', 20921047, 0, 'hienthi'),
(540, 209, 'Xã Thiện Tân', 20921048, 0, 'hienthi'),
(541, 209, 'Xã Yên Bình', 20921049, 0, 'hienthi'),
(542, 209, 'Xã Hữu Liên', 20921050, 0, 'hienthi'),
(543, 209, 'Xã Cai Kinh', 20921051, 0, 'hienthi'),
(544, 209, 'Xã Lộc Bình', 20915033, 0, 'hienthi'),
(545, 209, 'Xã Mẫu Sơn', 20915034, 0, 'hienthi'),
(546, 209, 'Xã Na Dương', 20915035, 0, 'hienthi'),
(547, 209, 'Xã Lợi Bác', 20915036, 0, 'hienthi'),
(548, 209, 'Xã Thống Nhất', 20915037, 0, 'hienthi'),
(549, 209, 'Xã Xuân Dương', 20915038, 0, 'hienthi'),
(550, 209, 'Xã Khuất Xá', 20915039, 0, 'hienthi'),
(551, 209, 'Xã Đình Lập', 20919040, 0, 'hienthi'),
(552, 209, 'Xã Thái Bình', 20919043, 0, 'hienthi'),
(553, 209, 'Xã Châu Sơn', 20919041, 0, 'hienthi'),
(554, 209, 'Xã Kiên Mộc', 20919042, 0, 'hienthi'),
(555, 209, 'Xã Na Sầm', 20905028, 0, 'hienthi'),
(556, 209, 'Xã Thụy Hùng', 20905031, 0, 'hienthi'),
(557, 209, 'Xã Văn Lãng', 20905029, 0, 'hienthi'),
(558, 209, 'Xã Hội Hoan', 20905030, 0, 'hienthi'),
(559, 209, 'Xã Thất Khê', 20903001, 0, 'hienthi'),
(560, 209, 'Xã Đoàn Kết', 20903002, 0, 'hienthi'),
(561, 209, 'Xã Tân Tiến', 20903003, 0, 'hienthi'),
(562, 209, 'Xã Tràng Định', 20903004, 0, 'hienthi'),
(563, 209, 'Xã Quốc Khánh', 20903005, 0, 'hienthi'),
(564, 209, 'Xã Kháng Chiến', 20903006, 0, 'hienthi'),
(565, 209, 'Xã Quốc Việt', 20903007, 0, 'hienthi'),
(566, 209, 'Xã Văn Quan', 20911022, 0, 'hienthi'),
(567, 209, 'Xã Điềm He', 20911023, 0, 'hienthi'),
(568, 209, 'Xã Yên Phúc', 20911025, 0, 'hienthi'),
(569, 209, 'Xã Tri Lễ', 20911024, 0, 'hienthi'),
(570, 209, 'Xã Tân Đoàn', 20911026, 0, 'hienthi'),
(571, 209, 'Xã Khánh Khê', 20911027, 0, 'hienthi'),
(572, 209, 'Xã Bình Gia', 20907008, 0, 'hienthi'),
(573, 209, 'Xã Tân Văn', 20907009, 0, 'hienthi'),
(574, 209, 'Xã Hồng Phong', 20907010, 0, 'hienthi'),
(575, 209, 'Xã Hoa Thám', 20907011, 0, 'hienthi'),
(576, 209, 'Xã Quý Hòa', 20907012, 0, 'hienthi'),
(577, 209, 'Xã Thiện Hòa', 20907013, 0, 'hienthi'),
(578, 209, 'Xã Thiện Thuật', 20907014, 0, 'hienthi'),
(579, 209, 'Xã Thiện Long', 20907015, 0, 'hienthi'),
(580, 209, 'Xã Bắc Sơn', 20909016, 0, 'hienthi'),
(581, 209, 'Xã Hưng Vũ', 20909017, 0, 'hienthi'),
(582, 209, 'Xã Vũ Lăng', 20909018, 0, 'hienthi'),
(583, 209, 'Xã Nhất Hòa', 20909019, 0, 'hienthi'),
(584, 209, 'Xã Vũ Lễ', 20909020, 0, 'hienthi'),
(585, 209, 'Xã Tân Tri', 20909021, 0, 'hienthi'),
(586, 209, 'Phường Tam Thanh', 20901062, 0, 'hienthi'),
(587, 209, 'Phường Lương Văn Tri', 20901063, 0, 'hienthi'),
(588, 209, 'Phường Kỳ Lừa', 20913064, 0, 'hienthi'),
(589, 209, 'Xã Hoàng Văn Thụ', 20905032, 0, 'hienthi'),
(590, 209, 'Phường Đông Kinh', 20901065, 0, 'hienthi'),
(591, 209, 'Xã Đồng Đăng', 20913058, 0, 'hienthi'),
(592, 209, 'Xã Cao Lộc', 20913059, 0, 'hienthi'),
(593, 209, 'Xã Công Sơn', 20913060, 0, 'hienthi'),
(594, 209, 'Xã Ba Sơn', 20913061, 0, 'hienthi'),
(595, 211, 'Xã Tân Trào', 21111037, 0, 'hienthi'),
(596, 211, 'Xã Minh Thanh', 21111038, 0, 'hienthi'),
(597, 211, 'Xã Sơn Dương', 21111039, 0, 'hienthi'),
(598, 211, 'Xã Bình Ca', 21111040, 0, 'hienthi'),
(599, 211, 'Xã Tân Thanh', 21111041, 0, 'hienthi'),
(600, 211, 'Xã Sơn Thủy', 21111042, 0, 'hienthi'),
(601, 211, 'Xã Phú Lương', 21111043, 0, 'hienthi'),
(602, 211, 'Xã Trường Sinh', 21111044, 0, 'hienthi'),
(603, 211, 'Xã Hồng Sơn', 21111045, 0, 'hienthi'),
(604, 211, 'Xã Đông Thọ', 21111046, 0, 'hienthi'),
(605, 211, 'Phường Mỹ Lâm', 21101047, 0, 'hienthi'),
(606, 211, 'Phường Minh Xuân', 21101048, 0, 'hienthi'),
(607, 211, 'Phường Nông Tiến', 21101049, 0, 'hienthi'),
(608, 211, 'Phường An Tường', 21101050, 0, 'hienthi'),
(609, 211, 'Phường Bình Thuận', 21101051, 0, 'hienthi'),
(610, 211, 'Xã Kiến Thiết', 21109036, 0, 'hienthi'),
(611, 211, 'Xã Hùng Lợi', 21109028, 0, 'hienthi'),
(612, 211, 'Xã Trung Sơn', 21109029, 0, 'hienthi'),
(613, 211, 'Xã Thái Bình', 21109030, 0, 'hienthi'),
(614, 211, 'Xã Tân Long', 21109031, 0, 'hienthi'),
(615, 211, 'Xã Xuân Vân', 21109032, 0, 'hienthi'),
(616, 211, 'Xã Lực Hành', 21109033, 0, 'hienthi'),
(617, 211, 'Xã Yên Sơn', 21109034, 0, 'hienthi'),
(618, 211, 'Xã Nhữ Khê', 21109035, 0, 'hienthi'),
(619, 211, 'Xã Trung Hà', 21105019, 0, 'hienthi'),
(620, 211, 'Xã Tân Mỹ', 21105010, 0, 'hienthi'),
(621, 211, 'Xã Yên Lập', 21105011, 0, 'hienthi'),
(622, 211, 'Xã Tân An', 21105012, 0, 'hienthi'),
(623, 211, 'Xã Chiêm Hóa', 21105013, 0, 'hienthi'),
(624, 211, 'Xã Hòa An', 21105014, 0, 'hienthi'),
(625, 211, 'Xã Kiên Đài', 21105015, 0, 'hienthi'),
(626, 211, 'Xã Tri Phú', 21105016, 0, 'hienthi'),
(627, 211, 'Xã Kim Bình', 21105017, 0, 'hienthi'),
(628, 211, 'Xã Yên Nguyên', 21105018, 0, 'hienthi'),
(629, 211, 'Xã Hùng Đức', 21107027, 0, 'hienthi'),
(630, 211, 'Xã Yên Phú', 21107020, 0, 'hienthi'),
(631, 211, 'Xã Bạch Xa', 21107021, 0, 'hienthi'),
(632, 211, 'Xã Phù Lưu', 21107022, 0, 'hienthi'),
(633, 211, 'Xã Hàm Yên', 21107023, 0, 'hienthi'),
(634, 211, 'Xã Bình Xa', 21107024, 0, 'hienthi'),
(635, 211, 'Xã Thái Sơn', 21107025, 0, 'hienthi'),
(636, 211, 'Xã Thái Hòa', 21107026, 0, 'hienthi'),
(637, 211, 'Xã Côn Lôn', 21103005, 0, 'hienthi'),
(638, 211, 'Xã Yên Hoa', 21103006, 0, 'hienthi'),
(639, 211, 'Xã Thượng Nông', 21103007, 0, 'hienthi'),
(640, 211, 'Xã Hồng Thái', 21103008, 0, 'hienthi'),
(641, 211, 'Xã Nà Hang', 21103009, 0, 'hienthi'),
(642, 211, 'Xã Thượng Lâm', 21113001, 0, 'hienthi'),
(643, 211, 'Xã Lâm Bình', 21113002, 0, 'hienthi'),
(644, 211, 'Xã Minh Quang', 21113003, 0, 'hienthi'),
(645, 211, 'Xã Bình An', 21113004, 0, 'hienthi'),
(646, 211, 'Xã Ngọc Đường', 20101081, 0, 'hienthi'),
(647, 211, 'Phường Hà Giang 1', 20101082, 0, 'hienthi'),
(648, 211, 'Phường Hà Giang 2', 20101083, 0, 'hienthi'),
(649, 211, 'Xã Yên Cường', 20111075, 0, 'hienthi'),
(650, 211, 'Xã Đường Hồng', 20111076, 0, 'hienthi'),
(651, 211, 'Xã Bắc Mê', 20111077, 0, 'hienthi'),
(652, 211, 'Xã Giáp Trung', 20111078, 0, 'hienthi'),
(653, 211, 'Xã Minh Sơn', 20111079, 0, 'hienthi'),
(654, 211, 'Xã Minh Ngọc', 20111080, 0, 'hienthi'),
(655, 211, 'Xã Lao Chải', 20101084, 0, 'hienthi'),
(656, 211, 'Xã Thanh Thủy', 20101085, 0, 'hienthi'),
(657, 211, 'Xã Minh Tân', 20101086, 0, 'hienthi'),
(658, 211, 'Xã Thuận Hòa', 20101087, 0, 'hienthi'),
(659, 211, 'Xã Tùng Bá', 20101088, 0, 'hienthi'),
(660, 211, 'Xã Thông Nguyên', 20113111, 0, 'hienthi'),
(661, 211, 'Xã Hồ Thầu', 20113112, 0, 'hienthi'),
(662, 211, 'Xã Nậm Dịch', 20113113, 0, 'hienthi'),
(663, 211, 'Xã Tân Tiến', 20113114, 0, 'hienthi'),
(664, 211, 'Xã Hoàng Su Phì', 20113115, 0, 'hienthi'),
(665, 211, 'Xã Thàng Tín', 20113116, 0, 'hienthi'),
(666, 211, 'Xã Bản Máy', 20113117, 0, 'hienthi'),
(667, 211, 'Xã Pờ Ly Ngài', 20113118, 0, 'hienthi'),
(668, 211, 'Xã Xín Mần', 20117119, 0, 'hienthi'),
(669, 211, 'Xã Pà Vầy Sủ', 20117120, 0, 'hienthi'),
(670, 211, 'Xã Nấm Dẩn', 20117121, 0, 'hienthi'),
(671, 211, 'Xã Trung Thịnh', 20117122, 0, 'hienthi'),
(672, 211, 'Xã Quảng Nguyên', 20117123, 0, 'hienthi'),
(673, 211, 'Xã Phú Linh', 20115089, 0, 'hienthi'),
(674, 211, 'Xã Linh Hồ', 20115090, 0, 'hienthi'),
(675, 211, 'Xã Bạch Ngọc', 20115091, 0, 'hienthi'),
(676, 211, 'Xã Vị Xuyên', 20115092, 0, 'hienthi'),
(677, 211, 'Xã Việt Lâm', 20115093, 0, 'hienthi'),
(678, 211, 'Xã Cao Bồ', 20115094, 0, 'hienthi'),
(679, 211, 'Xã Thượng Sơn', 20115095, 0, 'hienthi'),
(680, 211, 'Xã Tân Quang', 20119096, 0, 'hienthi'),
(681, 211, 'Xã Đồng Tâm', 20119097, 0, 'hienthi'),
(682, 211, 'Xã Liên Hiệp', 20119098, 0, 'hienthi'),
(683, 211, 'Xã Bằng Hành', 20119099, 0, 'hienthi'),
(684, 211, 'Xã Bắc Quang', 20119100, 0, 'hienthi'),
(685, 211, 'Xã Hùng An', 20119101, 0, 'hienthi'),
(686, 211, 'Xã Vĩnh Tuy', 20119102, 0, 'hienthi'),
(687, 211, 'Xã Đồng Yên', 20119103, 0, 'hienthi'),
(688, 211, 'Xã Tiên Yên', 20118104, 0, 'hienthi'),
(689, 211, 'Xã Xuân Giang', 20118105, 0, 'hienthi'),
(690, 211, 'Xã Bằng Lang', 20118106, 0, 'hienthi'),
(691, 211, 'Xã Yên Thành', 20118107, 0, 'hienthi'),
(692, 211, 'Xã Quang Bình', 20118108, 0, 'hienthi'),
(693, 211, 'Xã Tân Trịnh', 20118109, 0, 'hienthi'),
(694, 211, 'Xã Tiên Nguyên', 20118110, 0, 'hienthi'),
(695, 211, 'Xã Khuôn Lùng', 20115124, 0, 'hienthi'),
(696, 211, 'Xã Lũng Cú', 20103052, 0, 'hienthi'),
(697, 211, 'Xã Đồng Văn', 20103053, 0, 'hienthi'),
(698, 211, 'Xã Sà Phìn', 20103054, 0, 'hienthi'),
(699, 211, 'Xã Phố Bảng', 20103055, 0, 'hienthi'),
(700, 211, 'Xã Lũng Phìn', 20103056, 0, 'hienthi'),
(701, 211, 'Xã Lùng Tám', 20109070, 0, 'hienthi'),
(702, 211, 'Xã Cán Tỷ', 20109071, 0, 'hienthi'),
(703, 211, 'Xã Nghĩa Thuận', 20109072, 0, 'hienthi'),
(704, 211, 'Xã Quản Bạ', 20109073, 0, 'hienthi'),
(705, 211, 'Xã Tùng Vài', 20109074, 0, 'hienthi'),
(706, 211, 'Xã Thắng Mố', 20107063, 0, 'hienthi'),
(707, 211, 'Xã Bạch Đích', 20107064, 0, 'hienthi'),
(708, 211, 'Xã Yên Minh', 20107065, 0, 'hienthi'),
(709, 211, 'Xã Mậu Duệ', 20107066, 0, 'hienthi'),
(710, 211, 'Xã Ngọc Long', 20107067, 0, 'hienthi'),
(711, 211, 'Xã Du Già', 20107068, 0, 'hienthi'),
(712, 211, 'Xã Đường Thượng', 20107069, 0, 'hienthi'),
(713, 211, 'Xã Sủng Máng', 20105057, 0, 'hienthi'),
(714, 211, 'Xã Sơn Vĩ', 20105058, 0, 'hienthi'),
(715, 211, 'Xã Mèo Vạc', 20105059, 0, 'hienthi'),
(716, 211, 'Xã Khâu Vai', 20105060, 0, 'hienthi'),
(717, 211, 'Xã Niêm Sơn', 20105061, 0, 'hienthi'),
(718, 211, 'Xã Tát Ngà', 20105062, 0, 'hienthi'),
(719, 213, 'Phường Yên Bái', 21301038, 0, 'hienthi'),
(720, 213, 'Phường Văn Phú', 21301037, 0, 'hienthi'),
(721, 213, 'Phường Nam Cường', 21301039, 0, 'hienthi'),
(722, 213, 'Phường Âu Lâu', 21301040, 0, 'hienthi'),
(723, 213, 'Xã Cảm Nhân', 21313032, 0, 'hienthi'),
(724, 213, 'Xã Yên Thành', 21313033, 0, 'hienthi'),
(725, 213, 'Xã Thác Bà', 21313034, 0, 'hienthi'),
(726, 213, 'Xã Yên Bình', 21313035, 0, 'hienthi'),
(727, 213, 'Xã Bảo Ái', 21313036, 0, 'hienthi'),
(728, 213, 'Phường Nghĩa Lộ', 21303008, 0, 'hienthi'),
(729, 213, 'Phường Cầu Thia', 21303010, 0, 'hienthi'),
(730, 213, 'Phường Trung Tâm', 21303009, 0, 'hienthi'),
(731, 213, 'Xã Liên Sơn', 21303011, 0, 'hienthi'),
(732, 213, 'Xã Văn Chấn', 21315017, 0, 'hienthi'),
(733, 213, 'Xã Gia Hội', 21315012, 0, 'hienthi'),
(734, 213, 'Xã Thượng Bằng La', 21315014, 0, 'hienthi'),
(735, 213, 'Xã Chấn Thịnh', 21315015, 0, 'hienthi'),
(736, 213, 'Xã Nghĩa Tâm', 21315016, 0, 'hienthi'),
(737, 213, 'Xã Sơn Lương', 21315013, 0, 'hienthi'),
(738, 213, 'Xã Cát Thịnh', 21315097, 0, 'hienthi'),
(739, 213, 'Xã Trạm Tấu', 21317005, 0, 'hienthi'),
(740, 213, 'Xã Hạnh Phúc', 21317006, 0, 'hienthi'),
(741, 213, 'Xã Phình Hồ', 21317007, 0, 'hienthi'),
(742, 213, 'Xã Tà Xi Láng', 21317095, 0, 'hienthi'),
(743, 213, 'Xã Mù Cang Chải', 21309002, 0, 'hienthi'),
(744, 213, 'Xã Khao Mang', 21309001, 0, 'hienthi'),
(745, 213, 'Xã Púng Luông', 21309003, 0, 'hienthi'),
(746, 213, 'Xã Nậm Có', 21309094, 0, 'hienthi'),
(747, 213, 'Xã Chế Tạo', 21309093, 0, 'hienthi'),
(748, 213, 'Xã Lao Chải', 21309092, 0, 'hienthi'),
(749, 213, 'Xã Tú Lệ', 21309004, 0, 'hienthi'),
(750, 213, 'Xã Lâm Thượng', 21305026, 0, 'hienthi'),
(751, 213, 'Xã Lục Yên', 21305027, 0, 'hienthi'),
(752, 213, 'Xã Tân Lĩnh', 21305028, 0, 'hienthi'),
(753, 213, 'Xã Khánh Hòa', 21305029, 0, 'hienthi'),
(754, 213, 'Xã Phúc Lợi', 21305030, 0, 'hienthi'),
(755, 213, 'Xã Mường Lai', 21305031, 0, 'hienthi'),
(756, 213, 'Xã Trấn Yên', 21311041, 0, 'hienthi'),
(757, 213, 'Xã Lương Thịnh', 21311043, 0, 'hienthi'),
(758, 213, 'Xã Hưng Khánh', 21311042, 0, 'hienthi'),
(759, 213, 'Xã Việt Hồng', 21311044, 0, 'hienthi'),
(760, 213, 'Xã Quy Mông', 21311045, 0, 'hienthi'),
(761, 213, 'Xã Phong Dụ Hạ', 21307018, 0, 'hienthi'),
(762, 213, 'Xã Phong Dụ Thượng', 21307096, 0, 'hienthi'),
(763, 213, 'Xã Châu Quế', 21307019, 0, 'hienthi'),
(764, 213, 'Xã Lâm Giang', 21307020, 0, 'hienthi'),
(765, 213, 'Xã Đông Cuông', 21307021, 0, 'hienthi'),
(766, 213, 'Xã Tân Hợp', 21307022, 0, 'hienthi'),
(767, 213, 'Xã Mậu A', 21307023, 0, 'hienthi'),
(768, 213, 'Xã Xuân Ái', 21307024, 0, 'hienthi'),
(769, 213, 'Xã Mỏ Vàng', 21307025, 0, 'hienthi'),
(770, 213, 'Xã Phong Hải', 20511046, 0, 'hienthi'),
(771, 213, 'Xã Xuân Quang', 20511047, 0, 'hienthi'),
(772, 213, 'Xã Bảo Thắng', 20511048, 0, 'hienthi'),
(773, 213, 'Xã Tằng Loỏng', 20511049, 0, 'hienthi'),
(774, 213, 'Xã Gia Phú', 20511050, 0, 'hienthi'),
(775, 213, 'Xã Bảo Yên', 20515064, 0, 'hienthi'),
(776, 213, 'Xã Nghĩa Đô', 20515062, 0, 'hienthi'),
(777, 213, 'Xã Thượng Hà', 20515063, 0, 'hienthi'),
(778, 213, 'Xã Xuân Hòa', 20515065, 0, 'hienthi'),
(779, 213, 'Xã Phúc Khánh', 20515066, 0, 'hienthi'),
(780, 213, 'Xã Bảo Hà', 20515067, 0, 'hienthi'),
(781, 213, 'Xã Văn Bàn', 20519070, 0, 'hienthi'),
(782, 213, 'Xã Võ Lao', 20519068, 0, 'hienthi'),
(783, 213, 'Xã Khánh Yên', 20519069, 0, 'hienthi'),
(784, 213, 'Xã Dương Quỳ', 20519071, 0, 'hienthi'),
(785, 213, 'Xã Chiềng Ken', 20519072, 0, 'hienthi'),
(786, 213, 'Xã Minh Lương', 20519073, 0, 'hienthi'),
(787, 213, 'Xã Nậm Chày', 20519074, 0, 'hienthi'),
(788, 213, 'Xã Nậm Xé', 20519098, 0, 'hienthi'),
(789, 213, 'Xã Cốc Lầu', 20509080, 0, 'hienthi'),
(790, 213, 'Xã Bảo Nhai', 20509081, 0, 'hienthi'),
(791, 213, 'Xã Bản Liền', 20509082, 0, 'hienthi'),
(792, 213, 'Xã Bắc Hà', 20509083, 0, 'hienthi'),
(793, 213, 'Xã Tả Củ Tỷ', 20509084, 0, 'hienthi'),
(794, 213, 'Xã Lùng Phình', 20509085, 0, 'hienthi'),
(795, 213, 'Xã Si Ma Cai', 20521090, 0, 'hienthi'),
(796, 213, 'Xã Sín Chéng', 20521091, 0, 'hienthi'),
(797, 213, 'Phường Cam Đường', 20501053, 0, 'hienthi'),
(798, 213, 'Phường Lào Cai', 20501054, 0, 'hienthi'),
(799, 213, 'Xã Cốc San', 20501051, 0, 'hienthi'),
(800, 213, 'Xã Hợp Thành', 20501052, 0, 'hienthi'),
(801, 213, 'Xã Pha Long', 20505086, 0, 'hienthi'),
(802, 213, 'Xã Mường Khương', 20505087, 0, 'hienthi'),
(803, 213, 'Xã Bản Lầu', 20505088, 0, 'hienthi'),
(804, 213, 'Xã Cao Sơn', 20505089, 0, 'hienthi'),
(805, 213, 'Xã Mường Hum', 20507055, 0, 'hienthi'),
(806, 213, 'Xã Dền Sáng', 20507056, 0, 'hienthi'),
(807, 213, 'Xã Y Tý', 20507057, 0, 'hienthi'),
(808, 213, 'Xã A Mú Sung', 20507058, 0, 'hienthi'),
(809, 213, 'Xã Trịnh Tường', 20507059, 0, 'hienthi'),
(810, 213, 'Xã Bản Xèo', 20507060, 0, 'hienthi'),
(811, 213, 'Xã Bát Xát', 20507061, 0, 'hienthi'),
(812, 213, 'Phường Sa Pa', 20513079, 0, 'hienthi'),
(813, 213, 'Xã Mường Bo', 20513075, 0, 'hienthi'),
(814, 213, 'Xã Bản Hồ', 20513076, 0, 'hienthi'),
(815, 213, 'Xã Tả Phìn', 20513077, 0, 'hienthi'),
(816, 213, 'Xã Tả Van', 20513078, 0, 'hienthi'),
(817, 213, 'Xã Ngũ Chỉ Sơn', 20513099, 0, 'hienthi'),
(818, 215, 'Phường Phan Đình Phùng', 21501001, 0, 'hienthi'),
(819, 215, 'Phường Gia Sàng', 21501004, 0, 'hienthi'),
(820, 215, 'Phường Tích Lương', 21501003, 0, 'hienthi'),
(821, 215, 'Phường Linh Sơn', 21501002, 0, 'hienthi'),
(822, 215, 'Phường Quyết Thắng', 21501005, 0, 'hienthi'),
(823, 215, 'Phường Quan Triều', 21501006, 0, 'hienthi'),
(824, 215, 'Xã Tân Cương', 21501007, 0, 'hienthi'),
(825, 215, 'Xã Đồng Hỷ', 21511028, 0, 'hienthi'),
(826, 215, 'Xã Quang Sơn', 21511029, 0, 'hienthi'),
(827, 215, 'Xã Trại Cau', 21511030, 0, 'hienthi'),
(828, 215, 'Xã Nam Hòa', 21511031, 0, 'hienthi'),
(829, 215, 'Xã Văn Hán', 21511032, 0, 'hienthi'),
(830, 215, 'Xã Văn Lăng', 21511033, 0, 'hienthi'),
(831, 215, 'Xã Võ Nhai', 21507049, 0, 'hienthi'),
(832, 215, 'Xã Dân Tiến', 21507050, 0, 'hienthi'),
(833, 215, 'Xã Nghinh Tường', 21507051, 0, 'hienthi'),
(834, 215, 'Xã Thần Sa', 21507052, 0, 'hienthi'),
(835, 215, 'Xã La Hiên', 21507053, 0, 'hienthi'),
(836, 215, 'Xã Tràng Xá', 21507054, 0, 'hienthi'),
(837, 215, 'Xã Sảng Mộc', 21507091, 0, 'hienthi'),
(838, 215, 'Phường Phổ Yên', 21517018, 0, 'hienthi'),
(839, 215, 'Phường Vạn Xuân', 21517019, 0, 'hienthi'),
(840, 215, 'Phường Trung Thành', 21517020, 0, 'hienthi'),
(841, 215, 'Phường Phúc Thuận', 21517021, 0, 'hienthi'),
(842, 215, 'Xã Thành Công', 21517022, 0, 'hienthi'),
(843, 215, 'Xã Phú Bình', 21515023, 0, 'hienthi'),
(844, 215, 'Xã Điềm Thụy', 21515025, 0, 'hienthi'),
(845, 215, 'Xã Tân Thành', 21515024, 0, 'hienthi'),
(846, 215, 'Xã Kha Sơn', 21515026, 0, 'hienthi'),
(847, 215, 'Xã Tân Khánh', 21515027, 0, 'hienthi'),
(848, 215, 'Xã Phú Lương', 21509037, 0, 'hienthi'),
(849, 215, 'Xã Vô Tranh', 21509038, 0, 'hienthi'),
(850, 215, 'Xã Yên Trạch', 21509039, 0, 'hienthi'),
(851, 215, 'Xã Hợp Thành', 21509040, 0, 'hienthi'),
(852, 215, 'Xã Định Hóa', 21505041, 0, 'hienthi'),
(853, 215, 'Xã Bình Yên', 21505042, 0, 'hienthi'),
(854, 215, 'Xã Trung Hội', 21505043, 0, 'hienthi'),
(855, 215, 'Xã Phượng Tiến', 21505044, 0, 'hienthi'),
(856, 215, 'Xã Phú Đình', 21505045, 0, 'hienthi'),
(857, 215, 'Xã Bình Thành', 21505046, 0, 'hienthi'),
(858, 215, 'Xã Kim Phượng', 21505047, 0, 'hienthi'),
(859, 215, 'Xã Lam Vỹ', 21505048, 0, 'hienthi'),
(860, 215, 'Phường Sông Công', 21503034, 0, 'hienthi'),
(861, 215, 'Phường Bá Xuyên', 21503035, 0, 'hienthi'),
(862, 215, 'Phường Bách Quang', 21501036, 0, 'hienthi'),
(863, 215, 'Xã Đại Từ', 21513009, 0, 'hienthi'),
(864, 215, 'Xã Đức Lương', 21513010, 0, 'hienthi'),
(865, 215, 'Xã Phú Thịnh', 21513011, 0, 'hienthi'),
(866, 215, 'Xã La Bằng', 21513012, 0, 'hienthi'),
(867, 215, 'Xã Phú Lạc', 21513013, 0, 'hienthi'),
(868, 215, 'Xã An Khánh', 21513014, 0, 'hienthi'),
(869, 215, 'Xã Quân Chu', 21513015, 0, 'hienthi'),
(870, 215, 'Xã Vạn Phú', 21513016, 0, 'hienthi'),
(871, 215, 'Xã Phú Xuyên', 21513017, 0, 'hienthi'),
(872, 215, 'Xã Đại Phúc', 21513008, 0, 'hienthi'),
(873, 215, 'Xã Tân Kỳ', 20713087, 0, 'hienthi'),
(874, 215, 'Xã Thanh Mai', 20713088, 0, 'hienthi'),
(875, 215, 'Xã Thanh Thịnh', 20713089, 0, 'hienthi'),
(876, 215, 'Xã Chợ Mới', 20713090, 0, 'hienthi'),
(877, 215, 'Xã Yên Bình', 20713063, 0, 'hienthi'),
(878, 215, 'Xã Văn Lang', 20709081, 0, 'hienthi'),
(879, 215, 'Xã Cường Lợi', 20709082, 0, 'hienthi'),
(880, 215, 'Xã Na Rì', 20709083, 0, 'hienthi'),
(881, 215, 'Xã Trần Phú', 20709084, 0, 'hienthi'),
(882, 215, 'Xã Côn Minh', 20709085, 0, 'hienthi'),
(883, 215, 'Xã Xuân Dương', 20709086, 0, 'hienthi'),
(884, 215, 'Phường Đức Xuân', 20701079, 0, 'hienthi'),
(885, 215, 'Phường Bắc Kạn', 20701080, 0, 'hienthi'),
(886, 215, 'Xã Phủ Thông', 20711074, 0, 'hienthi'),
(887, 215, 'Xã Cẩm Giàng', 20711075, 0, 'hienthi'),
(888, 215, 'Xã Vĩnh Thông', 20711076, 0, 'hienthi'),
(889, 215, 'Xã Bạch Thông', 20711077, 0, 'hienthi'),
(890, 215, 'Xã Phong Quang', 20711078, 0, 'hienthi'),
(891, 215, 'Xã Nam Cường', 20707068, 0, 'hienthi'),
(892, 215, 'Xã Quảng Bạch', 20707069, 0, 'hienthi'),
(893, 215, 'Xã Chợ Đồn', 20707071, 0, 'hienthi'),
(894, 215, 'Xã Yên Thịnh', 20707070, 0, 'hienthi'),
(895, 215, 'Xã Yên Phong', 20707072, 0, 'hienthi'),
(896, 215, 'Xã Nghĩa Tá', 20707073, 0, 'hienthi'),
(897, 215, 'Xã Ba Bể', 20703058, 0, 'hienthi'),
(898, 215, 'Xã Chợ Rã', 20703059, 0, 'hienthi'),
(899, 215, 'Xã Phúc Lộc', 20703060, 0, 'hienthi'),
(900, 215, 'Xã Thượng Minh', 20703061, 0, 'hienthi'),
(901, 215, 'Xã Đồng Phúc', 20703062, 0, 'hienthi'),
(902, 215, 'Xã Thượng Quan', 20705092, 0, 'hienthi'),
(903, 215, 'Xã Bằng Vân', 20705064, 0, 'hienthi'),
(904, 215, 'Xã Ngân Sơn', 20705065, 0, 'hienthi'),
(905, 215, 'Xã Nà Phặc', 20705066, 0, 'hienthi'),
(906, 215, 'Xã Hiệp Lực', 20705067, 0, 'hienthi'),
(907, 215, 'Xã Bằng Thành', 20704055, 0, 'hienthi'),
(908, 215, 'Xã Nghiên Loan', 20704056, 0, 'hienthi'),
(909, 215, 'Xã Cao Minh', 20704057, 0, 'hienthi'),
(910, 217, 'Phường Phong Châu', 21703010, 0, 'hienthi'),
(911, 217, 'Phường Phú Thọ', 21703011, 0, 'hienthi'),
(912, 217, 'Phường Âu Cơ', 21703012, 0, 'hienthi'),
(913, 217, 'Xã Phù Ninh', 21711013, 0, 'hienthi'),
(914, 217, 'Xã Dân Chủ', 21711014, 0, 'hienthi'),
(915, 217, 'Xã Phú Mỹ', 21711015, 0, 'hienthi'),
(916, 217, 'Xã Trạm Thản', 21711016, 0, 'hienthi'),
(917, 217, 'Xã Bình Phú', 21711017, 0, 'hienthi'),
(918, 217, 'Phường Việt Trì', 21701001, 0, 'hienthi'),
(919, 217, 'Phường Nông Trang', 21701002, 0, 'hienthi'),
(920, 217, 'Phường Thanh Miếu', 21701003, 0, 'hienthi'),
(921, 217, 'Phường Vân Phú', 21701004, 0, 'hienthi'),
(922, 217, 'Xã Hy Cương', 21701005, 0, 'hienthi'),
(923, 217, 'Xã Xuân Lũng', 21721007, 0, 'hienthi'),
(924, 217, 'Xã Lâm Thao', 21721006, 0, 'hienthi'),
(925, 217, 'Xã Phùng Nguyên', 21721008, 0, 'hienthi'),
(926, 217, 'Xã Bản Nguyên', 21721009, 0, 'hienthi'),
(927, 217, 'Xã Tam Nông', 21717041, 0, 'hienthi'),
(928, 217, 'Xã Thọ Văn', 21717042, 0, 'hienthi'),
(929, 217, 'Xã Vạn Xuân', 21717043, 0, 'hienthi'),
(930, 217, 'Xã Hiền Quan', 21717044, 0, 'hienthi'),
(931, 217, 'Xã Thanh Thủy', 21723045, 0, 'hienthi'),
(932, 217, 'Xã Đào Xá', 21723046, 0, 'hienthi'),
(933, 217, 'Xã Tu Vũ', 21723047, 0, 'hienthi'),
(934, 217, 'Xã Cẩm Khê', 21713035, 0, 'hienthi'),
(935, 217, 'Xã Phú Khê', 21713036, 0, 'hienthi'),
(936, 217, 'Xã Hùng Việt', 21713037, 0, 'hienthi'),
(937, 217, 'Xã Đồng Lương', 21713038, 0, 'hienthi'),
(938, 217, 'Xã Tiên Lương', 21713039, 0, 'hienthi'),
(939, 217, 'Xã Vân Bán', 21713040, 0, 'hienthi'),
(940, 217, 'Xã Yên Lập', 21715061, 0, 'hienthi'),
(941, 217, 'Xã Thượng Long', 21715062, 0, 'hienthi'),
(942, 217, 'Xã Sơn Lương', 21715063, 0, 'hienthi'),
(943, 217, 'Xã Xuân Viên', 21715064, 0, 'hienthi'),
(944, 217, 'Xã Minh Hòa', 21715065, 0, 'hienthi'),
(945, 217, 'Xã Trung Sơn', 21715066, 0, 'hienthi'),
(946, 217, 'Xã Thanh Sơn', 21719048, 0, 'hienthi'),
(947, 217, 'Xã Võ Miếu', 21719049, 0, 'hienthi'),
(948, 217, 'Xã Văn Miếu', 21719050, 0, 'hienthi'),
(949, 217, 'Xã Cự Đồng', 21719051, 0, 'hienthi'),
(950, 217, 'Xã Hương Cần', 21719052, 0, 'hienthi'),
(951, 217, 'Xã Yên Sơn', 21719053, 0, 'hienthi'),
(952, 217, 'Xã Khả Cửu', 21719054, 0, 'hienthi'),
(953, 217, 'Xã Tân Sơn', 21720055, 0, 'hienthi'),
(954, 217, 'Xã Minh Đài', 21720056, 0, 'hienthi'),
(955, 217, 'Xã Lai Đồng', 21720057, 0, 'hienthi'),
(956, 217, 'Xã Xuân Đài', 21720059, 0, 'hienthi'),
(957, 217, 'Xã Long Cốc', 21720060, 0, 'hienthi'),
(958, 217, 'Xã Thu Cúc', 21720058, 0, 'hienthi'),
(959, 217, 'Xã Đoan Hùng', 21705024, 0, 'hienthi'),
(960, 217, 'Xã Tây Cốc', 21705025, 0, 'hienthi'),
(961, 217, 'Xã Chân Mộng', 21705026, 0, 'hienthi'),
(962, 217, 'Xã Chí Đám', 21705027, 0, 'hienthi'),
(963, 217, 'Xã Bằng Luân', 21705028, 0, 'hienthi'),
(964, 217, 'Xã Thanh Ba', 21709018, 0, 'hienthi'),
(965, 217, 'Xã Quảng Yên', 21709019, 0, 'hienthi'),
(966, 217, 'Xã Hoàng Cương', 21709020, 0, 'hienthi'),
(967, 217, 'Xã Đông Thành', 21709021, 0, 'hienthi'),
(968, 217, 'Xã Chí Tiên', 21709022, 0, 'hienthi'),
(969, 217, 'Xã Liên Minh', 21709023, 0, 'hienthi'),
(970, 217, 'Xã Hạ Hòa', 21707029, 0, 'hienthi'),
(971, 217, 'Xã Đan Thượng', 21707030, 0, 'hienthi'),
(972, 217, 'Xã Yên Kỳ', 21707031, 0, 'hienthi'),
(973, 217, 'Xã Vĩnh Chân', 21707032, 0, 'hienthi'),
(974, 217, 'Xã Văn Lang', 21707033, 0, 'hienthi'),
(975, 217, 'Xã Hiền Lương', 21707034, 0, 'hienthi'),
(976, 217, 'Xã Tam Đảo', 21904077, 0, 'hienthi'),
(977, 217, 'Xã Đại Đình', 21904078, 0, 'hienthi'),
(978, 217, 'Xã Đạo Trù', 21904079, 0, 'hienthi'),
(979, 217, 'Xã Tam Dương', 21905080, 0, 'hienthi'),
(980, 217, 'Xã Hội Thịnh', 21905081, 0, 'hienthi'),
(981, 217, 'Xã Hoàng An', 21905082, 0, 'hienthi'),
(982, 217, 'Xã Tam Dương Bắc', 21905083, 0, 'hienthi'),
(983, 217, 'Phường Vĩnh Phúc', 21901099, 0, 'hienthi'),
(984, 217, 'Phường Vĩnh Yên', 21901100, 0, 'hienthi'),
(985, 217, 'Xã Lập Thạch', 21903071, 0, 'hienthi'),
(986, 217, 'Xã Tiên Lữ', 21903072, 0, 'hienthi'),
(987, 217, 'Xã Thái Hòa', 21903073, 0, 'hienthi'),
(988, 217, 'Xã Liên Hòa', 21903074, 0, 'hienthi'),
(989, 217, 'Xã Hợp Lý', 21903075, 0, 'hienthi'),
(990, 217, 'Xã Sơn Đông', 21903076, 0, 'hienthi'),
(991, 217, 'Xã Tam Sơn', 21915067, 0, 'hienthi'),
(992, 217, 'Xã Sông Lô', 21915068, 0, 'hienthi'),
(993, 217, 'Xã Hải Lựu', 21915069, 0, 'hienthi'),
(994, 217, 'Xã Yên Lãng', 21915070, 0, 'hienthi');
INSERT INTO `table_wards` (`id`, `id_city`, `name`, `code`, `numb`, `status`) VALUES
(995, 217, 'Phường Phúc Yên', 21902101, 0, 'hienthi'),
(996, 217, 'Phường Xuân Hòa', 21902102, 0, 'hienthi'),
(997, 217, 'Xã Bình Nguyên', 21913095, 0, 'hienthi'),
(998, 217, 'Xã Xuân Lãng', 21913096, 0, 'hienthi'),
(999, 217, 'Xã Bình Xuyên', 21913097, 0, 'hienthi'),
(1000, 217, 'Xã Bình Tuyền', 21913098, 0, 'hienthi'),
(1001, 217, 'Xã Vĩnh Tường', 21907084, 0, 'hienthi'),
(1002, 217, 'Xã Thổ Tang', 21907085, 0, 'hienthi'),
(1003, 217, 'Xã Vĩnh Hưng', 21907086, 0, 'hienthi'),
(1004, 217, 'Xã Vĩnh An', 21907087, 0, 'hienthi'),
(1005, 217, 'Xã Vĩnh Phú', 21907088, 0, 'hienthi'),
(1006, 217, 'Xã Vĩnh Thành', 21907089, 0, 'hienthi'),
(1007, 217, 'Xã Yên Lạc', 21909090, 0, 'hienthi'),
(1008, 217, 'Xã Tề Lỗ', 21909091, 0, 'hienthi'),
(1009, 217, 'Xã Liên Châu', 21909092, 0, 'hienthi'),
(1010, 217, 'Xã Tam Hồng', 21909093, 0, 'hienthi'),
(1011, 217, 'Xã Nguyệt Đức', 21909094, 0, 'hienthi'),
(1012, 217, 'Xã Tân Lạc', 30513136, 0, 'hienthi'),
(1013, 217, 'Xã Mường Bi', 30513137, 0, 'hienthi'),
(1014, 217, 'Xã Mường Hoa', 30513138, 0, 'hienthi'),
(1015, 217, 'Xã Toàn Thắng', 30513139, 0, 'hienthi'),
(1016, 217, 'Xã Vân Sơn', 30513140, 0, 'hienthi'),
(1017, 217, 'Xã Cao Phong', 30510103, 0, 'hienthi'),
(1018, 217, 'Xã Mường Thàng', 30510104, 0, 'hienthi'),
(1019, 217, 'Xã Thung Nai', 30510105, 0, 'hienthi'),
(1020, 217, 'Xã Pà Cò', 30505134, 0, 'hienthi'),
(1021, 217, 'Xã Bao La', 30505132, 0, 'hienthi'),
(1022, 217, 'Xã Mai Hạ', 30505133, 0, 'hienthi'),
(1023, 217, 'Xã Mai Châu', 30505131, 0, 'hienthi'),
(1024, 217, 'Xã Tân Mai', 30505135, 0, 'hienthi'),
(1025, 217, 'Phường Thống Nhất', 30501148, 0, 'hienthi'),
(1026, 217, 'Phường Kỳ Sơn', 30501146, 0, 'hienthi'),
(1027, 217, 'Phường Hòa Bình', 30501145, 0, 'hienthi'),
(1028, 217, 'Phường Tân Hòa', 30501147, 0, 'hienthi'),
(1029, 217, 'Xã Thịnh Minh', 30501144, 0, 'hienthi'),
(1030, 217, 'Xã Đà Bắc', 30503106, 0, 'hienthi'),
(1031, 217, 'Xã Tiền Phong', 30503111, 0, 'hienthi'),
(1032, 217, 'Xã Cao Sơn', 30503107, 0, 'hienthi'),
(1033, 217, 'Xã Tân Pheo', 30503110, 0, 'hienthi'),
(1034, 217, 'Xã Đức Nhàn', 30503108, 0, 'hienthi'),
(1035, 217, 'Xã Quy Đức', 30503109, 0, 'hienthi'),
(1036, 217, 'Xã Lương Sơn', 30509128, 0, 'hienthi'),
(1037, 217, 'Xã Liên Sơn', 30509130, 0, 'hienthi'),
(1038, 217, 'Xã Cao Dương', 30509129, 0, 'hienthi'),
(1039, 217, 'Xã Lạc Thủy', 30517125, 0, 'hienthi'),
(1040, 217, 'Xã An Nghĩa', 30517127, 0, 'hienthi'),
(1041, 217, 'Xã An Bình', 30517126, 0, 'hienthi'),
(1042, 217, 'Xã Mường Động', 30511113, 0, 'hienthi'),
(1043, 217, 'Xã Nật Sơn', 30511116, 0, 'hienthi'),
(1044, 217, 'Xã Hợp Kim', 30511115, 0, 'hienthi'),
(1045, 217, 'Xã Dũng Tiến', 30511114, 0, 'hienthi'),
(1046, 217, 'Xã Kim Bôi', 30511112, 0, 'hienthi'),
(1047, 217, 'Xã Yên Thủy', 30519141, 0, 'hienthi'),
(1048, 217, 'Xã Yên Trị', 30519143, 0, 'hienthi'),
(1049, 217, 'Xã Lạc Lương', 30519142, 0, 'hienthi'),
(1050, 217, 'Xã Ngọc Sơn', 30515120, 0, 'hienthi'),
(1051, 217, 'Xã Quyết Thắng', 30515122, 0, 'hienthi'),
(1052, 217, 'Xã Thượng Cốc', 30515123, 0, 'hienthi'),
(1053, 217, 'Xã Lạc Sơn', 30515117, 0, 'hienthi'),
(1054, 217, 'Xã Đại Đồng', 30515119, 0, 'hienthi'),
(1055, 217, 'Xã Yên Phú', 30515124, 0, 'hienthi'),
(1056, 217, 'Xã Mường Vang', 30515118, 0, 'hienthi'),
(1057, 217, 'Xã Nhân Nghĩa', 30515121, 0, 'hienthi'),
(1058, 221, 'Phường Việt Yên', 22117047, 0, 'hienthi'),
(1059, 221, 'Phường Tự Lạn', 22117046, 0, 'hienthi'),
(1060, 221, 'Phường Nếnh', 22117048, 0, 'hienthi'),
(1061, 221, 'Phường Vân Hà', 22117049, 0, 'hienthi'),
(1062, 221, 'Xã Hiệp Hòa', 22109043, 0, 'hienthi'),
(1063, 221, 'Xã Xuân Cẩm', 22109045, 0, 'hienthi'),
(1064, 221, 'Xã Hợp Thịnh', 22109042, 0, 'hienthi'),
(1065, 221, 'Xã Hoàng Vân', 22109044, 0, 'hienthi'),
(1066, 221, 'Xã Tân Yên', 22105037, 0, 'hienthi'),
(1067, 221, 'Xã Ngọc Thiện', 22105038, 0, 'hienthi'),
(1068, 221, 'Xã Nhã Nam', 22105039, 0, 'hienthi'),
(1069, 221, 'Xã Phúc Hòa', 22105040, 0, 'hienthi'),
(1070, 221, 'Xã Quang Trung', 22105041, 0, 'hienthi'),
(1071, 221, 'Xã Yên Thế', 22103032, 0, 'hienthi'),
(1072, 221, 'Xã Bố Hạ', 22103033, 0, 'hienthi'),
(1073, 221, 'Xã Đồng Kỳ', 22103034, 0, 'hienthi'),
(1074, 221, 'Xã Xuân Lương', 22103035, 0, 'hienthi'),
(1075, 221, 'Xã Tam Tiến', 22103036, 0, 'hienthi'),
(1076, 221, 'Phường Bắc Giang', 22101051, 0, 'hienthi'),
(1077, 221, 'Phường Đa Mai', 22101052, 0, 'hienthi'),
(1078, 221, 'Phường Tiền Phong', 22101053, 0, 'hienthi'),
(1079, 221, 'Phường Tân An', 22101054, 0, 'hienthi'),
(1080, 221, 'Phường Yên Dũng', 22101055, 0, 'hienthi'),
(1081, 221, 'Phường Tân Tiến', 22101056, 0, 'hienthi'),
(1082, 221, 'Phường Cảnh Thụy', 22101057, 0, 'hienthi'),
(1083, 221, 'Xã Đồng Việt', 22101050, 0, 'hienthi'),
(1084, 221, 'Xã Lục Nam', 22115024, 0, 'hienthi'),
(1085, 221, 'Xã Lục Sơn', 22115019, 0, 'hienthi'),
(1086, 221, 'Xã Trường Sơn', 22115020, 0, 'hienthi'),
(1087, 221, 'Xã Cẩm Lý', 22115021, 0, 'hienthi'),
(1088, 221, 'Xã Đông Phú', 22115022, 0, 'hienthi'),
(1089, 221, 'Xã Nghĩa Phương', 22115023, 0, 'hienthi'),
(1090, 221, 'Xã Bắc Lũng', 22115025, 0, 'hienthi'),
(1091, 221, 'Xã Bảo Đài', 22115026, 0, 'hienthi'),
(1092, 221, 'Xã Lạng Giang', 22111027, 0, 'hienthi'),
(1093, 221, 'Xã Mỹ Thái', 22111028, 0, 'hienthi'),
(1094, 221, 'Xã Kép', 22111029, 0, 'hienthi'),
(1095, 221, 'Xã Tân Dĩnh', 22111030, 0, 'hienthi'),
(1096, 221, 'Xã Tiên Lục', 22111031, 0, 'hienthi'),
(1097, 221, 'Phường Chũ', 22121017, 0, 'hienthi'),
(1098, 221, 'Phường Phượng Sơn', 22121018, 0, 'hienthi'),
(1099, 221, 'Xã Nam Dương', 22121015, 0, 'hienthi'),
(1100, 221, 'Xã Kiên Lao', 22121016, 0, 'hienthi'),
(1101, 221, 'Xã Lục Ngạn', 22107009, 0, 'hienthi'),
(1102, 221, 'Xã Biển Động', 22107008, 0, 'hienthi'),
(1103, 221, 'Xã Đèo Gia', 22107010, 0, 'hienthi'),
(1104, 221, 'Xã Sơn Hải', 22107011, 0, 'hienthi'),
(1105, 221, 'Xã Tân Sơn', 22107012, 0, 'hienthi'),
(1106, 221, 'Xã Biên Sơn', 22107013, 0, 'hienthi'),
(1107, 221, 'Xã Sa Lý', 22107014, 0, 'hienthi'),
(1108, 221, 'Xã Sơn Động', 22113002, 0, 'hienthi'),
(1109, 221, 'Xã Tuấn Đạo', 22113099, 0, 'hienthi'),
(1110, 221, 'Xã Đại Sơn', 22113001, 0, 'hienthi'),
(1111, 221, 'Xã Tây Yên Tử', 22113003, 0, 'hienthi'),
(1112, 221, 'Xã Dương Hưu', 22113004, 0, 'hienthi'),
(1113, 221, 'Xã Yên Định', 22113005, 0, 'hienthi'),
(1114, 221, 'Xã An Lạc', 22113006, 0, 'hienthi'),
(1115, 221, 'Xã Vân Sơn', 22113007, 0, 'hienthi'),
(1116, 221, 'Xã Tiên Du', 22307085, 0, 'hienthi'),
(1117, 221, 'Xã Liên Bão', 22307086, 0, 'hienthi'),
(1118, 221, 'Xã Tân Chi', 22307087, 0, 'hienthi'),
(1119, 221, 'Xã Đại Đồng', 22307088, 0, 'hienthi'),
(1120, 221, 'Xã Phật Tích', 22307089, 0, 'hienthi'),
(1121, 221, 'Phường Quế Võ', 22305073, 0, 'hienthi'),
(1122, 221, 'Phường Phương Liễu', 22305074, 0, 'hienthi'),
(1123, 221, 'Phường Nhân Hòa', 22305075, 0, 'hienthi'),
(1124, 221, 'Phường Đào Viên', 22305076, 0, 'hienthi'),
(1125, 221, 'Phường Bồng Lai', 22305077, 0, 'hienthi'),
(1126, 221, 'Xã Chi Lăng', 22305078, 0, 'hienthi'),
(1127, 221, 'Xã Phù Lãng', 22305079, 0, 'hienthi'),
(1128, 221, 'Phường Kinh Bắc', 22301058, 0, 'hienthi'),
(1129, 221, 'Phường Võ Cường', 22301059, 0, 'hienthi'),
(1130, 221, 'Phường Vũ Ninh', 22301060, 0, 'hienthi'),
(1131, 221, 'Phường Hạp Lĩnh', 22301061, 0, 'hienthi'),
(1132, 221, 'Phường Nam Sơn', 22301062, 0, 'hienthi'),
(1133, 221, 'Phường Từ Sơn', 22313063, 0, 'hienthi'),
(1134, 221, 'Phường Tam Sơn', 22313064, 0, 'hienthi'),
(1135, 221, 'Phường Đồng Nguyên', 22313065, 0, 'hienthi'),
(1136, 221, 'Phường Phù Khê', 22313066, 0, 'hienthi'),
(1137, 221, 'Xã Yên Phong', 22303080, 0, 'hienthi'),
(1138, 221, 'Xã Văn Môn', 22303081, 0, 'hienthi'),
(1139, 221, 'Xã Tam Giang', 22303082, 0, 'hienthi'),
(1140, 221, 'Xã Yên Trung', 22303083, 0, 'hienthi'),
(1141, 221, 'Xã Tam Đa', 22303084, 0, 'hienthi'),
(1142, 221, 'Phường Thuận Thành', 22309067, 0, 'hienthi'),
(1143, 221, 'Phường Mão Điền', 22309068, 0, 'hienthi'),
(1144, 221, 'Phường Trạm Lộ', 22309069, 0, 'hienthi'),
(1145, 221, 'Phường Trí Quả', 22309070, 0, 'hienthi'),
(1146, 221, 'Phường Song Liễu', 22309071, 0, 'hienthi'),
(1147, 221, 'Phường Ninh Xá', 22309072, 0, 'hienthi'),
(1148, 221, 'Xã Gia Bình', 22315090, 0, 'hienthi'),
(1149, 221, 'Xã Nhân Thắng', 22315091, 0, 'hienthi'),
(1150, 221, 'Xã Đại Lai', 22315092, 0, 'hienthi'),
(1151, 221, 'Xã Cao Đức', 22315093, 0, 'hienthi'),
(1152, 221, 'Xã Đông Cứu', 22315094, 0, 'hienthi'),
(1153, 221, 'Xã Lương Tài', 22311095, 0, 'hienthi'),
(1154, 221, 'Xã Lâm Thao', 22311096, 0, 'hienthi'),
(1155, 221, 'Xã Trung Chính', 22311097, 0, 'hienthi'),
(1156, 221, 'Xã Trung Kênh', 22311098, 0, 'hienthi'),
(1157, 225, 'Xã Quảng Hà', 22511040, 0, 'hienthi'),
(1158, 225, 'Xã Cái Chiên', 22511054, 0, 'hienthi'),
(1159, 225, 'Xã Đường Hoa', 22511041, 0, 'hienthi'),
(1160, 225, 'Xã Quảng Đức', 22511042, 0, 'hienthi'),
(1161, 225, 'Xã Đầm Hà', 22527039, 0, 'hienthi'),
(1162, 225, 'Xã Quảng Tân', 22527038, 0, 'hienthi'),
(1163, 225, 'Phường Móng Cái 1', 22509049, 0, 'hienthi'),
(1164, 225, 'Phường Móng Cái 2', 22509050, 0, 'hienthi'),
(1165, 225, 'Phường Móng Cái 3', 22509051, 0, 'hienthi'),
(1166, 225, 'Xã Vĩnh Thực', 22509048, 0, 'hienthi'),
(1167, 225, 'Xã Hải Ninh', 22509047, 0, 'hienthi'),
(1168, 225, 'Xã Hải Sơn', 22509046, 0, 'hienthi'),
(1169, 225, 'Phường Đông Triều', 22521002, 0, 'hienthi'),
(1170, 225, 'Phường An Sinh', 22521001, 0, 'hienthi'),
(1171, 225, 'Phường Bình Khê', 22521003, 0, 'hienthi'),
(1172, 225, 'Phường Hoàng Quế', 22521005, 0, 'hienthi'),
(1173, 225, 'Phường Mạo Khê', 22521004, 0, 'hienthi'),
(1174, 225, 'Phường Uông Bí', 22505008, 0, 'hienthi'),
(1175, 225, 'Phường Yên Tử', 22505006, 0, 'hienthi'),
(1176, 225, 'Phường Vàng Danh', 22505007, 0, 'hienthi'),
(1177, 225, 'Phường Quảng Yên', 22525011, 0, 'hienthi'),
(1178, 225, 'Phường Đông Mai', 22525009, 0, 'hienthi'),
(1179, 225, 'Phường Hiệp Hòa', 22525010, 0, 'hienthi'),
(1180, 225, 'Phường Hà An', 22525012, 0, 'hienthi'),
(1181, 225, 'Phường Phong Cốc', 22525013, 0, 'hienthi'),
(1182, 225, 'Phường Liên Hòa', 22525014, 0, 'hienthi'),
(1183, 225, 'Phường Hạ Long', 22501022, 0, 'hienthi'),
(1184, 225, 'Phường Tuần Châu', 22501015, 0, 'hienthi'),
(1185, 225, 'Phường Việt Hưng', 22501016, 0, 'hienthi'),
(1186, 225, 'Phường Bãi Cháy', 22501017, 0, 'hienthi'),
(1187, 225, 'Phường Hồng Gai', 22501021, 0, 'hienthi'),
(1188, 225, 'Phường Hoành Bồ', 22501023, 0, 'hienthi'),
(1189, 225, 'Phường Hà Tu', 22501018, 0, 'hienthi'),
(1190, 225, 'Phường Hà Lầm', 22501019, 0, 'hienthi'),
(1191, 225, 'Phường Cao Xanh', 22501020, 0, 'hienthi'),
(1192, 225, 'Xã Quảng La', 22501024, 0, 'hienthi'),
(1193, 225, 'Xã Thống Nhất', 22501025, 0, 'hienthi'),
(1194, 225, 'Phường Cẩm Phả', 22503028, 0, 'hienthi'),
(1195, 225, 'Phường Mông Dương', 22503026, 0, 'hienthi'),
(1196, 225, 'Phường Quang Hanh', 22503027, 0, 'hienthi'),
(1197, 225, 'Phường Cửa Ông', 22503029, 0, 'hienthi'),
(1198, 225, 'Xã Hải Hòa', 22503030, 0, 'hienthi'),
(1199, 225, 'Đặc khu Vân Đồn', 22517052, 0, 'hienthi'),
(1200, 225, 'Đặc khu Cô Tô', 22523053, 0, 'hienthi'),
(1201, 225, 'Xã Tiên Yên', 22513031, 0, 'hienthi'),
(1202, 225, 'Xã Điền Xá', 22513032, 0, 'hienthi'),
(1203, 225, 'Xã Đông Ngũ', 22513033, 0, 'hienthi'),
(1204, 225, 'Xã Hải Lạng', 22513034, 0, 'hienthi'),
(1205, 225, 'Xã Bình Liêu', 22507045, 0, 'hienthi'),
(1206, 225, 'Xã Lục Hồn', 22507044, 0, 'hienthi'),
(1207, 225, 'Xã Hoành Mô', 22507043, 0, 'hienthi'),
(1208, 225, 'Xã Ba Chẽ', 22515037, 0, 'hienthi'),
(1209, 225, 'Xã Lương Minh', 22515035, 0, 'hienthi'),
(1210, 225, 'Xã Kỳ Thượng', 22515036, 0, 'hienthi'),
(1211, 301, 'Phường Mường Thanh', 30117003, 0, 'hienthi'),
(1212, 301, 'Xã Thanh Nưa', 30117005, 0, 'hienthi'),
(1213, 301, 'Xã Thanh An', 30117006, 0, 'hienthi'),
(1214, 301, 'Xã Thanh Yên', 30117007, 0, 'hienthi'),
(1215, 301, 'Xã Sam Mứn', 30117008, 0, 'hienthi'),
(1216, 301, 'Xã Núa Ngam', 30117009, 0, 'hienthi'),
(1217, 301, 'Xã Mường Nhà', 30117010, 0, 'hienthi'),
(1218, 301, 'Xã Na Son', 30119026, 0, 'hienthi'),
(1219, 301, 'Xã Xa Dung', 30119027, 0, 'hienthi'),
(1220, 301, 'Xã Pu Nhi', 30119028, 0, 'hienthi'),
(1221, 301, 'Xã Mường Luân', 30119029, 0, 'hienthi'),
(1222, 301, 'Xã Tìa Dình', 30119030, 0, 'hienthi'),
(1223, 301, 'Xã Phình Giàng', 30119031, 0, 'hienthi'),
(1224, 301, 'Xã Mường Nhé', 30104037, 0, 'hienthi'),
(1225, 301, 'Xã Sín Thầu', 30104038, 0, 'hienthi'),
(1226, 301, 'Xã Mường Toong', 30104039, 0, 'hienthi'),
(1227, 301, 'Xã Nậm Kè', 30104040, 0, 'hienthi'),
(1228, 301, 'Xã Quảng Lâm', 30104041, 0, 'hienthi'),
(1229, 301, 'Xã Nà Hỳ', 30123033, 0, 'hienthi'),
(1230, 301, 'Xã Mường Chà', 30123032, 0, 'hienthi'),
(1231, 301, 'Xã Nà Bủng', 30123034, 0, 'hienthi'),
(1232, 301, 'Xã Chà Tở', 30123035, 0, 'hienthi'),
(1233, 301, 'Xã Si Pa Phìn', 30123036, 0, 'hienthi'),
(1234, 301, 'Xã Na Sang', 30111021, 0, 'hienthi'),
(1235, 301, 'Xã Mường Tùng', 30111022, 0, 'hienthi'),
(1236, 301, 'Xã Pa Ham', 30111023, 0, 'hienthi'),
(1237, 301, 'Xã Nậm Nèn', 30111024, 0, 'hienthi'),
(1238, 301, 'Xã Mường Pồn', 30111025, 0, 'hienthi'),
(1239, 301, 'Phường Mường Lay', 30103004, 0, 'hienthi'),
(1240, 301, 'Xã Mường Phăng', 30101001, 0, 'hienthi'),
(1241, 301, 'Phường Điện Biên Phủ', 30101002, 0, 'hienthi'),
(1242, 301, 'Xã Mường Ảng', 30121042, 0, 'hienthi'),
(1243, 301, 'Xã Nà Tấu', 30121043, 0, 'hienthi'),
(1244, 301, 'Xã Mường Lạn', 30121045, 0, 'hienthi'),
(1245, 301, 'Xã Tuần Giáo', 30115011, 0, 'hienthi'),
(1246, 301, 'Xã Quài Tở', 30115012, 0, 'hienthi'),
(1247, 301, 'Xã Mường Mùn', 30115013, 0, 'hienthi'),
(1248, 301, 'Xã Pú Nhung', 30115014, 0, 'hienthi'),
(1249, 301, 'Xã Chiềng Sinh', 30115015, 0, 'hienthi'),
(1250, 301, 'Xã Tủa Chùa', 30113016, 0, 'hienthi'),
(1251, 301, 'Xã Sín Chải', 30113017, 0, 'hienthi'),
(1252, 301, 'Xã Sính Phình', 30113018, 0, 'hienthi'),
(1253, 301, 'Xã Tủa Thàng', 30113019, 0, 'hienthi'),
(1254, 301, 'Xã Sáng Nhè', 30113020, 0, 'hienthi'),
(1255, 301, 'Xã Búng Lao', 30115044, 0, 'hienthi'),
(1256, 302, 'Xã Bum Tở', 30201033, 0, 'hienthi'),
(1257, 302, 'Xã Bum Nưa', 30201032, 0, 'hienthi'),
(1258, 302, 'Xã Mường Tè', 30201034, 0, 'hienthi'),
(1259, 302, 'Xã Thu Lũm', 30201035, 0, 'hienthi'),
(1260, 302, 'Xã Pa Ủ', 30201036, 0, 'hienthi'),
(1261, 302, 'Xã Mù Cả', 30201038, 0, 'hienthi'),
(1262, 302, 'Xã Tà Tổng', 30201037, 0, 'hienthi'),
(1263, 302, 'Xã Lê Lợi', 30213027, 0, 'hienthi'),
(1264, 302, 'Xã Nậm Hàng', 30213028, 0, 'hienthi'),
(1265, 302, 'Xã Mường Mô', 30213029, 0, 'hienthi'),
(1266, 302, 'Xã Hua Bum', 30213030, 0, 'hienthi'),
(1267, 302, 'Xã Sin Suối Hồ', 30203015, 0, 'hienthi'),
(1268, 302, 'Xã Phong Thổ', 30203016, 0, 'hienthi'),
(1269, 302, 'Xã Dào San', 30203018, 0, 'hienthi'),
(1270, 302, 'Xã Sì Lở Lầu', 30203017, 0, 'hienthi'),
(1271, 302, 'Xã Khổng Lào', 30203019, 0, 'hienthi'),
(1272, 302, 'Xã Tủa Sín Chải', 30207020, 0, 'hienthi'),
(1273, 302, 'Xã Sìn Hồ', 30207021, 0, 'hienthi'),
(1274, 302, 'Xã Hồng Thu', 30207022, 0, 'hienthi'),
(1275, 302, 'Xã Nậm Tăm', 30207023, 0, 'hienthi'),
(1276, 302, 'Xã Pu Sam Cáp', 30207024, 0, 'hienthi'),
(1277, 302, 'Xã Nậm Cuổi', 30207025, 0, 'hienthi'),
(1278, 302, 'Xã Nậm Mạ', 30207026, 0, 'hienthi'),
(1279, 302, 'Xã Pa Tần', 30207031, 0, 'hienthi'),
(1280, 302, 'Xã Mường Kim', 30209001, 0, 'hienthi'),
(1281, 302, 'Xã Khoen On', 30209002, 0, 'hienthi'),
(1282, 302, 'Xã Than Uyên', 30209003, 0, 'hienthi'),
(1283, 302, 'Xã Mường Than', 30209004, 0, 'hienthi'),
(1284, 302, 'Xã Pắc Ta', 30211005, 0, 'hienthi'),
(1285, 302, 'Xã Nậm Sỏ', 30211006, 0, 'hienthi'),
(1286, 302, 'Xã Tân Uyên', 30211007, 0, 'hienthi'),
(1287, 302, 'Xã Mường Khoa', 30211008, 0, 'hienthi'),
(1288, 302, 'Phường Tân Phong', 30202013, 0, 'hienthi'),
(1289, 302, 'Phường Đoàn Kết', 30202014, 0, 'hienthi'),
(1290, 302, 'Xã Bản Bo', 30205009, 0, 'hienthi'),
(1291, 302, 'Xã Bình Lư', 30205010, 0, 'hienthi'),
(1292, 302, 'Xã Tả Lèng', 30205011, 0, 'hienthi'),
(1293, 302, 'Xã Khun Há', 30205012, 0, 'hienthi'),
(1294, 303, 'Phường Tô Hiệu', 30301001, 0, 'hienthi'),
(1295, 303, 'Phường Chiềng An', 30301002, 0, 'hienthi'),
(1296, 303, 'Phường Chiềng Cơi', 30301003, 0, 'hienthi'),
(1297, 303, 'Phường Chiềng Sinh', 30301004, 0, 'hienthi'),
(1298, 303, 'Xã Mường La', 30305029, 0, 'hienthi'),
(1299, 303, 'Xã Chiềng Lao', 30305030, 0, 'hienthi'),
(1300, 303, 'Xã Mường Bú', 30305031, 0, 'hienthi'),
(1301, 303, 'Xã Chiềng Hoa', 30305032, 0, 'hienthi'),
(1302, 303, 'Xã Ngọc Chiến', 30305071, 0, 'hienthi'),
(1303, 303, 'Xã Thuận Châu', 30307020, 0, 'hienthi'),
(1304, 303, 'Xã Chiềng La', 30307021, 0, 'hienthi'),
(1305, 303, 'Xã Nậm Lầu', 30307022, 0, 'hienthi'),
(1306, 303, 'Xã Muổi Nọi', 30307023, 0, 'hienthi'),
(1307, 303, 'Xã Mường Khiêng', 30307024, 0, 'hienthi'),
(1308, 303, 'Xã Co Mạ', 30307025, 0, 'hienthi'),
(1309, 303, 'Xã Bình Thuận', 30307026, 0, 'hienthi'),
(1310, 303, 'Xã Mường É', 30307027, 0, 'hienthi'),
(1311, 303, 'Xã Long Hẹ', 30307028, 0, 'hienthi'),
(1312, 303, 'Xã Mường Bám', 30307070, 0, 'hienthi'),
(1313, 303, 'Xã Quỳnh Nhai', 30303016, 0, 'hienthi'),
(1314, 303, 'Xã Mường Chiên', 30303017, 0, 'hienthi'),
(1315, 303, 'Xã Mường Giôn', 30303018, 0, 'hienthi'),
(1316, 303, 'Xã Mường Sại', 30303019, 0, 'hienthi'),
(1317, 303, 'Xã Mai Sơn', 30313051, 0, 'hienthi'),
(1318, 303, 'Xã Phiêng Pằn', 30313052, 0, 'hienthi'),
(1319, 303, 'Xã Chiềng Mung', 30313053, 0, 'hienthi'),
(1320, 303, 'Xã Phiêng Cằm', 30313054, 0, 'hienthi'),
(1321, 303, 'Xã Mường Chanh', 30313055, 0, 'hienthi'),
(1322, 303, 'Xã Tà Hộc', 30313056, 0, 'hienthi'),
(1323, 303, 'Xã Chiềng Sung', 30313057, 0, 'hienthi'),
(1324, 303, 'Xã Chiềng Mai', 30313050, 0, 'hienthi'),
(1325, 303, 'Xã Yên Châu', 30317046, 0, 'hienthi'),
(1326, 303, 'Xã Chiềng Hặc', 30317047, 0, 'hienthi'),
(1327, 303, 'Xã Lóng Phiêng', 30317048, 0, 'hienthi'),
(1328, 303, 'Xã Yên Sơn', 30317049, 0, 'hienthi'),
(1329, 303, 'Xã Phiêng Khoài', 30317073, 0, 'hienthi'),
(1330, 303, 'Phường Mộc Châu', 30319005, 0, 'hienthi'),
(1331, 303, 'Phường Mộc Sơn', 30319006, 0, 'hienthi'),
(1332, 303, 'Phường Vân Sơn', 30319007, 0, 'hienthi'),
(1333, 303, 'Phường Thảo Nguyên', 30319008, 0, 'hienthi'),
(1334, 303, 'Xã Đoàn Kết', 30319009, 0, 'hienthi'),
(1335, 303, 'Xã Lóng Sập', 30319010, 0, 'hienthi'),
(1336, 303, 'Xã Chiềng Sơn', 30319011, 0, 'hienthi'),
(1337, 303, 'Xã Tân Yên', 30319069, 0, 'hienthi'),
(1338, 303, 'Xã Vân Hồ', 30323012, 0, 'hienthi'),
(1339, 303, 'Xã Song Khủa', 30323013, 0, 'hienthi'),
(1340, 303, 'Xã Tô Múa', 30323014, 0, 'hienthi'),
(1341, 303, 'Xã Xuân Nha', 30323015, 0, 'hienthi'),
(1342, 303, 'Xã Phù Yên', 30311039, 0, 'hienthi'),
(1343, 303, 'Xã Gia Phù', 30311040, 0, 'hienthi'),
(1344, 303, 'Xã Tường Hạ', 30311041, 0, 'hienthi'),
(1345, 303, 'Xã Mường Cơi', 30311042, 0, 'hienthi'),
(1346, 303, 'Xã Mường Bang', 30311043, 0, 'hienthi'),
(1347, 303, 'Xã Tân Phong', 30311044, 0, 'hienthi'),
(1348, 303, 'Xã Kim Bon', 30311045, 0, 'hienthi'),
(1349, 303, 'Xã Suối Tọ', 30311072, 0, 'hienthi'),
(1350, 303, 'Xã Bắc Yên', 30309033, 0, 'hienthi'),
(1351, 303, 'Xã Tà Xùa', 30309034, 0, 'hienthi'),
(1352, 303, 'Xã Tạ Khoa', 30309035, 0, 'hienthi'),
(1353, 303, 'Xã Xím Vàng', 30309036, 0, 'hienthi'),
(1354, 303, 'Xã Pắc Ngà', 30309037, 0, 'hienthi'),
(1355, 303, 'Xã Chiềng Sại', 30309038, 0, 'hienthi'),
(1356, 303, 'Xã Bó Sinh', 30315058, 0, 'hienthi'),
(1357, 303, 'Xã Chiềng Khương', 30315059, 0, 'hienthi'),
(1358, 303, 'Xã Mường Hung', 30315060, 0, 'hienthi'),
(1359, 303, 'Xã Chiềng Khoong', 30315061, 0, 'hienthi'),
(1360, 303, 'Xã Mường Lầm', 30315062, 0, 'hienthi'),
(1361, 303, 'Xã Nậm Ty', 30315063, 0, 'hienthi'),
(1362, 303, 'Xã Sông Mã', 30315064, 0, 'hienthi'),
(1363, 303, 'Xã Huổi Một', 30315065, 0, 'hienthi'),
(1364, 303, 'Xã Chiềng Sơ', 30315066, 0, 'hienthi'),
(1365, 303, 'Xã Sốp Cộp', 30321067, 0, 'hienthi'),
(1366, 303, 'Xã Púng Bánh', 30321068, 0, 'hienthi'),
(1367, 303, 'Xã Mường Lạn', 30321074, 0, 'hienthi'),
(1368, 303, 'Xã Mường Lèo', 30321075, 0, 'hienthi'),
(1369, 401, 'Xã Hoằng Hóa', 40143038, 0, 'hienthi'),
(1370, 401, 'Xã Hoằng Tiến', 40143039, 0, 'hienthi'),
(1371, 401, 'Xã Hoằng Thanh', 40143040, 0, 'hienthi'),
(1372, 401, 'Xã Hoằng Lộc', 40143041, 0, 'hienthi'),
(1373, 401, 'Xã Hoằng Châu', 40143042, 0, 'hienthi'),
(1374, 401, 'Xã Hoằng Sơn', 40143043, 0, 'hienthi'),
(1375, 401, 'Xã Hoằng Phú', 40143044, 0, 'hienthi'),
(1376, 401, 'Xã Hoằng Giang', 40143045, 0, 'hienthi'),
(1377, 401, 'Xã Nga Sơn', 40133032, 0, 'hienthi'),
(1378, 401, 'Xã Nga Thắng', 40133033, 0, 'hienthi'),
(1379, 401, 'Xã Hồ Vương', 40133034, 0, 'hienthi'),
(1380, 401, 'Xã Tân Tiến', 40133035, 0, 'hienthi'),
(1381, 401, 'Xã Nga An', 40133036, 0, 'hienthi'),
(1382, 401, 'Xã Ba Đình', 40133037, 0, 'hienthi'),
(1383, 401, 'Xã Triệu Lộc', 40139027, 0, 'hienthi'),
(1384, 401, 'Xã Đông Thành', 40139028, 0, 'hienthi'),
(1385, 401, 'Xã Hậu Lộc', 40139029, 0, 'hienthi'),
(1386, 401, 'Xã Hoa Lộc', 40139030, 0, 'hienthi'),
(1387, 401, 'Xã Vạn Lộc', 40139031, 0, 'hienthi'),
(1388, 401, 'Phường Hạc Thành', 40101001, 0, 'hienthi'),
(1389, 401, 'Phường Quảng Phú', 40101002, 0, 'hienthi'),
(1390, 401, 'Phường Đông Quang', 40101003, 0, 'hienthi'),
(1391, 401, 'Phường Đông Sơn', 40101004, 0, 'hienthi'),
(1392, 401, 'Phường Đông Tiến', 40101005, 0, 'hienthi'),
(1393, 401, 'Phường Hàm Rồng', 40101006, 0, 'hienthi'),
(1394, 401, 'Phường Nguyệt Viên', 40101007, 0, 'hienthi'),
(1395, 401, 'Xã Triệu Sơn', 40147083, 0, 'hienthi'),
(1396, 401, 'Xã Thọ Bình', 40147084, 0, 'hienthi'),
(1397, 401, 'Xã Thọ Ngọc', 40147085, 0, 'hienthi'),
(1398, 401, 'Xã Thọ Phú', 40147086, 0, 'hienthi'),
(1399, 401, 'Xã Hợp Tiến', 40147087, 0, 'hienthi'),
(1400, 401, 'Xã An Nông', 40147088, 0, 'hienthi'),
(1401, 401, 'Xã Tân Ninh', 40147089, 0, 'hienthi'),
(1402, 401, 'Xã Đồng Tiến', 40147090, 0, 'hienthi'),
(1403, 401, 'Xã Nông Cống', 40151053, 0, 'hienthi'),
(1404, 401, 'Xã Thắng Lợi', 40151054, 0, 'hienthi'),
(1405, 401, 'Xã Trung Chính', 40151055, 0, 'hienthi'),
(1406, 401, 'Xã Trường Văn', 40151056, 0, 'hienthi'),
(1407, 401, 'Xã Thăng Bình', 40151057, 0, 'hienthi'),
(1408, 401, 'Xã Tượng Lĩnh', 40151058, 0, 'hienthi'),
(1409, 401, 'Xã Công Chính', 40151059, 0, 'hienthi'),
(1410, 401, 'Phường Ngọc Sơn', 40153012, 0, 'hienthi'),
(1411, 401, 'Phường Tân Dân', 40153013, 0, 'hienthi'),
(1412, 401, 'Phường Hải Lĩnh', 40153014, 0, 'hienthi'),
(1413, 401, 'Phường Tĩnh Gia', 40153015, 0, 'hienthi'),
(1414, 401, 'Phường Đào Duy Từ', 40153016, 0, 'hienthi'),
(1415, 401, 'Phường Hải Bình', 40153017, 0, 'hienthi'),
(1416, 401, 'Phường Trúc Lâm', 40153018, 0, 'hienthi'),
(1417, 401, 'Phường Nghi Sơn', 40153019, 0, 'hienthi'),
(1418, 401, 'Xã Các Sơn', 40153020, 0, 'hienthi'),
(1419, 401, 'Xã Trường Lâm', 40153021, 0, 'hienthi'),
(1420, 401, 'Xã Cẩm Thạch', 40115135, 0, 'hienthi'),
(1421, 401, 'Xã Cẩm Thủy', 40115136, 0, 'hienthi'),
(1422, 401, 'Xã Cẩm Tú', 40115137, 0, 'hienthi'),
(1423, 401, 'Xã Cẩm Vân', 40115138, 0, 'hienthi'),
(1424, 401, 'Xã Cẩm Tân', 40115139, 0, 'hienthi'),
(1425, 401, 'Xã Bá Thước', 40113123, 0, 'hienthi'),
(1426, 401, 'Xã Thiết Ống', 40113122, 0, 'hienthi'),
(1427, 401, 'Xã Văn Nho', 40113121, 0, 'hienthi'),
(1428, 401, 'Xã Điền Quang', 40113127, 0, 'hienthi'),
(1429, 401, 'Xã Điền Lư', 40113126, 0, 'hienthi'),
(1430, 401, 'Xã Quý Lương', 40113128, 0, 'hienthi'),
(1431, 401, 'Xã Cổ Lũng', 40113124, 0, 'hienthi'),
(1432, 401, 'Xã Pù Luông', 40113125, 0, 'hienthi'),
(1433, 401, 'Xã Ngọc Lặc', 40121129, 0, 'hienthi'),
(1434, 401, 'Xã Thạch Lập', 40121130, 0, 'hienthi'),
(1435, 401, 'Xã Ngọc Liên', 40121131, 0, 'hienthi'),
(1436, 401, 'Xã Minh Sơn', 40121132, 0, 'hienthi'),
(1437, 401, 'Xã Nguyệt Ấn', 40121133, 0, 'hienthi'),
(1438, 401, 'Xã Kiên Thọ', 40121134, 0, 'hienthi'),
(1439, 401, 'Xã Linh Sơn', 40117115, 0, 'hienthi'),
(1440, 401, 'Xã Đồng Lương', 40117116, 0, 'hienthi'),
(1441, 401, 'Xã Văn Phú', 40117117, 0, 'hienthi'),
(1442, 401, 'Xã Giao An', 40117118, 0, 'hienthi'),
(1443, 401, 'Xã Yên Khương', 40117119, 0, 'hienthi'),
(1444, 401, 'Xã Yên Thắng', 40117120, 0, 'hienthi'),
(1445, 401, 'Xã Hồi Xuân', 40109099, 0, 'hienthi'),
(1446, 401, 'Xã Nam Xuân', 40109100, 0, 'hienthi'),
(1447, 401, 'Xã Thiên Phủ', 40109101, 0, 'hienthi'),
(1448, 401, 'Xã Hiền Kiệt', 40109102, 0, 'hienthi'),
(1449, 401, 'Xã Phú Lệ', 40109104, 0, 'hienthi'),
(1450, 401, 'Xã Trung Thành', 40109105, 0, 'hienthi'),
(1451, 401, 'Xã Phú Xuân', 40109103, 0, 'hienthi'),
(1452, 401, 'Xã Trung Sơn', 40109106, 0, 'hienthi'),
(1453, 401, 'Xã Tam Lư', 40111112, 0, 'hienthi'),
(1454, 401, 'Xã Quan Sơn', 40111113, 0, 'hienthi'),
(1455, 401, 'Xã Trung Hạ', 40111114, 0, 'hienthi'),
(1456, 401, 'Xã Na Mèo', 40111107, 0, 'hienthi'),
(1457, 401, 'Xã Sơn Thủy', 40111108, 0, 'hienthi'),
(1458, 401, 'Xã Sơn Điện', 40111109, 0, 'hienthi'),
(1459, 401, 'Xã Mường Mìn', 40111110, 0, 'hienthi'),
(1460, 401, 'Xã Tam Thanh', 40111111, 0, 'hienthi'),
(1461, 401, 'Xã Mường Lát', 40107094, 0, 'hienthi'),
(1462, 401, 'Xã Mường Chanh', 40107091, 0, 'hienthi'),
(1463, 401, 'Xã Mường Lý', 40107097, 0, 'hienthi'),
(1464, 401, 'Xã Nhi Sơn', 40107096, 0, 'hienthi'),
(1465, 401, 'Xã Pù Nhi', 40107095, 0, 'hienthi'),
(1466, 401, 'Xã Quang Chiểu', 40107092, 0, 'hienthi'),
(1467, 401, 'Xã Tam Chung', 40107093, 0, 'hienthi'),
(1468, 401, 'Xã Trung Lý', 40107098, 0, 'hienthi'),
(1469, 401, 'Phường Bỉm Sơn', 40103010, 0, 'hienthi'),
(1470, 401, 'Phường Quang Trung', 40103011, 0, 'hienthi'),
(1471, 401, 'Xã Hà Trung', 40131022, 0, 'hienthi'),
(1472, 401, 'Xã Tống Sơn', 40131023, 0, 'hienthi'),
(1473, 401, 'Xã Hà Long', 40131024, 0, 'hienthi'),
(1474, 401, 'Xã Hoạt Giang', 40131025, 0, 'hienthi'),
(1475, 401, 'Xã Lĩnh Toại', 40131026, 0, 'hienthi'),
(1476, 401, 'Xã Thọ Xuân', 40137072, 0, 'hienthi'),
(1477, 401, 'Xã Thọ Long', 40137073, 0, 'hienthi'),
(1478, 401, 'Xã Xuân Hòa', 40137074, 0, 'hienthi'),
(1479, 401, 'Xã Sao Vàng', 40137075, 0, 'hienthi'),
(1480, 401, 'Xã Lam Sơn', 40137076, 0, 'hienthi'),
(1481, 401, 'Xã Thọ Lập', 40137077, 0, 'hienthi'),
(1482, 401, 'Xã Xuân Tín', 40137078, 0, 'hienthi'),
(1483, 401, 'Xã Xuân Lập', 40137079, 0, 'hienthi'),
(1484, 401, 'Xã Thường Xuân', 40123161, 0, 'hienthi'),
(1485, 401, 'Xã Luận Thành', 40123162, 0, 'hienthi'),
(1486, 401, 'Xã Tân Thành', 40123163, 0, 'hienthi'),
(1487, 401, 'Xã Thắng Lộc', 40123165, 0, 'hienthi'),
(1488, 401, 'Xã Xuân Chinh', 40123166, 0, 'hienthi'),
(1489, 401, 'Xã Bát Mọt', 40123158, 0, 'hienthi'),
(1490, 401, 'Xã Yên Nhân', 40123159, 0, 'hienthi'),
(1491, 401, 'Xã Lương Sơn', 40123160, 0, 'hienthi'),
(1492, 401, 'Xã Vạn Xuân', 40123164, 0, 'hienthi'),
(1493, 401, 'Xã Xuân Du', 40127152, 0, 'hienthi'),
(1494, 401, 'Xã Mậu Lâm', 40127153, 0, 'hienthi'),
(1495, 401, 'Xã Như Thanh', 40127154, 0, 'hienthi'),
(1496, 401, 'Xã Yên Thọ', 40127155, 0, 'hienthi'),
(1497, 401, 'Xã Thanh Kỳ', 40127157, 0, 'hienthi'),
(1498, 401, 'Xã Xuân Thái', 40127156, 0, 'hienthi'),
(1499, 401, 'Xã Như Xuân', 40125146, 0, 'hienthi'),
(1500, 401, 'Xã Thượng Ninh', 40125147, 0, 'hienthi'),
(1501, 401, 'Xã Hóa Quỳ', 40125149, 0, 'hienthi'),
(1502, 401, 'Xã Xuân Bình', 40125148, 0, 'hienthi'),
(1503, 401, 'Xã Thanh Phong', 40125151, 0, 'hienthi'),
(1504, 401, 'Xã Thanh Quân', 40125150, 0, 'hienthi'),
(1505, 401, 'Phường Sầm Sơn', 40105008, 0, 'hienthi'),
(1506, 401, 'Phường Nam Sầm Sơn', 40105009, 0, 'hienthi'),
(1507, 401, 'Xã Lưu Vệ', 40149046, 0, 'hienthi'),
(1508, 401, 'Xã Quảng Yên', 40149047, 0, 'hienthi'),
(1509, 401, 'Xã Quảng Ngọc', 40149048, 0, 'hienthi'),
(1510, 401, 'Xã Quảng Ninh', 40149049, 0, 'hienthi'),
(1511, 401, 'Xã Quảng Bình', 40149050, 0, 'hienthi'),
(1512, 401, 'Xã Tiên Trang', 40149051, 0, 'hienthi'),
(1513, 401, 'Xã Quảng Chính', 40149052, 0, 'hienthi'),
(1514, 401, 'Xã Vĩnh Lộc', 40129080, 0, 'hienthi'),
(1515, 401, 'Xã Tây Đô', 40129081, 0, 'hienthi'),
(1516, 401, 'Xã Biện Thượng', 40129082, 0, 'hienthi'),
(1517, 401, 'Xã Kim Tân', 40119140, 0, 'hienthi'),
(1518, 401, 'Xã Vân Du', 40119141, 0, 'hienthi'),
(1519, 401, 'Xã Ngọc Trạo', 40119142, 0, 'hienthi'),
(1520, 401, 'Xã Thạch Bình', 40119143, 0, 'hienthi'),
(1521, 401, 'Xã Thành Vinh', 40119144, 0, 'hienthi'),
(1522, 401, 'Xã Thạch Quảng', 40119145, 0, 'hienthi'),
(1523, 401, 'Xã Yên Định', 40135065, 0, 'hienthi'),
(1524, 401, 'Xã Yên Trường', 40135066, 0, 'hienthi'),
(1525, 401, 'Xã Yên Phú', 40135067, 0, 'hienthi'),
(1526, 401, 'Xã Quý Lộc', 40135068, 0, 'hienthi'),
(1527, 401, 'Xã Yên Ninh', 40135069, 0, 'hienthi'),
(1528, 401, 'Xã Định Tân', 40135070, 0, 'hienthi'),
(1529, 401, 'Xã Định Hòa', 40135071, 0, 'hienthi'),
(1530, 401, 'Xã Thiệu Hóa', 40141060, 0, 'hienthi'),
(1531, 401, 'Xã Thiệu Quang', 40141061, 0, 'hienthi'),
(1532, 401, 'Xã Thiệu Tiến', 40141062, 0, 'hienthi'),
(1533, 401, 'Xã Thiệu Toán', 40141063, 0, 'hienthi'),
(1534, 401, 'Xã Thiệu Trung', 40141064, 0, 'hienthi'),
(1535, 403, 'Xã Anh Sơn', 40327001, 0, 'hienthi'),
(1536, 403, 'Xã Yên Xuân', 40327002, 0, 'hienthi'),
(1537, 403, 'Xã Nhân Hòa', 40327003, 0, 'hienthi'),
(1538, 403, 'Xã Anh Sơn Đông', 40327004, 0, 'hienthi'),
(1539, 403, 'Xã Vĩnh Tường', 40327005, 0, 'hienthi'),
(1540, 403, 'Xã Thành Bình Thọ', 40327006, 0, 'hienthi'),
(1541, 403, 'Xã Mường Xén', 40309034, 0, 'hienthi'),
(1542, 403, 'Xã Hữu Kiệm', 40309035, 0, 'hienthi'),
(1543, 403, 'Xã Nậm Cắn', 40309036, 0, 'hienthi'),
(1544, 403, 'Xã Chiêu Lưu', 40309037, 0, 'hienthi'),
(1545, 403, 'Xã Na Loi', 40309038, 0, 'hienthi'),
(1546, 403, 'Xã Mường Típ', 40309039, 0, 'hienthi'),
(1547, 403, 'Xã Na Ngoi', 40309040, 0, 'hienthi'),
(1548, 403, 'Xã Mỹ Lý', 40309041, 0, 'hienthi'),
(1549, 403, 'Xã Bắc Lý', 40309042, 0, 'hienthi'),
(1550, 403, 'Xã Keng Đu', 40309043, 0, 'hienthi'),
(1551, 403, 'Xã Huồi Tụ', 40309044, 0, 'hienthi'),
(1552, 403, 'Xã Mường Lống', 40309045, 0, 'hienthi'),
(1553, 403, 'Xã Tam Quang', 40315107, 0, 'hienthi'),
(1554, 403, 'Xã Tam Thái', 40315108, 0, 'hienthi'),
(1555, 403, 'Xã Tương Dương', 40315109, 0, 'hienthi'),
(1556, 403, 'Xã Lượng Minh', 40315110, 0, 'hienthi'),
(1557, 403, 'Xã Yên Hòa', 40315112, 0, 'hienthi'),
(1558, 403, 'Xã Yên Na', 40315111, 0, 'hienthi'),
(1559, 403, 'Xã Nga My', 40315113, 0, 'hienthi'),
(1560, 403, 'Xã Nhôn Mai', 40315115, 0, 'hienthi'),
(1561, 403, 'Xã Hữu Khuông', 40315114, 0, 'hienthi'),
(1562, 403, 'Xã Con Cuông', 40321007, 0, 'hienthi'),
(1563, 403, 'Xã Môn Sơn', 40321008, 0, 'hienthi'),
(1564, 403, 'Xã Mậu Thạch', 40321009, 0, 'hienthi'),
(1565, 403, 'Xã Cam Phục', 40321010, 0, 'hienthi'),
(1566, 403, 'Xã Châu Khê', 40321011, 0, 'hienthi'),
(1567, 403, 'Xã Bình Chuẩn', 40321012, 0, 'hienthi'),
(1568, 403, 'Xã Nghi Lộc', 40333058, 0, 'hienthi'),
(1569, 403, 'Xã Phúc Lộc', 40333059, 0, 'hienthi'),
(1570, 403, 'Xã Đông Lộc', 40333060, 0, 'hienthi'),
(1571, 403, 'Xã Trung Lộc', 40333061, 0, 'hienthi'),
(1572, 403, 'Xã Thần Lĩnh', 40333062, 0, 'hienthi'),
(1573, 403, 'Xã Hải Lộc', 40333063, 0, 'hienthi'),
(1574, 403, 'Xã Văn Kiều', 40333064, 0, 'hienthi'),
(1575, 403, 'Phường Cửa Lò', 40333121, 0, 'hienthi'),
(1576, 403, 'Phường Trường Vinh', 40301116, 0, 'hienthi'),
(1577, 403, 'Phường Thành Vinh', 40301117, 0, 'hienthi'),
(1578, 403, 'Phường Vinh Hưng', 40301118, 0, 'hienthi'),
(1579, 403, 'Phường Vinh Phú', 40301119, 0, 'hienthi'),
(1580, 403, 'Phường Vinh Lộc', 40301120, 0, 'hienthi'),
(1581, 403, 'Phường Hoàng Mai', 40339027, 0, 'hienthi'),
(1582, 403, 'Phường Tân Mai', 40339028, 0, 'hienthi'),
(1583, 403, 'Phường Quỳnh Mai', 40339029, 0, 'hienthi'),
(1584, 403, 'Xã Quỳnh Lưu', 40317081, 0, 'hienthi'),
(1585, 403, 'Xã Quỳnh Văn', 40317082, 0, 'hienthi'),
(1586, 403, 'Xã Quỳnh Anh', 40317083, 0, 'hienthi'),
(1587, 403, 'Xã Quỳnh Tam', 40317084, 0, 'hienthi'),
(1588, 403, 'Xã Quỳnh Phú', 40317085, 0, 'hienthi'),
(1589, 403, 'Xã Quỳnh Sơn', 40317086, 0, 'hienthi'),
(1590, 403, 'Xã Quỳnh Thắng', 40317087, 0, 'hienthi'),
(1591, 403, 'Xã Diễn Châu', 40325013, 0, 'hienthi'),
(1592, 403, 'Xã Đức Châu', 40325014, 0, 'hienthi'),
(1593, 403, 'Xã Quảng Châu', 40325015, 0, 'hienthi'),
(1594, 403, 'Xã Hải Châu', 40325016, 0, 'hienthi'),
(1595, 403, 'Xã Tân Châu', 40325017, 0, 'hienthi'),
(1596, 403, 'Xã An Châu', 40325018, 0, 'hienthi'),
(1597, 403, 'Xã Minh Châu', 40325019, 0, 'hienthi'),
(1598, 403, 'Xã Hùng Châu', 40325020, 0, 'hienthi'),
(1599, 403, 'Xã Yên Thành', 40323122, 0, 'hienthi'),
(1600, 403, 'Xã Quan Thành', 40323123, 0, 'hienthi'),
(1601, 403, 'Xã Hợp Minh', 40323124, 0, 'hienthi'),
(1602, 403, 'Xã Vân Tụ', 40323125, 0, 'hienthi'),
(1603, 403, 'Xã Vân Du', 40323126, 0, 'hienthi'),
(1604, 403, 'Xã Quang Đồng', 40323127, 0, 'hienthi'),
(1605, 403, 'Xã Giai Lạc', 40323128, 0, 'hienthi'),
(1606, 403, 'Xã Bình Minh', 40323129, 0, 'hienthi'),
(1607, 403, 'Xã Đông Thành', 40323130, 0, 'hienthi'),
(1608, 403, 'Xã Quỳ Hợp', 40311074, 0, 'hienthi'),
(1609, 403, 'Xã Châu Hồng', 40311077, 0, 'hienthi'),
(1610, 403, 'Xã Châu Lộc', 40311076, 0, 'hienthi'),
(1611, 403, 'Xã Tam Hợp', 40311075, 0, 'hienthi'),
(1612, 403, 'Xã Minh Hợp', 40311080, 0, 'hienthi'),
(1613, 403, 'Xã Mường Ham', 40311078, 0, 'hienthi'),
(1614, 403, 'Xã Mường Chọng', 40311079, 0, 'hienthi'),
(1615, 403, 'Xã Quỳ Châu', 40307070, 0, 'hienthi'),
(1616, 403, 'Xã Châu Tiến', 40307071, 0, 'hienthi'),
(1617, 403, 'Xã Hùng Chân', 40307072, 0, 'hienthi'),
(1618, 403, 'Xã Châu Bình', 40307073, 0, 'hienthi'),
(1619, 403, 'Xã Quế Phong', 40305065, 0, 'hienthi'),
(1620, 403, 'Xã Tiền Phong', 40305066, 0, 'hienthi'),
(1621, 403, 'Xã Tri Lễ', 40305067, 0, 'hienthi'),
(1622, 403, 'Xã Mường Quàng', 40305068, 0, 'hienthi'),
(1623, 403, 'Xã Thông Thụ', 40305069, 0, 'hienthi'),
(1624, 403, 'Phường Thái Hòa', 40314095, 0, 'hienthi'),
(1625, 403, 'Phường Tây Hiếu', 40314096, 0, 'hienthi'),
(1626, 403, 'Xã Đông Hiếu', 40314097, 0, 'hienthi'),
(1627, 403, 'Xã Nghĩa Đàn', 40313051, 0, 'hienthi'),
(1628, 403, 'Xã Nghĩa Thọ', 40313052, 0, 'hienthi'),
(1629, 403, 'Xã Nghĩa Lâm', 40313053, 0, 'hienthi'),
(1630, 403, 'Xã Nghĩa Mai', 40313054, 0, 'hienthi'),
(1631, 403, 'Xã Nghĩa Hưng', 40313055, 0, 'hienthi'),
(1632, 403, 'Xã Nghĩa Khánh', 40313056, 0, 'hienthi'),
(1633, 403, 'Xã Nghĩa Lộc', 40313057, 0, 'hienthi'),
(1634, 403, 'Xã Đô Lương', 40329021, 0, 'hienthi'),
(1635, 403, 'Xã Bạch Ngọc', 40329022, 0, 'hienthi'),
(1636, 403, 'Xã Văn Hiến', 40329023, 0, 'hienthi'),
(1637, 403, 'Xã Bạch Hà', 40329024, 0, 'hienthi'),
(1638, 403, 'Xã Thuần Trung', 40329025, 0, 'hienthi'),
(1639, 403, 'Xã Lương Sơn', 40329026, 0, 'hienthi'),
(1640, 403, 'Xã Cát Ngạn', 40331098, 0, 'hienthi'),
(1641, 403, 'Xã Tam Đồng', 40331099, 0, 'hienthi'),
(1642, 403, 'Xã Hạnh Lâm', 40331100, 0, 'hienthi'),
(1643, 403, 'Xã Sơn Lâm', 40331101, 0, 'hienthi'),
(1644, 403, 'Xã Hoa Quân', 40331102, 0, 'hienthi'),
(1645, 403, 'Xã Kim Bảng', 40331103, 0, 'hienthi'),
(1646, 403, 'Xã Bích Hào', 40331104, 0, 'hienthi'),
(1647, 403, 'Xã Đại Đồng', 40331105, 0, 'hienthi'),
(1648, 403, 'Xã Xuân Lâm', 40331106, 0, 'hienthi'),
(1649, 403, 'Xã Tân Kỳ', 40319088, 0, 'hienthi'),
(1650, 403, 'Xã Tân Phú', 40319089, 0, 'hienthi'),
(1651, 403, 'Xã Tân An', 40319090, 0, 'hienthi'),
(1652, 403, 'Xã Nghĩa Đồng', 40319091, 0, 'hienthi'),
(1653, 403, 'Xã Giai Xuân', 40319092, 0, 'hienthi'),
(1654, 403, 'Xã Nghĩa Hành', 40319093, 0, 'hienthi'),
(1655, 403, 'Xã Tiên Đồng', 40319094, 0, 'hienthi'),
(1656, 403, 'Xã Hưng Nguyên', 40337030, 0, 'hienthi'),
(1657, 403, 'Xã Yên Trung', 40337031, 0, 'hienthi'),
(1658, 403, 'Xã Hưng Nguyên Nam', 40337032, 0, 'hienthi'),
(1659, 403, 'Xã Lam Thành', 40337033, 0, 'hienthi'),
(1660, 403, 'Xã Vạn An', 40335046, 0, 'hienthi'),
(1661, 403, 'Xã Nam Đàn', 40335047, 0, 'hienthi'),
(1662, 403, 'Xã Đại Huệ', 40335048, 0, 'hienthi'),
(1663, 403, 'Xã Thiên Nhẫn', 40335049, 0, 'hienthi'),
(1664, 403, 'Xã Kim Liên', 40335050, 0, 'hienthi'),
(1665, 405, 'Phường Bắc Hồng Lĩnh', 40503040, 0, 'hienthi'),
(1666, 405, 'Phường Nam Hồng Lĩnh', 40503041, 0, 'hienthi'),
(1667, 405, 'Xã Tiên Điền', 40505042, 0, 'hienthi'),
(1668, 405, 'Xã Nghi Xuân', 40505043, 0, 'hienthi'),
(1669, 405, 'Xã Cổ Đạm', 40505044, 0, 'hienthi'),
(1670, 405, 'Xã Đan Hải', 40505045, 0, 'hienthi'),
(1671, 405, 'Xã Thạch Hà', 40513026, 0, 'hienthi'),
(1672, 405, 'Xã Toàn Lưu', 40513027, 0, 'hienthi'),
(1673, 405, 'Xã Việt Xuyên', 40513028, 0, 'hienthi'),
(1674, 405, 'Xã Đông Kinh', 40513029, 0, 'hienthi'),
(1675, 405, 'Xã Thạch Xuân', 40513030, 0, 'hienthi'),
(1676, 405, 'Xã Lộc Hà', 40513031, 0, 'hienthi'),
(1677, 405, 'Xã Hồng Lộc', 40513032, 0, 'hienthi'),
(1678, 405, 'Xã Mai Phụ', 40513033, 0, 'hienthi'),
(1679, 405, 'Xã Can Lộc', 40511034, 0, 'hienthi'),
(1680, 405, 'Xã Tùng Lộc', 40511035, 0, 'hienthi'),
(1681, 405, 'Xã Gia Hanh', 40511036, 0, 'hienthi'),
(1682, 405, 'Xã Trường Lưu', 40511037, 0, 'hienthi'),
(1683, 405, 'Xã Xuân Lộc', 40511038, 0, 'hienthi'),
(1684, 405, 'Xã Đồng Lộc', 40511039, 0, 'hienthi'),
(1685, 405, 'Phường Thành Sen', 40501019, 0, 'hienthi'),
(1686, 405, 'Phường Trần Phú', 40501020, 0, 'hienthi'),
(1687, 405, 'Phường Hà Huy Tập', 40501021, 0, 'hienthi'),
(1688, 405, 'Xã Thạch Lạc', 40501022, 0, 'hienthi'),
(1689, 405, 'Xã Đồng Tiến', 40501023, 0, 'hienthi'),
(1690, 405, 'Xã Thạch Khê', 40501024, 0, 'hienthi'),
(1691, 405, 'Xã Cẩm Bình', 40501025, 0, 'hienthi'),
(1692, 405, 'Xã Cẩm Xuyên', 40515012, 0, 'hienthi'),
(1693, 405, 'Xã Thiên Cầm', 40515013, 0, 'hienthi'),
(1694, 405, 'Xã Cẩm Duệ', 40515014, 0, 'hienthi'),
(1695, 405, 'Xã Cẩm Hưng', 40515015, 0, 'hienthi'),
(1696, 405, 'Xã Cẩm Lạc', 40515016, 0, 'hienthi'),
(1697, 405, 'Xã Cẩm Trung', 40515017, 0, 'hienthi'),
(1698, 405, 'Xã Yên Hòa', 40515018, 0, 'hienthi'),
(1699, 405, 'Xã Hương Khê', 40517061, 0, 'hienthi'),
(1700, 405, 'Xã Hương Phố', 40517062, 0, 'hienthi'),
(1701, 405, 'Xã Hương Đô', 40517063, 0, 'hienthi'),
(1702, 405, 'Xã Hà Linh', 40517064, 0, 'hienthi'),
(1703, 405, 'Xã Hương Bình', 40517065, 0, 'hienthi'),
(1704, 405, 'Xã Phúc Trạch', 40517066, 0, 'hienthi'),
(1705, 405, 'Xã Hương Xuân', 40517067, 0, 'hienthi'),
(1706, 405, 'Xã Vũ Quang', 40521058, 0, 'hienthi'),
(1707, 405, 'Xã Mai Hoa', 40521059, 0, 'hienthi'),
(1708, 405, 'Xã Thượng Đức', 40521060, 0, 'hienthi'),
(1709, 405, 'Phường Sông Trí', 40520001, 0, 'hienthi'),
(1710, 405, 'Phường Hải Ninh', 40520002, 0, 'hienthi'),
(1711, 405, 'Phường Hoành Sơn', 40520003, 0, 'hienthi'),
(1712, 405, 'Phường Vũng Áng', 40520004, 0, 'hienthi'),
(1713, 405, 'Xã Kỳ Xuân', 40519005, 0, 'hienthi'),
(1714, 405, 'Xã Kỳ Anh', 40519006, 0, 'hienthi'),
(1715, 405, 'Xã Kỳ Hoa', 40519007, 0, 'hienthi'),
(1716, 405, 'Xã Kỳ Văn', 40519008, 0, 'hienthi'),
(1717, 405, 'Xã Kỳ Khang', 40519009, 0, 'hienthi'),
(1718, 405, 'Xã Kỳ Lạc', 40519010, 0, 'hienthi'),
(1719, 405, 'Xã Kỳ Thượng', 40519011, 0, 'hienthi'),
(1720, 405, 'Xã Hương Sơn', 40509051, 0, 'hienthi'),
(1721, 405, 'Xã Sơn Tây', 40509052, 0, 'hienthi'),
(1722, 405, 'Xã Tứ Mỹ', 40509053, 0, 'hienthi'),
(1723, 405, 'Xã Sơn Giang', 40509054, 0, 'hienthi'),
(1724, 405, 'Xã Sơn Tiến', 40509055, 0, 'hienthi'),
(1725, 405, 'Xã Sơn Hồng', 40509056, 0, 'hienthi'),
(1726, 405, 'Xã Kim Hoa', 40509057, 0, 'hienthi'),
(1727, 405, 'Xã Sơn Kim 1', 40509068, 0, 'hienthi'),
(1728, 405, 'Xã Sơn Kim 2', 40509069, 0, 'hienthi'),
(1729, 405, 'Xã Đức Thọ', 40507046, 0, 'hienthi'),
(1730, 405, 'Xã Đức Đồng', 40507048, 0, 'hienthi'),
(1731, 405, 'Xã Đức Quang', 40507047, 0, 'hienthi'),
(1732, 405, 'Xã Đức Thịnh', 40507049, 0, 'hienthi'),
(1733, 405, 'Xã Đức Minh', 40507050, 0, 'hienthi'),
(1734, 407, 'Xã Lệ Thủy', 40713035, 0, 'hienthi'),
(1735, 407, 'Xã Cam Hồng', 40713036, 0, 'hienthi'),
(1736, 407, 'Xã Sen Ngư', 40713037, 0, 'hienthi'),
(1737, 407, 'Xã Tân Mỹ', 40713038, 0, 'hienthi'),
(1738, 407, 'Xã Trường Phú', 40713039, 0, 'hienthi'),
(1739, 407, 'Xã Lệ Ninh', 40713040, 0, 'hienthi'),
(1740, 407, 'Xã Kim Ngân', 40713041, 0, 'hienthi'),
(1741, 407, 'Phường Đồng Hới', 40701001, 0, 'hienthi'),
(1742, 407, 'Phường Đồng Thuận', 40701002, 0, 'hienthi'),
(1743, 407, 'Phường Đồng Sơn', 40701003, 0, 'hienthi'),
(1744, 407, 'Xã Quảng Ninh', 40711031, 0, 'hienthi'),
(1745, 407, 'Xã Ninh Châu', 40711032, 0, 'hienthi'),
(1746, 407, 'Xã Trường Ninh', 40711033, 0, 'hienthi'),
(1747, 407, 'Xã Trường Sơn', 40711034, 0, 'hienthi'),
(1748, 407, 'Xã Thượng Trạch', 40709024, 0, 'hienthi'),
(1749, 407, 'Xã Phong Nha', 40709025, 0, 'hienthi'),
(1750, 407, 'Xã Bắc Trạch', 40709026, 0, 'hienthi'),
(1751, 407, 'Xã Đông Trạch', 40709027, 0, 'hienthi'),
(1752, 407, 'Xã Hoàn Lão', 40709028, 0, 'hienthi'),
(1753, 407, 'Xã Bố Trạch', 40709029, 0, 'hienthi'),
(1754, 407, 'Xã Nam Trạch', 40709030, 0, 'hienthi'),
(1755, 407, 'Xã Tuyên Lâm', 40703013, 0, 'hienthi'),
(1756, 407, 'Xã Tuyên Sơn', 40703014, 0, 'hienthi'),
(1757, 407, 'Xã Đồng Lê', 40703015, 0, 'hienthi'),
(1758, 407, 'Xã Tuyên Phú', 40703016, 0, 'hienthi'),
(1759, 407, 'Xã Tuyên Bình', 40703017, 0, 'hienthi'),
(1760, 407, 'Xã Tuyên Hóa', 40703018, 0, 'hienthi'),
(1761, 407, 'Xã Dân Hóa', 40705008, 0, 'hienthi'),
(1762, 407, 'Xã Kim Điền', 40705009, 0, 'hienthi'),
(1763, 407, 'Xã Kim Phú', 40705010, 0, 'hienthi'),
(1764, 407, 'Xã Minh Hóa', 40705011, 0, 'hienthi'),
(1765, 407, 'Xã Tân Thành', 40705012, 0, 'hienthi'),
(1766, 407, 'Phường Ba Đồn', 40715006, 0, 'hienthi'),
(1767, 407, 'Phường Bắc Gianh', 40715007, 0, 'hienthi'),
(1768, 407, 'Xã Nam Gianh', 40715004, 0, 'hienthi'),
(1769, 407, 'Xã Nam Ba Đồn', 40715005, 0, 'hienthi'),
(1770, 407, 'Xã Tân Gianh', 40707019, 0, 'hienthi'),
(1771, 407, 'Xã Trung Thuần', 40707020, 0, 'hienthi'),
(1772, 407, 'Xã Quảng Trạch', 40707021, 0, 'hienthi'),
(1773, 407, 'Xã Hòa Trạch', 40707022, 0, 'hienthi'),
(1774, 407, 'Xã Phú Trạch', 40707023, 0, 'hienthi'),
(1775, 407, 'Xã Hướng Lập', 40915054, 0, 'hienthi'),
(1776, 407, 'Xã Hướng Phùng', 40915055, 0, 'hienthi'),
(1777, 407, 'Xã Khe Sanh', 40915056, 0, 'hienthi'),
(1778, 407, 'Xã Tân Lập', 40915057, 0, 'hienthi'),
(1779, 407, 'Xã Lao Bảo', 40915058, 0, 'hienthi'),
(1780, 407, 'Xã Lìa', 40915059, 0, 'hienthi'),
(1781, 407, 'Xã A Dơi', 40915060, 0, 'hienthi'),
(1782, 407, 'Xã La Lay', 40917061, 0, 'hienthi'),
(1783, 407, 'Xã Tà Rụt', 40917062, 0, 'hienthi'),
(1784, 407, 'Xã Đakrông', 40917063, 0, 'hienthi'),
(1785, 407, 'Xã Ba Lòng', 40917064, 0, 'hienthi'),
(1786, 407, 'Xã Hướng Hiệp', 40917065, 0, 'hienthi'),
(1787, 407, 'Đặc khu Cồn Cỏ', 40919078, 0, 'hienthi'),
(1788, 407, 'Xã Vĩnh Linh', 40905045, 0, 'hienthi'),
(1789, 407, 'Xã Cửa Tùng', 40905046, 0, 'hienthi'),
(1790, 407, 'Xã Vĩnh Hoàng', 40905047, 0, 'hienthi'),
(1791, 407, 'Xã Vĩnh Thủy', 40905048, 0, 'hienthi'),
(1792, 407, 'Xã Bến Quan', 40905049, 0, 'hienthi'),
(1793, 407, 'Xã Gio Linh', 40907052, 0, 'hienthi'),
(1794, 407, 'Xã Cồn Tiên', 40907050, 0, 'hienthi'),
(1795, 407, 'Xã Cửa Việt', 40907051, 0, 'hienthi'),
(1796, 407, 'Xã Bến Hải', 40907053, 0, 'hienthi'),
(1797, 407, 'Phường Đông Hà', 40901042, 0, 'hienthi'),
(1798, 407, 'Phường Nam Đông Hà', 40901043, 0, 'hienthi'),
(1799, 407, 'Xã Cam Lộ', 40909066, 0, 'hienthi'),
(1800, 407, 'Xã Hiếu Giang', 40909067, 0, 'hienthi'),
(1801, 407, 'Phường Quảng Trị', 40903044, 0, 'hienthi'),
(1802, 407, 'Xã Triệu Phong', 40911068, 0, 'hienthi'),
(1803, 407, 'Xã Ái Tử', 40911069, 0, 'hienthi'),
(1804, 407, 'Xã Triệu Bình', 40911070, 0, 'hienthi'),
(1805, 407, 'Xã Triệu Cơ', 40911071, 0, 'hienthi'),
(1806, 407, 'Xã Nam Cửa Việt', 40911072, 0, 'hienthi'),
(1807, 407, 'Xã Diên Sanh', 40913073, 0, 'hienthi'),
(1808, 407, 'Xã Mỹ Thủy', 40913074, 0, 'hienthi'),
(1809, 407, 'Xã Hải Lăng', 40913075, 0, 'hienthi'),
(1810, 407, 'Xã Nam Hải Lăng', 40913077, 0, 'hienthi'),
(1811, 407, 'Xã Vĩnh Định', 40913076, 0, 'hienthi'),
(1812, 411, 'Phường Thanh Thủy', 41111013, 0, 'hienthi'),
(1813, 411, 'Phường Hương Thủy', 41111014, 0, 'hienthi'),
(1814, 411, 'Phường Phú Bài', 41111015, 0, 'hienthi'),
(1815, 411, 'Xã Phú Vinh', 41109023, 0, 'hienthi'),
(1816, 411, 'Xã Phú Hồ', 41109024, 0, 'hienthi'),
(1817, 411, 'Xã Phú Vang', 41109025, 0, 'hienthi'),
(1818, 411, 'Phường Thuận An', 41109001, 0, 'hienthi'),
(1819, 411, 'Xã Vinh Lộc', 41113026, 0, 'hienthi'),
(1820, 411, 'Xã Hưng Lộc', 41113027, 0, 'hienthi'),
(1821, 411, 'Xã Lộc An', 41113028, 0, 'hienthi'),
(1822, 411, 'Xã Phú Lộc', 41113029, 0, 'hienthi'),
(1823, 411, 'Xã Chân Mây - Lăng Cô', 41113030, 0, 'hienthi'),
(1824, 411, 'Xã Long Quảng', 41113031, 0, 'hienthi'),
(1825, 411, 'Xã Nam Đông', 41113032, 0, 'hienthi'),
(1826, 411, 'Xã Khe Tre', 41113033, 0, 'hienthi'),
(1827, 411, 'Xã A Lưới 1', 41115035, 0, 'hienthi'),
(1828, 411, 'Xã A Lưới 2', 41115036, 0, 'hienthi'),
(1829, 411, 'Xã A Lưới 3', 41115037, 0, 'hienthi'),
(1830, 411, 'Xã A Lưới 4', 41115038, 0, 'hienthi'),
(1831, 411, 'Xã A Lưới 5', 41115039, 0, 'hienthi'),
(1832, 411, 'Phường Hương Trà', 41107011, 0, 'hienthi'),
(1833, 411, 'Phường Kim Trà', 41107012, 0, 'hienthi'),
(1834, 411, 'Xã Bình Điền', 41107034, 0, 'hienthi'),
(1835, 411, 'Phường Phong Điền', 41103016, 0, 'hienthi'),
(1836, 411, 'Phường Phong Thái', 41103017, 0, 'hienthi'),
(1837, 411, 'Phường Phong Dinh', 41103018, 0, 'hienthi'),
(1838, 411, 'Phường Phong Phú', 41103019, 0, 'hienthi'),
(1839, 411, 'Phường Phong Quảng', 41103020, 0, 'hienthi'),
(1840, 411, 'Xã Đan Điền', 41105021, 0, 'hienthi'),
(1841, 411, 'Xã Quảng Điền', 41105022, 0, 'hienthi'),
(1842, 411, 'Phường Kim Long', 41119008, 0, 'hienthi'),
(1843, 411, 'Phường Hương An', 41119009, 0, 'hienthi'),
(1844, 411, 'Phường Phú Xuân', 41119010, 0, 'hienthi'),
(1845, 411, 'Phường Hóa Châu', 41101002, 0, 'hienthi'),
(1846, 411, 'Phường Dương Nỗ', 41101040, 0, 'hienthi'),
(1847, 411, 'Phường Mỹ Thượng', 41101003, 0, 'hienthi'),
(1848, 411, 'Phường Thuận Hóa', 41101005, 0, 'hienthi'),
(1849, 411, 'Phường An Cựu', 41101006, 0, 'hienthi'),
(1850, 411, 'Phường Thủy Xuân', 41101007, 0, 'hienthi'),
(1851, 411, 'Phường Vỹ Dạ', 41101004, 0, 'hienthi'),
(1852, 501, 'Phường An Khê', 50103004, 0, 'hienthi'),
(1853, 501, 'Phường Thanh Khê', 50103003, 0, 'hienthi'),
(1854, 501, 'Phường Hòa Khánh', 50103008, 0, 'hienthi'),
(1855, 501, 'Phường Hải Châu', 50101001, 0, 'hienthi'),
(1856, 501, 'Phường Hòa Cường', 50101002, 0, 'hienthi'),
(1857, 501, 'Phường Cẩm Lệ', 50115011, 0, 'hienthi'),
(1858, 501, 'Phường Hòa Xuân', 50115012, 0, 'hienthi'),
(1859, 501, 'Xã Hòa Vang', 50111013, 0, 'hienthi'),
(1860, 501, 'Xã Hòa Tiến', 50111014, 0, 'hienthi'),
(1861, 501, 'Xã Bà Nà', 50111015, 0, 'hienthi'),
(1862, 501, 'Phường Liên Chiểu', 50109010, 0, 'hienthi'),
(1863, 501, 'Phường Hải Vân', 50109009, 0, 'hienthi'),
(1864, 501, 'Phường An Hải', 50105005, 0, 'hienthi'),
(1865, 501, 'Phường Sơn Trà', 50105006, 0, 'hienthi'),
(1866, 501, 'Phường Ngũ Hành Sơn', 50107007, 0, 'hienthi'),
(1867, 501, 'Đặc khu Hoàng Sa', 50113016, 0, 'hienthi'),
(1868, 501, 'Phường Tam Kỳ', 50301023, 0, 'hienthi'),
(1869, 501, 'Phường Quảng Phú', 50301024, 0, 'hienthi'),
(1870, 501, 'Phường Hương Trà', 50301025, 0, 'hienthi'),
(1871, 501, 'Phường Bàn Thạch', 50301026, 0, 'hienthi'),
(1872, 501, 'Xã Núi Thành', 50325017, 0, 'hienthi'),
(1873, 501, 'Xã Tam Mỹ', 50325018, 0, 'hienthi'),
(1874, 501, 'Xã Tam Anh', 50325019, 0, 'hienthi'),
(1875, 501, 'Xã Đức Phú', 50325020, 0, 'hienthi'),
(1876, 501, 'Xã Tam Xuân', 50325021, 0, 'hienthi'),
(1877, 501, 'Xã Tam Hải', 50325022, 0, 'hienthi'),
(1878, 501, 'Xã Tây Hồ', 50302027, 0, 'hienthi'),
(1879, 501, 'Xã Chiên Đàn', 50302028, 0, 'hienthi'),
(1880, 501, 'Xã Phú Ninh', 50302029, 0, 'hienthi'),
(1881, 501, 'Xã Đông Giang', 50305082, 0, 'hienthi'),
(1882, 501, 'Xã Sông Vàng', 50305080, 0, 'hienthi'),
(1883, 501, 'Xã Sông Kôn', 50305081, 0, 'hienthi'),
(1884, 501, 'Xã Bến Hiên', 50305083, 0, 'hienthi'),
(1885, 501, 'Xã Avương', 50304084, 0, 'hienthi'),
(1886, 501, 'Xã Tây Giang', 50304085, 0, 'hienthi'),
(1887, 501, 'Xã Hùng Sơn', 50304086, 0, 'hienthi'),
(1888, 501, 'Xã Trà My', 50327038, 0, 'hienthi'),
(1889, 501, 'Xã Trà Liên', 50327034, 0, 'hienthi'),
(1890, 501, 'Xã Trà Giáp', 50327035, 0, 'hienthi'),
(1891, 501, 'Xã Trà Tân', 50327036, 0, 'hienthi'),
(1892, 501, 'Xã Trà Đốc', 50327037, 0, 'hienthi'),
(1893, 501, 'Xã Nam Trà My', 50329039, 0, 'hienthi'),
(1894, 501, 'Xã Trà Tập', 50329040, 0, 'hienthi'),
(1895, 501, 'Xã Trà Vân', 50329041, 0, 'hienthi'),
(1896, 501, 'Xã Trà Linh', 50329042, 0, 'hienthi'),
(1897, 501, 'Xã Trà Leng', 50329043, 0, 'hienthi'),
(1898, 501, 'Xã Tiên Phước', 50321031, 0, 'hienthi'),
(1899, 501, 'Xã Lãnh Ngọc', 50321030, 0, 'hienthi'),
(1900, 501, 'Xã Thạnh Bình', 50321032, 0, 'hienthi'),
(1901, 501, 'Xã Sơn Cẩm Hà', 50321033, 0, 'hienthi'),
(1902, 501, 'Xã Đại Lộc', 50307069, 0, 'hienthi'),
(1903, 501, 'Xã Hà Nha', 50307070, 0, 'hienthi'),
(1904, 501, 'Xã Thượng Đức', 50307071, 0, 'hienthi'),
(1905, 501, 'Xã Vu Gia', 50307072, 0, 'hienthi'),
(1906, 501, 'Xã Phú Thuận', 50307073, 0, 'hienthi'),
(1907, 501, 'Xã Khâm Đức', 50323090, 0, 'hienthi'),
(1908, 501, 'Xã Phước Năng', 50323091, 0, 'hienthi'),
(1909, 501, 'Xã Phước Chánh', 50323092, 0, 'hienthi'),
(1910, 501, 'Xã Phước Thành', 50323093, 0, 'hienthi'),
(1911, 501, 'Xã Phước Hiệp', 50323094, 0, 'hienthi'),
(1912, 501, 'Xã Thạnh Mỹ', 50313074, 0, 'hienthi'),
(1913, 501, 'Xã Bến Giằng', 50313075, 0, 'hienthi'),
(1914, 501, 'Xã Nam Giang', 50313076, 0, 'hienthi'),
(1915, 501, 'Xã Đắc Pring', 50313077, 0, 'hienthi'),
(1916, 501, 'Xã La Dêê', 50313078, 0, 'hienthi'),
(1917, 501, 'Xã La Êê', 50313079, 0, 'hienthi'),
(1918, 501, 'Xã Thăng Bình', 50315044, 0, 'hienthi'),
(1919, 501, 'Xã Thăng An', 50315045, 0, 'hienthi'),
(1920, 501, 'Xã Thăng Trường', 50315046, 0, 'hienthi'),
(1921, 501, 'Xã Thăng Điền', 50315047, 0, 'hienthi'),
(1922, 501, 'Xã Thăng Phú', 50315048, 0, 'hienthi'),
(1923, 501, 'Xã Đồng Dương', 50315049, 0, 'hienthi'),
(1924, 501, 'Xã Xuân Phú', 50317052, 0, 'hienthi'),
(1925, 501, 'Xã Quế Sơn Trung', 50317050, 0, 'hienthi'),
(1926, 501, 'Xã Quế Sơn', 50317051, 0, 'hienthi'),
(1927, 501, 'Xã Nông Sơn', 50317053, 0, 'hienthi'),
(1928, 501, 'Xã Quế Phước', 50317054, 0, 'hienthi'),
(1929, 501, 'Xã Hiệp Đức', 50319087, 0, 'hienthi'),
(1930, 501, 'Xã Việt An', 50319088, 0, 'hienthi'),
(1931, 501, 'Xã Phước Trà', 50319089, 0, 'hienthi'),
(1932, 501, 'Phường Điện Bàn', 50309059, 0, 'hienthi'),
(1933, 501, 'Phường Điện Bàn Đông', 50309060, 0, 'hienthi'),
(1934, 501, 'Phường An Thắng', 50309061, 0, 'hienthi'),
(1935, 501, 'Phường Điện Bàn Bắc', 50309062, 0, 'hienthi'),
(1936, 501, 'Xã Điện Bàn Tây', 50309063, 0, 'hienthi'),
(1937, 501, 'Xã Gò Nổi', 50309064, 0, 'hienthi'),
(1938, 501, 'Xã Duy Nghĩa', 50311055, 0, 'hienthi'),
(1939, 501, 'Xã Nam Phước', 50311056, 0, 'hienthi'),
(1940, 501, 'Xã Duy Xuyên', 50311057, 0, 'hienthi'),
(1941, 501, 'Xã Thu Bồn', 50311058, 0, 'hienthi'),
(1942, 501, 'Phường Hội An', 50303065, 0, 'hienthi'),
(1943, 501, 'Phường Hội An Đông', 50303066, 0, 'hienthi'),
(1944, 501, 'Phường Hội An Tây', 50303067, 0, 'hienthi'),
(1945, 501, 'Xã Tân Hiệp', 50303068, 0, 'hienthi'),
(1946, 505, 'Xã Bình Minh', 50505011, 0, 'hienthi'),
(1947, 505, 'Xã Bình Chương', 50505012, 0, 'hienthi'),
(1948, 505, 'Xã Bình Sơn', 50505013, 0, 'hienthi'),
(1949, 505, 'Xã Vạn Tường', 50505014, 0, 'hienthi'),
(1950, 505, 'Xã Đông Sơn', 50505015, 0, 'hienthi'),
(1951, 505, 'Xã Trà Bồng', 50507032, 0, 'hienthi'),
(1952, 505, 'Xã Đông Trà Bồng', 50507033, 0, 'hienthi'),
(1953, 505, 'Xã Tây Trà', 50507034, 0, 'hienthi'),
(1954, 505, 'Xã Cà Đam', 50507036, 0, 'hienthi'),
(1955, 505, 'Xã Thanh Bồng', 50507035, 0, 'hienthi'),
(1956, 505, 'Xã Tây Trà Bồng', 50507037, 0, 'hienthi'),
(1957, 505, 'Đặc khu Lý Sơn', 50503056, 0, 'hienthi'),
(1958, 505, 'Xã Sơn Hạ', 50513038, 0, 'hienthi'),
(1959, 505, 'Xã Sơn Linh', 50513039, 0, 'hienthi'),
(1960, 505, 'Xã Sơn Hà', 50513040, 0, 'hienthi'),
(1961, 505, 'Xã Sơn Thủy', 50513041, 0, 'hienthi'),
(1962, 505, 'Xã Sơn Kỳ', 50513042, 0, 'hienthi'),
(1963, 505, 'Xã Sơn Tây', 50511043, 0, 'hienthi'),
(1964, 505, 'Xã Sơn Tây Thượng', 50511044, 0, 'hienthi'),
(1965, 505, 'Xã Sơn Tây Hạ', 50511045, 0, 'hienthi'),
(1966, 505, 'Phường Cẩm Thành', 50501004, 0, 'hienthi'),
(1967, 505, 'Phường Nghĩa Lộ', 50501005, 0, 'hienthi'),
(1968, 505, 'Phường Trương Quang Trọng', 50501002, 0, 'hienthi'),
(1969, 505, 'Xã An Phú', 50501003, 0, 'hienthi'),
(1970, 505, 'Xã Tịnh Khê', 50501001, 0, 'hienthi');
INSERT INTO `table_wards` (`id`, `id_city`, `name`, `code`, `numb`, `status`) VALUES
(1971, 505, 'Xã Trường Giang', 50509016, 0, 'hienthi'),
(1972, 505, 'Xã Ba Gia', 50509017, 0, 'hienthi'),
(1973, 505, 'Xã Sơn Tịnh', 50509018, 0, 'hienthi'),
(1974, 505, 'Xã Thọ Phong', 50509019, 0, 'hienthi'),
(1975, 505, 'Xã Tư Nghĩa', 50515020, 0, 'hienthi'),
(1976, 505, 'Xã Vệ Giang', 50515021, 0, 'hienthi'),
(1977, 505, 'Xã Nghĩa Giang', 50515022, 0, 'hienthi'),
(1978, 505, 'Xã Trà Giang', 50515023, 0, 'hienthi'),
(1979, 505, 'Xã Nghĩa Hành', 50517024, 0, 'hienthi'),
(1980, 505, 'Xã Đình Cương', 50517025, 0, 'hienthi'),
(1981, 505, 'Xã Thiện Tín', 50517026, 0, 'hienthi'),
(1982, 505, 'Xã Phước Giang', 50517027, 0, 'hienthi'),
(1983, 505, 'Xã Minh Long', 50519046, 0, 'hienthi'),
(1984, 505, 'Xã Sơn Mai', 50519047, 0, 'hienthi'),
(1985, 505, 'Phường Trà Câu', 50523006, 0, 'hienthi'),
(1986, 505, 'Phường Đức Phổ', 50523008, 0, 'hienthi'),
(1987, 505, 'Phường Sa Huỳnh', 50523010, 0, 'hienthi'),
(1988, 505, 'Xã Nguyễn Nghiêm', 50523007, 0, 'hienthi'),
(1989, 505, 'Xã Khánh Cường', 50523009, 0, 'hienthi'),
(1990, 505, 'Xã Ba Xa', 50525055, 0, 'hienthi'),
(1991, 505, 'Xã Ba Vì', 50525048, 0, 'hienthi'),
(1992, 505, 'Xã Ba Dinh', 50525050, 0, 'hienthi'),
(1993, 505, 'Xã Ba Tô', 50525049, 0, 'hienthi'),
(1994, 505, 'Xã Ba Tơ', 50525051, 0, 'hienthi'),
(1995, 505, 'Xã Ba Vinh', 50525052, 0, 'hienthi'),
(1996, 505, 'Xã Ba Động', 50525053, 0, 'hienthi'),
(1997, 505, 'Xã Đặng Thùy Trâm', 50525054, 0, 'hienthi'),
(1998, 505, 'Xã Long Phụng', 50521028, 0, 'hienthi'),
(1999, 505, 'Xã Mỏ Cày', 50521029, 0, 'hienthi'),
(2000, 505, 'Xã Mộ Đức', 50521030, 0, 'hienthi'),
(2001, 505, 'Xã Lân Phong', 50521031, 0, 'hienthi'),
(2002, 505, 'Phường Kon Tum', 60101057, 0, 'hienthi'),
(2003, 505, 'Phường Đăk Cấm', 60101058, 0, 'hienthi'),
(2004, 505, 'Phường Đăk Bla', 60101059, 0, 'hienthi'),
(2005, 505, 'Xã Ngọk Bay', 60101060, 0, 'hienthi'),
(2006, 505, 'Xã Ia Chim', 60101061, 0, 'hienthi'),
(2007, 505, 'Xã Đăk Rơ Wa', 60101062, 0, 'hienthi'),
(2008, 505, 'Xã Măng Đen', 60109090, 0, 'hienthi'),
(2009, 505, 'Xã Măng Bút', 60109091, 0, 'hienthi'),
(2010, 505, 'Xã Kon Plông', 60109092, 0, 'hienthi'),
(2011, 505, 'Xã Đăk Kôi', 60108087, 0, 'hienthi'),
(2012, 505, 'Xã Kon Braih', 60108088, 0, 'hienthi'),
(2013, 505, 'Xã Đăk Rve', 60108089, 0, 'hienthi'),
(2014, 505, 'Xã Ngọk Tụ', 60107068, 0, 'hienthi'),
(2015, 505, 'Xã Đăk Tô', 60107069, 0, 'hienthi'),
(2016, 505, 'Xã Kon Đào', 60107070, 0, 'hienthi'),
(2017, 505, 'Xã Đăk Pxi', 60111063, 0, 'hienthi'),
(2018, 505, 'Xã Đăk Mar', 60111064, 0, 'hienthi'),
(2019, 505, 'Xã Đăk Ui', 60111065, 0, 'hienthi'),
(2020, 505, 'Xã Ngọk Réo', 60111066, 0, 'hienthi'),
(2021, 505, 'Xã Đăk Hà', 60111067, 0, 'hienthi'),
(2022, 505, 'Xã Đăk Sao', 60115071, 0, 'hienthi'),
(2023, 505, 'Xã Đăk Tờ Kan', 60115072, 0, 'hienthi'),
(2024, 505, 'Xã Tu Mơ Rông', 60115073, 0, 'hienthi'),
(2025, 505, 'Xã Măng Ri', 60115074, 0, 'hienthi'),
(2026, 505, 'Xã Sa Thầy', 60113083, 0, 'hienthi'),
(2027, 505, 'Xã Sa Bình', 60113084, 0, 'hienthi'),
(2028, 505, 'Xã Ya Ly', 60113085, 0, 'hienthi'),
(2029, 505, 'Xã Rờ Kơi', 60113094, 0, 'hienthi'),
(2030, 505, 'Xã Mô Rai', 60113095, 0, 'hienthi'),
(2031, 505, 'Xã Ia Tơi', 60114086, 0, 'hienthi'),
(2032, 505, 'Xã Ia Đal', 60114096, 0, 'hienthi'),
(2033, 505, 'Xã Xốp', 60103078, 0, 'hienthi'),
(2034, 505, 'Xã Ngọc Linh', 60103079, 0, 'hienthi'),
(2035, 505, 'Xã Đăk Plô', 60103080, 0, 'hienthi'),
(2036, 505, 'Xã Đăk Pék', 60103081, 0, 'hienthi'),
(2037, 505, 'Xã Đăk Môn', 60103082, 0, 'hienthi'),
(2038, 505, 'Xã Đăk Long', 60103093, 0, 'hienthi'),
(2039, 505, 'Xã Bờ Y', 60105075, 0, 'hienthi'),
(2040, 505, 'Xã Sa Loong', 60105076, 0, 'hienthi'),
(2041, 505, 'Xã Dục Nông', 60105077, 0, 'hienthi'),
(2042, 507, 'Phường Bình Định', 50717006, 0, 'hienthi'),
(2043, 507, 'Phường An Nhơn', 50717007, 0, 'hienthi'),
(2044, 507, 'Phường An Nhơn Đông', 50717008, 0, 'hienthi'),
(2045, 507, 'Phường An Nhơn Bắc', 50717010, 0, 'hienthi'),
(2046, 507, 'Phường An Nhơn Nam', 50717009, 0, 'hienthi'),
(2047, 507, 'Xã An Nhơn Tây', 50717011, 0, 'hienthi'),
(2048, 507, 'Xã Tuy Phước', 50719033, 0, 'hienthi'),
(2049, 507, 'Xã Tuy Phước Đông', 50719034, 0, 'hienthi'),
(2050, 507, 'Xã Tuy Phước Tây', 50719035, 0, 'hienthi'),
(2051, 507, 'Xã Tuy Phước Bắc', 50719036, 0, 'hienthi'),
(2052, 507, 'Xã Canh Liên', 50721049, 0, 'hienthi'),
(2053, 507, 'Xã Vân Canh', 50721047, 0, 'hienthi'),
(2054, 507, 'Xã Canh Vinh', 50721048, 0, 'hienthi'),
(2055, 507, 'Xã Tây Sơn', 50715037, 0, 'hienthi'),
(2056, 507, 'Xã Bình Khê', 50715038, 0, 'hienthi'),
(2057, 507, 'Xã Bình Phú', 50715039, 0, 'hienthi'),
(2058, 507, 'Xã Bình Hiệp', 50715040, 0, 'hienthi'),
(2059, 507, 'Xã Bình An', 50715041, 0, 'hienthi'),
(2060, 507, 'Xã Vĩnh Thạnh', 50711050, 0, 'hienthi'),
(2061, 507, 'Xã Vĩnh Thịnh', 50711051, 0, 'hienthi'),
(2062, 507, 'Xã Vĩnh Quang', 50711052, 0, 'hienthi'),
(2063, 507, 'Xã Vĩnh Sơn', 50711053, 0, 'hienthi'),
(2064, 507, 'Phường Quy Nhơn', 50701001, 0, 'hienthi'),
(2065, 507, 'Phường Quy Nhơn Nam', 50701004, 0, 'hienthi'),
(2066, 507, 'Phường Quy Nhơn Bắc', 50701005, 0, 'hienthi'),
(2067, 507, 'Phường Quy Nhơn Tây', 50701003, 0, 'hienthi'),
(2068, 507, 'Phường Quy Nhơn Đông', 50701002, 0, 'hienthi'),
(2069, 507, 'Xã Nhơn Châu', 50701127, 0, 'hienthi'),
(2070, 507, 'Phường Bồng Sơn', 50705012, 0, 'hienthi'),
(2071, 507, 'Phường Hoài Nhơn', 50705013, 0, 'hienthi'),
(2072, 507, 'Phường Tam Quan', 50705014, 0, 'hienthi'),
(2073, 507, 'Phường Hoài Nhơn Đông', 50705015, 0, 'hienthi'),
(2074, 507, 'Phường Hoài Nhơn Tây', 50705016, 0, 'hienthi'),
(2075, 507, 'Phường Hoài Nhơn Nam', 50705017, 0, 'hienthi'),
(2076, 507, 'Phường Hoài Nhơn Bắc', 50705018, 0, 'hienthi'),
(2077, 507, 'Xã Hoài Ân', 50707042, 0, 'hienthi'),
(2078, 507, 'Xã Ân Tường', 50707043, 0, 'hienthi'),
(2079, 507, 'Xã Kim Sơn', 50707044, 0, 'hienthi'),
(2080, 507, 'Xã Vạn Đức', 50707045, 0, 'hienthi'),
(2081, 507, 'Xã Ân Hảo', 50707046, 0, 'hienthi'),
(2082, 507, 'Xã An Hòa', 50703054, 0, 'hienthi'),
(2083, 507, 'Xã An Lão', 50703055, 0, 'hienthi'),
(2084, 507, 'Xã An Vinh', 50703056, 0, 'hienthi'),
(2085, 507, 'Xã An Toàn', 50703057, 0, 'hienthi'),
(2086, 507, 'Xã Phù Cát', 50713019, 0, 'hienthi'),
(2087, 507, 'Xã Ngô Mây', 50713021, 0, 'hienthi'),
(2088, 507, 'Xã Xuân An', 50713020, 0, 'hienthi'),
(2089, 507, 'Xã Cát Tiến', 50713022, 0, 'hienthi'),
(2090, 507, 'Xã Đề Gi', 50713023, 0, 'hienthi'),
(2091, 507, 'Xã Hòa Hội', 50713024, 0, 'hienthi'),
(2092, 507, 'Xã Hội Sơn', 50713025, 0, 'hienthi'),
(2093, 507, 'Xã Phù Mỹ', 50709026, 0, 'hienthi'),
(2094, 507, 'Xã An Lương', 50709027, 0, 'hienthi'),
(2095, 507, 'Xã Bình Dương', 50709028, 0, 'hienthi'),
(2096, 507, 'Xã Phù Mỹ Đông', 50709029, 0, 'hienthi'),
(2097, 507, 'Xã Phù Mỹ Tây', 50709030, 0, 'hienthi'),
(2098, 507, 'Xã Phù Mỹ Nam', 50709031, 0, 'hienthi'),
(2099, 507, 'Xã Phù Mỹ Bắc', 50709032, 0, 'hienthi'),
(2100, 507, 'Phường An Khê', 60311082, 0, 'hienthi'),
(2101, 507, 'Phường An Bình', 60311083, 0, 'hienthi'),
(2102, 507, 'Xã Cửu An', 60311084, 0, 'hienthi'),
(2103, 507, 'Xã Kbang', 60303087, 0, 'hienthi'),
(2104, 507, 'Xã Kông Bơ La', 60303088, 0, 'hienthi'),
(2105, 507, 'Xã Tơ Tung', 60303089, 0, 'hienthi'),
(2106, 507, 'Xã Sơn Lang', 60303090, 0, 'hienthi'),
(2107, 507, 'Xã Đak Rong', 60303091, 0, 'hienthi'),
(2108, 507, 'Xã Krong', 60303135, 0, 'hienthi'),
(2109, 507, 'Xã Đak Pơ', 60327085, 0, 'hienthi'),
(2110, 507, 'Xã Ya Hội', 60327086, 0, 'hienthi'),
(2111, 507, 'Xã Kông Chro', 60313092, 0, 'hienthi'),
(2112, 507, 'Xã Ya Ma', 60313093, 0, 'hienthi'),
(2113, 507, 'Xã Chư Krey', 60313094, 0, 'hienthi'),
(2114, 507, 'Xã SRó', 60313095, 0, 'hienthi'),
(2115, 507, 'Xã Đăk Song', 60313096, 0, 'hienthi'),
(2116, 507, 'Xã Chơ Long', 60313097, 0, 'hienthi'),
(2117, 507, 'Phường Ayun Pa', 60321098, 0, 'hienthi'),
(2118, 507, 'Xã Ia Rbol', 60321099, 0, 'hienthi'),
(2119, 507, 'Xã Ia Sao', 60321100, 0, 'hienthi'),
(2120, 507, 'Xã Phú Túc', 60323107, 0, 'hienthi'),
(2121, 507, 'Xã Ia Dreh', 60323108, 0, 'hienthi'),
(2122, 507, 'Xã Ia RSai', 60323109, 0, 'hienthi'),
(2123, 507, 'Xã Uar', 60323110, 0, 'hienthi'),
(2124, 507, 'Xã Phú Thiện', 60329101, 0, 'hienthi'),
(2125, 507, 'Xã Chư A Thai', 60329102, 0, 'hienthi'),
(2126, 507, 'Xã Ia Hiao', 60329103, 0, 'hienthi'),
(2127, 507, 'Xã Pờ Tó', 60320104, 0, 'hienthi'),
(2128, 507, 'Xã Ia Pa', 60320105, 0, 'hienthi'),
(2129, 507, 'Xã Ia Tul', 60320106, 0, 'hienthi'),
(2130, 507, 'Xã Chư Sê', 60319075, 0, 'hienthi'),
(2131, 507, 'Xã Bờ Ngoong', 60319076, 0, 'hienthi'),
(2132, 507, 'Xã Ia Ko', 60319077, 0, 'hienthi'),
(2133, 507, 'Xã Al Bá', 60319078, 0, 'hienthi'),
(2134, 507, 'Xã Chư Pưh', 60331079, 0, 'hienthi'),
(2135, 507, 'Xã Ia Le', 60331080, 0, 'hienthi'),
(2136, 507, 'Xã Ia Hrú', 60331081, 0, 'hienthi'),
(2137, 507, 'Xã Đak Đoa', 60325111, 0, 'hienthi'),
(2138, 507, 'Xã Kon Gang', 60325112, 0, 'hienthi'),
(2139, 507, 'Xã Ia Băng', 60325113, 0, 'hienthi'),
(2140, 507, 'Xã KDang', 60325114, 0, 'hienthi'),
(2141, 507, 'Xã Đak Sơmei', 60325115, 0, 'hienthi'),
(2142, 507, 'Xã Mang Yang', 60305116, 0, 'hienthi'),
(2143, 507, 'Xã Lơ Pang', 60305117, 0, 'hienthi'),
(2144, 507, 'Xã Kon Chiêng', 60305118, 0, 'hienthi'),
(2145, 507, 'Xã Hra', 60305119, 0, 'hienthi'),
(2146, 507, 'Xã Ayun', 60305120, 0, 'hienthi'),
(2147, 507, 'Xã Đức Cơ', 60315124, 0, 'hienthi'),
(2148, 507, 'Xã Ia Dơk', 60315125, 0, 'hienthi'),
(2149, 507, 'Xã Ia Krêl', 60315126, 0, 'hienthi'),
(2150, 507, 'Xã Ia Pnôn', 60315130, 0, 'hienthi'),
(2151, 507, 'Xã Ia Dom', 60315132, 0, 'hienthi'),
(2152, 507, 'Xã Ia Nan', 60315131, 0, 'hienthi'),
(2153, 507, 'Xã Chư Prông', 60317069, 0, 'hienthi'),
(2154, 507, 'Xã Bàu Cạn', 60317070, 0, 'hienthi'),
(2155, 507, 'Xã Ia Boòng', 60317071, 0, 'hienthi'),
(2156, 507, 'Xã Ia Lâu', 60317072, 0, 'hienthi'),
(2157, 507, 'Xã Ia Pia', 60317073, 0, 'hienthi'),
(2158, 507, 'Xã Ia Tôr', 60317074, 0, 'hienthi'),
(2159, 507, 'Xã Ia Púch', 60317128, 0, 'hienthi'),
(2160, 507, 'Xã Ia Mơ', 60317129, 0, 'hienthi'),
(2161, 507, 'Phường Pleiku', 60301058, 0, 'hienthi'),
(2162, 507, 'Phường Hội Phú', 60301059, 0, 'hienthi'),
(2163, 507, 'Phường Thống Nhất', 60301060, 0, 'hienthi'),
(2164, 507, 'Phường Diên Hồng', 60301061, 0, 'hienthi'),
(2165, 507, 'Phường An Phú', 60301062, 0, 'hienthi'),
(2166, 507, 'Xã Biển Hồ', 60301063, 0, 'hienthi'),
(2167, 507, 'Xã Gào', 60301064, 0, 'hienthi'),
(2168, 507, 'Xã Ia Grai', 60309121, 0, 'hienthi'),
(2169, 507, 'Xã Ia Krái', 60309122, 0, 'hienthi'),
(2170, 507, 'Xã Ia Hrung', 60309123, 0, 'hienthi'),
(2171, 507, 'Xã Ia Chia', 60309133, 0, 'hienthi'),
(2172, 507, 'Xã Ia O', 60309134, 0, 'hienthi'),
(2173, 507, 'Xã Ia Ly', 60307065, 0, 'hienthi'),
(2174, 507, 'Xã Chư Păh', 60307066, 0, 'hienthi'),
(2175, 507, 'Xã Ia Khươl', 60307067, 0, 'hienthi'),
(2176, 507, 'Xã Ia Phí', 60307068, 0, 'hienthi'),
(2177, 511, 'Xã Diên Khánh', 51107023, 0, 'hienthi'),
(2178, 511, 'Xã Diên Lạc', 51107024, 0, 'hienthi'),
(2179, 511, 'Xã Diên Điền', 51107025, 0, 'hienthi'),
(2180, 511, 'Xã Diên Lâm', 51107026, 0, 'hienthi'),
(2181, 511, 'Xã Diên Thọ', 51107027, 0, 'hienthi'),
(2182, 511, 'Xã Suối Hiệp', 51107028, 0, 'hienthi'),
(2183, 511, 'Xã Khánh Vĩnh', 51111037, 0, 'hienthi'),
(2184, 511, 'Xã Nam Khánh Vĩnh', 51111036, 0, 'hienthi'),
(2185, 511, 'Xã Tây Khánh Vĩnh', 51111035, 0, 'hienthi'),
(2186, 511, 'Xã Trung Khánh Vĩnh', 51111034, 0, 'hienthi'),
(2187, 511, 'Xã Bắc Khánh Vĩnh', 51111033, 0, 'hienthi'),
(2188, 511, 'Phường Nha Trang', 51101001, 0, 'hienthi'),
(2189, 511, 'Phường Bắc Nha Trang', 51101002, 0, 'hienthi'),
(2190, 511, 'Phường Tây Nha Trang', 51101003, 0, 'hienthi'),
(2191, 511, 'Phường Nam Nha Trang', 51101004, 0, 'hienthi'),
(2192, 511, 'Xã Cam Lâm', 51117029, 0, 'hienthi'),
(2193, 511, 'Xã Suối Dầu', 51117030, 0, 'hienthi'),
(2194, 511, 'Phường Ninh Hòa', 51105011, 0, 'hienthi'),
(2195, 511, 'Xã Bắc Ninh Hòa', 51105010, 0, 'hienthi'),
(2196, 511, 'Xã Tân Định', 51105012, 0, 'hienthi'),
(2197, 511, 'Phường Đông Ninh Hòa', 51105013, 0, 'hienthi'),
(2198, 511, 'Phường Hòa Thắng', 51105014, 0, 'hienthi'),
(2199, 511, 'Xã Nam Ninh Hòa', 51105015, 0, 'hienthi'),
(2200, 511, 'Xã Tây Ninh Hòa', 51105016, 0, 'hienthi'),
(2201, 511, 'Xã Hòa Trí', 51105017, 0, 'hienthi'),
(2202, 511, 'Xã Vạn Ninh', 51103021, 0, 'hienthi'),
(2203, 511, 'Xã Tu Bông', 51103019, 0, 'hienthi'),
(2204, 511, 'Xã Vạn Thắng', 51103020, 0, 'hienthi'),
(2205, 511, 'Xã Đại Lãnh', 51103018, 0, 'hienthi'),
(2206, 511, 'Xã Vạn Hưng', 51103022, 0, 'hienthi'),
(2207, 511, 'Phường Cam Ranh', 51109006, 0, 'hienthi'),
(2208, 511, 'Phường Bắc Cam Ranh', 51109005, 0, 'hienthi'),
(2209, 511, 'Phường Cam Linh', 51109007, 0, 'hienthi'),
(2210, 511, 'Phường Ba Ngòi', 51109008, 0, 'hienthi'),
(2211, 511, 'Xã Nam Cam Ranh', 51109009, 0, 'hienthi'),
(2212, 511, 'Xã Cam Hiệp', 51113031, 0, 'hienthi'),
(2213, 511, 'Xã Cam An', 51113032, 0, 'hienthi'),
(2214, 511, 'Xã Khánh Sơn', 51113038, 0, 'hienthi'),
(2215, 511, 'Xã Tây Khánh Sơn', 51113039, 0, 'hienthi'),
(2216, 511, 'Xã Đông Khánh Sơn', 51113040, 0, 'hienthi'),
(2217, 511, 'Đặc khu Trường Sa', 51115041, 0, 'hienthi'),
(2218, 511, 'Xã Ninh Phước', 70507047, 0, 'hienthi'),
(2219, 511, 'Xã Phước Hữu', 70507048, 0, 'hienthi'),
(2220, 511, 'Xã Phước Hậu', 70507049, 0, 'hienthi'),
(2221, 511, 'Xã Thuận Nam', 70513050, 0, 'hienthi'),
(2222, 511, 'Xã Cà Ná', 70513051, 0, 'hienthi'),
(2223, 511, 'Xã Phước Hà', 70513052, 0, 'hienthi'),
(2224, 511, 'Xã Phước Dinh', 70513053, 0, 'hienthi'),
(2225, 511, 'Phường Phan Rang', 70501042, 0, 'hienthi'),
(2226, 511, 'Phường Đông Hải', 70501043, 0, 'hienthi'),
(2227, 511, 'Phường Bảo An', 70501045, 0, 'hienthi'),
(2228, 511, 'Phường Đô Vinh', 70501046, 0, 'hienthi'),
(2229, 511, 'Phường Ninh Chử', 70505044, 0, 'hienthi'),
(2230, 511, 'Xã Ninh Hải', 70505054, 0, 'hienthi'),
(2231, 511, 'Xã Xuân Hải', 70505055, 0, 'hienthi'),
(2232, 511, 'Xã Vĩnh Hải', 70505056, 0, 'hienthi'),
(2233, 511, 'Xã Thuận Bắc', 70511057, 0, 'hienthi'),
(2234, 511, 'Xã Công Hải', 70511058, 0, 'hienthi'),
(2235, 511, 'Xã Ninh Sơn', 70503059, 0, 'hienthi'),
(2236, 511, 'Xã Lâm Sơn', 70503060, 0, 'hienthi'),
(2237, 511, 'Xã Anh Dũng', 70503061, 0, 'hienthi'),
(2238, 511, 'Xã Mỹ Sơn', 70503062, 0, 'hienthi'),
(2239, 511, 'Xã Bác Ái Đông', 70509063, 0, 'hienthi'),
(2240, 511, 'Xã Bác Ái', 70509064, 0, 'hienthi'),
(2241, 511, 'Xã Bác Ái Tây', 70509065, 0, 'hienthi'),
(2242, 605, 'Xã Ea Wer', 60511015, 0, 'hienthi'),
(2243, 605, 'Xã Ea Nuôl', 60511016, 0, 'hienthi'),
(2244, 605, 'Xã Buôn Đôn', 60511017, 0, 'hienthi'),
(2245, 605, 'Xã Ea Kiết', 60513018, 0, 'hienthi'),
(2246, 605, 'Xã Ea M\'Droh', 60513019, 0, 'hienthi'),
(2247, 605, 'Xã Quảng Phú', 60513020, 0, 'hienthi'),
(2248, 605, 'Xã Cuôr Đăng', 60513021, 0, 'hienthi'),
(2249, 605, 'Xã Cư M\'gar', 60513022, 0, 'hienthi'),
(2250, 605, 'Xã Ea Tul', 60513023, 0, 'hienthi'),
(2251, 605, 'Xã Ea Súp', 60505010, 0, 'hienthi'),
(2252, 605, 'Xã Ea Rốk', 60505011, 0, 'hienthi'),
(2253, 605, 'Xã Ea Bung', 60505012, 0, 'hienthi'),
(2254, 605, 'Xã Ia Rvê', 60505013, 0, 'hienthi'),
(2255, 605, 'Xã Ia Lốp', 60505014, 0, 'hienthi'),
(2256, 605, 'Phường Buôn Hồ', 60509008, 0, 'hienthi'),
(2257, 605, 'Phường Cư Bao', 60509009, 0, 'hienthi'),
(2258, 605, 'Xã Ea Drông', 60509007, 0, 'hienthi'),
(2259, 605, 'Xã Krông Năng', 60507032, 0, 'hienthi'),
(2260, 605, 'Xã Dliê Ya', 60507033, 0, 'hienthi'),
(2261, 605, 'Xã Tam Giang', 60507034, 0, 'hienthi'),
(2262, 605, 'Xã Phú Xuân', 60507035, 0, 'hienthi'),
(2263, 605, 'Xã Ea Khăl', 60503027, 0, 'hienthi'),
(2264, 605, 'Xã Ea Drăng', 60503028, 0, 'hienthi'),
(2265, 605, 'Xã Ea Wy', 60503029, 0, 'hienthi'),
(2266, 605, 'Xã Ea H\'Leo', 60503030, 0, 'hienthi'),
(2267, 605, 'Xã Ea Hiao', 60503031, 0, 'hienthi'),
(2268, 605, 'Xã Pơng Drang', 60539024, 0, 'hienthi'),
(2269, 605, 'Xã Krông Búk', 60539025, 0, 'hienthi'),
(2270, 605, 'Xã Cư Pơng', 60539026, 0, 'hienthi'),
(2271, 605, 'Xã Liên Sơn Lắk', 60531058, 0, 'hienthi'),
(2272, 605, 'Xã Đắk Liêng', 60531059, 0, 'hienthi'),
(2273, 605, 'Xã Nam Ka', 60531060, 0, 'hienthi'),
(2274, 605, 'Xã Đắk Phơi', 60531061, 0, 'hienthi'),
(2275, 605, 'Xã Krông Nô', 60531062, 0, 'hienthi'),
(2276, 605, 'Xã Hòa Sơn', 60525053, 0, 'hienthi'),
(2277, 605, 'Xã Dang Kang', 60525054, 0, 'hienthi'),
(2278, 605, 'Xã Krông Bông', 60525055, 0, 'hienthi'),
(2279, 605, 'Xã Yang Mao', 60525056, 0, 'hienthi'),
(2280, 605, 'Xã Cư Pui', 60525057, 0, 'hienthi'),
(2281, 605, 'Phường Buôn Ma Thuột', 60501002, 0, 'hienthi'),
(2282, 605, 'Phường Tân An', 60501003, 0, 'hienthi'),
(2283, 605, 'Phường Tân Lập', 60501004, 0, 'hienthi'),
(2284, 605, 'Phường Thành Nhất', 60501005, 0, 'hienthi'),
(2285, 605, 'Phường Ea Kao', 60501006, 0, 'hienthi'),
(2286, 605, 'Xã Hòa Phú', 60501001, 0, 'hienthi'),
(2287, 605, 'Xã Ea Na', 60523068, 0, 'hienthi'),
(2288, 605, 'Xã Dur Kmăl', 60523067, 0, 'hienthi'),
(2289, 605, 'Xã Krông Ana', 60523066, 0, 'hienthi'),
(2290, 605, 'Xã Ea Ning', 60537063, 0, 'hienthi'),
(2291, 605, 'Xã Dray Bhăng', 60537064, 0, 'hienthi'),
(2292, 605, 'Xã Ea Ktur', 60537065, 0, 'hienthi'),
(2293, 605, 'Xã Ea Kar', 60515042, 0, 'hienthi'),
(2294, 605, 'Xã Ea Ô', 60515043, 0, 'hienthi'),
(2295, 605, 'Xã Ea Knốp', 60515044, 0, 'hienthi'),
(2296, 605, 'Xã Cư Yang', 60515045, 0, 'hienthi'),
(2297, 605, 'Xã Ea Păl', 60515046, 0, 'hienthi'),
(2298, 605, 'Xã Krông Pắc', 60519036, 0, 'hienthi'),
(2299, 605, 'Xã Ea Knuếc', 60519037, 0, 'hienthi'),
(2300, 605, 'Xã Tân Tiến', 60519038, 0, 'hienthi'),
(2301, 605, 'Xã Ea Phê', 60519039, 0, 'hienthi'),
(2302, 605, 'Xã Ea Kly', 60519040, 0, 'hienthi'),
(2303, 605, 'Xã Vụ Bổn', 60519041, 0, 'hienthi'),
(2304, 605, 'Xã M\'Drắk', 60517047, 0, 'hienthi'),
(2305, 605, 'Xã Ea Riêng', 60517048, 0, 'hienthi'),
(2306, 605, 'Xã Cư M\'ta', 60517049, 0, 'hienthi'),
(2307, 605, 'Xã Krông Á', 60517050, 0, 'hienthi'),
(2308, 605, 'Xã Cư Prao', 60517051, 0, 'hienthi'),
(2309, 605, 'Xã Ea Trang', 60517052, 0, 'hienthi'),
(2310, 605, 'Xã Tây Hòa', 50912087, 0, 'hienthi'),
(2311, 605, 'Xã Hòa Thịnh', 50912088, 0, 'hienthi'),
(2312, 605, 'Xã Hòa Mỹ', 50912089, 0, 'hienthi'),
(2313, 605, 'Xã Sơn Thành', 50912090, 0, 'hienthi'),
(2314, 605, 'Xã Ea Ly', 50913095, 0, 'hienthi'),
(2315, 605, 'Xã Ea Bá', 50913096, 0, 'hienthi'),
(2316, 605, 'Xã Đức Bình', 50913097, 0, 'hienthi'),
(2317, 605, 'Xã Sông Hinh', 50913098, 0, 'hienthi'),
(2318, 605, 'Xã Sơn Hòa', 50909091, 0, 'hienthi'),
(2319, 605, 'Xã Vân Hòa', 50909092, 0, 'hienthi'),
(2320, 605, 'Xã Tây Sơn', 50909093, 0, 'hienthi'),
(2321, 605, 'Xã Suối Trai', 50909094, 0, 'hienthi'),
(2322, 605, 'Xã Phú Hòa 1', 50915085, 0, 'hienthi'),
(2323, 605, 'Xã Phú Hòa 2', 50915086, 0, 'hienthi'),
(2324, 605, 'Phường Tuy Hòa', 50901069, 0, 'hienthi'),
(2325, 605, 'Phường Phú Yên', 50901070, 0, 'hienthi'),
(2326, 605, 'Phường Bình Kiến', 50901071, 0, 'hienthi'),
(2327, 605, 'Phường Đông Hòa', 50911078, 0, 'hienthi'),
(2328, 605, 'Phường Hòa Hiệp', 50911079, 0, 'hienthi'),
(2329, 605, 'Xã Hòa Xuân', 50911077, 0, 'hienthi'),
(2330, 605, 'Xã Tuy An Đông', 50907081, 0, 'hienthi'),
(2331, 605, 'Xã Tuy An Tây', 50907084, 0, 'hienthi'),
(2332, 605, 'Xã Tuy An Nam', 50907083, 0, 'hienthi'),
(2333, 605, 'Xã Tuy An Bắc', 50907080, 0, 'hienthi'),
(2334, 605, 'Xã Ô Loan', 50907082, 0, 'hienthi'),
(2335, 605, 'Xã Xuân Lãnh', 50903099, 0, 'hienthi'),
(2336, 605, 'Xã Phú Mỡ', 50903100, 0, 'hienthi'),
(2337, 605, 'Xã Xuân Phước', 50903101, 0, 'hienthi'),
(2338, 605, 'Xã Đồng Xuân', 50903102, 0, 'hienthi'),
(2339, 605, 'Phường Xuân Đài', 50905075, 0, 'hienthi'),
(2340, 605, 'Phường Sông Cầu', 50905076, 0, 'hienthi'),
(2341, 605, 'Xã Xuân Thọ', 50905072, 0, 'hienthi'),
(2342, 605, 'Xã Xuân Cảnh', 50905073, 0, 'hienthi'),
(2343, 605, 'Xã Xuân Lộc', 50905074, 0, 'hienthi'),
(2344, 701, 'Phường Tân Mỹ', 70113082, 0, 'hienthi'),
(2345, 701, 'Phường Tân Hưng', 70113083, 0, 'hienthi'),
(2346, 701, 'Phường Tân Thuận', 70113080, 0, 'hienthi'),
(2347, 701, 'Phường Phú Thuận', 70113081, 0, 'hienthi'),
(2348, 701, 'Xã Nhà Bè', 70141162, 0, 'hienthi'),
(2349, 701, 'Xã Hiệp Phước', 70141163, 0, 'hienthi'),
(2350, 701, 'Xã Bình Khánh', 70143148, 0, 'hienthi'),
(2351, 701, 'Xã Cần Giờ', 70143150, 0, 'hienthi'),
(2352, 701, 'Xã An Thới Đông', 70143149, 0, 'hienthi'),
(2353, 701, 'Xã Thạnh An', 70143168, 0, 'hienthi'),
(2354, 701, 'Phường Bình Tiên', 70111077, 0, 'hienthi'),
(2355, 701, 'Phường Bình Tây', 70111076, 0, 'hienthi'),
(2356, 701, 'Phường Bình Phú', 70111078, 0, 'hienthi'),
(2357, 701, 'Phường Phú Lâm', 70111079, 0, 'hienthi'),
(2358, 701, 'Phường Hòa Bình', 70121092, 0, 'hienthi'),
(2359, 701, 'Phường Phú Thọ', 70121093, 0, 'hienthi'),
(2360, 701, 'Phường Bình Thới', 70121091, 0, 'hienthi'),
(2361, 701, 'Phường Minh Phụng', 70121090, 0, 'hienthi'),
(2362, 701, 'Phường Tân Định', 70101064, 0, 'hienthi'),
(2363, 701, 'Phường Bến Thành', 70101065, 0, 'hienthi'),
(2364, 701, 'Phường Sài Gòn', 70101063, 0, 'hienthi'),
(2365, 701, 'Phường Cầu Ông Lãnh', 70101066, 0, 'hienthi'),
(2366, 701, 'Phường Vĩnh Hội', 70107072, 0, 'hienthi'),
(2367, 701, 'Phường Khánh Hội', 70107071, 0, 'hienthi'),
(2368, 701, 'Phường Xóm Chiếu', 70107070, 0, 'hienthi'),
(2369, 701, 'Phường Bàn Cờ', 70105067, 0, 'hienthi'),
(2370, 701, 'Phường Xuân Hòa', 70105068, 0, 'hienthi'),
(2371, 701, 'Phường Nhiêu Lộc', 70105069, 0, 'hienthi'),
(2372, 701, 'Phường Vườn Lài', 70119088, 0, 'hienthi'),
(2373, 701, 'Phường Diên Hồng', 70119087, 0, 'hienthi'),
(2374, 701, 'Phường Hòa Hưng', 70119089, 0, 'hienthi'),
(2375, 701, 'Phường Chợ Quán', 70109073, 0, 'hienthi'),
(2376, 701, 'Phường An Đông', 70109074, 0, 'hienthi'),
(2377, 701, 'Phường Chợ Lớn', 70109075, 0, 'hienthi'),
(2378, 701, 'Phường Chánh Hưng', 70115084, 0, 'hienthi'),
(2379, 701, 'Phường Bình Đông', 70115086, 0, 'hienthi'),
(2380, 701, 'Phường Phú Định', 70115085, 0, 'hienthi'),
(2381, 701, 'Xã Vĩnh Lộc', 70139141, 0, 'hienthi'),
(2382, 701, 'Xã Tân Vĩnh Lộc', 70139142, 0, 'hienthi'),
(2383, 701, 'Xã Bình Lợi', 70139143, 0, 'hienthi'),
(2384, 701, 'Xã Tân Nhựt', 70139144, 0, 'hienthi'),
(2385, 701, 'Xã Bình Chánh', 70139145, 0, 'hienthi'),
(2386, 701, 'Xã Hưng Long', 70139146, 0, 'hienthi'),
(2387, 701, 'Xã Bình Hưng', 70139147, 0, 'hienthi'),
(2388, 701, 'Phường Bình Tân', 70134101, 0, 'hienthi'),
(2389, 701, 'Phường Bình Hưng Hòa', 70134103, 0, 'hienthi'),
(2390, 701, 'Phường Bình Trị Đông', 70134102, 0, 'hienthi'),
(2391, 701, 'Phường An Lạc', 70134099, 0, 'hienthi'),
(2392, 701, 'Phường Tân Tạo', 70134100, 0, 'hienthi'),
(2393, 701, 'Phường Tây Thạnh', 70128124, 0, 'hienthi'),
(2394, 701, 'Phường Tân Sơn Nhì', 70128125, 0, 'hienthi'),
(2395, 701, 'Phường Phú Thọ Hòa', 70128126, 0, 'hienthi'),
(2396, 701, 'Phường Phú Thạnh', 70128128, 0, 'hienthi'),
(2397, 701, 'Phường Tân Phú', 70128127, 0, 'hienthi'),
(2398, 701, 'Phường Tân Sơn Hòa', 70127118, 0, 'hienthi'),
(2399, 701, 'Phường Tân Sơn Nhất', 70127119, 0, 'hienthi'),
(2400, 701, 'Phường Tân Hòa', 70127120, 0, 'hienthi'),
(2401, 701, 'Phường Bảy Hiền', 70127121, 0, 'hienthi'),
(2402, 701, 'Phường Tân Bình', 70127122, 0, 'hienthi'),
(2403, 701, 'Phường Tân Sơn', 70127123, 0, 'hienthi'),
(2404, 701, 'Phường Đức Nhuận', 70131115, 0, 'hienthi'),
(2405, 701, 'Phường Cầu Kiệu', 70131116, 0, 'hienthi'),
(2406, 701, 'Phường Phú Nhuận', 70131117, 0, 'hienthi'),
(2407, 701, 'Phường Hạnh Thông', 70125109, 0, 'hienthi'),
(2408, 701, 'Phường An Nhơn', 70125110, 0, 'hienthi'),
(2409, 701, 'Phường Gò Vấp', 70125111, 0, 'hienthi'),
(2410, 701, 'Phường Thông Tây Hội', 70125113, 0, 'hienthi'),
(2411, 701, 'Phường An Hội Tây', 70125114, 0, 'hienthi'),
(2412, 701, 'Phường An Hội Đông', 70125112, 0, 'hienthi'),
(2413, 701, 'Phường Hiệp Bình', 70145129, 0, 'hienthi'),
(2414, 701, 'Phường Tam Bình', 70145131, 0, 'hienthi'),
(2415, 701, 'Phường Thủ Đức', 70145130, 0, 'hienthi'),
(2416, 701, 'Phường Linh Xuân', 70145132, 0, 'hienthi'),
(2417, 701, 'Phường Long Bình', 70145134, 0, 'hienthi'),
(2418, 701, 'Phường Tăng Nhơn Phú', 70145133, 0, 'hienthi'),
(2419, 701, 'Phường Phước Long', 70145139, 0, 'hienthi'),
(2420, 701, 'Phường Long Phước', 70145135, 0, 'hienthi'),
(2421, 701, 'Phường Long Trường', 70145136, 0, 'hienthi'),
(2422, 701, 'Phường An Khánh', 70145140, 0, 'hienthi'),
(2423, 701, 'Phường Bình Trưng', 70145138, 0, 'hienthi'),
(2424, 701, 'Phường Cát Lái', 70145137, 0, 'hienthi'),
(2425, 701, 'Phường Gia Định', 70129104, 0, 'hienthi'),
(2426, 701, 'Phường Bình Thạnh', 70129105, 0, 'hienthi'),
(2427, 701, 'Phường Bình Lợi Trung', 70129106, 0, 'hienthi'),
(2428, 701, 'Phường Thạnh Mỹ Tây', 70129107, 0, 'hienthi'),
(2429, 701, 'Phường Bình Quới', 70129108, 0, 'hienthi'),
(2430, 701, 'Xã An Nhơn Tây', 70135154, 0, 'hienthi'),
(2431, 701, 'Xã Thái Mỹ', 70135153, 0, 'hienthi'),
(2432, 701, 'Xã Nhuận Đức', 70135155, 0, 'hienthi'),
(2433, 701, 'Xã Tân An Hội', 70135152, 0, 'hienthi'),
(2434, 701, 'Xã Củ Chi', 70135151, 0, 'hienthi'),
(2435, 701, 'Xã Phú Hòa Đông', 70135156, 0, 'hienthi'),
(2436, 701, 'Xã Bình Mỹ', 70135157, 0, 'hienthi'),
(2437, 701, 'Phường Đông Hưng Thuận', 70123094, 0, 'hienthi'),
(2438, 701, 'Phường Trung Mỹ Tây', 70123095, 0, 'hienthi'),
(2439, 701, 'Phường Tân Thới Hiệp', 70123096, 0, 'hienthi'),
(2440, 701, 'Phường Thới An', 70123097, 0, 'hienthi'),
(2441, 701, 'Phường An Phú Đông', 70123098, 0, 'hienthi'),
(2442, 701, 'Xã Hóc Môn', 70137159, 0, 'hienthi'),
(2443, 701, 'Xã Bà Điểm', 70137161, 0, 'hienthi'),
(2444, 701, 'Xã Xuân Thới Sơn', 70137160, 0, 'hienthi'),
(2445, 701, 'Xã Đông Thạnh', 70137158, 0, 'hienthi'),
(2446, 701, 'Phường Bình Dương', 71101036, 0, 'hienthi'),
(2447, 701, 'Phường Chánh Hiệp', 71101037, 0, 'hienthi'),
(2448, 701, 'Phường Thủ Dầu Một', 71101038, 0, 'hienthi'),
(2449, 701, 'Phường Phú Lợi', 71101039, 0, 'hienthi'),
(2450, 701, 'Phường Đông Hòa', 71109028, 0, 'hienthi'),
(2451, 701, 'Phường Dĩ An', 71109029, 0, 'hienthi'),
(2452, 701, 'Phường Tân Đông Hiệp', 71109030, 0, 'hienthi'),
(2453, 701, 'Phường Thuận An', 71107031, 0, 'hienthi'),
(2454, 701, 'Phường Thuận Giao', 71107032, 0, 'hienthi'),
(2455, 701, 'Phường Bình Hòa', 71107033, 0, 'hienthi'),
(2456, 701, 'Phường Lái Thiêu', 71107034, 0, 'hienthi'),
(2457, 701, 'Phường An Phú', 71107035, 0, 'hienthi'),
(2458, 701, 'Phường Vĩnh Tân', 71105040, 0, 'hienthi'),
(2459, 701, 'Phường Bình Cơ', 71105041, 0, 'hienthi'),
(2460, 701, 'Phường Tân Uyên', 71105042, 0, 'hienthi'),
(2461, 701, 'Phường Tân Hiệp', 71105043, 0, 'hienthi'),
(2462, 701, 'Phường Tân Khánh', 71105044, 0, 'hienthi'),
(2463, 701, 'Xã Bắc Tân Uyên', 71117051, 0, 'hienthi'),
(2464, 701, 'Xã Thường Tân', 71117052, 0, 'hienthi'),
(2465, 701, 'Xã An Long', 71111053, 0, 'hienthi'),
(2466, 701, 'Xã Phước Thành', 71111054, 0, 'hienthi'),
(2467, 701, 'Xã Phước Hòa', 71111055, 0, 'hienthi'),
(2468, 701, 'Xã Phú Giáo', 71111056, 0, 'hienthi'),
(2469, 701, 'Phường Thới Hòa', 71103167, 0, 'hienthi'),
(2470, 701, 'Phường Phú An', 71103046, 0, 'hienthi'),
(2471, 701, 'Phường Tây Nam', 71103047, 0, 'hienthi'),
(2472, 701, 'Phường Long Nguyên', 71103048, 0, 'hienthi'),
(2473, 701, 'Phường Bến Cát', 71103049, 0, 'hienthi'),
(2474, 701, 'Phường Chánh Phú Hòa', 71103050, 0, 'hienthi'),
(2475, 701, 'Phường Hòa Lợi', 71103045, 0, 'hienthi'),
(2476, 701, 'Xã Trừ Văn Thố', 71115057, 0, 'hienthi'),
(2477, 701, 'Xã Bàu Bàng', 71115058, 0, 'hienthi'),
(2478, 701, 'Xã Minh Thạnh', 71113059, 0, 'hienthi'),
(2479, 701, 'Xã Long Hòa', 71113060, 0, 'hienthi'),
(2480, 701, 'Xã Dầu Tiếng', 71113061, 0, 'hienthi'),
(2481, 701, 'Xã Thanh An', 71113062, 0, 'hienthi'),
(2482, 701, 'Phường Bà Rịa', 71703005, 0, 'hienthi'),
(2483, 701, 'Phường Long Hương', 71703006, 0, 'hienthi'),
(2484, 701, 'Phường Tam Long', 71703008, 0, 'hienthi'),
(2485, 701, 'Xã Đất Đỏ', 71712025, 0, 'hienthi'),
(2486, 701, 'Xã Long Hải', 71712024, 0, 'hienthi'),
(2487, 701, 'Xã Long Điền', 71712026, 0, 'hienthi'),
(2488, 701, 'Xã Phước Hải', 71712023, 0, 'hienthi'),
(2489, 701, 'Phường Phú Mỹ', 71709007, 0, 'hienthi'),
(2490, 701, 'Phường Tân Thành', 71709009, 0, 'hienthi'),
(2491, 701, 'Phường Tân Phước', 71709010, 0, 'hienthi'),
(2492, 701, 'Phường Tân Hải', 71709011, 0, 'hienthi'),
(2493, 701, 'Xã Châu Pha', 71709012, 0, 'hienthi'),
(2494, 701, 'Xã Hòa Hiệp', 71707165, 0, 'hienthi'),
(2495, 701, 'Xã Bình Châu', 71707166, 0, 'hienthi'),
(2496, 701, 'Xã Hồ Tràm', 71707019, 0, 'hienthi'),
(2497, 701, 'Xã Xuyên Mộc', 71707020, 0, 'hienthi'),
(2498, 701, 'Xã Hòa Hội', 71707021, 0, 'hienthi'),
(2499, 701, 'Xã Bàu Lâm', 71707022, 0, 'hienthi'),
(2500, 701, 'Xã Ngãi Giao', 71705013, 0, 'hienthi'),
(2501, 701, 'Xã Bình Giã', 71705014, 0, 'hienthi'),
(2502, 701, 'Xã Kim Long', 71705015, 0, 'hienthi'),
(2503, 701, 'Xã Châu Đức', 71705016, 0, 'hienthi'),
(2504, 701, 'Xã Xuân Sơn', 71705017, 0, 'hienthi'),
(2505, 701, 'Xã Nghĩa Thành', 71705018, 0, 'hienthi'),
(2506, 701, 'Phường Vũng Tàu', 71701001, 0, 'hienthi'),
(2507, 701, 'Phường Tam Thắng', 71701002, 0, 'hienthi'),
(2508, 701, 'Phường Rạch Dừa', 71701003, 0, 'hienthi'),
(2509, 701, 'Phường Phước Thắng', 71701004, 0, 'hienthi'),
(2510, 701, 'Xã Long Sơn', 71701164, 0, 'hienthi'),
(2511, 701, 'Đặc khu Côn Đảo', 71713027, 0, 'hienthi'),
(2512, 703, 'Phường 1 Bảo Lộc', 70303006, 0, 'hienthi'),
(2513, 703, 'Phường 2 Bảo Lộc', 70303007, 0, 'hienthi'),
(2514, 703, 'Phường 3 Bảo Lộc', 70303008, 0, 'hienthi'),
(2515, 703, 'Phường B\'Lao', 70303009, 0, 'hienthi'),
(2516, 703, 'Xã Bảo Lâm 1', 70313037, 0, 'hienthi'),
(2517, 703, 'Xã Bảo Lâm 2', 70313038, 0, 'hienthi'),
(2518, 703, 'Xã Bảo Lâm 3', 70313039, 0, 'hienthi'),
(2519, 703, 'Xã Bảo Lâm 4', 70313040, 0, 'hienthi'),
(2520, 703, 'Xã Bảo Lâm 5', 70313041, 0, 'hienthi'),
(2521, 703, 'Xã Di Linh', 70315030, 0, 'hienthi'),
(2522, 703, 'Xã Hòa Ninh', 70315031, 0, 'hienthi'),
(2523, 703, 'Xã Hòa Bắc', 70315032, 0, 'hienthi'),
(2524, 703, 'Xã Đinh Trang Thượng', 70315033, 0, 'hienthi'),
(2525, 703, 'Xã Bảo Thuận', 70315034, 0, 'hienthi'),
(2526, 703, 'Xã Sơn Điền', 70315035, 0, 'hienthi'),
(2527, 703, 'Xã Gia Hiệp', 70315036, 0, 'hienthi'),
(2528, 703, 'Xã Đạ Huoai', 70317042, 0, 'hienthi'),
(2529, 703, 'Xã Đạ Huoai 2', 70317043, 0, 'hienthi'),
(2530, 703, 'Xã Đạ Huoai 3', 70317044, 0, 'hienthi'),
(2531, 703, 'Xã Đạ Tẻh', 70317045, 0, 'hienthi'),
(2532, 703, 'Xã Đạ Tẻh 2', 70317046, 0, 'hienthi'),
(2533, 703, 'Xã Đạ Tẻh 3', 70317047, 0, 'hienthi'),
(2534, 703, 'Xã Cát Tiên', 70317048, 0, 'hienthi'),
(2535, 703, 'Xã Cát Tiên 2', 70317049, 0, 'hienthi'),
(2536, 703, 'Xã Cát Tiên 3', 70317050, 0, 'hienthi'),
(2537, 703, 'Phường Xuân Hương - Đà Lạt', 70301001, 0, 'hienthi'),
(2538, 703, 'Phường Cam Ly - Đà Lạt', 70301002, 0, 'hienthi'),
(2539, 703, 'Phường Lâm Viên - Đà Lạt', 70301003, 0, 'hienthi'),
(2540, 703, 'Phường Xuân Trường - Đà Lạt', 70301004, 0, 'hienthi'),
(2541, 703, 'Phường Lang Biang - Đà Lạt', 70301005, 0, 'hienthi'),
(2542, 703, 'Xã Lạc Dương', 70305010, 0, 'hienthi'),
(2543, 703, 'Xã Hiệp Thạnh', 70309015, 0, 'hienthi'),
(2544, 703, 'Xã Đức Trọng', 70309016, 0, 'hienthi'),
(2545, 703, 'Xã Tân Hội', 70309017, 0, 'hienthi'),
(2546, 703, 'Xã Ninh Gia', 70309121, 0, 'hienthi'),
(2547, 703, 'Xã Tà Hine', 70309018, 0, 'hienthi'),
(2548, 703, 'Xã Tà Năng', 70309019, 0, 'hienthi'),
(2549, 703, 'Xã Đơn Dương', 70307011, 0, 'hienthi'),
(2550, 703, 'Xã Ka Đô', 70307012, 0, 'hienthi'),
(2551, 703, 'Xã Quảng Lập', 70307013, 0, 'hienthi'),
(2552, 703, 'Xã D\'Ran', 70307014, 0, 'hienthi'),
(2553, 703, 'Xã Đinh Văn Lâm Hà', 70311020, 0, 'hienthi'),
(2554, 703, 'Xã Phú Sơn Lâm Hà', 70311021, 0, 'hienthi'),
(2555, 703, 'Xã Nam Hà Lâm Hà', 70311022, 0, 'hienthi'),
(2556, 703, 'Xã Nam Ban Lâm Hà', 70311023, 0, 'hienthi'),
(2557, 703, 'Xã Tân Hà Lâm Hà', 70311024, 0, 'hienthi'),
(2558, 703, 'Xã Phúc Thọ Lâm Hà', 70311025, 0, 'hienthi'),
(2559, 703, 'Xã Đam Rông 1', 70323026, 0, 'hienthi'),
(2560, 703, 'Xã Đam Rông 2', 70323027, 0, 'hienthi'),
(2561, 703, 'Xã Đam Rông 3', 70323028, 0, 'hienthi'),
(2562, 703, 'Xã Đam Rông 4', 70323029, 0, 'hienthi'),
(2563, 703, 'Xã Cư Jút', 60603101, 0, 'hienthi'),
(2564, 703, 'Xã Đắk Wil', 60603099, 0, 'hienthi'),
(2565, 703, 'Xã Nam Dong', 60603100, 0, 'hienthi'),
(2566, 703, 'Xã Krông Nô', 60605107, 0, 'hienthi'),
(2567, 703, 'Xã Nam Đà', 60605106, 0, 'hienthi'),
(2568, 703, 'Xã Nâm Nung', 60605108, 0, 'hienthi'),
(2569, 703, 'Xã Quảng Phú', 60605109, 0, 'hienthi'),
(2570, 703, 'Xã Đức Lập', 60607103, 0, 'hienthi'),
(2571, 703, 'Xã Đắk Mil', 60607104, 0, 'hienthi'),
(2572, 703, 'Xã Thuận An', 60607102, 0, 'hienthi'),
(2573, 703, 'Xã Đắk Sắk', 60607105, 0, 'hienthi'),
(2574, 703, 'Xã Đức An', 60609111, 0, 'hienthi'),
(2575, 703, 'Xã Đắk Song', 60609110, 0, 'hienthi'),
(2576, 703, 'Xã Thuận Hạnh', 60609112, 0, 'hienthi'),
(2577, 703, 'Xã Trường Xuân', 60609113, 0, 'hienthi'),
(2578, 703, 'Xã Kiến Đức', 60611118, 0, 'hienthi'),
(2579, 703, 'Xã Nhân Cơ', 60611119, 0, 'hienthi'),
(2580, 703, 'Xã Quảng Tín', 60611120, 0, 'hienthi'),
(2581, 703, 'Xã Quảng Trực', 60617124, 0, 'hienthi'),
(2582, 703, 'Xã Tuy Đức', 60617117, 0, 'hienthi'),
(2583, 703, 'Xã Quảng Tân', 60617116, 0, 'hienthi'),
(2584, 703, 'Phường Bắc Gia Nghĩa', 60613096, 0, 'hienthi'),
(2585, 703, 'Phường Nam Gia Nghĩa', 60613097, 0, 'hienthi'),
(2586, 703, 'Phường Đông Gia Nghĩa', 60613098, 0, 'hienthi'),
(2587, 703, 'Xã Quảng Sơn', 60615123, 0, 'hienthi'),
(2588, 703, 'Xã Quảng Hòa', 60615122, 0, 'hienthi'),
(2589, 703, 'Xã Quảng Khê', 60615115, 0, 'hienthi'),
(2590, 703, 'Xã Tà Đùng', 60615114, 0, 'hienthi'),
(2591, 703, 'Phường Hàm Thắng', 71501051, 0, 'hienthi'),
(2592, 703, 'Phường Bình Thuận', 71501052, 0, 'hienthi'),
(2593, 703, 'Phường Mũi Né', 71501053, 0, 'hienthi'),
(2594, 703, 'Phường Phú Thủy', 71501054, 0, 'hienthi'),
(2595, 703, 'Phường Phan Thiết', 71501055, 0, 'hienthi'),
(2596, 703, 'Phường Tiến Thành', 71501056, 0, 'hienthi'),
(2597, 703, 'Xã Tuyên Quang', 71501059, 0, 'hienthi'),
(2598, 703, 'Xã Hàm Thạnh', 71509078, 0, 'hienthi'),
(2599, 703, 'Xã Hàm Kiệm', 71509079, 0, 'hienthi'),
(2600, 703, 'Xã Tân Thành', 71509080, 0, 'hienthi'),
(2601, 703, 'Xã Hàm Thuận Nam', 71509081, 0, 'hienthi'),
(2602, 703, 'Xã Tân Lập', 71509082, 0, 'hienthi'),
(2603, 703, 'Xã Đông Giang', 71507072, 0, 'hienthi'),
(2604, 703, 'Xã La Dạ', 71507073, 0, 'hienthi'),
(2605, 703, 'Xã Hàm Thuận Bắc', 71507074, 0, 'hienthi'),
(2606, 703, 'Xã Hàm Thuận', 71507075, 0, 'hienthi'),
(2607, 703, 'Xã Hồng Sơn', 71507076, 0, 'hienthi'),
(2608, 703, 'Xã Hàm Liêm', 71507077, 0, 'hienthi'),
(2609, 703, 'Đặc khu Phú Quý', 71517095, 0, 'hienthi'),
(2610, 703, 'Xã Bắc Bình', 71505065, 0, 'hienthi'),
(2611, 703, 'Xã Hồng Thái', 71505066, 0, 'hienthi'),
(2612, 703, 'Xã Hải Ninh', 71505067, 0, 'hienthi'),
(2613, 703, 'Xã Phan Sơn', 71505068, 0, 'hienthi'),
(2614, 703, 'Xã Sông Lũy', 71505069, 0, 'hienthi'),
(2615, 703, 'Xã Lương Sơn', 71505070, 0, 'hienthi'),
(2616, 703, 'Xã Hòa Thắng', 71505071, 0, 'hienthi'),
(2617, 703, 'Xã Vĩnh Hảo', 71503061, 0, 'hienthi'),
(2618, 703, 'Xã Liên Hương', 71503062, 0, 'hienthi'),
(2619, 703, 'Xã Tuy Phong', 71503063, 0, 'hienthi'),
(2620, 703, 'Xã Phan Rí Cửa', 71503064, 0, 'hienthi'),
(2621, 703, 'Phường La Gi', 71513057, 0, 'hienthi'),
(2622, 703, 'Phường Phước Hội', 71513058, 0, 'hienthi'),
(2623, 703, 'Xã Tân Hải', 71513060, 0, 'hienthi'),
(2624, 703, 'Xã Tân Minh', 71514083, 0, 'hienthi'),
(2625, 703, 'Xã Hàm Tân', 71514084, 0, 'hienthi'),
(2626, 703, 'Xã Sơn Mỹ', 71514085, 0, 'hienthi'),
(2627, 703, 'Xã Nam Thành', 71515091, 0, 'hienthi'),
(2628, 703, 'Xã Đức Linh', 71515092, 0, 'hienthi'),
(2629, 703, 'Xã Hoài Đức', 71515093, 0, 'hienthi'),
(2630, 703, 'Xã Trà Tân', 71515094, 0, 'hienthi'),
(2631, 703, 'Xã Nghị Đức', 71511087, 0, 'hienthi'),
(2632, 703, 'Xã Bắc Ruộng', 71511086, 0, 'hienthi'),
(2633, 703, 'Xã Đồng Kho', 71511088, 0, 'hienthi'),
(2634, 703, 'Xã Tánh Linh', 71511089, 0, 'hienthi'),
(2635, 703, 'Xã Suối Kiết', 71511090, 0, 'hienthi'),
(2636, 713, 'Xã Xuân Định', 71313034, 0, 'hienthi'),
(2637, 713, 'Xã Xuân Phú', 71313035, 0, 'hienthi'),
(2638, 713, 'Xã Xuân Lộc', 71313036, 0, 'hienthi'),
(2639, 713, 'Xã Xuân Hòa', 71313037, 0, 'hienthi'),
(2640, 713, 'Xã Xuân Thành', 71313038, 0, 'hienthi'),
(2641, 713, 'Xã Xuân Bắc', 71313039, 0, 'hienthi'),
(2642, 713, 'Phường Bình Lộc', 71302024, 0, 'hienthi'),
(2643, 713, 'Phường Bảo Vinh', 71302025, 0, 'hienthi'),
(2644, 713, 'Phường Xuân Lập', 71302026, 0, 'hienthi'),
(2645, 713, 'Phường Long Khánh', 71302027, 0, 'hienthi'),
(2646, 713, 'Phường Hàng Gòn', 71302028, 0, 'hienthi'),
(2647, 713, 'Xã Xuân Quế', 71311029, 0, 'hienthi'),
(2648, 713, 'Xã Xuân Đường', 71311030, 0, 'hienthi'),
(2649, 713, 'Xã Cẩm Mỹ', 71311031, 0, 'hienthi'),
(2650, 713, 'Xã Sông Ray', 71311032, 0, 'hienthi'),
(2651, 713, 'Xã Xuân Đông', 71311033, 0, 'hienthi'),
(2652, 713, 'Phường Biên Hòa', 71301001, 0, 'hienthi'),
(2653, 713, 'Phường Trấn Biên', 71301002, 0, 'hienthi'),
(2654, 713, 'Phường Tam Hiệp', 71301003, 0, 'hienthi'),
(2655, 713, 'Phường Long Bình', 71301004, 0, 'hienthi'),
(2656, 713, 'Phường Trảng Dài', 71301005, 0, 'hienthi'),
(2657, 713, 'Phường Hố Nai', 71301006, 0, 'hienthi'),
(2658, 713, 'Phường Long Hưng', 71301007, 0, 'hienthi'),
(2659, 713, 'Phường Phước Tân', 71301090, 0, 'hienthi'),
(2660, 713, 'Phường Tam Phước', 71301089, 0, 'hienthi'),
(2661, 713, 'Xã Phú Lý', 71307093, 0, 'hienthi'),
(2662, 713, 'Xã Trị An', 71307048, 0, 'hienthi'),
(2663, 713, 'Xã Tân An', 71307049, 0, 'hienthi'),
(2664, 713, 'Phường Tân Triều', 71307050, 0, 'hienthi'),
(2665, 713, 'Xã La Ngà', 71305040, 0, 'hienthi'),
(2666, 713, 'Xã Định Quán', 71305041, 0, 'hienthi'),
(2667, 713, 'Xã Thanh Sơn', 71305091, 0, 'hienthi'),
(2668, 713, 'Xã Phú Vinh', 71305042, 0, 'hienthi'),
(2669, 713, 'Xã Phú Hòa', 71305043, 0, 'hienthi'),
(2670, 713, 'Xã Tà Lài', 71303044, 0, 'hienthi'),
(2671, 713, 'Xã Nam Cát Tiên', 71303045, 0, 'hienthi'),
(2672, 713, 'Xã Tân Phú', 71303046, 0, 'hienthi'),
(2673, 713, 'Xã Phú Lâm', 71303047, 0, 'hienthi'),
(2674, 713, 'Xã Đak Lua', 71303092, 0, 'hienthi'),
(2675, 713, 'Xã Phước Thái', 71315011, 0, 'hienthi'),
(2676, 713, 'Xã Long Phước', 71315012, 0, 'hienthi'),
(2677, 713, 'Xã Bình An', 71315013, 0, 'hienthi'),
(2678, 713, 'Xã Long Thành', 71315014, 0, 'hienthi'),
(2679, 713, 'Xã An Phước', 71315015, 0, 'hienthi'),
(2680, 713, 'Xã Đại Phước', 71317008, 0, 'hienthi'),
(2681, 713, 'Xã Nhơn Trạch', 71317009, 0, 'hienthi'),
(2682, 713, 'Xã Phước An', 71317010, 0, 'hienthi'),
(2683, 713, 'Xã An Viễn', 71308016, 0, 'hienthi'),
(2684, 713, 'Xã Bình Minh', 71308017, 0, 'hienthi'),
(2685, 713, 'Xã Trảng Bom', 71308018, 0, 'hienthi'),
(2686, 713, 'Xã Bàu Hàm', 71308019, 0, 'hienthi'),
(2687, 713, 'Xã Hưng Thịnh', 71308020, 0, 'hienthi'),
(2688, 713, 'Xã Dầu Giây', 71309021, 0, 'hienthi'),
(2689, 713, 'Xã Gia Kiệm', 71309022, 0, 'hienthi'),
(2690, 713, 'Xã Thống Nhất', 71309023, 0, 'hienthi'),
(2691, 713, 'Phường Bình Long', 70709058, 0, 'hienthi'),
(2692, 713, 'Phường An Lộc', 70709059, 0, 'hienthi'),
(2693, 713, 'Xã Tân Quan', 70713054, 0, 'hienthi'),
(2694, 713, 'Xã Tân Hưng', 70713055, 0, 'hienthi'),
(2695, 713, 'Xã Tân Khai', 70713056, 0, 'hienthi'),
(2696, 713, 'Xã Minh Đức', 70713057, 0, 'hienthi'),
(2697, 713, 'Phường Minh Hưng', 70710051, 0, 'hienthi'),
(2698, 713, 'Phường Chơn Thành', 70710052, 0, 'hienthi'),
(2699, 713, 'Xã Nha Bích', 70710053, 0, 'hienthi'),
(2700, 713, 'Phường Phước Bình', 70703071, 0, 'hienthi'),
(2701, 713, 'Phường Phước Long', 70703072, 0, 'hienthi'),
(2702, 713, 'Xã Bù Gia Mập', 70715094, 0, 'hienthi'),
(2703, 713, 'Xã Đăk Ơ', 70715095, 0, 'hienthi'),
(2704, 713, 'Xã Phú Nghĩa', 70715069, 0, 'hienthi'),
(2705, 713, 'Xã Đa Kia', 70715070, 0, 'hienthi'),
(2706, 713, 'Xã Bình Tân', 70716073, 0, 'hienthi'),
(2707, 713, 'Xã Long Hà', 70716074, 0, 'hienthi'),
(2708, 713, 'Xã Phú Riềng', 70716075, 0, 'hienthi'),
(2709, 713, 'Xã Phú Trung', 70716076, 0, 'hienthi'),
(2710, 713, 'Xã Lộc Thành', 70705060, 0, 'hienthi'),
(2711, 713, 'Xã Lộc Ninh', 70705061, 0, 'hienthi'),
(2712, 713, 'Xã Lộc Hưng', 70705062, 0, 'hienthi'),
(2713, 713, 'Xã Lộc Tấn', 70705063, 0, 'hienthi'),
(2714, 713, 'Xã Lộc Thạnh', 70705064, 0, 'hienthi'),
(2715, 713, 'Xã Lộc Quang', 70705065, 0, 'hienthi'),
(2716, 713, 'Xã Tân Tiến', 70706066, 0, 'hienthi'),
(2717, 713, 'Xã Thiện Hưng', 70706067, 0, 'hienthi'),
(2718, 713, 'Xã Hưng Phước', 70706068, 0, 'hienthi'),
(2719, 713, 'Phường Bình Phước', 70711078, 0, 'hienthi'),
(2720, 713, 'Phường Đồng Xoài', 70711077, 0, 'hienthi'),
(2721, 713, 'Xã Thuận Lợi', 70701079, 0, 'hienthi'),
(2722, 713, 'Xã Đồng Tâm', 70701080, 0, 'hienthi'),
(2723, 713, 'Xã Tân Lợi', 70701081, 0, 'hienthi'),
(2724, 713, 'Xã Đồng Phú', 70701082, 0, 'hienthi'),
(2725, 713, 'Xã Phước Sơn', 70707083, 0, 'hienthi'),
(2726, 713, 'Xã Nghĩa Trung', 70707084, 0, 'hienthi'),
(2727, 713, 'Xã Bù Đăng', 70707085, 0, 'hienthi'),
(2728, 713, 'Xã Thọ Sơn', 70707086, 0, 'hienthi'),
(2729, 713, 'Xã Đak Nhau', 70707087, 0, 'hienthi'),
(2730, 713, 'Xã Bom Bo', 70707088, 0, 'hienthi'),
(2731, 801, 'Phường Long An', 80101058, 0, 'hienthi'),
(2732, 801, 'Phường Tân An', 80101059, 0, 'hienthi'),
(2733, 801, 'Phường Khánh Hậu', 80101060, 0, 'hienthi'),
(2734, 801, 'Xã Tầm Vu', 80121056, 0, 'hienthi'),
(2735, 801, 'Xã Thuận Mỹ', 80121054, 0, 'hienthi'),
(2736, 801, 'Xã An Lục Long', 80121055, 0, 'hienthi'),
(2737, 801, 'Xã Vĩnh Công', 80121057, 0, 'hienthi'),
(2738, 801, 'Xã Tân Trụ', 80123052, 0, 'hienthi'),
(2739, 801, 'Xã Vàm Cỏ', 80123051, 0, 'hienthi'),
(2740, 801, 'Xã Nhựt Tảo', 80123053, 0, 'hienthi'),
(2741, 801, 'Xã Bến Lức', 80117038, 0, 'hienthi'),
(2742, 801, 'Xã Thạnh Lợi', 80117035, 0, 'hienthi'),
(2743, 801, 'Xã Bình Đức', 80117036, 0, 'hienthi'),
(2744, 801, 'Xã Lương Hòa', 80117037, 0, 'hienthi'),
(2745, 801, 'Xã Mỹ Yên', 80117039, 0, 'hienthi'),
(2746, 801, 'Xã Thủ Thừa', 80119021, 0, 'hienthi'),
(2747, 801, 'Xã Mỹ An', 80119022, 0, 'hienthi'),
(2748, 801, 'Xã Mỹ Thạnh', 80119023, 0, 'hienthi'),
(2749, 801, 'Xã Tân Long', 80119024, 0, 'hienthi'),
(2750, 801, 'Xã Tân Thạnh', 80109016, 0, 'hienthi'),
(2751, 801, 'Xã Hậu Thạnh', 80109013, 0, 'hienthi'),
(2752, 801, 'Xã Nhơn Hòa Lập', 80109014, 0, 'hienthi'),
(2753, 801, 'Xã Nhơn Ninh', 80109015, 0, 'hienthi'),
(2754, 801, 'Xã Thạnh Hóa', 80111019, 0, 'hienthi'),
(2755, 801, 'Xã Bình Thành', 80111017, 0, 'hienthi'),
(2756, 801, 'Xã Thạnh Phước', 80111018, 0, 'hienthi'),
(2757, 801, 'Xã Tân Tây', 80111020, 0, 'hienthi'),
(2758, 801, 'Xã Mộc Hóa', 80107012, 0, 'hienthi'),
(2759, 801, 'Xã Bình Hòa', 80107011, 0, 'hienthi'),
(2760, 801, 'Phường Kiến Tường', 80129010, 0, 'hienthi'),
(2761, 801, 'Xã Tuyên Thạnh', 80129008, 0, 'hienthi'),
(2762, 801, 'Xã Bình Hiệp', 80129009, 0, 'hienthi'),
(2763, 801, 'Xã Vĩnh Hưng', 80105006, 0, 'hienthi'),
(2764, 801, 'Xã Tuyên Bình', 80105005, 0, 'hienthi'),
(2765, 801, 'Xã Khánh Hưng', 80105007, 0, 'hienthi'),
(2766, 801, 'Xã Tân Hưng', 80103003, 0, 'hienthi'),
(2767, 801, 'Xã Hưng Điền', 80103001, 0, 'hienthi'),
(2768, 801, 'Xã Vĩnh Thạnh', 80103002, 0, 'hienthi'),
(2769, 801, 'Xã Vĩnh Châu', 80103004, 0, 'hienthi'),
(2770, 801, 'Xã Đức Hòa', 80115034, 0, 'hienthi'),
(2771, 801, 'Xã An Ninh', 80115028, 0, 'hienthi'),
(2772, 801, 'Xã Hiệp Hòa', 80115029, 0, 'hienthi'),
(2773, 801, 'Xã Hậu Nghĩa', 80115030, 0, 'hienthi'),
(2774, 801, 'Xã Hòa Khánh', 80115031, 0, 'hienthi'),
(2775, 801, 'Xã Đức Lập', 80115032, 0, 'hienthi'),
(2776, 801, 'Xã Mỹ Hạnh', 80115033, 0, 'hienthi'),
(2777, 801, 'Xã Đức Huệ', 80113027, 0, 'hienthi'),
(2778, 801, 'Xã Mỹ Quý', 80113025, 0, 'hienthi'),
(2779, 801, 'Xã Đông Thành', 80113026, 0, 'hienthi'),
(2780, 801, 'Xã Cần Giuộc', 80127048, 0, 'hienthi'),
(2781, 801, 'Xã Phước Lý', 80127046, 0, 'hienthi'),
(2782, 801, 'Xã Mỹ Lộc', 80127047, 0, 'hienthi'),
(2783, 801, 'Xã Phước Vĩnh Tây', 80127049, 0, 'hienthi'),
(2784, 801, 'Xã Tân Tập', 80127050, 0, 'hienthi'),
(2785, 801, 'Xã Cần Đước', 80125044, 0, 'hienthi'),
(2786, 801, 'Xã Long Cang', 80125040, 0, 'hienthi'),
(2787, 801, 'Xã Rạch Kiến', 80125041, 0, 'hienthi'),
(2788, 801, 'Xã Mỹ Lệ', 80125042, 0, 'hienthi'),
(2789, 801, 'Xã Tân Lân', 80125043, 0, 'hienthi'),
(2790, 801, 'Xã Long Hựu', 80125045, 0, 'hienthi'),
(2791, 801, 'Phường Long Hoa', 70911064, 0, 'hienthi'),
(2792, 801, 'Phường Hòa Thành', 70911065, 0, 'hienthi'),
(2793, 801, 'Phường Thanh Điền', 70911066, 0, 'hienthi'),
(2794, 801, 'Phường Ninh Thạnh', 70911063, 0, 'hienthi'),
(2795, 801, 'Xã Dương Minh Châu', 70907078, 0, 'hienthi'),
(2796, 801, 'Xã Cầu Khởi', 70907077, 0, 'hienthi'),
(2797, 801, 'Xã Lộc Ninh', 70907076, 0, 'hienthi'),
(2798, 801, 'Xã Truông Mít', 70907075, 0, 'hienthi'),
(2799, 801, 'Phường Tân Ninh', 70901061, 0, 'hienthi'),
(2800, 801, 'Phường Bình Minh', 70901062, 0, 'hienthi'),
(2801, 801, 'Xã Châu Thành', 70909092, 0, 'hienthi'),
(2802, 801, 'Xã Hảo Đước', 70909093, 0, 'hienthi'),
(2803, 801, 'Xã Ninh Điền', 70909091, 0, 'hienthi'),
(2804, 801, 'Xã Hòa Hội', 70909090, 0, 'hienthi'),
(2805, 801, 'Xã Phước Vinh', 70909089, 0, 'hienthi'),
(2806, 801, 'Phường Gò Dầu', 70915069, 0, 'hienthi'),
(2807, 801, 'Xã Thạnh Đức', 70915073, 0, 'hienthi'),
(2808, 801, 'Xã Phước Thạnh', 70915074, 0, 'hienthi'),
(2809, 801, 'Phường Trảng Bàng', 70917067, 0, 'hienthi'),
(2810, 801, 'Phường An Tịnh', 70917068, 0, 'hienthi'),
(2811, 801, 'Phường Gia Lộc', 70917070, 0, 'hienthi'),
(2812, 801, 'Xã Hưng Thuận', 70917071, 0, 'hienthi'),
(2813, 801, 'Xã Phước Chỉ', 70917072, 0, 'hienthi'),
(2814, 801, 'Xã Bến Cầu', 70913096, 0, 'hienthi'),
(2815, 801, 'Xã Long Thuận', 70913095, 0, 'hienthi'),
(2816, 801, 'Xã Long Chữ', 70913094, 0, 'hienthi'),
(2817, 801, 'Xã Tân Biên', 70903086, 0, 'hienthi'),
(2818, 801, 'Xã Tân Lập', 70903085, 0, 'hienthi'),
(2819, 801, 'Xã Thạnh Bình', 70903087, 0, 'hienthi'),
(2820, 801, 'Xã Trà Vong', 70903088, 0, 'hienthi'),
(2821, 801, 'Xã Tân Châu', 70905080, 0, 'hienthi'),
(2822, 801, 'Xã Tân Đông', 70905079, 0, 'hienthi'),
(2823, 801, 'Xã Tân Phú', 70905081, 0, 'hienthi'),
(2824, 801, 'Xã Tân Hội', 70905082, 0, 'hienthi'),
(2825, 801, 'Xã Tân Thành', 70905083, 0, 'hienthi'),
(2826, 801, 'Xã Tân Hòa', 70905084, 0, 'hienthi'),
(2827, 807, 'Phường Mỹ Phước Tây', 80721010, 0, 'hienthi'),
(2828, 807, 'Phường Thanh Hòa', 80721011, 0, 'hienthi'),
(2829, 807, 'Phường Cai Lậy', 80721012, 0, 'hienthi'),
(2830, 807, 'Phường Nhị Quý', 80721013, 0, 'hienthi'),
(2831, 807, 'Xã Tân Phú', 80721014, 0, 'hienthi'),
(2832, 807, 'Xã Bình Phú', 80709023, 0, 'hienthi'),
(2833, 807, 'Xã Hiệp Đức', 80709024, 0, 'hienthi'),
(2834, 807, 'Xã Ngũ Hiệp', 80709025, 0, 'hienthi'),
(2835, 807, 'Xã Long Tiên', 80709026, 0, 'hienthi'),
(2836, 807, 'Xã Mỹ Thành', 80709027, 0, 'hienthi'),
(2837, 807, 'Xã Thạnh Phú', 80709028, 0, 'hienthi'),
(2838, 807, 'Xã Tân Phước 1', 80705029, 0, 'hienthi'),
(2839, 807, 'Xã Tân Phước 2', 80705030, 0, 'hienthi'),
(2840, 807, 'Xã Tân Phước 3', 80705031, 0, 'hienthi'),
(2841, 807, 'Xã Hưng Thạnh', 80705032, 0, 'hienthi'),
(2842, 807, 'Xã Thanh Hưng', 80713015, 0, 'hienthi'),
(2843, 807, 'Xã An Hữu', 80713016, 0, 'hienthi'),
(2844, 807, 'Xã Mỹ Lợi', 80713017, 0, 'hienthi'),
(2845, 807, 'Xã Mỹ Đức Tây', 80713018, 0, 'hienthi'),
(2846, 807, 'Xã Mỹ Thiện', 80713019, 0, 'hienthi'),
(2847, 807, 'Xã Hậu Mỹ', 80713020, 0, 'hienthi'),
(2848, 807, 'Xã Hội Cư', 80713021, 0, 'hienthi'),
(2849, 807, 'Xã Cái Bè', 80713022, 0, 'hienthi'),
(2850, 807, 'Xã Mỹ Tịnh An', 80711040, 0, 'hienthi'),
(2851, 807, 'Xã Lương Hòa Lạc', 80711041, 0, 'hienthi'),
(2852, 807, 'Xã Tân Thuận Bình', 80711042, 0, 'hienthi'),
(2853, 807, 'Xã Chợ Gạo', 80711043, 0, 'hienthi'),
(2854, 807, 'Xã An Thạnh Thủy', 80711044, 0, 'hienthi'),
(2855, 807, 'Xã Bình Ninh', 80711045, 0, 'hienthi'),
(2856, 807, 'Xã Tân Hương', 80707033, 0, 'hienthi'),
(2857, 807, 'Xã Châu Thành', 80707034, 0, 'hienthi'),
(2858, 807, 'Xã Long Hưng', 80707035, 0, 'hienthi'),
(2859, 807, 'Xã Long Định', 80707036, 0, 'hienthi'),
(2860, 807, 'Xã Vĩnh Kim', 80707037, 0, 'hienthi'),
(2861, 807, 'Xã Kim Sơn', 80707038, 0, 'hienthi'),
(2862, 807, 'Xã Bình Trưng', 80707039, 0, 'hienthi'),
(2863, 807, 'Xã Vĩnh Bình', 80715046, 0, 'hienthi'),
(2864, 807, 'Xã Đồng Sơn', 80715047, 0, 'hienthi'),
(2865, 807, 'Xã Phú Thành', 80715048, 0, 'hienthi'),
(2866, 807, 'Xã Long Bình', 80715049, 0, 'hienthi'),
(2867, 807, 'Xã Vĩnh Hựu', 80715050, 0, 'hienthi'),
(2868, 807, 'Phường Mỹ Tho', 80701001, 0, 'hienthi'),
(2869, 807, 'Phường Đạo Thạnh', 80701002, 0, 'hienthi'),
(2870, 807, 'Phường Mỹ Phong', 80701003, 0, 'hienthi'),
(2871, 807, 'Phường Thới Sơn', 80701004, 0, 'hienthi'),
(2872, 807, 'Phường Trung An', 80701005, 0, 'hienthi'),
(2873, 807, 'Phường Gò Công', 80703006, 0, 'hienthi'),
(2874, 807, 'Phường Long Thuận', 80703007, 0, 'hienthi'),
(2875, 807, 'Phường Sơn Qui', 80703008, 0, 'hienthi'),
(2876, 807, 'Phường Bình Xuân', 80703009, 0, 'hienthi'),
(2877, 807, 'Xã Gò Công Đông', 80717051, 0, 'hienthi'),
(2878, 807, 'Xã Tân Điền', 80717052, 0, 'hienthi'),
(2879, 807, 'Xã Tân Đông', 80717054, 0, 'hienthi'),
(2880, 807, 'Xã Tân Hòa', 80717053, 0, 'hienthi'),
(2881, 807, 'Xã Gia Thuận', 80717055, 0, 'hienthi'),
(2882, 807, 'Xã Tân Phú Đông', 80719057, 0, 'hienthi'),
(2883, 807, 'Xã Tân Thới', 80719056, 0, 'hienthi'),
(2884, 807, 'Phường Cao Lãnh', 80301089, 0, 'hienthi'),
(2885, 807, 'Phường Mỹ Trà', 80301091, 0, 'hienthi'),
(2886, 807, 'Phường Mỹ Ngãi', 80301090, 0, 'hienthi'),
(2887, 807, 'Xã Thanh Bình', 80311074, 0, 'hienthi'),
(2888, 807, 'Xã Tân Thạnh', 80311075, 0, 'hienthi'),
(2889, 807, 'Xã Bình Thành', 80311076, 0, 'hienthi'),
(2890, 807, 'Xã Tân Long', 80311077, 0, 'hienthi'),
(2891, 807, 'Xã An Long', 80311073, 0, 'hienthi'),
(2892, 807, 'Phường Sa Đéc', 80303098, 0, 'hienthi'),
(2893, 807, 'Xã Tân Dương', 80303099, 0, 'hienthi'),
(2894, 807, 'Xã Phú Hựu', 80321100, 0, 'hienthi'),
(2895, 807, 'Xã Tân Nhuận Đông', 80321101, 0, 'hienthi'),
(2896, 807, 'Xã Tân Phú Trung', 80321102, 0, 'hienthi'),
(2897, 807, 'Phường Hồng Ngự', 80323063, 0, 'hienthi'),
(2898, 807, 'Phường Thường Lạc', 80323064, 0, 'hienthi'),
(2899, 807, 'Phường An Bình', 80323062, 0, 'hienthi'),
(2900, 807, 'Xã Thường Phước', 80307065, 0, 'hienthi'),
(2901, 807, 'Xã Long Khánh', 80307066, 0, 'hienthi'),
(2902, 807, 'Xã Long Phú Thuận', 80307067, 0, 'hienthi'),
(2903, 807, 'Xã An Hòa', 80309068, 0, 'hienthi'),
(2904, 807, 'Xã Tam Nông', 80309069, 0, 'hienthi'),
(2905, 807, 'Xã Phú Thọ', 80309070, 0, 'hienthi'),
(2906, 807, 'Xã Tràm Chim', 80309071, 0, 'hienthi'),
(2907, 807, 'Xã Phú Cường', 80309072, 0, 'hienthi'),
(2908, 807, 'Xã Tân Hồng', 80305058, 0, 'hienthi'),
(2909, 807, 'Xã Tân Thành', 80305059, 0, 'hienthi'),
(2910, 807, 'Xã Tân Hộ Cơ', 80305060, 0, 'hienthi'),
(2911, 807, 'Xã An Phước', 80305061, 0, 'hienthi'),
(2912, 807, 'Xã Tháp Mười', 80313078, 0, 'hienthi'),
(2913, 807, 'Xã Thanh Mỹ', 80313079, 0, 'hienthi'),
(2914, 807, 'Xã Mỹ Quí', 80313080, 0, 'hienthi'),
(2915, 807, 'Xã Đốc Binh Kiều', 80313081, 0, 'hienthi'),
(2916, 807, 'Xã Trường Xuân', 80313082, 0, 'hienthi'),
(2917, 807, 'Xã Phương Thịnh', 80315083, 0, 'hienthi'),
(2918, 807, 'Xã Phong Mỹ', 80315084, 0, 'hienthi'),
(2919, 807, 'Xã Ba Sao', 80315085, 0, 'hienthi'),
(2920, 807, 'Xã Mỹ Thọ', 80315086, 0, 'hienthi'),
(2921, 807, 'Xã Bình Hàng Trung', 80315087, 0, 'hienthi'),
(2922, 807, 'Xã Mỹ Hiệp', 80315088, 0, 'hienthi'),
(2923, 807, 'Xã Lấp Vò', 80317094, 0, 'hienthi'),
(2924, 807, 'Xã Mỹ An Hưng', 80317092, 0, 'hienthi'),
(2925, 807, 'Xã Tân Khánh Trung', 80317093, 0, 'hienthi'),
(2926, 807, 'Xã Lai Vung', 80319095, 0, 'hienthi'),
(2927, 807, 'Xã Hòa Long', 80319096, 0, 'hienthi'),
(2928, 807, 'Xã Phong Hòa', 80319097, 0, 'hienthi'),
(2929, 809, 'Phường Thanh Đức', 80901008, 0, 'hienthi'),
(2930, 809, 'Phường Long Châu', 80901009, 0, 'hienthi'),
(2931, 809, 'Phường Phước Hậu', 80901010, 0, 'hienthi'),
(2932, 809, 'Phường Tân Hạnh', 80901011, 0, 'hienthi'),
(2933, 809, 'Phường Tân Ngãi', 80901012, 0, 'hienthi'),
(2934, 809, 'Xã An Bình', 80903005, 0, 'hienthi'),
(2935, 809, 'Xã Long Hồ', 80903006, 0, 'hienthi'),
(2936, 809, 'Xã Phú Quới', 80903007, 0, 'hienthi'),
(2937, 809, 'Phường Cái Vồn', 80907034, 0, 'hienthi'),
(2938, 809, 'Phường Bình Minh', 80907033, 0, 'hienthi');
INSERT INTO `table_wards` (`id`, `id_city`, `name`, `code`, `numb`, `status`) VALUES
(2939, 809, 'Phường Đông Thành', 80907035, 0, 'hienthi'),
(2940, 809, 'Xã Tân Quới', 80908030, 0, 'hienthi'),
(2941, 809, 'Xã Tân Lược', 80908031, 0, 'hienthi'),
(2942, 809, 'Xã Mỹ Thuận', 80908032, 0, 'hienthi'),
(2943, 809, 'Xã Lục Sĩ Thành', 80911020, 0, 'hienthi'),
(2944, 809, 'Xã Trà Ôn', 80911021, 0, 'hienthi'),
(2945, 809, 'Xã Trà Côn', 80911022, 0, 'hienthi'),
(2946, 809, 'Xã Vĩnh Xuân', 80911023, 0, 'hienthi'),
(2947, 809, 'Xã Hòa Bình', 80911024, 0, 'hienthi'),
(2948, 809, 'Xã Hòa Hiệp', 80909025, 0, 'hienthi'),
(2949, 809, 'Xã Tam Bình', 80909026, 0, 'hienthi'),
(2950, 809, 'Xã Ngãi Tứ', 80909027, 0, 'hienthi'),
(2951, 809, 'Xã Song Phú', 80909028, 0, 'hienthi'),
(2952, 809, 'Xã Cái Ngang', 80909029, 0, 'hienthi'),
(2953, 809, 'Xã Quới Thiện', 80913013, 0, 'hienthi'),
(2954, 809, 'Xã Trung Thành', 80913014, 0, 'hienthi'),
(2955, 809, 'Xã Trung Ngãi', 80913015, 0, 'hienthi'),
(2956, 809, 'Xã Quới An', 80913016, 0, 'hienthi'),
(2957, 809, 'Xã Trung Hiệp', 80913017, 0, 'hienthi'),
(2958, 809, 'Xã Hiếu Phụng', 80913018, 0, 'hienthi'),
(2959, 809, 'Xã Hiếu Thành', 80913019, 0, 'hienthi'),
(2960, 809, 'Xã Cái Nhum', 80905001, 0, 'hienthi'),
(2961, 809, 'Xã Tân Long Hội', 80905002, 0, 'hienthi'),
(2962, 809, 'Xã Nhơn Phú', 80905003, 0, 'hienthi'),
(2963, 809, 'Xã Bình Phước', 80905004, 0, 'hienthi'),
(2964, 809, 'Xã Thới Thuận', 81111118, 0, 'hienthi'),
(2965, 809, 'Xã Thạnh Phước', 81111119, 0, 'hienthi'),
(2966, 809, 'Xã Bình Đại', 81111120, 0, 'hienthi'),
(2967, 809, 'Xã Thạnh Trị', 81111121, 0, 'hienthi'),
(2968, 809, 'Xã Lộc Thuận', 81111122, 0, 'hienthi'),
(2969, 809, 'Xã Châu Hưng', 81111123, 0, 'hienthi'),
(2970, 809, 'Xã Phú Thuận', 81111124, 0, 'hienthi'),
(2971, 809, 'Xã Tân Thủy', 81113104, 0, 'hienthi'),
(2972, 809, 'Xã Bảo Thạnh', 81113105, 0, 'hienthi'),
(2973, 809, 'Xã Ba Tri', 81113106, 0, 'hienthi'),
(2974, 809, 'Xã Tân Xuân', 81113107, 0, 'hienthi'),
(2975, 809, 'Xã Mỹ Chánh Hòa', 81113108, 0, 'hienthi'),
(2976, 809, 'Xã An Ngãi Trung', 81113109, 0, 'hienthi'),
(2977, 809, 'Xã An Hiệp', 81113110, 0, 'hienthi'),
(2978, 809, 'Xã Hưng Nhượng', 81109111, 0, 'hienthi'),
(2979, 809, 'Xã Giồng Trôm', 81109112, 0, 'hienthi'),
(2980, 809, 'Xã Tân Hào', 81109113, 0, 'hienthi'),
(2981, 809, 'Xã Phước Long', 81109114, 0, 'hienthi'),
(2982, 809, 'Xã Lương Phú', 81109115, 0, 'hienthi'),
(2983, 809, 'Xã Châu Hòa', 81109116, 0, 'hienthi'),
(2984, 809, 'Xã Lương Hòa', 81109117, 0, 'hienthi'),
(2985, 809, 'Phường An Hội', 81101077, 0, 'hienthi'),
(2986, 809, 'Phường Phú Khương', 81101078, 0, 'hienthi'),
(2987, 809, 'Phường Bến Tre', 81101079, 0, 'hienthi'),
(2988, 809, 'Phường Sơn Đông', 81101080, 0, 'hienthi'),
(2989, 809, 'Phường Phú Tân', 81101081, 0, 'hienthi'),
(2990, 809, 'Xã Phú Túc', 81103082, 0, 'hienthi'),
(2991, 809, 'Xã Giao Long', 81103083, 0, 'hienthi'),
(2992, 809, 'Xã Tiên Thủy', 81103084, 0, 'hienthi'),
(2993, 809, 'Xã Tân Phú', 81103085, 0, 'hienthi'),
(2994, 809, 'Xã Phú Phụng', 81105086, 0, 'hienthi'),
(2995, 809, 'Xã Chợ Lách', 81105087, 0, 'hienthi'),
(2996, 809, 'Xã Vĩnh Thành', 81105088, 0, 'hienthi'),
(2997, 809, 'Xã Hưng Khánh Trung', 81105089, 0, 'hienthi'),
(2998, 809, 'Xã Phước Mỹ Trung', 81108090, 0, 'hienthi'),
(2999, 809, 'Xã Tân Thành Bình', 81108091, 0, 'hienthi'),
(3000, 809, 'Xã Nhuận Phú Tân', 81108092, 0, 'hienthi'),
(3001, 809, 'Xã Đồng Khởi', 81107093, 0, 'hienthi'),
(3002, 809, 'Xã Mỏ Cày', 81107094, 0, 'hienthi'),
(3003, 809, 'Xã Thành Thới', 81107095, 0, 'hienthi'),
(3004, 809, 'Xã An Định', 81107096, 0, 'hienthi'),
(3005, 809, 'Xã Hương Mỹ', 81107097, 0, 'hienthi'),
(3006, 809, 'Xã Đại Điền', 81115098, 0, 'hienthi'),
(3007, 809, 'Xã Quới Điền', 81115099, 0, 'hienthi'),
(3008, 809, 'Xã Thạnh Phú', 81115100, 0, 'hienthi'),
(3009, 809, 'Xã An Qui', 81115101, 0, 'hienthi'),
(3010, 809, 'Xã Thạnh Hải', 81115102, 0, 'hienthi'),
(3011, 809, 'Xã Thạnh Phong', 81115103, 0, 'hienthi'),
(3012, 809, 'Xã Càng Long', 81703042, 0, 'hienthi'),
(3013, 809, 'Xã An Trường', 81703040, 0, 'hienthi'),
(3014, 809, 'Xã Tân An', 81703041, 0, 'hienthi'),
(3015, 809, 'Xã Nhị Long', 81703043, 0, 'hienthi'),
(3016, 809, 'Xã Bình Phú', 81703044, 0, 'hienthi'),
(3017, 809, 'Xã Cầu Kè', 81707050, 0, 'hienthi'),
(3018, 809, 'Xã Phong Thạnh', 81707051, 0, 'hienthi'),
(3019, 809, 'Xã An Phú Tân', 81707052, 0, 'hienthi'),
(3020, 809, 'Xã Tam Ngãi', 81707053, 0, 'hienthi'),
(3021, 809, 'Phường Long Đức', 81701036, 0, 'hienthi'),
(3022, 809, 'Phường Trà Vinh', 81701037, 0, 'hienthi'),
(3023, 809, 'Phường Nguyệt Hóa', 81701038, 0, 'hienthi'),
(3024, 809, 'Phường Hòa Thuận', 81701039, 0, 'hienthi'),
(3025, 809, 'Xã Châu Thành', 81705046, 0, 'hienthi'),
(3026, 809, 'Xã Song Lộc', 81705045, 0, 'hienthi'),
(3027, 809, 'Xã Hưng Mỹ', 81705047, 0, 'hienthi'),
(3028, 809, 'Xã Hòa Minh', 81705048, 0, 'hienthi'),
(3029, 809, 'Xã Long Hòa', 81705049, 0, 'hienthi'),
(3030, 809, 'Xã Tân Hòa', 81709054, 0, 'hienthi'),
(3031, 809, 'Xã Hùng Hòa', 81709055, 0, 'hienthi'),
(3032, 809, 'Xã Tiểu Cần', 81709056, 0, 'hienthi'),
(3033, 809, 'Xã Tập Ngãi', 81709057, 0, 'hienthi'),
(3034, 809, 'Xã Lưu Nghiệp Anh', 81713063, 0, 'hienthi'),
(3035, 809, 'Xã Đại An', 81713064, 0, 'hienthi'),
(3036, 809, 'Xã Hàm Giang', 81713065, 0, 'hienthi'),
(3037, 809, 'Xã Trà Cú', 81713066, 0, 'hienthi'),
(3038, 809, 'Xã Long Hiệp', 81713067, 0, 'hienthi'),
(3039, 809, 'Xã Tập Sơn', 81713068, 0, 'hienthi'),
(3040, 809, 'Xã Đôn Châu', 81713075, 0, 'hienthi'),
(3041, 809, 'Phường Duyên Hải', 81716069, 0, 'hienthi'),
(3042, 809, 'Phường Trường Long Hòa', 81716070, 0, 'hienthi'),
(3043, 809, 'Xã Long Hữu', 81716071, 0, 'hienthi'),
(3044, 809, 'Xã Long Thành', 81715072, 0, 'hienthi'),
(3045, 809, 'Xã Ngũ Lạc', 81715076, 0, 'hienthi'),
(3046, 809, 'Xã Đông Hải', 81715073, 0, 'hienthi'),
(3047, 809, 'Xã Long Vĩnh', 81715074, 0, 'hienthi'),
(3048, 809, 'Xã Mỹ Long', 81711058, 0, 'hienthi'),
(3049, 809, 'Xã Vinh Kim', 81711059, 0, 'hienthi'),
(3050, 809, 'Xã Cầu Ngang', 81711060, 0, 'hienthi'),
(3051, 809, 'Xã Nhị Trường', 81711061, 0, 'hienthi'),
(3052, 809, 'Xã Hiệp Mỹ', 81711062, 0, 'hienthi'),
(3053, 813, 'Phường Hà Tiên', 81325098, 0, 'hienthi'),
(3054, 813, 'Phường Tô Châu', 81325099, 0, 'hienthi'),
(3055, 813, 'Xã Tiên Hải', 81325100, 0, 'hienthi'),
(3056, 813, 'Xã Giang Thành', 81304089, 0, 'hienthi'),
(3057, 813, 'Xã Vĩnh Điều', 81304090, 0, 'hienthi'),
(3058, 813, 'Phường Vĩnh Thông', 81301096, 0, 'hienthi'),
(3059, 813, 'Phường Rạch Giá', 81301097, 0, 'hienthi'),
(3060, 813, 'Đặc khu Kiên Hải', 81323095, 0, 'hienthi'),
(3061, 813, 'Đặc khu Phú Quốc', 81321101, 0, 'hienthi'),
(3062, 813, 'Đặc khu Thổ Châu', 81321102, 0, 'hienthi'),
(3063, 813, 'Xã Bình Giang', 81305088, 0, 'hienthi'),
(3064, 813, 'Xã Bình Sơn', 81305087, 0, 'hienthi'),
(3065, 813, 'Xã Hòn Đất', 81305084, 0, 'hienthi'),
(3066, 813, 'Xã Sơn Kiên', 81305085, 0, 'hienthi'),
(3067, 813, 'Xã Mỹ Thuận', 81305086, 0, 'hienthi'),
(3068, 813, 'Xã Hòa Điền', 81303091, 0, 'hienthi'),
(3069, 813, 'Xã Kiên Lương', 81303092, 0, 'hienthi'),
(3070, 813, 'Xã Hòn Nghệ', 81303094, 0, 'hienthi'),
(3071, 813, 'Xã Sơn Hải', 81303093, 0, 'hienthi'),
(3072, 813, 'Xã Thạnh Lộc', 81309081, 0, 'hienthi'),
(3073, 813, 'Xã Châu Thành', 81309082, 0, 'hienthi'),
(3074, 813, 'Xã Bình An', 81309083, 0, 'hienthi'),
(3075, 813, 'Xã Thạnh Đông', 81307080, 0, 'hienthi'),
(3076, 813, 'Xã Tân Hội', 81307078, 0, 'hienthi'),
(3077, 813, 'Xã Tân Hiệp', 81307079, 0, 'hienthi'),
(3078, 813, 'Xã Giồng Riềng', 81311072, 0, 'hienthi'),
(3079, 813, 'Xã Thạnh Hưng', 81311073, 0, 'hienthi'),
(3080, 813, 'Xã Long Thạnh', 81311074, 0, 'hienthi'),
(3081, 813, 'Xã Hòa Hưng', 81311075, 0, 'hienthi'),
(3082, 813, 'Xã Ngọc Chúc', 81311076, 0, 'hienthi'),
(3083, 813, 'Xã Hòa Thuận', 81311077, 0, 'hienthi'),
(3084, 813, 'Xã Định Hòa', 81313068, 0, 'hienthi'),
(3085, 813, 'Xã Gò Quao', 81313069, 0, 'hienthi'),
(3086, 813, 'Xã Vĩnh Hòa Hưng', 81313070, 0, 'hienthi'),
(3087, 813, 'Xã Vĩnh Tuy', 81313071, 0, 'hienthi'),
(3088, 813, 'Xã Tây Yên', 81315065, 0, 'hienthi'),
(3089, 813, 'Xã Đông Thái', 81315066, 0, 'hienthi'),
(3090, 813, 'Xã An Biên', 81315067, 0, 'hienthi'),
(3091, 813, 'Xã Đông Hòa', 81317060, 0, 'hienthi'),
(3092, 813, 'Xã Tân Thạnh', 81317061, 0, 'hienthi'),
(3093, 813, 'Xã Đông Hưng', 81317062, 0, 'hienthi'),
(3094, 813, 'Xã An Minh', 81317063, 0, 'hienthi'),
(3095, 813, 'Xã Vân Khánh', 81317064, 0, 'hienthi'),
(3096, 813, 'Xã Vĩnh Bình', 81319055, 0, 'hienthi'),
(3097, 813, 'Xã Vĩnh Thuận', 81319056, 0, 'hienthi'),
(3098, 813, 'Xã Vĩnh Phong', 81319057, 0, 'hienthi'),
(3099, 813, 'Xã Vĩnh Hòa', 81327058, 0, 'hienthi'),
(3100, 813, 'Xã U Minh Thượng', 81327059, 0, 'hienthi'),
(3101, 813, 'Phường Long Xuyên', 80501002, 0, 'hienthi'),
(3102, 813, 'Phường Bình Đức', 80501003, 0, 'hienthi'),
(3103, 813, 'Phường Mỹ Thới', 80501004, 0, 'hienthi'),
(3104, 813, 'Xã Mỹ Hòa Hưng', 80501001, 0, 'hienthi'),
(3105, 813, 'Xã An Châu', 80519038, 0, 'hienthi'),
(3106, 813, 'Xã Bình Hòa', 80519039, 0, 'hienthi'),
(3107, 813, 'Xã Cần Đăng', 80519040, 0, 'hienthi'),
(3108, 813, 'Xã Vĩnh Hanh', 80519041, 0, 'hienthi'),
(3109, 813, 'Xã Vĩnh An', 80519042, 0, 'hienthi'),
(3110, 813, 'Xã Thoại Sơn', 80521049, 0, 'hienthi'),
(3111, 813, 'Xã Óc Eo', 80521050, 0, 'hienthi'),
(3112, 813, 'Xã Định Mỹ', 80521051, 0, 'hienthi'),
(3113, 813, 'Xã Phú Hòa', 80521052, 0, 'hienthi'),
(3114, 813, 'Xã Vĩnh Trạch', 80521053, 0, 'hienthi'),
(3115, 813, 'Xã Tây Phú', 80521054, 0, 'hienthi'),
(3116, 813, 'Phường Châu Đốc', 80503005, 0, 'hienthi'),
(3117, 813, 'Phường Vĩnh Tế', 80503006, 0, 'hienthi'),
(3118, 813, 'Xã Mỹ Đức', 80511024, 0, 'hienthi'),
(3119, 813, 'Xã Vĩnh Thạnh Trung', 80511025, 0, 'hienthi'),
(3120, 813, 'Xã Châu Phú', 80511023, 0, 'hienthi'),
(3121, 813, 'Xã Bình Mỹ', 80511026, 0, 'hienthi'),
(3122, 813, 'Xã Thạnh Mỹ Tây', 80511027, 0, 'hienthi'),
(3123, 813, 'Xã Cù Lao Giêng', 80517044, 0, 'hienthi'),
(3124, 813, 'Xã Hội An', 80517045, 0, 'hienthi'),
(3125, 813, 'Xã Long Điền', 80517046, 0, 'hienthi'),
(3126, 813, 'Xã Chợ Mới', 80517043, 0, 'hienthi'),
(3127, 813, 'Xã Nhơn Mỹ', 80517047, 0, 'hienthi'),
(3128, 813, 'Xã Long Kiến', 80517048, 0, 'hienthi'),
(3129, 813, 'Xã Phú Tân', 80509017, 0, 'hienthi'),
(3130, 813, 'Xã Phú An', 80509018, 0, 'hienthi'),
(3131, 813, 'Xã Bình Thạnh Đông', 80509019, 0, 'hienthi'),
(3132, 813, 'Xã Chợ Vàm', 80509020, 0, 'hienthi'),
(3133, 813, 'Xã Hòa Lạc', 80509021, 0, 'hienthi'),
(3134, 813, 'Xã Phú Lâm', 80509022, 0, 'hienthi'),
(3135, 813, 'Phường Tân Châu', 80507015, 0, 'hienthi'),
(3136, 813, 'Phường Long Phú', 80507016, 0, 'hienthi'),
(3137, 813, 'Xã Tân An', 80507012, 0, 'hienthi'),
(3138, 813, 'Xã Châu Phong', 80507013, 0, 'hienthi'),
(3139, 813, 'Xã Vĩnh Xương', 80507014, 0, 'hienthi'),
(3140, 813, 'Xã An Phú', 80505007, 0, 'hienthi'),
(3141, 813, 'Xã Vĩnh Hậu', 80505008, 0, 'hienthi'),
(3142, 813, 'Xã Nhơn Hội', 80505009, 0, 'hienthi'),
(3143, 813, 'Xã Khánh Bình', 80505010, 0, 'hienthi'),
(3144, 813, 'Xã Phú Hữu', 80505011, 0, 'hienthi'),
(3145, 813, 'Phường Thới Sơn', 80513031, 0, 'hienthi'),
(3146, 813, 'Phường Tịnh Biên', 80513030, 0, 'hienthi'),
(3147, 813, 'Xã An Cư', 80513028, 0, 'hienthi'),
(3148, 813, 'Phường Chi Lăng', 80513032, 0, 'hienthi'),
(3149, 813, 'Xã Núi Cấm', 80513029, 0, 'hienthi'),
(3150, 813, 'Xã Ba Chúc', 80515033, 0, 'hienthi'),
(3151, 813, 'Xã Tri Tôn', 80515034, 0, 'hienthi'),
(3152, 813, 'Xã Ô Lâm', 80515035, 0, 'hienthi'),
(3153, 813, 'Xã Cô Tô', 80515036, 0, 'hienthi'),
(3154, 813, 'Xã Vĩnh Gia', 80515037, 0, 'hienthi'),
(3155, 815, 'Xã Thạnh Phú', 81527026, 0, 'hienthi'),
(3156, 815, 'Xã Thới Hưng', 81527027, 0, 'hienthi'),
(3157, 815, 'Xã Cờ Đỏ', 81527024, 0, 'hienthi'),
(3158, 815, 'Xã Đông Hiệp', 81527025, 0, 'hienthi'),
(3159, 815, 'Xã Trung Hưng', 81527028, 0, 'hienthi'),
(3160, 815, 'Xã Thới Lai', 81531020, 0, 'hienthi'),
(3161, 815, 'Xã Đông Thuận', 81531021, 0, 'hienthi'),
(3162, 815, 'Xã Trường Xuân', 81531022, 0, 'hienthi'),
(3163, 815, 'Xã Trường Thành', 81531023, 0, 'hienthi'),
(3164, 815, 'Phường Trung Nhứt', 81503013, 0, 'hienthi'),
(3165, 815, 'Phường Thốt Nốt', 81503014, 0, 'hienthi'),
(3166, 815, 'Phường Thuận Hưng', 81503015, 0, 'hienthi'),
(3167, 815, 'Phường Tân Lộc', 81503016, 0, 'hienthi'),
(3168, 815, 'Xã Vĩnh Thạnh', 81525029, 0, 'hienthi'),
(3169, 815, 'Xã Thạnh Quới', 81525032, 0, 'hienthi'),
(3170, 815, 'Xã Vĩnh Trinh', 81525030, 0, 'hienthi'),
(3171, 815, 'Xã Thạnh An', 81525031, 0, 'hienthi'),
(3172, 815, 'Phường Cái Răng', 81523008, 0, 'hienthi'),
(3173, 815, 'Phường Hưng Phú', 81523009, 0, 'hienthi'),
(3174, 815, 'Xã Nhơn Ái', 81529018, 0, 'hienthi'),
(3175, 815, 'Xã Phong Điền', 81529017, 0, 'hienthi'),
(3176, 815, 'Xã Trường Long', 81529019, 0, 'hienthi'),
(3177, 815, 'Phường Ninh Kiều', 81519001, 0, 'hienthi'),
(3178, 815, 'Phường Cái Khế', 81519002, 0, 'hienthi'),
(3179, 815, 'Phường Tân An', 81519003, 0, 'hienthi'),
(3180, 815, 'Phường An Bình', 81519004, 0, 'hienthi'),
(3181, 815, 'Phường Bình Thủy', 81521006, 0, 'hienthi'),
(3182, 815, 'Phường Long Tuyền', 81521007, 0, 'hienthi'),
(3183, 815, 'Phường Thới An Đông', 81521005, 0, 'hienthi'),
(3184, 815, 'Phường Thới Long', 81505011, 0, 'hienthi'),
(3185, 815, 'Phường Phước Thới', 81505012, 0, 'hienthi'),
(3186, 815, 'Phường Ô Môn', 81505010, 0, 'hienthi'),
(3187, 815, 'Xã Phú Tâm', 81915078, 0, 'hienthi'),
(3188, 815, 'Xã An Ninh', 81915079, 0, 'hienthi'),
(3189, 815, 'Xã Thuận Hòa', 81915080, 0, 'hienthi'),
(3190, 815, 'Xã Hồ Đắc Kiện', 81915081, 0, 'hienthi'),
(3191, 815, 'Xã Mỹ Tú', 81907082, 0, 'hienthi'),
(3192, 815, 'Xã Long Hưng', 81907083, 0, 'hienthi'),
(3193, 815, 'Xã Mỹ Phước', 81907084, 0, 'hienthi'),
(3194, 815, 'Xã Mỹ Hương', 81907085, 0, 'hienthi'),
(3195, 815, 'Xã Nhơn Mỹ', 81903072, 0, 'hienthi'),
(3196, 815, 'Xã Phong Nẫm', 81903073, 0, 'hienthi'),
(3197, 815, 'Xã An Lạc Thôn', 81903074, 0, 'hienthi'),
(3198, 815, 'Xã Kế Sách', 81903075, 0, 'hienthi'),
(3199, 815, 'Xã Thới An Hội', 81903076, 0, 'hienthi'),
(3200, 815, 'Xã Đại Hải', 81903077, 0, 'hienthi'),
(3201, 815, 'Xã Trường Khánh', 81905068, 0, 'hienthi'),
(3202, 815, 'Xã Đại Ngãi', 81905069, 0, 'hienthi'),
(3203, 815, 'Xã Tân Thạnh', 81905070, 0, 'hienthi'),
(3204, 815, 'Xã Long Phú', 81905071, 0, 'hienthi'),
(3205, 815, 'Xã Cù Lao Dung', 81906103, 0, 'hienthi'),
(3206, 815, 'Xã An Thạnh', 81906102, 0, 'hienthi'),
(3207, 815, 'Xã Trần Đề', 81917101, 0, 'hienthi'),
(3208, 815, 'Xã Thạnh Thới An', 81917097, 0, 'hienthi'),
(3209, 815, 'Xã Tài Văn', 81917098, 0, 'hienthi'),
(3210, 815, 'Xã Liêu Tú', 81917099, 0, 'hienthi'),
(3211, 815, 'Xã Lịch Hội Thượng', 81917100, 0, 'hienthi'),
(3212, 815, 'Xã Tân Long', 81911091, 0, 'hienthi'),
(3213, 815, 'Xã Phú Lộc', 81911094, 0, 'hienthi'),
(3214, 815, 'Xã Vĩnh Lợi', 81911095, 0, 'hienthi'),
(3215, 815, 'Xã Lâm Tân', 81911096, 0, 'hienthi'),
(3216, 815, 'Phường Ngã Năm', 81912092, 0, 'hienthi'),
(3217, 815, 'Phường Mỹ Quới', 81912093, 0, 'hienthi'),
(3218, 815, 'Phường Sóc Trăng', 81901062, 0, 'hienthi'),
(3219, 815, 'Phường Phú Lợi', 81901061, 0, 'hienthi'),
(3220, 815, 'Phường Mỹ Xuyên', 81909063, 0, 'hienthi'),
(3221, 815, 'Xã Hòa Tú', 81909064, 0, 'hienthi'),
(3222, 815, 'Xã Gia Hòa', 81909065, 0, 'hienthi'),
(3223, 815, 'Xã Nhu Gia', 81909066, 0, 'hienthi'),
(3224, 815, 'Xã Ngọc Tố', 81909067, 0, 'hienthi'),
(3225, 815, 'Phường Vĩnh Châu', 81913089, 0, 'hienthi'),
(3226, 815, 'Phường Khánh Hòa', 81913090, 0, 'hienthi'),
(3227, 815, 'Phường Vĩnh Phước', 81913088, 0, 'hienthi'),
(3228, 815, 'Xã Vĩnh Hải', 81913086, 0, 'hienthi'),
(3229, 815, 'Xã Lai Hòa', 81913087, 0, 'hienthi'),
(3230, 815, 'Phường Vị Thanh', 81601034, 0, 'hienthi'),
(3231, 815, 'Phường Vị Tân', 81601035, 0, 'hienthi'),
(3232, 815, 'Xã Hỏa Lựu', 81601033, 0, 'hienthi'),
(3233, 815, 'Xã Vị Thủy', 81609036, 0, 'hienthi'),
(3234, 815, 'Xã Vĩnh Thuận Đông', 81609037, 0, 'hienthi'),
(3235, 815, 'Xã Vị Thanh 1', 81609038, 0, 'hienthi'),
(3236, 815, 'Xã Vĩnh Tường', 81609039, 0, 'hienthi'),
(3237, 815, 'Phường Long Mỹ', 81612044, 0, 'hienthi'),
(3238, 815, 'Phường Long Phú 1', 81612045, 0, 'hienthi'),
(3239, 815, 'Phường Long Bình', 81612043, 0, 'hienthi'),
(3240, 815, 'Xã Vĩnh Viễn', 81611040, 0, 'hienthi'),
(3241, 815, 'Xã Lương Tâm', 81611042, 0, 'hienthi'),
(3242, 815, 'Xã Xà Phiên', 81611041, 0, 'hienthi'),
(3243, 815, 'Phường Ngã Bảy', 81607053, 0, 'hienthi'),
(3244, 815, 'Phường Đại Thành', 81607052, 0, 'hienthi'),
(3245, 815, 'Xã Tân Bình', 81608054, 0, 'hienthi'),
(3246, 815, 'Xã Hòa An', 81608055, 0, 'hienthi'),
(3247, 815, 'Xã Phương Bình', 81608056, 0, 'hienthi'),
(3248, 815, 'Xã Tân Phước Hưng', 81608057, 0, 'hienthi'),
(3249, 815, 'Xã Hiệp Hưng', 81608058, 0, 'hienthi'),
(3250, 815, 'Xã Phụng Hiệp', 81608059, 0, 'hienthi'),
(3251, 815, 'Xã Thạnh Hòa', 81608060, 0, 'hienthi'),
(3252, 815, 'Xã Thạnh Xuân', 81603046, 0, 'hienthi'),
(3253, 815, 'Xã Tân Hòa', 81603047, 0, 'hienthi'),
(3254, 815, 'Xã Trường Long Tây', 81603048, 0, 'hienthi'),
(3255, 815, 'Xã Châu Thành', 81605049, 0, 'hienthi'),
(3256, 815, 'Xã Đông Phước', 81605050, 0, 'hienthi'),
(3257, 815, 'Xã Phú Hữu', 81605051, 0, 'hienthi'),
(3258, 823, 'Xã Đất Mới', 82312029, 0, 'hienthi'),
(3259, 823, 'Xã Năm Căn', 82312030, 0, 'hienthi'),
(3260, 823, 'Xã Tam Giang', 82312031, 0, 'hienthi'),
(3261, 823, 'Xã Phan Ngọc Hiển', 82313016, 0, 'hienthi'),
(3262, 823, 'Xã Đất Mũi', 82313017, 0, 'hienthi'),
(3263, 823, 'Xã Tân Ân', 82313018, 0, 'hienthi'),
(3264, 823, 'Phường An Xuyên', 82301001, 0, 'hienthi'),
(3265, 823, 'Phường Lý Văn Lâm', 82301002, 0, 'hienthi'),
(3266, 823, 'Phường Tân Thành', 82301003, 0, 'hienthi'),
(3267, 823, 'Phường Hòa Thành', 82301004, 0, 'hienthi'),
(3268, 823, 'Xã Tân Thuận', 82311005, 0, 'hienthi'),
(3269, 823, 'Xã Tân Tiến', 82311006, 0, 'hienthi'),
(3270, 823, 'Xã Tạ An Khương', 82311007, 0, 'hienthi'),
(3271, 823, 'Xã Trần Phán', 82311008, 0, 'hienthi'),
(3272, 823, 'Xã Thanh Tùng', 82311009, 0, 'hienthi'),
(3273, 823, 'Xã Đầm Dơi', 82311010, 0, 'hienthi'),
(3274, 823, 'Xã Quách Phẩm', 82311011, 0, 'hienthi'),
(3275, 823, 'Xã Lương Thế Trân', 82309036, 0, 'hienthi'),
(3276, 823, 'Xã Tân Hưng', 82309037, 0, 'hienthi'),
(3277, 823, 'Xã Hưng Mỹ', 82309038, 0, 'hienthi'),
(3278, 823, 'Xã Cái Nước', 82309039, 0, 'hienthi'),
(3279, 823, 'Xã Cái Đôi Vàm', 82308032, 0, 'hienthi'),
(3280, 823, 'Xã Nguyễn Việt Khái', 82308033, 0, 'hienthi'),
(3281, 823, 'Xã Phú Tân', 82308034, 0, 'hienthi'),
(3282, 823, 'Xã Phú Mỹ', 82308035, 0, 'hienthi'),
(3283, 823, 'Xã Khánh Bình', 82307019, 0, 'hienthi'),
(3284, 823, 'Xã Đá Bạc', 82307020, 0, 'hienthi'),
(3285, 823, 'Xã Khánh Hưng', 82307021, 0, 'hienthi'),
(3286, 823, 'Xã Sông Đốc', 82307022, 0, 'hienthi'),
(3287, 823, 'Xã Trần Văn Thời', 82307023, 0, 'hienthi'),
(3288, 823, 'Xã Thới Bình', 82303024, 0, 'hienthi'),
(3289, 823, 'Xã Trí Phải', 82303025, 0, 'hienthi'),
(3290, 823, 'Xã Tân Lộc', 82303026, 0, 'hienthi'),
(3291, 823, 'Xã Biển Bạch', 82303028, 0, 'hienthi'),
(3292, 823, 'Xã Hồ Thị Kỷ', 82303027, 0, 'hienthi'),
(3293, 823, 'Xã U Minh', 82305012, 0, 'hienthi'),
(3294, 823, 'Xã Nguyễn Phích', 82305013, 0, 'hienthi'),
(3295, 823, 'Xã Khánh Lâm', 82305014, 0, 'hienthi'),
(3296, 823, 'Xã Khánh An', 82305015, 0, 'hienthi'),
(3297, 823, 'Xã Vĩnh Mỹ', 82106056, 0, 'hienthi'),
(3298, 823, 'Xã Vĩnh Hậu', 82106057, 0, 'hienthi'),
(3299, 823, 'Xã Hòa Bình', 82106055, 0, 'hienthi'),
(3300, 823, 'Xã Vĩnh Lợi', 82105062, 0, 'hienthi'),
(3301, 823, 'Xã Hưng Hội', 82105063, 0, 'hienthi'),
(3302, 823, 'Xã Châu Thới', 82105064, 0, 'hienthi'),
(3303, 823, 'Phường Bạc Liêu', 82101040, 0, 'hienthi'),
(3304, 823, 'Phường Vĩnh Trạch', 82101041, 0, 'hienthi'),
(3305, 823, 'Phường Hiệp Thành', 82101042, 0, 'hienthi'),
(3306, 823, 'Phường Giá Rai', 82107043, 0, 'hienthi'),
(3307, 823, 'Phường Láng Tròn', 82107044, 0, 'hienthi'),
(3308, 823, 'Xã Phong Thạnh', 82107045, 0, 'hienthi'),
(3309, 823, 'Xã Gành Hào', 82111050, 0, 'hienthi'),
(3310, 823, 'Xã Định Thành', 82111051, 0, 'hienthi'),
(3311, 823, 'Xã An Trạch', 82111052, 0, 'hienthi'),
(3312, 823, 'Xã Long Điền', 82111053, 0, 'hienthi'),
(3313, 823, 'Xã Đông Hải', 82111054, 0, 'hienthi'),
(3314, 823, 'Xã Phước Long', 82109058, 0, 'hienthi'),
(3315, 823, 'Xã Vĩnh Phước', 82109059, 0, 'hienthi'),
(3316, 823, 'Xã Phong Hiệp', 82109060, 0, 'hienthi'),
(3317, 823, 'Xã Vĩnh Thanh', 82109061, 0, 'hienthi'),
(3318, 823, 'Xã Hồng Dân', 82103046, 0, 'hienthi'),
(3319, 823, 'Xã Vĩnh Lộc', 82103047, 0, 'hienthi'),
(3320, 823, 'Xã Ninh Thạnh Lợi', 82103048, 0, 'hienthi'),
(3321, 823, 'Xã Ninh Quới', 82103049, 0, 'hienthi');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `table_city`
--
ALTER TABLE `table_city`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_color`
--
ALTER TABLE `table_color`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_comment`
--
ALTER TABLE `table_comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `id_variant` (`id_variant`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_comment` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_contact`
--
ALTER TABLE `table_contact`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_contact` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_counter`
--
ALTER TABLE `table_counter`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_excel`
--
ALTER TABLE `table_excel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_extensions`
--
ALTER TABLE `table_extensions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_extensions` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_gallery`
--
ALTER TABLE `table_gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `id_properties` (`id_properties`),
  ADD KEY `id_color` (`id_color`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_gallery` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_lang`
--
ALTER TABLE `table_lang`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_link`
--
ALTER TABLE `table_link`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_link` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_member`
--
ALTER TABLE `table_member`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_social` (`id_social`);
ALTER TABLE `table_member` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_news`
--
ALTER TABLE `table_news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `id_item` (`id_item`),
  ADD KEY `id_cat` (`id_cat`),
  ADD KEY `id_sub` (`id_sub`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_news` ADD FULLTEXT KEY `status` (`status`);
ALTER TABLE `table_news` ADD FULLTEXT KEY `namevi` (`namevi`);

--
-- Chỉ mục cho bảng `table_newsletter`
--
ALTER TABLE `table_newsletter`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_news_cat`
--
ALTER TABLE `table_news_cat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_news_cat` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_news_item`
--
ALTER TABLE `table_news_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `id_cat` (`id_cat`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_news_item` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_news_list`
--
ALTER TABLE `table_news_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_news_list` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_news_sub`
--
ALTER TABLE `table_news_sub`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `id_cat` (`id_cat`),
  ADD KEY `id_item` (`id_item`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_news_sub` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_news_tags`
--
ALTER TABLE `table_news_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `id_tags` (`id_tags`);

--
-- Chỉ mục cho bảng `table_orders`
--
ALTER TABLE `table_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_order_history`
--
ALTER TABLE `table_order_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_order` (`id_order`);

--
-- Chỉ mục cho bảng `table_order_status`
--
ALTER TABLE `table_order_status`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_permissions`
--
ALTER TABLE `table_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Chỉ mục cho bảng `table_photo`
--
ALTER TABLE `table_photo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_photo` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_product`
--
ALTER TABLE `table_product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`(250)),
  ADD KEY `id_item` (`id_item`(250)),
  ADD KEY `id_cat` (`id_cat`(250)),
  ADD KEY `id_sub` (`id_sub`(250)),
  ADD KEY `id_brand` (`id_brand`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`),
  ADD KEY `date_publish` (`date_publish`);
ALTER TABLE `table_product` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_product_brand`
--
ALTER TABLE `table_product_brand`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_product_brand` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_product_cat`
--
ALTER TABLE `table_product_cat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_product_cat` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_product_item`
--
ALTER TABLE `table_product_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `id_cat` (`id_cat`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_product_item` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_product_list`
--
ALTER TABLE `table_product_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`),
  ADD KEY `id_brand` (`id_brand`);
ALTER TABLE `table_product_list` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_product_properties`
--
ALTER TABLE `table_product_properties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `id_properties` (`id_properties`);
ALTER TABLE `table_product_properties` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_product_sale`
--
ALTER TABLE `table_product_sale`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `id_color` (`id_color`),
  ADD KEY `id_size` (`id_size`);

--
-- Chỉ mục cho bảng `table_product_sub`
--
ALTER TABLE `table_product_sub`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `id_cat` (`id_cat`),
  ADD KEY `id_item` (`id_item`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_product_sub` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_product_tags`
--
ALTER TABLE `table_product_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `id_tags` (`id_tags`);

--
-- Chỉ mục cho bảng `table_properties`
--
ALTER TABLE `table_properties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_properties` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_properties_list`
--
ALTER TABLE `table_properties_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_properties_list` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_pushonesignal`
--
ALTER TABLE `table_pushonesignal`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_roles`
--
ALTER TABLE `table_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Chỉ mục cho bảng `table_role_has_permissions`
--
ALTER TABLE `table_role_has_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `role_has_permissions_permission_id_foreign` (`permission_id`);

--
-- Chỉ mục cho bảng `table_seo`
--
ALTER TABLE `table_seo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_seopage`
--
ALTER TABLE `table_seopage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_setting`
--
ALTER TABLE `table_setting`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_size`
--
ALTER TABLE `table_size`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_slug`
--
ALTER TABLE `table_slug`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_static`
--
ALTER TABLE `table_static`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_static` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_tags`
--
ALTER TABLE `table_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_tags` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_user`
--
ALTER TABLE `table_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_permission` (`id_permission`);
ALTER TABLE `table_user` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_user_has_permissions`
--
ALTER TABLE `table_user_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`user_id`);

--
-- Chỉ mục cho bảng `table_user_has_roles`
--
ALTER TABLE `table_user_has_roles`
  ADD PRIMARY KEY (`role_id`,`user_id`);

--
-- Chỉ mục cho bảng `table_user_limit`
--
ALTER TABLE `table_user_limit`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_user_log`
--
ALTER TABLE `table_user_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Chỉ mục cho bảng `table_wards`
--
ALTER TABLE `table_wards`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `table_city`
--
ALTER TABLE `table_city`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT cho bảng `table_color`
--
ALTER TABLE `table_color`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_comment`
--
ALTER TABLE `table_comment`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_contact`
--
ALTER TABLE `table_contact`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_counter`
--
ALTER TABLE `table_counter`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `table_excel`
--
ALTER TABLE `table_excel`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_extensions`
--
ALTER TABLE `table_extensions`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `table_gallery`
--
ALTER TABLE `table_gallery`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_lang`
--
ALTER TABLE `table_lang`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=326;

--
-- AUTO_INCREMENT cho bảng `table_link`
--
ALTER TABLE `table_link`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1508;

--
-- AUTO_INCREMENT cho bảng `table_member`
--
ALTER TABLE `table_member`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `table_news`
--
ALTER TABLE `table_news`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `table_newsletter`
--
ALTER TABLE `table_newsletter`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_news_cat`
--
ALTER TABLE `table_news_cat`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_news_item`
--
ALTER TABLE `table_news_item`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_news_list`
--
ALTER TABLE `table_news_list`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_news_sub`
--
ALTER TABLE `table_news_sub`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_news_tags`
--
ALTER TABLE `table_news_tags`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_orders`
--
ALTER TABLE `table_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_history`
--
ALTER TABLE `table_order_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `table_order_status`
--
ALTER TABLE `table_order_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `table_permissions`
--
ALTER TABLE `table_permissions`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT cho bảng `table_photo`
--
ALTER TABLE `table_photo`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `table_product`
--
ALTER TABLE `table_product`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `table_product_brand`
--
ALTER TABLE `table_product_brand`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_product_cat`
--
ALTER TABLE `table_product_cat`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `table_product_item`
--
ALTER TABLE `table_product_item`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_product_list`
--
ALTER TABLE `table_product_list`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `table_product_properties`
--
ALTER TABLE `table_product_properties`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_product_sale`
--
ALTER TABLE `table_product_sale`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_product_sub`
--
ALTER TABLE `table_product_sub`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_product_tags`
--
ALTER TABLE `table_product_tags`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_properties`
--
ALTER TABLE `table_properties`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_properties_list`
--
ALTER TABLE `table_properties_list`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_pushonesignal`
--
ALTER TABLE `table_pushonesignal`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_roles`
--
ALTER TABLE `table_roles`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `table_seo`
--
ALTER TABLE `table_seo`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `table_seopage`
--
ALTER TABLE `table_seopage`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_setting`
--
ALTER TABLE `table_setting`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `table_size`
--
ALTER TABLE `table_size`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_slug`
--
ALTER TABLE `table_slug`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=372;

--
-- AUTO_INCREMENT cho bảng `table_static`
--
ALTER TABLE `table_static`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `table_tags`
--
ALTER TABLE `table_tags`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_user`
--
ALTER TABLE `table_user`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT cho bảng `table_user_limit`
--
ALTER TABLE `table_user_limit`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `table_user_log`
--
ALTER TABLE `table_user_log`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=404;

--
-- AUTO_INCREMENT cho bảng `table_wards`
--
ALTER TABLE `table_wards`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3322;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `table_role_has_permissions`
--
ALTER TABLE `table_role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `table_permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `table_roles` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `table_user_has_permissions`
--
ALTER TABLE `table_user_has_permissions`
  ADD CONSTRAINT `user_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `table_permissions` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `table_user_has_roles`
--
ALTER TABLE `table_user_has_roles`
  ADD CONSTRAINT `user_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `table_roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

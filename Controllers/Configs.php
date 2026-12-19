<?php
#Nguyen Duc Kien - NgocRong9

$_Logo = 'bannergame.png'; // Thay tên + đuôi của Logo vào đây
$_Domain = 'https://nro2.online/';
$_Title = 'NRO - Trang Chủ Game Tuổi Thơ 2D';
// $_ServerName = 'NgọcRồng';
$_Description = 'Web đăng kí tải game';
$_Keyword = 'Nro, Nro, Nro Lậu, Ngọc Rồng, Ngọc Rồng Online, Chú Bé Rồng, Free vàng - ngọc';
$_ForgotEmail = 'Email'; // Gmail Chạy Quên Mật Khẩu
$_ForgotPass = 'Password'; // Mật Khẩu Gmail Chạy Quên Mật Khẩu

#Tăng Giá Trị Đổi
$_GiaTri = '1.5'; // Nạp x1 -> x2 -> x3 (Thẻ Cào)
$_GiaTriAtm = '1'; // Chuyển khoản x1
$_ThoiVang = '1';

$_TrangThai = '0'; // Hoạt Động = 1, Bảo Trì = 0 (Trạng Thái Nạp Tiền)
$_FixWeb = '0'; // Bảo Trì = 1, Không Bảo Trì = 0
$_AuthLog = '0'; // Bảo Trì = 1, Không Bảo Trì = 0

#Hỗ Trợ
$_Fanpage = 'https://www.facebook.com/profile.php?id=61597093592021';
$_Zalo = 'https://zalo.me/g/fcgovltyweapuwuh3h7m';
$_ZaloX1 = 'Box 1';
$_ZaloX2 = 'Box 2';
$_ZaloX3 = 'Box 3';
$_ZaloX4 = 'Box 4';


#---------------#
#Downloads
$_Android = 'Nhập link tải Android';
$_Android2 = '/download/NRO2-test.apk';
$_Iphone = 'Nhâp link tải iphone';
$_Iphone2 = '/download/NRO.ipa';
$_IphoneTF = 'Nhập link tải ';
$_Windows = 'Nhập link tải window';
$_Windows2 = '/download/NRO2-Windows.zip';
#-----------------------------------------#
$_Java = 'Nhập link tải jar';
$_Java2 = '/download/Nro.jar';


#Card
$Partner_Key = '';
$Partner_Id = '';
$_ApiCard = ''; // Link Đại Lý Thẻ

$stkmbbank_config = '1020275104'; // Số tài khoản Mbbank
$mbbank_name = 'DUONG QUOC QUANG'; // Tên Tài khoản Mbbank
$_mbbank = 'Ngân Hàng VIETCOMBANK'; // Ngân hàng quân đội Mbbank



#Chặn truy cập vào xem Json, Dữ Liệu ở Api
function isLocalhost()
{
    $whitelist = array(
        '127.0.0.1',
        '::1'
    );
    return in_array($_SERVER['REMOTE_ADDR'], $whitelist);
}



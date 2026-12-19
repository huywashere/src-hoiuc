<?php
include 'Connections.php';
include 'Sessions.php';
include 'Configs.php';

$isPaymentPage = preg_match('~^/Users/Payment(?:/|\?|$)~i', $_SERVER['REQUEST_URI'] ?? '') === 1;
if (($_Login === null && strpos($_SERVER['REQUEST_URI'], '/Users/') !== false && !$isPaymentPage) || ($_Login == true && strpos($_SERVER['REQUEST_URI'], '/Auth/') !== false)) {
    echo '<script>window.location.href = "/";</script>';
}

if (isset($_FixWeb) && $_FixWeb == 1) {
    echo "Máy chủ đang bảo trì website. Vui lòng chờ nhé!";
    exit;
}
?>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
    <meta name="theme-color" content="#000000">
    <meta name="title" content="<?= $_Description ?>">
    <meta name="description" content="<?= $_Description ?>">
    <meta name="keywords" content="<?= $_Keyword ?>">
    <meta name="author" content="<?= $_Description ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="index">
    <meta property="og:title" content="Trang Chủ Game">
    <meta property="og:description" content="<?= $_Description ?>">
    <meta property="og:image" content="/Assets/Images/<?= $_Logo ?>">
    <meta property="og:image:alt" content="THAM GIA NGAY">
    <link rel="apple-touch-icon" href="/Assets/Images/<?= $_Logo ?>">
    <link rel="icon" href="/Assets/Images/<?= $_Logo ?>">
    <link rel="shortcut icon" href="#">
    <title><?= $_Title ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.11.5/sweetalert2.all.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.8/clipboard.min.js"></script>

    <link href="/Assets/Css/bootstrap.min.css" rel="stylesheet">
    <script src="/Assets/Css/bootstrap.min.js"></script>
	<script src="https://www.google.com/recaptcha/api.js" async defer></script>

</head>

<body class="page-layout-color">
    <div id="root">
        <div class="container">
            <div class="main">
                <div class="text-center h-auto">
                <script src="/file/animation.js?v=3"></script>
                <img src="/Assets/Images/logo2.gif" class="header-logo" alt="Banner" id="banner"width="480" height="160">
                </div>
                <div id="customToast" class="custom-toast"></div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24">
                    <div class="ant-row ant-row-middle header-menu">
                        <div class="ant-col ant-col-24">
                            <div class="ant-space ant-space-align-center space-header-menu">
                                <a href="/Others/Downloads" class="ant-space-item image-button">
                                    <img src="\Assets\Images\img-viewmore.png" alt="Button Image" style="width: 165px;">
                                </a>
                              
                             <a href="/Users/Payment" class="ant-space-item image-button">
                                    <img src="\Assets\Images\img-napthe.png" alt="Button Image" style="width: 165px;">
                                </a>
                        </div>
                    </div>
                </div>



                <div class="row text-center justify-content-center row-cols-2 row-cols-lg-6 g-2 g-lg-2 my-1 mb-2">
                    <?php if ($_Login === null) { ?>
                        <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-danger w-100 fw-semibold false" href="/">Trang Chủ
                                </a>
                            </div>
                        </div>
                        <div class="col">
                            <div class="px-2">
                            <a class="btn btn-menu btn-danger w-100 fw-semibold false" href="<?= htmlspecialchars($_Zalo, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Nhóm
                                    Zalo</a>
                            </div>
                        </div>
                        <div class="col">
                            <div class="px-2">
                            <a class="btn btn-menu btn-danger w-100 fw-semibold false" href="/Auth/Login">Đăng nhập</a>
                                    </a>
                            </div>
                        </div>
                        <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-danger w-100 fw-semibold false" href="/Auth/Register">Đăng
                            Ký</a>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-danger w-100 fw-semibold false" href="/Users/Profile"
                                    style="white-space: nowrap;">
                                    <?php echo $_Username ?>
                                </a>
                            </div>
                        </div>
                        <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-danger w-100 fw-semibold false" href="/Auth/Logout">Đăng
                                    Xuất</a>
                            </div>
                        </div>
                        <?php if ($_Admin == 1) { ?>
                            <div class="col">
                                <div class="px-2">
                                    <a class="btn btn-menu btn-danger w-100 fw-semibold false" href="/Users/Admin">Admin</a>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
                <?php if ($_Login != null && $_Status == 0) { ?>
                    <div class="alert alert-info">
                        <p style="color: white;">
                            <span class="rainbow-text">Kích hoạt ngay để có thể mở khóa các tính năng</span>
                        </p>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#activeModal"
                            class="btn btn-danger rainbow-border">Kích hoạt tài khoản</a>
                    </div>
                <?php } ?>




                <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="my-2">
                    <img alt="Logo" src="/Assets/Images/" class="logo" style="max-width: 200px;">
                </div>
                <div class="fw-semibold mb-3" style="font-size: 18px; color: red; border: 2px solid black; padding: 10px; border-radius: 5px; position: relative; display: inline-block;">
                    <span style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); width: 20px; height: 20px; background-color: red; border-radius: 50%;"></span>
                    Tham gia Ngay Để Nhận Nhiều ƯU Đãi Mới Nhất
                </div>

                <div>
                    <a href="<?= $_Zalo ?>" class="btn btn-menu btn-danger w-100 fw-semibold my-1 change-color">Box Zalo 1</a>
                    <a href="<?= $_ZaloX1 ?>" class="btn btn-menu btn-danger w-100 fw-semibold my-1 change-color">Box Zalo 2</a>
                    <a href="<?= $_ZaloX2 ?>" class="btn btn-menu btn-danger w-100 fw-semibold my-1 change-color">Box Zalo 3</a>
                    <a href="<?= $_ZaloX3 ?>" class="btn btn-menu btn-danger w-100 fw-semibold my-1 change-color">Box Zalo 4</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .change-color {
        transition: background-color 0.3s, color 0.3s;
    }

    .change-color:hover,
    .change-color:focus,
    .change-color.active {
        background-color: orange; /* Màu khi rê chuột vào hoặc click vào */
        color: white; /* Màu chữ khi rê chuột vào hoặc click vào */
    }
</style>

<script>
    document.querySelectorAll('.change-color').forEach(button => {
        button.addEventListener('click', function() {
            // Xóa lớp 'active' khỏi tất cả các nút
            document.querySelectorAll('.change-color').forEach(btn => btn.classList.remove('active'));
            // Thêm lớp 'active' cho nút đã click
            this.classList.add('active');
        });
    });
</script>






                
                <script>
                    document.getElementById("banner").addEventListener("click", function () {
                        window.location.href = "/"; // Chuyển hướng đến trang chủ khi nhấp vào hình ảnh
                    });
                </script>

                <script>
                    $(document).ready(function () {
                        // Chỉ thực hiện các hành động khi trang là trang chính ("/", Home)
                        <?php if ($_Login === null) { ?>
                            if (window.location.pathname === '/') {
                                $('#serverModal').modal('show');

                                $(document).click(function (event) {
                                    if ($(event.target).hasClass('modal')) {
                                        $('#serverModal').modal('hide');
                                    }
                                });

                                $('#serverModal a').click(function () {
                                    $('#serverModal').modal('hide');
                                });
                            }
                        <?php } ?>
                    });
                </script>

                <style>
                    #myModal .modal-content {
                        background-color: #FCE3C6 !important;
                    }

                    #myModal a.btn.btn-menu.btn-danger.w-100.fw-semibold.my-1 {
                        border-radius: 10px;
                        background-color: #8f34f5 !important;
                        color: #ffffff !important;
                        box-shadow: none !important;
                    }

                    /* Hiệu ứng nhấp nháy 7 màu cho chữ */
                    @keyframes rainbow {

                        14% {
                            color: orange;
                        }

                        28% {
                            color: yellow;
                        }

                        48% {
                            color: pink;
                        }

                        84% {
                            color: violet;
                        }

                    }

                    .rainbow-text {
                        animation: rainbow 3s infinite;
                    }

                    /* Hiệu ứng border 7 màu chạy xung quanh nút */
                    @keyframes rainbow-border {
                        0% {
                            border-color: red;
                        }

                        14% {
                            border-color: orange;
                        }

                        28% {
                            border-color: yellow;
                        }

                        42% {
                            border-color: green;
                        }

                        56% {
                            border-color: blue;
                        }

                        70% {
                            border-color: indigo;
                        }

                        84% {
                            border-color: violet;
                        }

                        100% {
                            border-color: red;
                        }
                    }

                    .rainbow-border {
                        animation: rainbow-border 1s infinite;
                    }
                </style>
                <style>
                    .ant-list-item-meta {
                        display: flex;
                        flex: 1 1;
                        align-items: flex-start;
                        max-width: 100%;
                    }

                    .ant-list-item-meta-content {
                        flex: 1 0;
                        width: 0;
                        color: rgba(0, 0, 0, .85);
                    }

                    .ant-list-item-meta-title {
                        margin-bottom: 4px;
                        color: rgba(0, 0, 0, .85);
                        font-size: 14px;
                        line-height: 1.5715;
                    }

                    .ant-list-item-meta-description {
                        color: rgba(0, 0, 0, .45);
                        font-size: 14px;
                        line-height: 1.5715;
                    }
                </style>

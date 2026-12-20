<?php
include '../../Controllers/Header.php';
?>

    
        
            <div class="card">
                <div class="card-body">
                    <div class="row">

                    <div class="row">
    <!-- iOS tf Download -->
    <div class="col-md-4 mt-1">
        <div class="card download-bg suggestion text-center">
            <div class="card-body">
                <h5 class="card-title">Ios Testflight</h5>
                <p class="card-text">Bản TestFlight đang được chuẩn bị.</p>
                <span class="btn btn-secondary mt-1 disabled">Chưa có bản tải</span>
            </div>
        </div>
    </div>
    <!-- iOS Download -->
    <div class="col-md-4 mt-1">
        <div class="card download-bg suggestion text-center">
            <div class="card-body">
                <h5 class="card-title">Windows</h5>
                <p class="card-text">Tải launcher một lần; các bản game PC mới sẽ được cập nhật khi mở launcher.</p>
                <a href="/download/NRO2-Launcher.zip" class="btn btn-danger mt-1">Tải Launcher PC</a>
            </div>
        </div>
    </div>
    <!-- iOS Download -->
    <div class="col-md-4 mt-1">
        <div class="card download-bg suggestion text-center">
            <div class="card-body">
                <h5 class="card-title">Android</h5>
                <p class="card-text">APK thử nghiệm, ký bằng Android Debug.</p>
                <a href="/download/NRO2-test.apk" class="btn btn-danger mt-1">Tải APK</a>
            </div>
        </div>
    </div>
   
<div class="modal fade" id="java" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="my-2">
                    <a href="<?= $_JavaX1 ?>"
                        class="btn btn-menu btn-danger w-100 fw-semibold my-1">JAVA X1</a>
                    <a href="<?= $_JavaX3 ?>"
                        class="btn btn-menu btn-danger w-100 fw-semibold my-1">JAVA X3</a>
                    <a href="<?= $_JavaX5 ?>"
                        class="btn btn-menu btn-danger w-100 fw-semibold my-1">JAVA X5</a>
                    <a href="<?= $_JavaX10 ?>"
                        class="btn btn-menu btn-danger w-100 fw-semibold my-1">JAVA X10</a>
                    <a href="<?= $_JavaX20 ?>"
                        class="btn btn-menu btn-danger w-100 fw-semibold my-1">JAVA X20</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {

        $('[data-bs-toggle="modal"]').click(function (e) {
            e.preventDefault(); // Ngăn chặn liên kết mở trang web khác

            var targetModal = $(this).attr('data-bs-target');

            $(targetModal).modal('show');
        });

        $('.modal .btn-close').click(function () {

            $(this).closest('.modal').modal('hide');
        });
    });
</script>
<?php
include '../../Controllers/Footer.php';
?>

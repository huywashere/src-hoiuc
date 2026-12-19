<?php include 'Controllers/Header.php'; ?>

<?php if ($_Login != null) { ?>
<div class="card">
    <div class="card-body">

        <!-- Phần văn bản để copy cho mục 1 -->
        <div class="text-copy" style="margin: 20px 0; padding: 15px; background-color: #f9f9f9; border: 1px solid #d4af37; border-radius: 10px;">
            <h3 style="color: #2c3e50; margin-bottom: 10px; font-weight: bold;">Danh Sách Giftcode NRO</h3>
            <h4 style="color: #2c3e50; margin-bottom: 10px;"> Đăng Nhập vào game để nhập Giftcode</h4>
            
            <!-- Phần hiển thị Giftcode -->
            <div class="d-flex align-items-center gap-2">
                <div class="flex-grow-1 p-2" style="background-color: #f1f1f1; border: 2px solid #d4af37; border-radius: 8px; display: flex; align-items: center; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    <span style="color: red; font-size: 16px; font-weight: bold; margin-right: 5px;">
                        Code: 1.
                    </span>
                    <span id="refLink1" style="color: #2c3e50; font-size: 16px; font-weight: bold;">
                       tanthu
                       <?php echo $_Id; ?>
                    </span>
                </div>

                <!-- Nút sao chép cho mục 1 -->
                <button onclick="copyToClipboard('refLink1')" class="btn-copy">Sao chép</button>
            </div>
        </div>

        <!-- Phần văn bản để copy cho mục 2-->
        <div style="margin: 20px 0; padding: 15px; background-color: #f9f9f9; border: 1px solid #d4af37; border-radius: 10px;">
            <h3 style="color: #2c3e50; margin-bottom: 10px; font-weight: bold;">Danh sách Giftcode</h3>
            <h4 style="color: #2c3e50; margin-bottom: 10px;">Đăng Nhập vào game để nhập Giftcode</h4>
            
            <!-- Phần hiển thị Giftcode 2 -->
            <div class="d-flex align-items-center gap-2">
                <div class="flex-grow-1 p-2" style="background-color: #f1f1f1; border: 2px solid #d4af37; border-radius: 8px; display: flex; align-items: center; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    <span style="color: red; font-size: 16px; font-weight: bold; margin-right: 5px;">
                        Code: 2.
                    </span>
                    <span id="refLink2" style="color: #2c3e50; font-size: 16px; font-weight: bold;">
                        open
                    </span>
                </div>                                                                                           
                <!-- Nút sao chép cho mục 2 -->
                <button onclick="copyToClipboard('refLink2')" class="btn-copy">Sao chép</button>
            </div>
        </div>

        <!-- Phần hiển thị Giftcode 3-->
        <div style="margin: 20px 0; padding: 15px; background-color: #f9f9f9; border: 1px solid #d4af37; border-radius: 10px;">
            <h3 style="color: #2c3e50; margin-bottom: 10px; font-weight: bold;">Danh sách Giftcode</h3>
            <h4 style="color: #2c3e50; margin-bottom: 10px;">Đăng Nhập vào game để nhập Giftcode</h4>
            
            <!-- Phần hiển thị Giftcode 3-->
            <div class="d-flex align-items-center gap-2">
                <div class="flex-grow-1 p-2" style="background-color: #f1f1f1; border: 2px solid #d4af37; border-radius: 8px; display: flex; align-items: center; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    <span style="color: red; font-size: 16px; font-weight: bold; margin-right: 5px;">
                        Code: 3.
                    </span>
                    <span id="refLink2" style="color: #2c3e50; font-size: 16px; font-weight: bold;">
                        thoivang
                    </span>
                </div>                                                                                           
                <!-- Nút sao chép cho mục 2 -->
                <button onclick="copyToClipboard('refLink2')" class="btn-copy">Sao chép</button>
            </div>
        </div>





    </div>
</div>

<script>
    function copyToClipboard(refLinkId) {
        // Lấy chỉ phần URL từ đoạn văn bản
        var refLink = document.getElementById(refLinkId).innerText;
        navigator.clipboard.writeText(refLink).then(function() {
            alert("Đã sao chép link giới thiệu!");
        }, function(err) {
            console.error("Không thể sao chép liên kết: ", err);
        });
    }
</script>

<?php } else { ?>
    <center><h2>Bạn phải đăng nhập mới xem được Gifcode</h2></center>
<?php } ?>

<?php include 'Controllers/Footer.php'; ?>

<!-- CSS -->
<style>
    .btn-copy {
        padding: 10px 20px;
        font-size: 16px;
        background-color: #d4af37;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        white-space: nowrap;
    }

    /* Điều chỉnh cho các màn hình nhỏ */
    @media (max-width: 576px) {
        .d-flex {
            flex-direction: column;
        }

        .flex-grow-1 {
            width: 100%; /* Đảm bảo box chứa link sẽ chiếm toàn bộ chiều rộng */
        }

        .btn-copy {
            width: 100%; /* Nút sao chép sẽ chiếm toàn bộ chiều rộng */
            padding: 12px; /* Điều chỉnh padding cho dễ bấm */
        }
    }
</style>

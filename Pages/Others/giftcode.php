<?php
// Bao gồm các tệp cần thiết
include '../../Controllers/Header.php';
require_once '../../Controllers/Connections.php';
require_once '../../Controllers/Configs.php';
?>

<div class="card shadow-sm mt-4">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <!-- Hình ảnh minh họa -->
            <div class="post-image d-none d-sm-block me-3">
                <img src="../../Assets/Images/manhbluesongku.png" alt="Game Image" class="img-fluid rounded">
            </div>

            <!-- Nội dung chi tiết -->
            <div class="post-detail flex-fill">
                <h5 class="fw-bold text-primary mb-3">
                    🎁 <span class="text-uppercase">Gift-Code
                </h5>
                <div class="post-content">
                    <ul class="list-group">
                        <?php
                        // Danh sách giftcode
                        $giftcodes = [
                            "Danh Sách code Bản Test:",
                            "- 🎖️ hoiuc",
                            "- 💎 hoiuc1",
                            "- 🛹 hoiuc2",
                            "- 🎁 hoiuc3",
                            "- ✨ 1 hoiuc4",
                            "- 🎉 1 hoiuc5:",
                            "  + 🤖 hoiuc6",
                            "  + 🤖 hoiuc7",
                            "  + 📦 hoiuc8",
                            "  + 📦 hoiuc9",
                            "  + 🧵 hoiuc10",
                            "  + 🖤 Chúc mọi người những ngày cuối năm vui vẻ!! "
                        ];

                        // Hiển thị danh sách giftcode
                        foreach ($giftcodes as $index => $code) {
                            // Phân biệt dòng tiêu đề
                            if ($index === 0 || strpos($code, ":") !== false) {
                                echo "<li class='list-group-item bg-light fw-bold'>" . htmlspecialchars($code) . "</li>";
                            } else {
                                echo "<li class='list-group-item'>" . htmlspecialchars($code) . "</li>";
                            }
                        }
                        ?>
                    </ul>
                    <p class="mt-4 text-muted">
                        📢 <strong>Chú ý:</strong> Chúng tôi sẽ tiếp tục cập nhật thêm nhiều giftcode mới. 
                        <span class="text-primary">Chúc các bạn chơi game vui vẻ!</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Bao gồm Footer
include '../../Controllers/Footer.php';
?>

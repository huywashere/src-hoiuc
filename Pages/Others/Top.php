<?php
include '../../Controllers/Header.php';
?>

<div class="card">
    <div class="card-body">
        <div class="card-body py-4">
            <div class="text-center text-danger h3">BẢNG XẾP HẠNG ĐUA TOP </div>
            <div class="d-flex justify-content-center">
                <div class="btn-group">
                   <button type="button" class="btn btn-outline-success fw-semibold active"
                        style="border:1px solid #9e09e8 !important; color: #9e09e8; background-color: #f3e6f5;" 
                        id="caothu" data-target="caothu1">Sức Mạnh
                    </button>
                    <button type="button" class="btn btn-outline-success fw-semibold"
                        style="border:1px solid #9e09e8 !important; color: #9e09e8; background-color: #f3e6f5;" 
                        id="luong" data-target="luong1">Top Nạp
                    </button>
                    <button type="button" class="btn btn-outline-success fw-semibold"
                        style="border:1px solid #9e09e8 !important; color: #9e09e8; background-color: #f3e6f5;" 
                        id="nhiemvu" data-target="nhiemvu1">Nhiệm vụ
                    </button>
                </div>
            </div>

            <!-- Bảng BXH Nạp Tiền -->
            <?php
            // Truy vấn SQL
            $query = "SELECT player.name AS character_name, account.tongnap
                      FROM account
                      LEFT JOIN player ON account.id = player.account_id
                      ORDER BY account.tongnap DESC
                      LIMIT 10";

            // Chuẩn bị và thực thi truy vấn
            $stmt = $conn->prepare($query);
            $stmt->execute();

            // Đếm số lượng dòng trả về
            $num = $stmt->rowCount();

            // Kiểm tra xem có dữ liệu trả về không
            if ($num > 0) {
                // Bắt đầu in ra bảng HTML
                echo '<table class="table table-striped table-hover table-bordered table-responsive mt-3 text-center" id="luong1">
                        <thead>
                            <tr>
                                <th>TOP</th>
                                <th>Nhân vật</th>
                                <th>Tổng Nạp</th>
                                <th>Danh Sách Quà Top</th> <!-- Cột mới -->
                            </tr>
                        </thead>
                        <tbody>';

                // Biến stt để đánh số thứ tự
                $stt = 1;

                // Lặp qua từng hàng kết quả
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    // Kiểm tra xem trường name có giá trị không
                    $character_name = !empty($row['character_name'])
                        ? htmlspecialchars($row['character_name'], ENT_QUOTES, 'UTF-8')
                        : 'Chưa tạo nhân vật';
                    // Format lại số tổng nạp với dấu phân cách hàng nghìn và ký hiệu đồng
                    $formatted_tongnap = number_format($row['tongnap'], 0, ',', '.') . 'đ';
                    // Lấy danh sách quà cho từng hạng
                    $gifts = getGiftsForTopNaps($stt);
                    // In ra từng hàng dữ liệu
                    echo '<tr>
                            <td class="text-danger fw-bold">' . $stt . '</td>
                            <td class="text-danger fw-bold">' . $character_name . '</td>
                            <td class="text-danger fw-bold">' . $formatted_tongnap . '</td>
                            <td class="text-danger fw-bold">' . $gifts . '</td> <!-- Hiển thị quà -->
                          </tr>';
                    // Tăng số thứ tự lên 1 sau mỗi lần lặp
                    $stt++;
                }

                // Kết thúc bảng HTML
                echo '</tbody>
                      </table>';
            } else {
                // Nếu không có dữ liệu trả về
                echo '<p>Không có dữ liệu để hiển thị</p>';
            }
            ?>

            <!-- Bảng BXH Nhiệm vụ -->
<table class="table table-striped table-hover table-bordered table-responsive mt-3 text-center" id="nhiemvu1">
    <thead>
        <tr>
            <th>TOP</th>
            <th>Nhân vật</th>
            <th>Nhiệm vụ</th>
            <th>Danh Sách Quà Top</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Câu truy vấn SQL để lấy dữ liệu từ bảng player
        $query = "SELECT name, data_task FROM player";

        // Chuẩn bị và thực thi truy vấn
        $stmt = $conn->prepare($query);
        $stmt->execute();

        // Lấy tất cả kết quả
        $players = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Khởi tạo mảng chứa thông tin nhiệm vụ
        $player_tasks = [];

        // Duyệt qua từng bản ghi và tính toán điểm nhiệm vụ
        foreach ($players as $row) {
            // Giải mã JSON từ cột data_task
            $data_task_array = json_decode($row['data_task'], true);

            // Lấy giá trị thứ 2 trong mảng hoặc trả về 0 nếu không tồn tại
            $task_value = isset($data_task_array[1]) ? $data_task_array[1] : 0;

            // Thêm vào mảng với điểm số và thông tin người chơi
            $player_tasks[] = [
                'name' => $row['name'],
                'task_value' => $task_value
            ];
        }

        // Sắp xếp mảng theo điểm số giảm dần
        usort($player_tasks, function ($a, $b) {
            return $b['task_value'] <=> $a['task_value'];
        });

        // Giới hạn hiển thị tối đa 10 người chơi
        $player_tasks = array_slice($player_tasks, 0, 10);

        // Biến đánh số thứ tự TOP
        $rank = 1;

        // Hiển thị từng người chơi trong bảng
        foreach ($player_tasks as $player) {
            // Định dạng điểm số với dấu phân cách hàng nghìn
            $formatted_task_value = number_format($player['task_value'], 0, ',', ',');

            // Lấy danh sách quà cho TOP hiện tại
            $gifts = getGiftsForTopNV($rank);

            // Hiển thị thông tin người chơi
            echo "
            <tr>
                <td class='text-danger fw-bold'>{$rank}</td>
                <td class='text-danger fw-bold'>{$player['name']}</td>
                <td class='text-danger fw-bold'>{$formatted_task_value}</td>
                <td class='text-danger fw-bold'>{$gifts}</td>
            </tr>";

            // Tăng thứ hạng cho dòng tiếp theo
            $rank++;
        }

                    // Hàm lấy quà cho top Nhiệm vụ
                    function getGiftsForTopNV($topRank) {
                        if ($topRank == 1) {
                            return "<li>👑</li>";
                        } else if ($topRank == 2) {
                            return "<li>🎁</li>";
                        } else if ($topRank == 3) {
                            return " <li>💰</li>";
                        } else {
                            return " <li>🪙</li>";
                        }
                    

                   }
                    

                    // Hàm lấy quà cho top Nạp tiền
                    function getGiftsForTopNaps($topRank) {
                        if ($topRank == 1) {
                            return "<li>👑</li>";
                        } else if ($topRank == 2) {
                            return "<li>🎁</li>";
                        } else if ($topRank == 3) {
                            return "<li>💰</li>";
                        } else {
                            return "<li>🪙</li>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Bổ sung mã JavaScript để quản lý sự kiện và hiển thị bảng tương ứng
    document.addEventListener('DOMContentLoaded', function() {
        var buttons = document.querySelectorAll('.btn-group button');
        buttons.forEach(function(button) {
            button.addEventListener('click', function() {
                var target = this.getAttribute('data-target');
                document.querySelectorAll('.table').forEach(function(table) {
                    table.style.display = 'none'; // Ẩn tất cả các bảng
                });
                document.getElementById(target).style.display = 'table'; // Hiển thị bảng được chọn
            });
        });

        // Hiển thị bảng đầu tiên theo mặc định
        buttons[0].click();
    });
// Lắng nghe sự kiện nhấp vào nút
    document.querySelectorAll('.btn-group button').forEach(function (button) {
        button.addEventListener('click', function () {
            // Đặt lại màu nền cho tất cả các nút
            document.querySelectorAll('.btn-group button').forEach(function (btn) {
                btn.classList.remove('active');
                btn.style.backgroundColor = "#f3e6f5"; // Màu nền mặc định
                btn.style.color = "#9e09e8"; // Màu chữ mặc định
            });

            // Đổi màu cho nút đang được nhấn
            this.classList.add('active');
            this.style.backgroundColor = "#ffcc00"; // Màu nền khi nhấn
            this.style.color = "#fff"; // Màu chữ khi nhấn
        });

        // Thêm sự kiện rê chuột để đổi màu nền
        button.addEventListener('mouseover', function () {
            if (!this.classList.contains('active')) {
                this.style.backgroundColor = "#ffcc00"; // Màu nền khi rê chuột
                this.style.color = "#fff"; // Màu chữ khi rê chuột
            }
        });

        // Khôi phục màu nền khi không rê chuột
        button.addEventListener('mouseout', function () {
            if (!this.classList.contains('active')) {
                this.style.backgroundColor = "#f3e6f5"; // Màu nền mặc định
                this.style.color = "#9e09e8"; // Màu chữ mặc định
            }
        });
    });
</script>
<?php
include '../../Controllers/Footer.php';
?>

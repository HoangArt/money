<?php
include "config.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

/* ===== TỔNG THU NHẬP ===== */
$stmt = $conn->prepare("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE type = 'income' AND user_id = ?
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalIncome = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

/* ===== TỔNG CHI TIÊU ===== */
$stmt = $conn->prepare("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE type = 'expense' AND user_id = ?
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalExpense = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$balance = $totalIncome - $totalExpense;

/* ===== DỮ LIỆU BIỂU ĐỒ ===== */
$stmt = $conn->prepare("
    SELECT category, SUM(amount) AS total
    FROM transactions
    WHERE type = 'expense' AND user_id = ?
    GROUP BY category
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$categoryData = $stmt->get_result();

$categories = [];
$amounts = [];

while ($row = $categoryData->fetch_assoc()) {
    $categories[] = $row['category'] ?? 'Khác';
    $amounts[] = $row['total'];
}

$hasChartData = count($amounts) > 0 && array_sum($amounts) > 0;


/* ===== LỊCH SỬ GIAO DỊCH ===== */
$stmt = $conn->prepare("
    SELECT id, type, category, amount, description, created_at
    FROM transactions
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$transactions = $stmt->get_result();

/* ===== THÔNG TIN USER ===== */
$stmt = $conn->prepare("SELECT name, email, created_at FROM users WHERE id=?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>SmartMoney</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/theme.css">
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- Header -->
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">SmartMoney</h3>

            <div class="d-flex align-items-center gap-2">
                <!-- Thông tin cá nhân -->
                <button class="btn btn-sm btn-outline-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#profileModal">
                    👤 Tài khoản
                </button>

                <!-- Nút Light/Dark -->
                <button id="themeToggle" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-moon"></i>
                </button>

                <!-- Nút Logout -->
                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Tab -->
    <div class="mt-4 text-center">
        <button id="btnDashboard"
            class="btn btn-primary me-2"
            onclick="showDashboard()">
            <i class="bi bi-speedometer2"></i>
            Tổng quan
        </button>

        <button id="btnHistory"
            class="btn btn-outline-primary"
            onclick="showHistory()">
            <i class="bi bi-clock-history"></i>
            Lịch sử giao dịch
        </button>
    </div>

    <!-- Tổng quan -->
    <div class="container py-4" id="dashboardSection">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card card-balance">
                    <p>Số dư hiện tại</p>
                    <h2><?= number_format($balance) ?> đ</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-income">
                    <p>Thu nhập</p>
                    <h4>+<?= number_format($totalIncome) ?> đ</h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-expense">
                    <p>Chi tiêu</p>
                    <h4>-<?= number_format($totalExpense) ?> đ</h4>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card chart-card text-center">
                    <h6>Phân bổ chi tiêu</h6>

                    <?php if (!$hasChartData): ?>
                        <p class="text-muted mt-3">
                            Chưa có dữ liệu để hiển thị biểu đồ
                        </p>
                    <?php else: ?>
                        <canvas id="pieChart"></canvas>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card chart-card text-center">
                    <h6>Chi tiêu theo danh mục</h6>

                    <?php if (!$hasChartData): ?>
                        <p class="text-muted mt-3">
                            Chưa có dữ liệu để hiển thị biểu đồ
                        </p>
                    <?php else: ?>
                        <canvas id="barChart"></canvas>
                    <?php endif; ?>
                </div>
            </div>
        </div>



    </div>

    <!-- Lịch sử giao dịch -->
    <div id="historySection" class="container py-4 mt-3" style="display:none;">
        <div class="card">
            <h6 class="mb-3">Lịch sử giao dịch</h6>

            <?php if ($transactions->num_rows == 0): ?>
                <p class="text-muted">Chưa có giao dịch nào</p>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php while ($row = $transactions->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center transaction-item"
                            data-bs-toggle="modal"
                            data-bs-target="#transactionDetailModal"
                            data-id="<?= $row['id'] ?>"
                            data-type="<?= $row['type'] ?>"
                            data-category="<?= htmlspecialchars($row['category']) ?>"
                            data-amount="<?= $row['amount'] ?>"
                            data-description="<?= htmlspecialchars($row['description']) ?>"
                            data-date="<?= date("d/m/Y", strtotime($row['created_at'])) ?>">

                            <!-- Icon + Danh mục -->
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-4">
                                    <?= $row['type'] == 'income' ? '💰' : '🛒' ?>
                                </span>
                                <strong><?= htmlspecialchars($row['category']) ?></strong>
                            </div>

                            <!-- Số tiền -->
                            <span class="<?= $row['type'] == 'income' ? 'text-success' : 'text-danger' ?>">
                                <?= $row['type'] == 'income' ? '+' : '-' ?>
                                <?= number_format($row['amount']) ?> đ
                            </span>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <button class="btn btn-add mt-4" data-bs-toggle="modal" data-bs-target="#addModal">+</button>

    <footer class="app-footer mt-5">
        <div class="container text-center">
            <small>
                © <?= date("Y") ?> <strong>SmartMoney</strong> · Quản lý chi tiêu cá nhân
                <span class="mx-2">|</span>
                <span class="text-muted">Made with ❤️</span>
            </small>
        </div>
    </footer>

    <?php include "modal/modal_add.php"; ?>
    <?php include "modal/modal_profile.php"; ?>
    <?php include "modal/modal_logout.php"; ?>
    <?php include "modal/modal_transaction_detail.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php if ($hasChartData): ?>
        <script>
            const labels = <?= json_encode($categories) ?>;
            const dataValues = <?= json_encode($amounts) ?>;

            const getTextColor = () =>
                document.documentElement.getAttribute("data-theme") === "dark" ?
                "#fff" :
                "#0f172a";

            new Chart(document.getElementById("pieChart"), {
                type: "doughnut",
                data: {
                    labels,
                    datasets: [{
                        data: dataValues,
                        backgroundColor: ['#f87171', '#60a5fa', '#facc15', '#34d399', '#a78bfa']
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: getTextColor()
                            }
                        }
                    }
                }
            });

            new Chart(document.getElementById("barChart"), {
                type: "bar",
                data: {
                    labels,
                    datasets: [{
                        data: dataValues,
                        borderRadius: 10
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: getTextColor()
                            }
                        }
                    }
                }
            });
        </script>
    <?php endif; ?>

    <script>
        function showDashboard() {
            document.getElementById("dashboardSection").style.display = "block";
            document.getElementById("historySection").style.display = "none";

            document.getElementById("btnDashboard").classList.add("btn-primary");
            document.getElementById("btnDashboard").classList.remove("btn-outline-primary");

            document.getElementById("btnHistory").classList.add("btn-outline-primary");
            document.getElementById("btnHistory").classList.remove("btn-primary");
        }

        function showHistory() {
            document.getElementById("dashboardSection").style.display = "none";
            document.getElementById("historySection").style.display = "block";

            document.getElementById("btnHistory").classList.add("btn-primary");
            document.getElementById("btnHistory").classList.remove("btn-outline-primary");

            document.getElementById("btnDashboard").classList.add("btn-outline-primary");
            document.getElementById("btnDashboard").classList.remove("btn-primary");
        }
    </script>

    <script>
        let editMode = false;

        document.querySelectorAll(".transaction-item").forEach(item => {
            item.addEventListener("click", () => {
                editMode = false;
                toggleEdit(false);

                document.getElementById("editId").value = item.dataset.id;

                document.getElementById("viewType").innerText =
                    item.dataset.type === "income" ? "Thu nhập" : "Chi tiêu";
                document.getElementById("editType").value = item.dataset.type;

                document.getElementById("viewCategory").innerText = item.dataset.category;
                document.getElementById("editCategory").value = item.dataset.category;

                document.getElementById("viewAmount").innerText =
                    Number(item.dataset.amount).toLocaleString() + " đ";
                document.getElementById("editAmount").value = item.dataset.amount;

                document.getElementById("viewDescription").innerText =
                    item.dataset.description || "Không có";
                document.getElementById("editDescription").value =
                    item.dataset.description || "";

                document.getElementById("viewDate").innerText = item.dataset.date;

                document.getElementById("deleteBtn").href =
                    "delete_transaction.php?id=" + item.dataset.id;
            });
        });

        document.getElementById("btnEdit").onclick = () => {
            editMode = true;
            toggleEdit(true);
        };

        document.getElementById("btnCancel").onclick = () => {
            editMode = false;
            toggleEdit(false);
        };

        document.getElementById("btnSave").onclick = () => {
            const data = new FormData();
            data.append("id", document.getElementById("editId").value);
            data.append("type", document.getElementById("editType").value);
            data.append("category", document.getElementById("editCategory").value);
            data.append("amount", document.getElementById("editAmount").value);
            data.append("description", document.getElementById("editDescription").value);

            fetch("update_transaction.php", {
                    method: "POST",
                    body: data
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        location.reload();
                    } else {
                        alert("Lỗi cập nhật");
                    }
                });
        };

        function toggleEdit(isEdit) {
            document.querySelectorAll("[id^=view]").forEach(el => {
                el.classList.toggle("d-none", isEdit);
            });
            document.querySelectorAll("[id^=edit]").forEach(el => {
                el.classList.toggle("d-none", !isEdit);
            });

            document.getElementById("btnEdit").classList.toggle("d-none", isEdit);
            document.getElementById("btnSave").classList.toggle("d-none", !isEdit);
            document.getElementById("btnCancel").classList.toggle("d-none", !isEdit);
        }
    </script>

    <script src="assets/js/theme.js"></script>
</body>

</html>
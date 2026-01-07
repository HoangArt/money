<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">👤 Thông tin tài khoản</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Họ tên</th>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                    </tr>
                    <tr>
                        <th>Ngày tạo</th>
                        <td><?= date("d/m/Y", strtotime($user['created_at'])) ?></td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <a href="edit_profile.php" class="btn btn-primary">
                    Sửa thông tin
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Đóng
                </button>
            </div>

        </div>
    </div>
</div>
<!-- MODAL EDIT TRANSACTION -->
<div class="modal fade" id="editTransactionModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="transaction_update.php">
            <div class="modal-header">
                <h5 class="modal-title">Chỉnh sửa giao dịch</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="id" id="edit-id">

                <div class="mb-2">
                    <label>Loại</label>
                    <select name="type" id="edit-type" class="form-select">
                        <option value="income">Thu nhập</option>
                        <option value="expense">Chi tiêu</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label>Danh mục</label>
                    <input type="text" name="category" id="edit-category" class="form-control">
                </div>

                <div class="mb-2">
                    <label>Số tiền</label>
                    <input type="number" name="amount" id="edit-amount" class="form-control">
                </div>

                <div class="mb-2">
                    <label>Ghi chú</label>
                    <input type="text" name="note" id="edit-note" class="form-control">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Lưu</button>

                <a href="#" id="deleteLink"
                   class="btn btn-outline-danger"
                   onclick="return confirm('Xóa giao dịch này?')">
                    Xóa
                </a>
            </div>
        </form>
    </div>
</div>

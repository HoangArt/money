<div class="modal fade" id="transactionDetailModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content dark">
            <div class="modal-header">
                <h5>Chi tiết giao dịch</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="editId">

                <!-- LOẠI -->
                <div class="mb-2">
                    <strong>Loại:</strong>
                    <span id="viewType"></span>

                    <select id="editType" class="form-select d-none">
                        <option value="income">Thu nhập</option>
                        <option value="expense">Chi tiêu</option>
                    </select>
                </div>

                <!-- DANH MỤC -->
                <div class="mb-2">
                    <strong>Danh mục:</strong>
                    <span id="viewCategory"></span>

                    <input id="editCategory"
                           class="form-control d-none">
                </div>

                <!-- SỐ TIỀN -->
                <div class="mb-2">
                    <strong>Số tiền:</strong>
                    <span id="viewAmount"></span>

                    <input id="editAmount"
                           type="number"
                           class="form-control d-none">
                </div>

                <!-- GHI CHÚ -->
                <div class="mb-2">
                    <strong>Ghi chú:</strong>
                    <span id="viewDescription"></span>

                    <textarea id="editDescription"
                              class="form-control d-none"></textarea>
                </div>

                <!-- NGÀY -->
                <div class="mb-2">
                    <strong>Ngày:</strong>
                    <span id="viewDate"></span>
                </div>
            </div>

            <div class="modal-footer">
                <button id="btnEdit" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Sửa
                </button>

                <button id="btnSave" class="btn btn-success d-none">
                    <i class="bi bi-check"></i> Lưu
                </button>

                <button id="btnCancel" class="btn btn-secondary d-none">
                    Hủy
                </button>

                <a id="deleteBtn"
                   class="btn btn-danger"
                   onclick="return confirm('Xóa giao dịch này?')">
                    <i class="bi bi-trash"></i>
                </a>
            </div>
        </div>
    </div>
</div>
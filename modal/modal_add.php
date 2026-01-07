<div class="modal fade" id="addModal">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content dark" method="POST" action="add_transaction.php">
      <div class="modal-header">
        <h5>Thêm giao dịch mới</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <select name="type" class="form-select mb-3">
          <option value="expense">Chi tiêu</option>
          <option value="income">Thu nhập</option>
        </select>

        <input type="number" name="amount" class="form-control mb-3" placeholder="Số tiền" required>

        <input type="text" name="description" class="form-control mb-3" placeholder="Mô tả">

        <select name="category" class="form-select mb-3">
          <option>Ăn uống</option>
          <option>Di chuyển</option>
          <option>Mua sắm</option>
          <option>Giải trí</option>
          <option>Khác</option>
        </select>

        <input type="date" name="trans_date" class="form-control" value="<?= date('Y-m-d') ?>">
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary w-100">Lưu giao dịch</button>
      </div>
    </form>
  </div>
</div>
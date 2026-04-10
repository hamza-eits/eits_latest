<!-- Image Preview Modal -->
<div class="modal fade" id="itemImageModal" tabindex="-1" role="dialog" aria-labelledby="itemImageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="itemImageModalLabel">Item Image</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body text-center">
        <img id="itemImagePreview" src="" alt="Item Image" class="img-fluid mb-3" />

        <input type="file" id="itemImageFile" class="form-control mb-3">
        <input type="hidden" id="currentItemId">

        <button type="button" class="btn btn-primary" id="updateItemImageBtn">Update Image</button>
      </div>
    </div>
  </div>
</div>
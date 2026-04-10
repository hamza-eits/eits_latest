<div class="d-flex align-items-center col-actions">
  <div class="dropdown">
    <a class="action-set show" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
      <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end">

      <li>
        <a href="{{ route('quotation.show', $row->id) }}" class="dropdown-item">
          <i class="bx bx-show font-size-16 text-primary me-1"></i> View
        </a>
      </li>

      <li>
        <a href="{{ route('quotation.pdf', $row->id) }}" class="dropdown-item">
          <i class="bx bx-file font-size-16 text-secondary me-1"></i> Pdf
        </a>
      </li>
      
    </ul>
  </div>
</div>

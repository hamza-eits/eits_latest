@if ($row->is_locked)
  <a href="{{ route('boq.show', $row->id) }}" class="dropdown-item">
    <i class="bx bx-show font-size-16 text-primary me-1"></i> View
  </a>
@else
  <div class="d-flex align-items-center col-actions">
    <div class="dropdown">
      <a class="action-set show" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
        <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">

        @if ($row->status === 'approved' && blank($row->reference_sale_invoice_id))
          <li>
            <a href="{{ route('boq.createSaleInvoice', $row->id) }}" class="dropdown-item">
              <i class="bx bx-plus font-size-16 text-success me-1"></i> Sale Invoice
            </a>
          </li>
        @endif

        <li>
          <a href="{{ route('boq.show', $row->id) }}" class="dropdown-item">
            <i class="bx bx-show font-size-16 text-primary me-1"></i> View
          </a>
        </li>
        <li>
          <a href="{{ route('boq.edit', $row->id) }}" class="dropdown-item">
            <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
          </a>
        </li>
        <li>
          <a href="javascript:void(0)" onclick="deleteBoq({{ $row->id }})" class="dropdown-item">
            <i class="bx bx-trash font-size-16 text-danger me-1"></i> Delete
          </a>
        </li>
        <li>
          <a href="javascript:void(0)" onclick="replicateRecord({{ $row->id }})" class="dropdown-item">
            <i class="bx bx-copy font-size-16 text-warning me-1"></i> Replicate
          </a>
        </li>
        <li>
          <a href="javascript:void(0)" onclick="reviseRecord({{ $row->id }})" class="dropdown-item">
            <i class="bx bx-sync font-size-16 text-info me-1"></i> Revise
          </a>
        </li>
        <li>
          <a href="{{ route('boq.pdf', $row->id) }}" class="dropdown-item">
            <i class="bx bx-file font-size-16 text-secondary me-1"></i> Pdf
          </a>
        </li>
      </ul>
    </div>
  </div>
@endif

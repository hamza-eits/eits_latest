<div class="d-flex align-items-center col-actions">
    <div class="dropdown">
        <a class="action-set show" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
            @if ($row->is_posted == 0)
                <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
            @else
                <i class="fa fa-lock text-warning" aria-hidden="true" title="Posted"></i>
            @endif
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a href="{{ route('purchase-invoice.show', $row->id) }}" class="dropdown-item">
                    <i class="bx bx-show font-size-16 text-primary me-1"></i> View
                </a>
            </li>
            <li>
                <a href="{{ route('purchase-invoice-return.create', ['invoice_master_id' => $row->id]) }}" class="dropdown-item">
                    <i class="bx bx-show font-size-16 text-warning me-1"></i> Return
                </a>
            </li>
            @if ($row->is_posted == 0)
                <li>
                    <a href="{{ route('purchase-invoice.edit', $row->id) }}" class="dropdown-item">
                        <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="deletePurchaseInvoice({{ $row->id }})" class="dropdown-item">
                        <i class="bx bx-trash font-size-16 text-danger me-1"></i> Delete
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="posting({{ $row->id }})" class="dropdown-item">
                        <i class="bx bx-lock font-size-16 text-success me-1"></i> Posting
                    </a>
                </li>
            @endif
        </ul>
    </div>
</div>

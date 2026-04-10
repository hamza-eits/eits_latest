 <div class="d-flex align-items-center col-actions">
   <div class="dropdown">
     <a class="action-set show" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
       <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
     </a>
     <ul class="dropdown-menu dropdown-menu-end">
       @if ($row->is_posted == 1)
         {{-- <li>
           <a href="{{ route('sale-invoice.show', $row->id) }}" class="dropdown-item">
             <i class="bx bx-show font-size-16 text-primary me-1"></i> View Invoice
           </a>
         </li> --}}
         <a href="javascript:void(0)" 
          onclick="openInvoiceModal('{{ route('sale-invoice.show', $row->id) }}')" 
          class="dropdown-item">
            <i class="bx bx-show font-size-16 text-primary me-1"></i> View Invoice
        </a>
         <li>
           <a href="javascript:void(0)" onclick="createReceipt({{ $row->id }})" class="dropdown-item">
             <i class="bx bx-plus font-size-16 text-success me-1"></i> Create Receipt
           </a>
         </li>
       @else
         <li>
           <a href="{{ route('sale-invoice.show', $row->id) }}" class="dropdown-item">
             <i class="bx bx-show font-size-16 text-primary me-1"></i> View
           </a>
         </li>

         <li>
           <a href="{{ route('sale-invoice.edit', $row->id) }}" class="dropdown-item d-none">
             <i class="bx bx-pencil font-size-16 text-secondary me-1"></i> Edit
           </a>
         </li>
         <li>
           <a href="javascript:void(0)" onclick="deleteSaleInvoice({{ $row->id }})" class="dropdown-item">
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

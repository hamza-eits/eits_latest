
        <ul class="verti-timeline list-unstyled">
           @forelse ($data as $row)
            <li class="event-list">
                <div class="event-timeline-dot">
                    <i class="bx bx-right-arrow-circle font-size-18"></i>
                </div>
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <h5 class="font-size-14">{{ $row->date.' '.$row->time }} <i class="bx bx-right-arrow-alt font-size-16 text-primary align-middle ms-2"></i></h5>
                    </div>
                    <div class="flex-grow-1">
                        <div>
                            <strong>Remarks:</strong> {{ $row->remarks }}
                        </div>
                        @if($row->notes)
                        <div class="text-muted mt-1">
                            <strong>Notes:</strong> {{ $row->notes }}
                        </div>
                        @endif
                    </div>
                    <div class="ms-auto">
                        <div>
                           <button data-id="{{ $row->id }}"  class="row-delete-follow-up btn btn-sm btn-danger"><span class="bx bx-trash"></span> </button>
                        </div>
                    </div>
                </div>
            </li>

            @empty

            <li class="text-center text-danger">
                No follow-ups have been added yet
            </li>

           @endforelse
          
            
        </ul>

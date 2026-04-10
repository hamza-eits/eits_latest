@extends('template.tmp')
@section('title', 'Job Edit')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="d-flex justify-content-end mb-2">


                    <a 
                        href="{{ route('boq.show', $job->boq_id) }}" 
                         target="_blank"
                        class="btn btn-outline-primary mx-2">
                        <span class="bx bx-show"></span> BOQ 
                    </a>
                    <a 
                        href="{{ route('sale-invoice.show', $job->sale_invoice_id) }}" 
                        target="_blank"
                        class="btn btn-outline-success mx-2">
                        <span class="bx bx-show"></span> Sale Invoice
                    </a>
                </div>

                @include('crm.jobs.edit.information')

                <div class="row">
                    <div class="col-md-8">
                        @include('crm.jobs.edit.job_activities')
                    </div>
                    <div class="col-md-4">
                        @include('crm.jobs.edit.job_members')
                    </div>
                </div>
                

               <div class="row d-none">
                    <div class="col-md-8">
                        @include('crm.jobs.edit.job_expenses')
                    </div>    
               </div>
                
             
            </div>
         </div>
    </div>


    <!-- Delete Member -->
        <div class="modal fade" id="remove-member">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4>Remove Member</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p>Are you sure you want to remove this member?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="remove-member-btn">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    
    <!-- /Delete Member -->

    <!-- Delete Expense -->
        <div class="modal fade" id="remove-expense">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4>Remove Expense</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p>Are you sure you want to remove this expense?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="remove-expense-btn">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    
    <!-- /Delete Expense -->

    <!-- Delete Activity -->
        <div class="modal fade" id="remove-activity">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4>Remove Activity</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p>Are you sure you want to remove this activity?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="remove-activity-btn">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    
    <!-- /Delete Activity -->
    
    @include('crm.jobs.edit.js')

@endsection

<div class="modal fade" id="edit-lead">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Edit Lead</h4>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            
                        </button>
                    </div>


                    <div class="modal-body custom-modal-body">


                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" data-bs-toggle="tab" href="#profile" role="tab" aria-selected="false" tabindex="-1">
                                    <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                    <span class="d-none d-sm-block">Profile</span>    
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#activity" role="tab" aria-selected="false" tabindex="-1">
                                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                    <span class="d-none d-sm-block">Activity</span>    
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#follow-up" role="tab" aria-selected="false" tabindex="-1">
                                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                    <span class="d-none d-sm-block">Follow Up</span>    
                                </a>
                            </li>
                            
                        </ul>


                        <!-- Tab panes -->
                        <div class="tab-content p-3 text-muted">
                            <div class="tab-pane active" id="profile" role="tabpanel">
                                

                                @include('crm.leads.modal.edit_sections.profile')

                            </div>
                            <div class="tab-pane" id="activity" role="tabpanel">
                                @include('crm.leads.modal.edit_sections.activity')
                            </div>
                            <div class="tab-pane" id="follow-up" role="tabpanel">
                                @include('crm.leads.modal.edit_sections.follow_ups')
                            </div>
                            
                        </div>

                    </div>

                   


                </div>
            </div>
        </div>
    </div>
</div>
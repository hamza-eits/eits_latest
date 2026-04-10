@extends('template.tmp')
@section('title', 'Job')

@section('content')
  <div class="main-content">
    <div class="page-content">
      <div class="container-fluid">
        <!-- start page title -->



        <div class="row">

          <!-- start of card -->
          <div class="col-md-3">
            <div class="card mini-stats-wid">
              <div class="card-body border-secondary border-top border-3 rounded-top shadow-sm">
                <div class="d-flex">
                  <div class="flex-grow-1">
                    <p class="text-muted fw-medium">Net Amount</p>
                    <h4 class="mb-0">{{ $data['total_net_amount'] }}</h4>
                  </div>

                  <div class="flex-shrink-0 align-self-center">
                    <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                      <span class="avatar-title">
                        <i class="mdi mdi-account-supervisor font-size-24"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- end of card -->


          <!-- start of card -->
          <div class="col-md-3">
            <div class="card mini-stats-wid">
              <div class="card-body border-secondary border-top border-3 rounded-top shadow-sm">
                <div class="d-flex">
                  <div class="flex-grow-1">
                    <p class="text-muted fw-medium">Purchase Cost</p>
                    <h4 class="mb-0">{{ $data['total_cost_amount'] }}</h4>
                  </div>

                  <div class="flex-shrink-0 align-self-center">
                    <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                      <span class="avatar-title">
                        <i class="mdi mdi-basket-fill font-size-24"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- end of card  -->


          <!-- start of card -->
          <div class="col-md-3">
            <div class="card mini-stats-wid">
              <div class="card-body border-secondary border-top border-3 rounded-top shadow-sm">
                <div class="d-flex">
                  <div class="flex-grow-1">
                    <p class="text-muted fw-medium">Expenses</p>
                    <h4 class="mb-0">{{ $data['job_expense_amount'] }}</h4>
                  </div>

                  <div class="flex-shrink-0 align-self-center">
                    <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                      <span class="avatar-title">
                        <i class="bx bx-copy-alt font-size-24"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- end of card  -->
          <!-- start of card -->
          <div class="col-md-3">
            <div class="card mini-stats-wid">
              <div class="card-body border-secondary border-top border-3 rounded-top shadow-sm">
                <div class="d-flex">
                  <div class="flex-grow-1">
                    <p class="text-muted fw-medium">Margin </p>
                    <h4 class="mb-0">{{ $data['margin'] }}</h4>
                  </div>

                  <div class="flex-shrink-0 align-self-center">
                    <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                      <span class="avatar-title">
                        <i class="bx bx-copy-alt font-size-24"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- end of card  -->






        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-12">
                <div class="card shadow-sm">
                  <div class="card-header bg-transparent">
                    <h5>Job Information</h5>
                  </div>
                  <div class="card-body p-3">
                    <table class="table table-sm  table-hover align-middle  mb-0">

                      <tbody>
                        <tr>
                          <td width="250" class="fw-bolder ">Job No</td>
                          <td>{{ $job->job_no }}</td>
                        </tr>
                        <tr>
                          <td class="fw-bolder ">Job Date</td>
                          <td>{{ $job->start_date }}</td>
                        </tr>

                        <tr>
                          <td class="fw-bolder ">Due Date</td>
                          <td class="text-danger">{{ $job->end_date }}</td>
                        </tr>
                        <tr>
                          <td class="fw-bolder ">No Of Days</td>
                          <td class="text-danger">{{ $job->no_of_days }}</td>
                        </tr>

                        <tr>
                          <td class="fw-bolder  align-top">Description</td>
                          <td>
                            <p>{{ $job->description }}</p>
                          </td>
                        </tr>

                        <tr>
                          <td class="fw-bolder ">Job Created For</td>
                          <td>{{ $job->customer->business_name }}</td>
                        </tr>
                        <tr>
                          <td class="fw-bolder ">Contact Person</td>
                          <td>{{ $job->customer->contact_person }} - {{ $job->customer->mobile }}</td>
                        </tr>

                      </tbody>
                    </table>


                  </div>
                  <!-- end card body -->
                </div>
                <!-- end card -->
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card shadow-sm d-none">
                  <div class="card-header bg-transparent">
                    <h5>Expenses</h5>
                  </div>
                  <div class="card-body">

                    <table class="table table-hover align-middle table-sm">
                      <thead>
                        <tr class="font-size-14">
                          <th>#</th>
                          <th>Account</th>
                          <th>Narration</th>
                          <th>Amount</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($job->jobExpenses as $expense)
                          <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $expense->chartOfAccount->name }}</td>
                            <td>{{ $expense->narration }}</td>
                            <td>{{ $expense->amount }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>

                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-12">
                <div class="card shadow-sm">
                  <div class="card-header bg-transparent p-3">
                    <h5>Assigned Staff</h5>
                  </div>
                  <div class="card-body">

                    <table class="table table-hover align-middle table-sm">
                      <thead>
                        <tr class="font-size-14">
                          <th>#</th>
                          <th>Full Name</th>
                          <th>Role</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($job->jobMembers as $member)
                          <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $member->jobMember->name }}</td>
                            <td>{{ $member->jobRole->name }}</td>
                          </tr>
                        @endforeach




                      </tbody>
                    </table>

                  </div>
                </div>
              </div>
            </div>


            <div class="row">
              <div class="col-md-12">
                <div class="card shadow-sm">
                  <div class="card-header bg-transparent">
                    <h5>Activities</h5>
                  </div>
                  <div class="card-body">

                    <table class="table table-hover align-middle table-sm">
                      <thead>
                        <tr class="font-size-14">
                          <th width="5%">#</th>
                          <th width="15%">Created By</th>
                          <th width="20%">Date Time</th>
                          <th width="60%">Remarks</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($job->jobActivities as $activity)
                          <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $activity->createdBy->name }}</td>
                            <td>{{ date('Y-m-d H:i', strtotime($activity->date_time)) }}</td>
                            <td>{{ e($activity->remarks) }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>

                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>


@endsection

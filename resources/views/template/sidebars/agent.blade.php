<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">

                
               


                <li class="">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="mdi mdi-finance"></i>
                        <span key="t-ecommerce">CRM</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                      
                        <li> <a href="{{route('lead.index')}}" key="t-products">Lead</a></li>
                        <li> <a href="{{route('job.index')}}" key="t-products">Job</a></li>
                        <li> <a href="{{route('follow-up.index')}}" key="t-products">Follow Ups</a></li>
                        <li> <a href="{{ route('calendar.index') }}" key="t-calendar">Calendar</a></li>
                       

                    </ul>
                </li>

                <li class="">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="mdi mdi-finance"></i>
                        <span key="t-ecommerce">Inventory</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">

                        <li> <a href="{{ route('item.index') }}" key="t-products">Item</a></li>
                    
                        <li> <a href="{{ route('purchase-invoice.index') }}" key="t-products">Purchase Invoice</a></li>
                        <li> <a href="{{ route('quotation.index') }}" key="t-products">Quotation</a></li>
                        <li> <a href="{{ route('boq.index') }}" key="t-products">BOQ</a></li>
                        <li> <a href="{{ route('sale-invoice.index') }}" key="t-products">Sale Invoice</a></li>
                        <li> <a href="{{ route('purchase-invoice-return.index') }}" key="t-products">Purchase Invoice
                                Return</a></li>


                    </ul>
                </li>

                 <li class="">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-cog"></i>
                        <span key="t-ecommerce">Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">

                        <li> <a href="{{ route('brand.index') }}" key="t-products">Brands</a></li>
                        <li> <a href="{{ route('category.index') }}" key="t-products">Categories</a></li>
                        <li> <a href="{{ route('unit.index') }}" key="t-products">Units</a></li>
                        <li> <a href="{{ route('tax.index') }}" key="t-products">Tax</a></li>
                        <li> <a href="{{ route('service-type.index') }}" key="t-products">Services</a></li>
                        <li> <a href="{{ route('company-info.index') }}" key="t-products">Company</a></li>
                        <li> <a href="{{ route('customer-terms.index') }}" key="t-products">Customer Terms</a></li>

                    </ul>
                </li>

                <li class="">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-cog"></i>
                        <span key="t-ecommerce">Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">

                        <li> <a href="{{ route('reports.item-inventory-request') }}" key="t-products">Item
                                Inventory</a></li>


                    </ul>
                </li>
               
            
               
   
               
                <li>
                    <a href="#" class="waves-effect" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bx bx-power-off"></i>
                        <span key="t-calendar">Logout</span>
                    </a>
                </li>
                
                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                    @csrf
                </form>
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
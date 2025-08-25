<!DOCTYPE html>
<html lang="en" dir="ltr">
  @include('layouts.partials.header')
<body>
    <div class="loader-overlay">
        <div class="loader-16"></div>
    </div>
     <div class="page-wrapper compact-wrapper" id="pageWrapper">
        <!-- Start Sidebar -->
        <div class="leftbar">
			  @include('layouts.partials.topbar')
        </div>
        <!-- End Sidebar -->

        <!-- Start Rightbar -->
        <div class="page-body-wrapper">
			  @include('layouts.partials.sidebar')
		
			<!-- index body start -->
			<div class="page-body">
			  @yield('content')
				<div class="clear"></div>
			</div>
		<!-- Start Footerbar -->
        <div class="footerbar">
                <footer class="footer">
                    <p class="mb-0 text-center">{!! __('dashboard.copywrite') !!}</p>
                </footer> 
            </div>
            <!-- End Footerbar -->
		</div>
	</div>
   <div class="loader">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-body">
                    <p class="text-center">
                        <img src="{!! asset('/assets/images/loading.gif') !!}" />
                    </p>
                    <p class="text-center">Please wait...</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Dynamic Modal --->
<div class="modal fade" id="dynamicLoad" tabindex="-1" role="dialog" data-keyboard="false">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header" style="display: block">
                <button type="button" class="close pull-right" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h3 class="modal-title"> ... </h3>
            </div>
            <div class="modal-body" id="dynamicBody">

            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

    <div class="back-drop"></div>
      @include('layouts.partials.footer')
</body>
</html>
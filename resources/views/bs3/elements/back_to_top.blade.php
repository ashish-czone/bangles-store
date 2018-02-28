<div class="btn-back-to-top bg0-hov text-center" id="backToTop">
		<span class="symbol-btn-back-to-top">
			<i class="fa fa-angle-double-up" aria-hidden="true"></i>
		</span>
</div>
@push('script')
<script>
    $(function () {
        /*[ Back to top ]
         ===========================================================*/
        var windowH = $(window).height()/10;

        $(window).on('scroll',function(){
            if ($(this).scrollTop() > windowH) {
                $("#backToTop").addClass('show-btn-back-to-top');
            } else {
                $("#backToTop").removeClass('show-btn-back-to-top');
            }
        });

        $('#backToTop').on("click", function(){
            $('html, body').animate({scrollTop: 0}, 300);
        });
    })
</script>
@endpush
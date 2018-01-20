<div class="btn-back-to-top bg0-hov" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="fa fa-angle-double-up" aria-hidden="true"></i>
		</span>
</div>
@push('script')
<script>
    $(function () {
        /*[ Back to top ]
         ===========================================================*/
        var windowH = $(window).height()/2;

        $(window).on('scroll',function(){
            if ($(this).scrollTop() > windowH) {
                $("#backToTop").css('display','block');
            } else {
                $("#backToTop").css('display','none');
            }
        });

        $('#backToTop').on("click", function(){
            $('html, body').animate({scrollTop: 0}, 300);
        });
    })
</script>
@endpush
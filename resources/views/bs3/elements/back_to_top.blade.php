@section('back_to_top')
    <div class="btn-back-to-top bg0-hov text-center" id="backToTop">
		<span class="symbol-btn-back-to-top">
			<i class="fa fa-angle-double-up" aria-hidden="true"></i>
		</span>
    </div>
@endsection


@push('style')
<style>
    /*//Back to top button css*/
    .btn-back-to-top:hover{
        opacity: 1;
        cursor: pointer;
    }

    .show-btn-back-to-top.btn-back-to-top{
        display: flex;
    }

    .btn-back-to-top {
        display: none;
        position: fixed;
        width: 40px;
        height: 40px;
        bottom: 40px;
        right: 40px;
        background-color: black;
        opacity: 0.5;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        border-radius: 4px;
        transition: all 0.4s;
        -webkit-transition: all 0.4s;
        -o-transition: all 0.4s;
        -moz-transition: all 0.4s;
    }
    .symbol-btn-back-to-top {
        font-size: 22px;
        color: white;
    }
</style>
@endpush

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

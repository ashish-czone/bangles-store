@push('element')
    <div id="quick-shop-modal" class="modal in" role="dialog" aria-hidden="false" tabindex="-1" data-width="800">
        <div class="modal-backdrop in" style="height: 742px;">
        </div>
        <div class="modal-dialog rotateInDownLeft animated">
            <div class="modal-content">
                <div class="modal-header">
                    <i class="close fa fa-times btooltip" data-toggle="tooltip" data-placement="top" title="" data-dismiss="modal" aria-hidden="true" data-original-title="Close"></i>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    @endpush

@push('script')
    <script>

        // Fill modal with content from link href
        $("#quick-shop-modal").on("show.bs.modal", function(e) {
            var link = $(e.relatedTarget);
            $("#quick-shop-modal .modal-body").html('')
            $("#quick-shop-modal .modal-body").load(link.data("href"));
        });
    </script>
@endpush
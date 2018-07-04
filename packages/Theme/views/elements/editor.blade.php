@push('script')
<script>
    tinymce.init({ selector:'#{{$id}}',
        menubar:false,
        statusbar: false,
        images_upload_url: '{{route('media.upload', ['guard' => config('auth.defaults.guard')])}}',
        automatic_uploads: false,
        images_reuse_filename: false,
        relative_urls: false,
        convert_urls: false,
        remove_script_host: false,
        images_upload_handler: function(blobInfo, success, failure) {
            let xhr = new XMLHttpRequest();
            xhr.open('POST', '{{route('media.upload', ['guard' => config('auth.defaults.guard')])}}');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.head.querySelector('meta[name="csrf-token"]').content); // manually set header

            xhr.onload = function() {
                if (xhr.status !== 200) {
                    failure('HTTP Error: ' + xhr.status);
                    return;
                }

                let json = JSON.parse(xhr.responseText);

                if (!json) {
                    failure('Invalid JSON: ' + xhr.responseText);
                    return;
                }

                success(json[0].file);
            };

            let formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());

            xhr.send(formData);
        },
        toolbar: "bold italic underline forecolor backcolor fontselect fontsizeselect | alignleft aligncenter alignright alignjustify | bullist numlist | indent outdent | subscript superscript | strikethrough | hr blockquote | link unlink | image | table charmap | searchreplace | removeformat undo redo code",

    plugins: 'code autolink directionality visualblocks visualchars fullscreen image link media template codesample table charmap hr anchor toc insertdatetime advlist lists textcolor wordcount colorpicker textpattern help'
    });
</script>
@endpush
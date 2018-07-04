<div id="file-upload-{{$options['id']}}">
    <file-upload
            :multiple="@if(isset($options['multiple']) && $options['multiple']) true @else false @endif"
            upload-url="{{$uploadUrl}}"
            delete-url="{{$deleteUrl}}"
            id="{{$options['id']}}"
            name="{{$name}}"
            :form-data='@if($formData) @json($formData) @else {} @endif'
            :files-prop='@if($value) {!! json_encode($value) !!} @else [] @endif'
            alt="{{isset($options['alt'])?$options['alt']:NULL}}"
    ></file-upload>
</div>

@push('style')
    <style>
        .bar {
            height: 18px;
            background: green;
        }
        #gallery-{{$options['id']}} ul{
            display: flex;
            overflow-x: scroll;
        }
        #gallery-{{$options['id']}} li{
            width: calc((100% - {{$galleryOptions['margin']*($galleryOptions['columns']-1)}}px)/{{$galleryOptions['columns']}});
            margin-right: {{$galleryOptions['margin']}}px;
        }
        #gallery-{{$options['id']}} li:nth-child({{$galleryOptions['columns']}}n){
            margin-right: 0;
        }
    </style>
@endpush

@push('script')
    @if(!$options['used'])
<script type="text/x-template" id="gallery-file-upload">
    <div class="fileupload-thumbnail-gallery" :id="'gallery-'+id">
    <ul>
        <li v-for="(file, index) in files">
            <div>
                <input v-if="multiple==true" type="hidden" :name="name+'['+index+'][id]'" :value="file.id">
                <input v-if="multiple==false" type="hidden" :name="name+'[id]'" :value="file.id">

                <a :href="file.file" data-toggle="lightbox" data-max-height="700" :data-gallery="'lt-gallery-'+id" v-if="['image/jpeg', 'image/jpg', 'image/png'].indexOf(file.file_metadata['mimetype']) !== -1">
                    <img class="img-fluid" :src="file.file_thumbnails && file.file_thumbnails['SMALL']" />
                </a>
                <video :src="file.file" v-if="['video/mp4', 'video/mpeg'].indexOf(file.file_metadata['mimetype']) !== -1" controls/>
                <audio v-if="['audio/mp3', 'audio/mpeg'].indexOf(file.file_metadata['mimetype']) !== -1" :src="file.file" controls/>

                <a :href="file.file" target="_blank" v-if="['image/jpeg', 'image/jpg', 'image/png', 'video/mp4', 'video/mpeg', 'audio/mp3', 'audio/mpeg'].indexOf(file.file_metadata['mimetype']) === -1">
                    @{{file.file}}
                </a>

                <input placeholder="alt" v-if="alt && multiple==true" type="text" title="alt" :name="name+'['+index+'][alt]'" v-model="file.alt">
                <input placeholder="alt" v-if="alt && multiple==false" type="text" title="alt" :name="name+'[alt]'" v-model="file.alt">
            </div>
            <div class="d-flex justify-content-center"><a class="text-danger" role="button" v-on:click="deleteMedia(file.id)">Delete</a></div>
        </li>
    </ul>
    </div>
</script>
    <script>


        var vm = Vue.component('file-upload', {
            template: '#gallery-file-upload',
            props: ['uploadUrl', 'deleteUrl', 'name', 'id', 'multiple', 'formData', 'filesProp', 'alt'],
            data: function(){
                return {
                    files: this.filesProp || []
                }
            },
            mounted: function() {
                var ele = $('#'+this.id);
                var wrapper = ele.closest('div');
                var _this = this;
                ele.fileupload({
                        dataType: 'json',
                        url:_this.uploadUrl,
                        formData: _this.getFormdata(),

                        add: function (e, data) {
                            wrapper.find('.upload-status').text('Uploading...');
                            data.submit();
                        },
                        progressall: function (e, data) {
                            var progress = parseInt(data.loaded / data.total * 100, 10);
                            wrapper.find('.progress .bar').css(
                                    'width',
                                    progress + '%'
                            );
                        },
                        done: function (e, data) {

                            if(_this.multiple){
                                $.each(data.result, function (index, file) {
                                    $('<p/>').text(file.name).appendTo(wrapper);
                                    _this.files.push(file);
                                });
                            }else{
                                _this.files = data.result;
                            }

                            wrapper.find('.upload-status').text('Upload finished.');
                        },
                        fail: function (e, data) {
                            if(data.jqXHR.status == 422){
                                var errors = data.jqXHR.responseJSON;
                                var messages = [];
                                $.each(errors, function (key, value) {
                                    messages.push(value);
                                });
                                toastr.error(messages.join('<br>'));
                                return;
                            }

                            toastr.error(data.errorThrown);
                        }
                    });

            },
            methods: {
                getFormdata: function() {
                    var formdata = Object.assign({}, this.formData);
                    //If we are uploading a single file, and no 'id' has been passed (means that we are adding a new file)
                    //Then we should pass the id in formdata for subsequent requests
                    if(!this.multiple && !formdata.id && this.files.length > 0){
                        formdata.id = this.files[0].id;
                    }
                    formdata.multiple = this.multiple;
                    return formdata;
                },
                deleteMedia: function (id) {
                    var _this = this;
                    $.post(this.deleteUrl+'/'+id)
                            .done(function (data) {
                                var index = _.findIndex(_this.files, function (obj) {
                                    return obj.id === id;
                                })
                                _this.files.splice(index, 1);
                            })
                }
            }
        });
    </script>
    @endif
<script>
    @if(isset($options['initiateVue']) && $options['initiateVue'] == true)
        new Vue({
            el:"#file-upload-{{$options['id']}}"
        })
     @endif
        //# sourceURL=fileupload-{{$options['id']}}.js
    </script>
@endpush
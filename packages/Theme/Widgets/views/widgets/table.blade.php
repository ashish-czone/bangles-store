@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Widgets</h1>
    @component('crud::elements.search', [
        'url' => '/admin/widgets/widgets/index',
        'schema' => $schema
    ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['widget' => [
        'render' => function($widget){
            return "<p>".$widget->widget."</p>";
        }
    ], 'published'=> [
        'render' => function($widget){
            return $widget->published?'Yes':'No';
        }
    ], 'title', 'theme_position', 'theme'],

    'actions' => function($record){
    $links = [];
            if(Auth::user()->hasPermission(\Czone\Theme\Widgets\WidgetsConstants::PERM_WIDGETS_UPDATE))
            {
                $links[] = link_to(url('/admin/widgets/widgets/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
            }

            if(Auth::user()->hasPermission(\Czone\Theme\Widgets\WidgetsConstants::PERM_WIDGETS_DELETE))
            {
                $links[] =  link_to(url('/admin/widgets/widgets/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
            }

            return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Theme\Widgets\WidgetsConstants::PERM_WIDGETS_CREATE)?link_to(url('/admin/widgets/widgets/add'), 'Add', ['class' => 'btn btn-primary']):'',

    'tbodyAttrs' => ['id' => 'sortable'],
    'trAttrs' => function($record){
        return ['class' => 'ui-state-default', 'id' => $record->id];
     }
    ])
    @endcomponent
@endsection
@push('script')
<script>
    /* if user has appropriate permission for drag N drop feature then allow */
    @if(\Illuminate\Support\Facades\Auth::user()->hasPermission(\Czone\Theme\Widgets\WidgetsConstants::PERM_WIDGETS_UPDATE))
    $( function() {
        $( "#sortable" ).sortable({
            revert: true,
            update: function(event, ui) {
                console.log(ui.item)
                $.post(
                    '{{url('admin/widgets/widgets/updatePosition')}}/'+ui.item[0].id,
                    {
                        index: ui.item.index()+1,
                        _token:'{{csrf_token()}}'
                    },
                    function(data){
                        console.log(data)
                    })

            }
        });
       /* $( "#draggable" ).draggable({
            connectToSortable: "#sortable",
            helper: "clone",
            revert: "invalid",
            stop: function(event, ui) {
                console.log(ui)
            }
        });*/
        $( "#sortable" ).disableSelection();

        $( "#draggable" ).on( "dragstop", function( event, ui ) {} );
    } );
    @endif
    //# sourceUrl=widgets.js
</script>
@endpush
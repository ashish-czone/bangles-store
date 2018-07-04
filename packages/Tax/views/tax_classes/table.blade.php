@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Tax Classes</h1>

            @component('crud::elements.search', [
               'url' => '/admin/tax/tax_classes/index',
               'schema' => $schema
           ])
            @endcomponent
            @component('crud::elements.table', [
            'records' => $data,
            'headings'=> ['title', 'hsn_code'],
            'actions' => function($record){
            $links = [];

            if(Auth::user()->hasPermission(\Czone\Tax\TaxesConstants::PERM_TAX_CLASSES_UPDATE))
            {
                $links[] = link_to(url('/admin/tax/tax_classes/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
            }

            if(Auth::user()->hasPermission(\Czone\Tax\TaxesConstants::PERM_TAX_CLASSES_DELETE))
            {
                $links[] = link_to(url('/admin/tax/tax_classes/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
            }

                return $links;
            },
            'addLink' => Auth::user()->hasPermission(\Czone\Tax\TaxesConstants::PERM_TAX_CLASSES_CREATE)?link_to(url('/admin/tax/tax_classes/add'), 'Add', ['class' => 'btn btn-primary']):'',

            ])
            @endcomponent

@endsection
@push('script')
<script>

</script>
@endpush
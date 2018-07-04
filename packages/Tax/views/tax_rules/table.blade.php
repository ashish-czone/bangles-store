@extends('layouts.app')
@section('content')
    <h1 class="text-primary">List: Tax Rules</h1>

    @component('crud::elements.search', [
       'url' => '/admin/tax/tax_rules/index',
       'schema' => $schema
   ])
    @endcomponent
    @component('crud::elements.table', [
    'records' => $data,
    'headings'=> ['title', 'rate'],
    'actions' => function($record){
        $links = [];

        if(Auth::user()->hasPermission(\Czone\Tax\TaxesConstants::PERM_TAX_RULES_UPDATE))
        {
            $links[] = link_to(url('/admin/tax/tax_rules/edit/'.$record->id), 'edit', ['class' => 'btn btn-default']);
        }

        if(Auth::user()->hasPermission(\Czone\Tax\TaxesConstants::PERM_TAX_RULES_DELETE))
        {
            $links[] = link_to(url('/admin/tax/tax_rules/delete/'.$record->id), 'delete', ['class' => 'btn btn-default delete-link']);
        }

        return $links;
    },
    'addLink' => Auth::user()->hasPermission(\Czone\Tax\TaxesConstants::PERM_TAX_RULES_CREATE)?link_to(url('/admin/tax/tax_rules/add'), 'Add', ['class' => 'btn btn-primary']):'',

    ])
    @endcomponent

@endsection
@push('script')
<script>

</script>
@endpush
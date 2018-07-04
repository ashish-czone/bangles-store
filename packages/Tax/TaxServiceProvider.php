<?php

namespace Czone\Tax;

use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Masters\Masters;
use Czone\Tax\Models\TaxClass;
use Czone\Tax\Models\TaxRule;
use Czone\Tax\Policies\TaxClassPolicy;
use Czone\Tax\Policies\TaxRulePolicy;
use Illuminate\Support\ServiceProvider;

class TaxServiceProvider extends ServiceProvider
{

    public function boot(){
        $this->loadRoutesFrom(__DIR__.'/routes.php');

        $this->loadViewsFrom(__DIR__.'/views', 'tax');

        $this->loadMigrationsFrom(__DIR__.'/migrations');
	    \Gate::policy(TaxClass::class, TaxClassPolicy::class);
	    \Gate::policy(TaxRule::class, TaxRulePolicy::class);

	    Permissions::register('tax_classes', TaxesConstants::getPermissions());

	    Masters::addMasterSegment(4, Masters::makeParams('Tax Rules', url('/admin/tax/tax_classes/index'), 'admin/tax/tax_classes/*', TaxesConstants::PERM_TAX_CLASSES_VIEW));

	    Masters::addMasterSegment(5, Masters::makeParams('Tax Rules', url('/admin/tax/tax_rules/index'), 'admin/tax/tax_rules/*', \Czone\Tax\TaxesConstants::PERM_TAX_CLASSES_VIEW));
    }

    public function register()
    {

    }
}
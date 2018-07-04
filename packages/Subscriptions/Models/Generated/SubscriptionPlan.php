<?php

                namespace Czone\Subscriptions\Models\Generated;
            
                use Eloquent;
            
                class SubscriptionPlan extends Eloquent
                {
                    protected $table        =   "subscription_plans";
                    protected $primaryKey   =   "subscription_plan_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["title","description","duration_type","duration","amount","created_by","subscription_type"];
                    
                    //protected     $adminFillable = ["title","description","duration_type","duration","amount","created_by","subscription_type"];
                    
                    protected     $defaultCast = [];
                    
                    protected     $rules = [];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrTitle($value){ $this->setAttribute("title", $value); }                    
                    public function getAttrTitle(){ return $this->getAttribute("title"); }
                    
                    public function setAttrDescription($value){ $this->setAttribute("description", $value); }                    
                    public function getAttrDescription(){ return $this->getAttribute("description"); }
                    
                    public function setAttrDurationType($value){ $this->setAttribute("duration_type", $value); }                    
                    public function getAttrDurationType(){ return $this->getAttribute("duration_type"); }
                    
                    public function setAttrDuration($value){ $this->setAttribute("duration", $value); }                    
                    public function getAttrDuration(){ return $this->getAttribute("duration"); }
                    
                    public function setAttrAmount($value){ $this->setAttribute("amount", $value); }                    
                    public function getAttrAmount(){ return $this->getAttribute("amount"); }
                    
                    public function setAttrCreatedBy($value){ $this->setAttribute("created_by", $value); }                    
                    public function getAttrCreatedBy(){ return $this->getAttribute("created_by"); }
                    
                    public function setAttrSubscriptionType($value){ $this->setAttribute("subscription_type", $value); }                    
                    public function getAttrSubscriptionType(){ return $this->getAttribute("subscription_type"); }
                    
                    // RELATIONS
                    
                }
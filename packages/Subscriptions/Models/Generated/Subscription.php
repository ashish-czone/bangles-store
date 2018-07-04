<?php

                namespace Czone\Subscriptions\Models\Generated;
            
                use Eloquent;
            
                class Subscription extends Eloquent
                {
                    protected $table        =   "subscriptions";
                    protected $primaryKey   =   "subscription_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["subscription_plan_id","user_id","start_date","end_date"];
                    
                    protected     $adminFillable = ["subscription_plan_id","user_id","start_date","end_date"];
                    
                    protected     $defaultCast = [];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrSubscriptionPlanId($value){ $this->setAttribute("subscription_plan_id", $value); }                    
                    public function getAttrSubscriptionPlanId(){ return $this->getAttribute("subscription_plan_id"); }
                    
                    public function setAttrUserId($value){ $this->setAttribute("user_id", $value); }                    
                    public function getAttrUserId(){ return $this->getAttribute("user_id"); }
                    
                    public function setAttrStartDate($value){ $this->setAttribute("start_date", $value); }                    
                    public function getAttrStartDate(){ return $this->getAttribute("start_date"); }
                    
                    public function setAttrEndDate($value){ $this->setAttribute("end_date", $value); }                    
                    public function getAttrEndDate(){ return $this->getAttribute("end_date"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
<?php

                namespace Czone\Credits\Models\Generated;
            
                use Eloquent;
            
                class CreditPlan extends Eloquent
                {
                    protected $table        =   "credit_plans";
                    protected $primaryKey   =   "credit_plan_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["title","credits","amount"];
                    
                    //protected     $adminFillable = ["title","credits","amount"];
                    
                    protected     $defaultCast = [];
                    
                    protected     $rules = ['title' => 'required'];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrTitle($value){ $this->setAttribute("title", $value); }                    
                    public function getAttrTitle(){ return $this->getAttribute("title"); }
                    
                    public function setAttrCredits($value){ $this->setAttribute("credits", $value); }                    
                    public function getAttrCredits(){ return $this->getAttribute("credits"); }
                    
                    public function setAttrAmount($value){ $this->setAttribute("amount", $value); }                    
                    public function getAttrAmount(){ return $this->getAttribute("amount"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
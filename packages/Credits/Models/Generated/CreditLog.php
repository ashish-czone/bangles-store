<?php

                namespace Czone\Credits\Models\Generated;
            
                use Eloquent;
            
                class CreditLog extends Eloquent
                {
                    protected $table        =   "credit_logs";
                    protected $primaryKey   =   "credit_log_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["user_id","credits","created_at","updated_at"];
                    
                    //protected     $adminFillable = ["user_id","credits","created_at","updated_at"];
                    
                    protected     $defaultCast = [];
                    
                    protected     $rules = ['user_id' => 'required'];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrUserId($value){ $this->setAttribute("user_id", $value); }                    
                    public function getAttrUserId(){ return $this->getAttribute("user_id"); }
                    
                    public function setAttrCredits($value){ $this->setAttribute("credits", $value); }                    
                    public function getAttrCredits(){ return $this->getAttribute("credits"); }
                    
                    public function setAttrCreatedAt($value){ $this->setAttribute("created_at", $value); }                    
                    public function getAttrCreatedAt(){ return $this->getAttribute("created_at"); }
                    
                    public function setAttrUpdatedAt($value){ $this->setAttribute("updated_at", $value); }                    
                    public function getAttrUpdatedAt(){ return $this->getAttribute("updated_at"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
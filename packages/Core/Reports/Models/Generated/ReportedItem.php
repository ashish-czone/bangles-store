<?php

                namespace Czone\Core\Reports\Models\Generated;
            
                use Eloquent;
            
                class ReportedItem extends Eloquent
                {
                    protected $table        =   "reported_items";
                    protected $primaryKey   =   "reported_item_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   [""];
                    
                    protected     $adminFillable = ["reportable_id","reportable_type","user_id","created_at","updated_at"];
                    
                    protected     $defaultCast = [];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrReportableId($value){ $this->setAttribute("reportable_id", $value); }                    
                    public function getAttrReportableId(){ return $this->getAttribute("reportable_id"); }
                    
                    public function setAttrReportableType($value){ $this->setAttribute("reportable_type", $value); }                    
                    public function getAttrReportableType(){ return $this->getAttribute("reportable_type"); }
                    
                    public function setAttrUserId($value){ $this->setAttribute("user_id", $value); }                    
                    public function getAttrUserId(){ return $this->getAttribute("user_id"); }
                    
                    public function setAttrCreatedAt($value){ $this->setAttribute("created_at", $value); }                    
                    public function getAttrCreatedAt(){ return $this->getAttribute("created_at"); }
                    
                    public function setAttrUpdatedAt($value){ $this->setAttribute("updated_at", $value); }                    
                    public function getAttrUpdatedAt(){ return $this->getAttribute("updated_at"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
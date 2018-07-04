<?php

                namespace Czone\Messages\Models\Generated;
            
                use Eloquent;
            
                class Thread extends Eloquent
                {
                    protected $table        =   "threads";
                    protected $primaryKey   =   "thread_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["subject"];
                    
                    protected     $adminFillable = ["threadable_type","threadable_id","subject","created_at","updated_at"];
                    
                    protected     $defaultCast = [];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrThreadableType($value){ $this->setAttribute("threadable_type", $value); }                    
                    public function getAttrThreadableType(){ return $this->getAttribute("threadable_type"); }
                    
                    public function setAttrThreadableId($value){ $this->setAttribute("threadable_id", $value); }                    
                    public function getAttrThreadableId(){ return $this->getAttribute("threadable_id"); }
                    
                    public function setAttrSubject($value){ $this->setAttribute("subject", $value); }                    
                    public function getAttrSubject(){ return $this->getAttribute("subject"); }
                    
                    public function setAttrCreatedAt($value){ $this->setAttribute("created_at", $value); }                    
                    public function getAttrCreatedAt(){ return $this->getAttribute("created_at"); }
                    
                    public function setAttrUpdatedAt($value){ $this->setAttribute("updated_at", $value); }                    
                    public function getAttrUpdatedAt(){ return $this->getAttribute("updated_at"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
<?php

                namespace Czone\Messages\Models\Generated;
            
                use Eloquent;
            
                class Participant extends Eloquent
                {
                    protected $table        =   "participants";
                    protected $primaryKey   =   "participant_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["last_read"];
                    
                    protected     $adminFillable = ["thread_id","user_id","last_read","created_at","updated_at"];
                    
                    protected     $defaultCast = [];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrThreadId($value){ $this->setAttribute("thread_id", $value); }                    
                    public function getAttrThreadId(){ return $this->getAttribute("thread_id"); }
                    
                    public function setAttrUserId($value){ $this->setAttribute("user_id", $value); }                    
                    public function getAttrUserId(){ return $this->getAttribute("user_id"); }
                    
                    public function setAttrLastRead($value){ $this->setAttribute("last_read", $value); }                    
                    public function getAttrLastRead(){ return $this->getAttribute("last_read"); }
                    
                    public function setAttrCreatedAt($value){ $this->setAttribute("created_at", $value); }                    
                    public function getAttrCreatedAt(){ return $this->getAttribute("created_at"); }
                    
                    public function setAttrUpdatedAt($value){ $this->setAttribute("updated_at", $value); }                    
                    public function getAttrUpdatedAt(){ return $this->getAttribute("updated_at"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
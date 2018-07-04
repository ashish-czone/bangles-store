<?php

                namespace Czone\Messages\Models\Generated;
            
                use Eloquent;
            
                class Message extends Eloquent
                {
                    protected $table        =   "messages";
                    protected $primaryKey   =   "message_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["body"];
                    
                    protected     $adminFillable = ["thread_id","user_id","body","created_at","updated_at"];
                    
                    protected     $defaultCast = [];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrThreadId($value){ $this->setAttribute("thread_id", $value); }                    
                    public function getAttrThreadId(){ return $this->getAttribute("thread_id"); }
                    
                    public function setAttrUserId($value){ $this->setAttribute("user_id", $value); }                    
                    public function getAttrUserId(){ return $this->getAttribute("user_id"); }
                    
                    public function setAttrBody($value){ $this->setAttribute("body", $value); }                    
                    public function getAttrBody(){ return $this->getAttribute("body"); }
                    
                    public function setAttrCreatedAt($value){ $this->setAttribute("created_at", $value); }                    
                    public function getAttrCreatedAt(){ return $this->getAttribute("created_at"); }
                    
                    public function setAttrUpdatedAt($value){ $this->setAttribute("updated_at", $value); }                    
                    public function getAttrUpdatedAt(){ return $this->getAttribute("updated_at"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
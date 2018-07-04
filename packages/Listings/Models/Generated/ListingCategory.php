<?php

                namespace Czone\Listings\Models\Generated;
            
                use Eloquent;
            
                class ListingCategory extends Eloquent
                {
                    protected $table        =   "listing_categories";
                    protected $primaryKey   =   "listing_category_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["title"];
                    
                    protected     $adminFillable = ["title","file","file_thumbnails","file_metadata","file_size"];
                    
                    protected     $defaultCast = [];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrTitle($value){ $this->setAttribute("title", $value); }                    
                    public function getAttrTitle(){ return $this->getAttribute("title"); }
                    
                    public function setAttrFile($value){ $this->setAttribute("file", $value); }                    
                    public function getAttrFile(){ return $this->getAttribute("file"); }
                    
                    public function setAttrFileThumbnails($value){ $this->setAttribute("file_thumbnails", $value); }                    
                    public function getAttrFileThumbnails(){ return $this->getAttribute("file_thumbnails"); }
                    
                    public function setAttrFileMetadata($value){ $this->setAttribute("file_metadata", $value); }                    
                    public function getAttrFileMetadata(){ return $this->getAttribute("file_metadata"); }
                    
                    public function setAttrFileSize($value){ $this->setAttribute("file_size", $value); }                    
                    public function getAttrFileSize(){ return $this->getAttribute("file_size"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
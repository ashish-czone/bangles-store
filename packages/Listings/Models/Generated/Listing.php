<?php

                namespace Czone\Listings\Models\Generated;
            
                use Eloquent;
            
                class Listing extends Eloquent
                {
                    protected $table        =   "listings";
                    protected $primaryKey   =   "listing_id";
                    
                    public $timestamps      =   false;
                    
                    protected     $fillable =   ["title","origin","destination","delivery_from_date","delivery_to_date","delivery_timeframe","origin_address1","origin_address2","origin_city","origin_state","origin_country","origin_zip_code","origin_latitude","origin_longitude","destination_address1","destination_address2","destination_city","destination_state","destination_country","destination_zip_code","destination_latitude","destination_longitude","status_updated_at","status_updated_by"];
                    

                    protected     $defaultCasts = ["title" => "string","user_id" => "integer","origin" => "string","destination" => "string","status" => "string","winning_bid_id" => "integer","delivery_from_date" => "datetime","delivery_to_date" => "datetime","created_at" => "datetime","updated_at" => "datetime","delivery_timeframe" => "string","origin_address1" => "string","origin_address2" => "string","origin_city" => "string","origin_state" => "string","origin_country" => "string","origin_zip_code" => "string","origin_latitude" => "string","origin_longitude" => "string","destination_address1" => "string","destination_address2" => "string","destination_city" => "string","destination_state" => "string","destination_country" => "string","destination_zip_code" => "string","destination_latitude" => "string","destination_longitude" => "string","status_updated_at" => "datetime","status_updated_by" => "integer",];
                    
                    protected     $rules = ['title' => 'required','user_id' => 'required','origin' => 'required','destination' => 'required'];
                    
                    // GETTERS N SETTERS
                    
                    public function setAttrTitle($value){ $this->setAttribute("title", $value); }                    
                    public function getAttrTitle(){ return $this->getAttribute("title"); }
                    
                    public function setAttrUserId($value){ $this->setAttribute("user_id", $value); }                    
                    public function getAttrUserId(){ return $this->getAttribute("user_id"); }
                    
                    public function setAttrOrigin($value){ $this->setAttribute("origin", $value); }                    
                    public function getAttrOrigin(){ return $this->getAttribute("origin"); }
                    
                    public function setAttrDestination($value){ $this->setAttribute("destination", $value); }                    
                    public function getAttrDestination(){ return $this->getAttribute("destination"); }
                    
                    public function setAttrStatus($value){ $this->setAttribute("status", $value); }                    
                    public function getAttrStatus(){ return $this->getAttribute("status"); }
                    
                    public function setAttrWinningBidId($value){ $this->setAttribute("winning_bid_id", $value); }                    
                    public function getAttrWinningBidId(){ return $this->getAttribute("winning_bid_id"); }
                    
                    public function setAttrDeliveryFromDate($value){ $this->setAttribute("delivery_from_date", $value); }                    
                    public function getAttrDeliveryFromDate(){ return $this->getAttribute("delivery_from_date"); }
                    
                    public function setAttrDeliveryToDate($value){ $this->setAttribute("delivery_to_date", $value); }                    
                    public function getAttrDeliveryToDate(){ return $this->getAttribute("delivery_to_date"); }
                    
                    public function setAttrCreatedAt($value){ $this->setAttribute("created_at", $value); }                    
                    public function getAttrCreatedAt(){ return $this->getAttribute("created_at"); }
                    
                    public function setAttrUpdatedAt($value){ $this->setAttribute("updated_at", $value); }                    
                    public function getAttrUpdatedAt(){ return $this->getAttribute("updated_at"); }
                    
                    public function setAttrDeliveryTimeframe($value){ $this->setAttribute("delivery_timeframe", $value); }                    
                    public function getAttrDeliveryTimeframe(){ return $this->getAttribute("delivery_timeframe"); }
                    
                    public function setAttrOriginAddress1($value){ $this->setAttribute("origin_address1", $value); }                    
                    public function getAttrOriginAddress1(){ return $this->getAttribute("origin_address1"); }
                    
                    public function setAttrOriginAddress2($value){ $this->setAttribute("origin_address2", $value); }                    
                    public function getAttrOriginAddress2(){ return $this->getAttribute("origin_address2"); }
                    
                    public function setAttrOriginCity($value){ $this->setAttribute("origin_city", $value); }                    
                    public function getAttrOriginCity(){ return $this->getAttribute("origin_city"); }
                    
                    public function setAttrOriginState($value){ $this->setAttribute("origin_state", $value); }                    
                    public function getAttrOriginState(){ return $this->getAttribute("origin_state"); }
                    
                    public function setAttrOriginCountry($value){ $this->setAttribute("origin_country", $value); }                    
                    public function getAttrOriginCountry(){ return $this->getAttribute("origin_country"); }
                    
                    public function setAttrOriginZipCode($value){ $this->setAttribute("origin_zip_code", $value); }                    
                    public function getAttrOriginZipCode(){ return $this->getAttribute("origin_zip_code"); }
                    
                    public function setAttrOriginLatitude($value){ $this->setAttribute("origin_latitude", $value); }                    
                    public function getAttrOriginLatitude(){ return $this->getAttribute("origin_latitude"); }
                    
                    public function setAttrOriginLongitude($value){ $this->setAttribute("origin_longitude", $value); }                    
                    public function getAttrOriginLongitude(){ return $this->getAttribute("origin_longitude"); }
                    
                    public function setAttrDestinationAddress1($value){ $this->setAttribute("destination_address1", $value); }                    
                    public function getAttrDestinationAddress1(){ return $this->getAttribute("destination_address1"); }
                    
                    public function setAttrDestinationAddress2($value){ $this->setAttribute("destination_address2", $value); }                    
                    public function getAttrDestinationAddress2(){ return $this->getAttribute("destination_address2"); }
                    
                    public function setAttrDestinationCity($value){ $this->setAttribute("destination_city", $value); }                    
                    public function getAttrDestinationCity(){ return $this->getAttribute("destination_city"); }
                    
                    public function setAttrDestinationState($value){ $this->setAttribute("destination_state", $value); }                    
                    public function getAttrDestinationState(){ return $this->getAttribute("destination_state"); }
                    
                    public function setAttrDestinationCountry($value){ $this->setAttribute("destination_country", $value); }                    
                    public function getAttrDestinationCountry(){ return $this->getAttribute("destination_country"); }
                    
                    public function setAttrDestinationZipCode($value){ $this->setAttribute("destination_zip_code", $value); }                    
                    public function getAttrDestinationZipCode(){ return $this->getAttribute("destination_zip_code"); }
                    
                    public function setAttrDestinationLatitude($value){ $this->setAttribute("destination_latitude", $value); }                    
                    public function getAttrDestinationLatitude(){ return $this->getAttribute("destination_latitude"); }
                    
                    public function setAttrDestinationLongitude($value){ $this->setAttribute("destination_longitude", $value); }                    
                    public function getAttrDestinationLongitude(){ return $this->getAttribute("destination_longitude"); }
                    
                    public function setAttrStatusUpdatedAt($value){ $this->setAttribute("status_updated_at", $value); }                    
                    public function getAttrStatusUpdatedAt(){ return $this->getAttribute("status_updated_at"); }
                    
                    public function setAttrStatusUpdatedBy($value){ $this->setAttribute("status_updated_by", $value); }                    
                    public function getAttrStatusUpdatedBy(){ return $this->getAttribute("status_updated_by"); }
                    
                    
                    
                    // RELATIONS
                    
                    
                    
                }
<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;

use App\Models\PropertyTypeModel;
use App\Models\CityModel;
use App\Models\StateModel;
use App\Models\CountryModel;
use App\Models\PropertyCategoryModel;


class PropertyModel extends Model
{
    
    protected $table = 'properties';

    protected $fillable = ['userId', 'propertyId', 'title', 'slug', 'description', 'name', 'email', 'number', 'listingType', 'countryId', 'stateId', 'cityId', 'propertyCategory', 'propertyType', 'bedrooms', 'bathrooms', 'isFurnished', 'listedBy', 'occupancyStatus', 'coveredArea', 'units', 'totalSize', 'price', 'propertyLocation', 'acf', 'btf', 'stf', 'mf', 'status', 'adminStatus', 'statusRemark'];

    public function country() {
        return $this->belongsTo(CountryModel::class, 'countryId');
    }

    public function state() {
        return $this->belongsTo(StateModel::class, 'stateId');
    }

    public function city() {
        return $this->belongsTo(CityModel::class, 'cityId');
    }

    public function category() {
        return $this->belongsTo(PropertyCategoryModel::class, 'propertyCategory');
    }

    public function type() {
        return $this->belongsTo(PropertyTypeModel::class, 'propertyType');
    }

    protected $guarded = ['id'];   

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Generate propertyId
            $model->propertyId = self::generatePropertyId();

            // Generate title & slug
            [$title, $slug] = self::generateTitleAndSlug($model);
            $model->title = $title;
            $model->slug = $slug;
        });
    }

    public static function generatePropertyId()
    {
        $prefix = 'PT';
        $year = Carbon::now()->year;

        $latest = self::where('propertyId', 'LIKE', $prefix . $year . '%')
            ->orderBy('propertyId', 'desc')
            ->first();

        if ($latest && preg_match('/(\d{3})$/', $latest->propertyId, $matches)) {
            $lastNumber = (int)$matches[1];
        } else {
            $lastNumber = 0;
        }

        $nextNumber = $lastNumber + 1;
        $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return $prefix . $year . $formattedNumber;
    }

    public static function generateTitleAndSlug($model)
    {
        // Fetch related names only once
        $propertyType = $model->propertyType ? PropertyTypeModel::where('id', $model->propertyType)->value('name') : null;
        $city = $model->cityId ? CityModel::where('id', $model->cityId)->value('city') : null;
        $state = $model->stateId ? StateModel::where('id', $model->stateId)->value('state') : null;

        // ===== Title parts ===== //
        $titleParts = [];

        if (!empty($model->bedrooms)) {
            $titleParts[] = $model->bedrooms . 'BHK';
        }

        if (!empty($model->bathrooms)) {
            $titleParts[] = $model->bathrooms . 'Baths';
        }

        if (!empty($propertyType)) {
            $titleParts[] = $propertyType;
        }

        if (!empty($model->listingType)) {
            $titleParts[] = 'for ' . ucfirst(strtolower($model->listingType));
        }

        $locationParts = [];

        if (!empty($model->propertyLocation)) {
            $locationParts[] = $model->propertyLocation;
        }

        if (!empty($city)) {
            $locationParts[] = $city;
        }

        if (!empty($state)) {
            $locationParts[] = $state;
        }

        $locationString = !empty($locationParts) ? ' in ' . implode(', ', $locationParts) : '';
        $title = implode(' ', $titleParts) . $locationString;

        // ===== Slug parts ===== //
        $slugParts = [];

        if (!empty($model->bedrooms)) {
            $slugParts[] = $model->bedrooms . '-bhk-bedroom';
        }

        if (!empty($propertyType)) {
            $slugParts[] = Str::slug($propertyType, '-');
        }

        if (!empty($model->listingType)) {
            $slugParts[] = 'for-' . strtolower($model->listingType);
        }

        if (!empty($model->propertyLocation)) {
            $slugParts[] = Str::slug($model->propertyLocation, '-');
        }

        if (!empty($city)) {
            $slugParts[] = Str::slug($city, '-');
        }

        if (!empty($state)) {
            $slugParts[] = Str::slug($state, '-');
        }

        if (!empty($model->coveredArea)) {
            $slugParts[] = $model->coveredArea . '-sq-ft';
        }

        if (!empty($model->propertyId)) {
            $slugParts[] = $model->propertyId;
        }

        $slug = implode('-', $slugParts);

        return [$title, $slug];
    }

}
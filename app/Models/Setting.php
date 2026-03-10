<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'description'];
    
    /**
     * Get setting value by key
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }
        
        // Convert value based on type
        switch ($setting->type) {
            case 'integer':
                return (int) $setting->value;
            case 'float':
                return (float) $setting->value;
            case 'boolean':
                return filter_var($setting->value, FILTER_VALIDATE_BOOLEAN);
            default:
                return $setting->value;
        }
    }
    
    /**
     * Set or update setting value
     */
    public static function set($key, $value, $type = 'string', $description = null)
    {
        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => (string) $value,
                'type' => $type,
                'description' => $description
            ]
        );
    }
    
    /**
     * Convert hours (float) to hours and minutes array
     */
    public static function hoursToHoursMinutes($hours)
    {
        $totalHours = (float) $hours;
        $hoursInt = (int) floor($totalHours);
        $minutes = (int) round(($totalHours - $hoursInt) * 60);
        
        // Nếu phút = 60, chuyển thành giờ
        if ($minutes >= 60) {
            $hoursInt += 1;
            $minutes = 0;
        }
        
        return [
            'hours' => $hoursInt,
            'minutes' => $minutes
        ];
    }
    
    /**
     * Convert hours and minutes to total hours (float)
     */
    public static function hoursMinutesToHours($hours, $minutes)
    {
        return (float) $hours + ((float) $minutes / 60);
    }
}

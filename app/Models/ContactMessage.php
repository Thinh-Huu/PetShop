<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'subject',
        'message',
        'ip_address',
        'user_agent',
        'is_read',
        'read_at',
        'admin_notes',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope để lấy các tin nhắn chưa đọc
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope để lấy các tin nhắn đã đọc
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Đánh dấu tin nhắn đã đọc
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Get subject label
     */
    public function getSubjectLabelAttribute()
    {
        $subjects = [
            'appointment' => 'Đặt lịch khám',
            'service' => 'Tư vấn dịch vụ',
            'product' => 'Sản phẩm',
            'complaint' => 'Khiếu nại',
            'other' => 'Khác',
        ];

        return $subjects[$this->subject] ?? $this->subject;
    }
}


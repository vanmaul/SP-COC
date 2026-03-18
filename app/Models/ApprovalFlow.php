<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApprovalFlow extends Model
{
    protected $fillable = [
        'module_name',
        'module_label',
        'level_order',
        'role_id',
        'is_active',
        'is_optional',
        'sla_hours',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_optional' => 'boolean',
        'level_order' => 'integer',
        'sla_hours' => 'integer',
    ];

    /**
     * Relationship: Approval Flow belongs to Role
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Relationship: Approval Flow has many histories
     */
    public function histories(): HasMany
    {
        return $this->hasMany(ApprovalHistory::class);
    }

    /**
     * Scope: Get active flows only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get flows by module
     */
    public function scopeByModule($query, string $moduleName)
    {
        return $query->where('module_name', $moduleName);
    }

    /**
     * Scope: Get flows ordered by level
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('level_order', 'asc');
    }

    /**
     * Get all active flows for a module, ordered by level
     */
    public static function getFlowsForModule(string $moduleName): \Illuminate\Database\Eloquent\Collection
    {
        return self::active()
            ->byModule($moduleName)
            ->ordered()
            ->with('role')
            ->get();
    }

    /**
     * Get specific level flow for a module
     */
    public static function getLevelFlow(string $moduleName, int $levelOrder): ?self
    {
        return self::active()
            ->byModule($moduleName)
            ->where('level_order', $levelOrder)
            ->first();
    }

    /**
     * Get next level flow
     */
    public function getNextLevel(): ?self
    {
        return self::active()
            ->byModule($this->module_name)
            ->where('level_order', '>', $this->level_order)
            ->ordered()
            ->first();
    }

    /**
     * Get previous level flow
     */
    public function getPreviousLevel(): ?self
    {
        return self::active()
            ->byModule($this->module_name)
            ->where('level_order', '<', $this->level_order)
            ->orderBy('level_order', 'desc')
            ->first();
    }

    /**
     * Check if this is the first level
     */
    public function isFirstLevel(): bool
    {
        return $this->level_order === self::active()
            ->byModule($this->module_name)
            ->min('level_order');
    }

    /**
     * Check if this is the last level
     */
    public function isLastLevel(): bool
    {
        return $this->level_order === self::active()
            ->byModule($this->module_name)
            ->max('level_order');
    }

    /**
     * Get total levels for module
     */
    public static function getTotalLevels(string $moduleName): int
    {
        return self::active()
            ->byModule($moduleName)
            ->count();
    }

    /**
     * Get SLA in readable format
     */
    public function getSlaReadableAttribute(): string
    {
        if (!$this->sla_hours) {
            return 'Tidak ada SLA';
        }

        if ($this->sla_hours < 24) {
            return $this->sla_hours . ' jam';
        }

        $days = floor($this->sla_hours / 24);
        $hours = $this->sla_hours % 24;

        $text = $days . ' hari';
        if ($hours > 0) {
            $text .= ' ' . $hours . ' jam';
        }

        return $text;
    }
}

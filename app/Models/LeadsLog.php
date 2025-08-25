<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadsLog extends Model
{
    use HasFactory;
    protected $table = 'leads_log';
    /**
     * The attributes that are mass assignable.
     * @var string[]
     */
    protected $fillable = [
        'lead_id',
        'updated_by',
        'description',
        'comment',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    /**
     * Method is used to save the resources
     * @author Sonil Kaur
     * @created 30-10-2024 11:00 AM
     * @param  mixed $inputs
     * @param  mixed $id
     * @return int
     */
    public function store($inputs = [], $id = null, $multiple = false)
    {
        if (!$id) {
            if ($multiple) {
                $this->insert($inputs);
            } else {
                return $this->create($inputs)->id;
            }
        } else {
            $this
                ->find($id)
                ->update($inputs);
            return $id;
        }
    }
    /**
     * Method is used to get lead logs
     * @author Sonil Kaur
     * @created 16-11-2024 11:00 AM
     * @param  mixed $inputs
     * @param  mixed $id
     * @return int
     */
    public function getlog($leadId)
    {
        return $this->where('lead_id', $leadId)->orderBy('id', 'desc')->get();
    }
}

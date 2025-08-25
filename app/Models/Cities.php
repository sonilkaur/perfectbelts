<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cities extends Model
{
    use HasFactory;
    protected $table = 'cities';

    /**
     * Method is used to get states dropdown.
     * @author Sonil Kaur 
     * @created_at 07-11-2024 04:22 PM
     * @params array $search
     * @return mixed
     */
    public function service($search = [])
    {
        $filter = 1;
        if (is_array($search) && count($search) > 0) {
            if (array_key_exists('state_id', $search) && $search['state_id'] != "") {
                $filter .= " AND state_id=" . $search['state_id'];
            }
        }
        $result = $this->whereRaw($filter)->orderBy('id', 'ASC')->get(['name', 'id']);
        $option = "<option value=''>" . __('common.select-option') . "</option>";
        foreach ($result as $detail) {
            $option .= "<option value='$detail->id'>" . $detail->name . "</option>";
        }

        return $option;
    }
}

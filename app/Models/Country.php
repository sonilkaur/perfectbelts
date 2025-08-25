<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;
    protected $table = 'countries';

    /**
     * Method is used to get dial code dropdown.
     * @return mixed
     */
    public function service($search = [])
    {
        $result = $this->orderBy('phonecode', 'ASC')->get(['phonecode', 'name', 'id']);
        $response = [];
        foreach ($result as $detail) {
            if (isset($search['country'])) {
                $response[$detail->id] = $detail->name;
            } else {
                $response['+' . $detail->phonecode] = '+' . $detail->phonecode;
            }
        }

        return ['' => __('common.select-option')] + $response;
    }
}

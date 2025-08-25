<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'client';

    /**
     * The attributes that are mass assignable.
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'dial_code',
        'phone',
        'address',
        'country_id',
        'city_id',
        'state_id',
        'image',
        'id_proof',
        'credit_score',
        'report',
        'data_json',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    /**
     * Method is used for validation
     * @author Sonil Kaur
     * @created 05-11-2024 10:00
     * @param  mixed $inputs
     * @param  mixed $id
     * @return mixed
     */
    public function validate($inputs, $id = null)
    {
        $rules = [
            'name' => 'required',
            'email' => 'required|unique:client,email,NULL,id,deleted_at,NULL',
            'phone' => 'required|numeric',
            'dial_code' => 'required',
            'status' => 'required',
            'photo' => 'nullable|file|max:1024|min:0|mimes:jpeg,jpg,png',
            'id_proof' => 'nullable|file|max:1024|min:0|mimes:pdf,jpeg,jpg,png,doc,docx',
            'report' => 'nullable|file|max:2048|min:0|mimes:pdf,jpeg,jpg,png,doc,docx',
            'credit_score' => 'nullable|file|max:2048|min:0|mimes:pdf,jpeg,jpg,png,doc,docx',
        ];

        if ($id) {
            $rules['email'] = 'required|unique:client,email,' . $id . ',id,deleted_at,NULL';
        }
        return validator($inputs, $rules);
    }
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
     * Method is used for sorting
     * @author Sonil Kaur
     * @created 02-11-2024 10:00
     * @param string $sortOn
     * @return array
     */
    public function sorting($sortOn = "")
    {
        $index = [
            1 => 'name',
            2 => 'email',
            3 => 'phone',
            4 => 'status'
        ];

        if ($sortOn != "") {
            return isset($index[$sortOn]) ? $index[$sortOn] : $sortOn;
        }
        return $index;
    }

    /**
     * Method is used to get all items
     * @author Sonil Kaur
     * @created 02-11-2024 10:00
     *  @param array $search
     * @param string $limit
     * @param string $start
     * @param string $sortOn
     * @param string $sortBy
     * @return mixed
     */
    public function getClients($search = [], $limit = '', $sortOn = '1', $sortBy = 'asc')
    {
        $filter = 1;
        if (is_array($search) && count($search) > 0) {
            if (array_key_exists('keyword', $search) && $search['keyword'] != "") {
                $filter .= " AND (name like '%" . $search['keyword'] . "%' OR
						email like '%" . $search['keyword'] . "%' OR
                        phone like '%" . $search['keyword'] . "%')";
            }
        }

        $sortOn = $this->sorting($sortOn);
        $result = $this
            ->whereRaw($filter)
            ->orderBy($sortOn, $sortBy);
        return $result->select()->paginate($limit);
    }
    /**
     * Method is used to delete records.
     * @author Sonil Kaur
     * @created 04-11-2024 15:25
     *
     * @param int $id
     * @return null
     */
    public function drop($id = null)
    {
        $this->where('id', $id)->delete();
    }
    /**
     * Method is used to get clients dropdown.
     * @return mixed
     */
    public function service($search = [], $dropdown = true)
    {
        $filter = 1;
        $filter .= " AND status=1";
        if (array_key_exists('ids_in', $search) && !empty($search['ids_in'])) {
            $filter .= " AND id in (" . $search['ids_in'] . ")";
        }
        if (array_key_exists('email', $search)) {
            $filter .= " AND email ='" . $search['email'] . "'";
        }
        $result = $this->whereRaw($filter)->pluck('name', 'id')->toArray();
        if ($dropdown) {
            return ['' => __('common.select-option')] + $result;
        }
        return $result;
    }
}

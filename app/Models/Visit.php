<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visit extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'visits';

    /**
     * The attributes that are mass assignable.
     * @var string[]
     */
    protected $fillable = [
        'user_id',
        'type',
        'visit_date',
        'company_name',
        'latitude',
        'longitude',
        'address',
        'notes',
        'visit_time',
        'total_time',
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
            'type' => 'required|in:1,2',
            'company_name' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'address' => 'required|string',
            'notes' => 'nullable|string',
            'status' => 'required',
            'visit_time' => 'required|date_format:H:i',
            'visit_date' => 'required|date_format:Y-m-d',
        ];
        if (session('parent_id') == 0) {
            $rules['user_id'] = 'required|exists:admin,id';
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
            0 => 'visits.id',
            1 => 'admin.name',
            2 => 'address',
            4 => 'notes',
            5 => 'type',
            6 => 'visit_date'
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
    public function getvisits($search = [], $limit = '', $sortOn = '0', $sortBy = 'asc', $pagination = true)
    {
        $filter = 1;
        if (is_array($search) && count($search) > 0) {
            if (array_key_exists('keyword', $search) && $search['keyword'] != "") {
                $filter .= " AND (admin.name like '%" . $search['keyword'] . "%' OR
						visits.address like '%" . $search['keyword'] . "%')";
            }
            if (array_key_exists('user_id', $search) && $search['user_id'] != "") {
                $filter .= " AND visits.user_id=" . $search['user_id'];
            }
            if (array_key_exists('type', $search) && $search['type'] != "") {
                $filter .= " AND visits.type=" . $search['type'];
            }
            // ✅ Start / End date filter
            if (!empty($search['start_date']) && !empty($search['end_date'])) {
                // Both start and end dates given → BETWEEN
                $filter .= " AND DATE(visits.visit_date) BETWEEN '" . $search['start_date'] . "' AND '" . $search['end_date'] . "'";
            } elseif (!empty($search['start_date'])) {
                // Only start date given → exact date
                $filter .= " AND DATE(visits.visit_date) = '" . $search['start_date'] . "'";
            }
        }

        $sortOn = $this->sorting($sortOn);
        $query = $this
            ->join('admin', 'admin.id', 'visits.user_id')
            ->whereRaw($filter)
            ->orderBy($sortOn, $sortBy)
            ->select(['visits.*', 'admin.name']);

        // ✅ If paginate flag is true → paginate, else return all
        if (!empty($pagination) && $pagination === true) {
            return $query->paginate($limit);
        } else {
            return $query->get();
        }
    }
    /**
     * Method is used to get bond dropdown.
     * @return mixed
     */
    public function service($search = [], $select = false)
    {
        $filter = 1;
        if (is_array($search) && count($search) > 0) {
            if (array_key_exists('ids_in', $search) && !empty($search['ids_in'])) {
                $filter .= " AND id in (" . $search['ids_in'] . ")";
            }
            if (array_key_exists('status', $search)) {
                $filter .= " AND status =" . $search['status'];
            }
            if (array_key_exists('active', $search)) {
                $filter .= " AND (status = 1 OR id in (" . $search['bond_id'] . "))";
            }
        }
        if ($select) {
            return $this->whereRaw($filter)->pluck('serial_no', 'id')->toArray();
        }

        return  $this->whereRaw($filter)->get();
    }
}

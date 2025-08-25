<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;
    protected $table = 'lead';
    /**
     * The attributes that are mass assignable.
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'form_response',
        'comment',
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
     * @return mixed
     */
    public function validate($inputs)
    {
        $rules = [
            'name' => 'required',
            'phone' => 'required',
        ];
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
            0 => 'id',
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
    public function getLeads($search = [], $limit = '', $sortOn = '0', $sortBy = 'desc')
    {
        $filter = 1;
        if (is_array($search) && count($search) > 0) {
            if (array_key_exists('keyword', $search) && $search['keyword'] != "") {
                $filter .= " AND (name like '%" . $search['keyword'] . "%' OR
                 phone like '%" . $search['keyword'] . "%' OR
						email like '%" . $search['keyword'] . "%')";
            }
        }
        $sortOn = $this->sorting($sortOn);
        $result = $this
            ->whereRaw($filter)
            ->orderBy($sortOn, $sortBy);
        return $result->select()->paginate($limit);
    }
}

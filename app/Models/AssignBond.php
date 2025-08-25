<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignBond extends Model
{
    use HasFactory;
    protected $table = 'assign_bond';
    /**
     * The attributes that are mass assignable.
     * @var string[]
     */
    protected $fillable = [
        'client_id',
        'bond_id',
        'amount',
        'status',
        'description',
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
            'client_id' => 'required',
            'bond_id' => 'required',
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
            1 => 'assign_bond.id',
            2 => 'client.name',
            3 => 'assign_bond.amount',
            4 => 'assign_bond.status'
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
    public function getAssignBonds($search = [], $limit = '', $sortOn = '1', $sortBy = 'asc')
    {
        $filter = 1;
        if (is_array($search) && count($search) > 0) {
            if (array_key_exists('keyword', $search) && $search['keyword'] != "") {
                $filter .= " AND (client.name like '%" . $search['keyword'] . "%' OR
						assign_bond.amount like '%" . $search['keyword'] . "%' OR
						assign_bond.id like '%" . $search['keyword'] . "%')";
            }
        }
        $fields = [
            'assign_bond.id',
            'assign_bond.client_id',
            'assign_bond.bond_id',
            'assign_bond.amount',
            'assign_bond.status',
            'assign_bond.description',
            'client.name',
            \DB::raw('group_concat(bond.serial_no) as serial_no'),
        ];

        $sortOn = $this->sorting($sortOn);
        $result = $this
            ->leftJoin(
                'bond',
                \DB::raw('1'),
                \DB::raw('1 AND FIND_IN_SET(bond.id, assign_bond.bond_id)')
            )
            ->leftJoin('client', 'client.id', 'assign_bond.client_id')
            ->whereRaw($filter)
            ->groupBy('assign_bond.id')
            ->orderBy($sortOn, $sortBy);
        return $result->select($fields)->paginate($limit);
    }
}

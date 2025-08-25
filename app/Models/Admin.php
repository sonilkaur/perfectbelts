<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Admin extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'admin';

    /**
     * The attributes that are mass assignable.
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'parent_id',
        'status',
        'device_id',
        'device_token',
        'device_name',
        'destination',
        'description',
        'permission',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    /**
     * Method is used to get auth password
     * @author Sonil Kaur
     * @created 29-10-2024 02:30 PM
     * @return mixed
     */
    public function getAuthPassword()
    {
        return $this->password;
    }
    /**
     * Method is used for auth
     * @author Sonil Kaur
     * @created 29-10-2024 02:30 PM
     * @param array $inputs
     * @return mixed
     */
    public function auth($inputs = [])
    {
        if (!empty($inputs)) {
            return $this->where($inputs)->first();
        }
    }
    /**
     * Method is used to save the resources
     * @author Sonil Kaur
     * @created 30-10-2024 11:00 AM
     * @param  mixed $inputs
     * @param  mixed $id
     * @return int
     */
    public function store($inputs = [], $id = null)
    {
        if (!$id) {
            return $this->create($inputs)->id;
        } else {
            $this
                ->find($id)
                ->update($inputs);
            return $id;
        }
    }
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
            'email' => 'required|unique:admin,email,NULL,id,deleted_at,NULL',
            'phone' => 'required|numeric',
            //'status' => 'required',
            'password' => 'required|min:6'
        ];

        if ($id) {
            $rules['email'] = 'required|unique:admin,email,' . $id . ',id,deleted_at,NULL';
            $rules['password'] = 'nullable|min:6';
        }
        return validator($inputs, $rules);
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
    public function getUsers($search = [], $limit = '', $sortOn = '1', $sortBy = 'asc')
    {
        $filter = 1;
        if (is_array($search) && count($search) > 0) {
            if (array_key_exists('keyword', $search) && $search['keyword'] != "") {
                $filter .= " AND (name like '%" . $search['keyword'] . "%' OR
						email like '%" . $search['keyword'] . "%' OR
                        phone like '%" . $search['keyword'] . "%')";
            }
            if (array_key_exists('parent_id', $search) && $search['parent_id'] != "") {
                $filter .= " AND parent_id=" . $search['parent_id'];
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
        if (is_array($search) && count($search) > 0) {

            if (array_key_exists('id_not', $search) && $search['id_not'] != "") {
                $filter .= " AND id !=" . $search['id_not'];
            }
            if (array_key_exists('only_admin', $search)) {
                $filter .= " AND parent_id=0";
            }
        }
        $result = $this->whereRaw($filter)->pluck('name', 'id')->toArray();
        if ($dropdown) {
            return ['' => __('common.select-option')] + $result;
        }
        return $result;
    }
    public function getPermissionsAttribute()
    {
        if ($this->parent_id == 0 || is_null($this->parent_id)) {
            // Super admin → full access
            return ['*'];
        }

        return $this->permission
            ? explode(',', $this->permission)
            : [];
    }

    public function hasPermission($perm)
    {
        $perms = $this->permissions;

        if (in_array('*', $perms)) {
            return true; // super admin
        }

        return in_array($perm, $perms);
    }
}

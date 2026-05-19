<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'avatar'];

    public function searchUsers($keyword = '')
    {
        if ($keyword) {
            return $this->like('name', $keyword)
                        ->orLike('email', $keyword);
        }
        return $this;
    }
}
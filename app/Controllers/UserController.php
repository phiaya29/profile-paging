<?php
namespace App\Controllers;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $model   = new UserModel();
        $keyword = $this->request->getGet('search');
        $data['keyword'] = $keyword;
        $data['users']   = $model->searchUsers($keyword)
                                 ->paginate(5, 'default');
        $data['pager']   = $model->pager;
        return view('users/index', $data);
    }

    public function upload($id)
    {
        $model = new UserModel();
        $file  = $this->request->getFile('avatar');

        $rules = [
            'avatar' => 'uploaded[avatar]|is_image[avatar]|max_size[avatar,2048]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error',
                $this->validator->getErrors());
        }

        $newName = $file->getRandomName();
        $file->move(ROOTPATH . 'public/uploads/avatars', $newName);
        $model->update($id, ['avatar' => $newName]);

        return redirect()->to('/users')->with('success', 'Avatar uploaded!');
    }
}
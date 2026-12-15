<?php

namespace App\Controllers;


use App\Models\User;
use App\Models\Package;
use App\Models\Destination;
use App\Models\Option;
use CodeIgniter\Session\Session;

use Config\Services;

class UserController extends BaseController
{
    protected $helpers = ['form'];
    public array $data = [];
    public Package $PackageModel;
    public Option $OptionModel;
    public User $UserModel;



    public function __construct()
    {
        $this->UserModel = new User();

        $this->PackageModel = new Package();
        $this->OptionModel = new Option();
        $this->data['Contact'] = $this->OptionModel->getOptionValue('contact');
        // $this->data['permanentAdmins'] = explode(',', $this->OptionModel->getOptionValue('permanentAdminIDs'));
    }
    public function index()
    {
        return redirect()->to('/login');
    }

    public function profile()
    {
        $this->data['noindex'] = 1;
        $this->data['user'] = $this->UserModel->getUserById(session()->get('id'));
        return $this->Render_page('profile', $this->data);
    }
    public function profileProcess()
    {
        $rules = [
            'user_name' => 'required',
            'user_email' => 'required|valid_email',
            'user_contact' => [
                'label'  => 'Mobile Number',
                'rules'  => 'required|numeric|exact_length[10]|is_unique[users.user_contact]',
                'errors' => [
                    'required'    => 'We need your mobile number to register your account.',
                    'numeric'     => 'Please provide a valid numeric format for your {field}.',
                    'exact_length' => 'Your {field} must be exactly 10 digits long.',
                    'is_unique'   => 'Sorry, that{field} is already registered. Please use a different {field}.',
                ]
            ]
        ];
        if (!$this->validate($rules)) {
            $errors = validation_errors();
            return $this->RedirectWithtoast(json_encode($errors), 'danger', '/profile');
        }
        $user_id = (int) session()->get('id');
        $data['user_name'] = $this->request->getPost('user_name');
        $data['user_email'] = $this->request->getPost('user_email');
        $data['user_contact'] = $this->request->getPost('user_contact');

        $this->UserModel->updateUserProfile($user_id, $data);
        return $this->RedirectWithtoast('Profile Updated', 'info', '/profile');
    }
    public function RoleChangerProcess()
    {
        $rules = [
            'user_id'    => 'required|integer',
            'role' => 'required|integer',
        ];
        if (!$this->validate($rules)) {
            $this->session->setFlashdata('FlashMessage', [
                'message' => 'Invalid Data',
                'status'  => 'warning'
            ]);
            return redirect()->back();
        }
        $user_id = (int) $this->request->getPost('user_id');
        $role = (int) $this->request->getPost('role');
        $this->UserModel->RoleChange($user_id, $role);
        return $this->RedirectWithtoast('UserID:' . $user_id . ' Role Changed to ' . $role, 'info', '/dashboard');
    }


    public function revokeAdminAndEmployeeRole(int $id)
    {
        // if (in_array($id, $this->data['permanentAdmins'])) {
        //     return $this->RedirectWithtoast('Cant Revoke Admin of this user', 'danger', '/dashboard/users-list');
        // }
        $modelMsg = $this->UserModel->RemoveAdminAndEmployee($id);
        return $this->RedirectWithtoast('UserID:' . $id . ' ' . 'Role Revoked', 'Warning', '/dashboard/users-list');
    }
    public function ToogleStatus(int $id, int $status)
    {
        $empList = $this->request->getGet('empList');
        $redirect = match ($empList) {
            '1' => '/dashboard/users-list',
            default => '/dashboard/users-list',
        };
        ($this->UserModel->ToogleStatus($id, $status));
        return $this->RedirectWithtoast('UserID:' . $id . ' Status Toggled', 'info', $redirect);
    }
    public function deleteUser(int $id)
    {
        // if (in_array($id, $this->data['permanentAdmins'])) {
        //     return $this->RedirectWithtoast('Cannot Delete This User', 'danger', '/dashboard/users-list');
        // }
        $modelMsg = $this->UserModel->delUser($id);
        return $this->RedirectWithtoast('User Deleted', 'danger', '/dashboard/users-list');
    }

    public function changePasswordProcess()
    {
        $rules = [
            'user_id'    => 'required|integer',
            'password' => 'required',
        ];
        if (!$this->validate($rules)) {
            $this->session->setFlashdata('FlashMessage', [
                'message' => 'Invalid Data',
                'status'  => 'warning'
            ]);
            return redirect()->back();
        }
        $user_id = (int) $this->request->getPost('user_id');
        $password = $this->request->getPost('password');
        $this->UserModel->changePasswordByAdmin($user_id, $password);
        return $this->RedirectWithtoast('UserID:' . $user_id . ' Password Changed', 'Success', '/dashboard/users-list');
    }

    public function forgotpass()
    {
        return $this->Render_page('forgot-password', $this->data);
    }
    public function generateMD5Token(string $email)
    {
        $md5Token = md5($email . date('his'));
        return $md5Token;
    }
    public function forgotpassword()
    {

        $email = $this->request->getPost("email");
        $userExist = $this->UserModel->isUserExist($email);
        if (!$userExist) {
            return $this->RedirectWithtoast('User Does not Exist', 'danger', '/dashboard/forgot_password_form');
        }
        $generatedToken = $this->generateMD5Token($email);
        $this->UserModel->insertPasswordResetTokenToEmail($email, $generatedToken);
        $this->sendResetPasswordEmail($email, $generatedToken);
        return $this->RedirectWithtoast('Reset Password Link Sent to Mail', 'info', '/login');
    }

    public function sendResetPasswordEmail(string $email, string $generatedToken)
    {
        $emailService = service('emailService');
        return $emailService->resetPasswordEmail($generatedToken, $email);
    }
    public function resetform()
    {
        $this->data['noindex'] = 1;
        $UserModel = new User();
        $token = $this->request->getVar('token');
        $tokenExist = $UserModel->isTokenExist($token);
        if (!$tokenExist) {
            return $this->RedirectWithtoast('Invalid Link', 'danger', '/login');
        }
        $this->data["token"] = $token;

        return $this->Render_page('reset-password', $this->data);
    }

    public function reset()
    {
        $UserModel = new User();
        $password = $this->request->getPost("password");
        $token = $this->request->getPost("token");
        $rules = $this->validate([
            'password' => 'required|min_length[8]',
        ]);
        if (!$rules) {
            return $this->RedirectWithtoast('Password Must be 8 Characters long', 'Danger', '/resetform?token=' . $token);
        }
        $newhash = password_hash((string) $password, PASSWORD_DEFAULT);
        $UserModel->resetpassword($token, $newhash);
        return $this->RedirectWithtoast('Password Reset Successfully', 'success', 'login');
    }
}

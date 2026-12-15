<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Package;
use App\Models\Option;
use Config\Services;

class LoginController extends BaseController
{
    protected $helpers = ['form'];
    public array $data = [];
    public Package $PackageModel;
    public Option $OptionModel;
    public User $UserModel;
    public function __construct()
    {
        $this->UserModel = new User();
    }
    public function index()
    {
        $this->data['noindex'] = 1;

        if (auth('Admin')) {
            return redirect()->route('Admin.Dashboard');
        }
        if (auth('Employee')) {
            return redirect()->route('Employee.Dashboard');
        }
        if (auth('Manager')) {
            return redirect()->route('Manager.Dashboard');
        }
        if (auth('User')) {
            return redirect()->route('Customer.Dashboard');
        }
        return $this->Render_Page('login', $this->data);
    }

    public function RedirectToDashboard(array $session)
    {
        $routeName = match ($session['role']) {
            1 => 'Admin.Dashboard',
            2 => 'Employee.Dashboard',
            3 => 'Manager.Dashboard',
            default => 'Customer.Dashboard',
        };
        return redirect()->route($routeName);
    }


    public function loginValidation()
    {
        // 1. Validate input FIRST
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        if (!$this->validate($rules)) {
            $this->session->setFlashdata('FlashMessage', [
                'message' => 'Invalid email or password format.',
                'status'  => 'warning'
            ]);
            return redirect()->to('/login')->withInput();
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $redirectURL = $this->request->getPost('redirect_url');
        $user = $this->UserModel->getUser($email);

        // check user exist
        if (!$user) {
            $this->session->setFlashdata('FlashMessage', ['message' => 'User Does not Exist', 'status' => 'danger']);
            return redirect()->to('/login');
        }
        if (!($user->status)) {
            $this->session->setFlashdata('FlashMessage', ['message' => 'User is Deactivated.', 'status' => 'Danger']);
            return redirect()->to('/login');
        }
        $LoginStatus = $this->UserModel->can_login($email, $password);
        if (!$LoginStatus) {
            $this->session->setFlashdata('FlashMessage', ['message' => 'Incorrect Email or Password', 'status' => 'danger']);
            return redirect()->to('/login');
        }


        $LoggedInData = [
            'id'        => $user->user_id,
            'name'      => $user->user_name,
            'email'     => $user->user_email,
            'contact'   => $user->user_contact,
            'gender'    => $user->user_gender,
            'logged_in' => true,
            'role'      => (int)$user->role,
        ];

        $this->session->set($LoggedInData);

        if ($redirectURL && !empty($redirectURL)) {
            return redirect()->to($redirectURL);
        }
        return $this->RedirectToDashboard($LoggedInData);
    }
    public function logout()
    {
        $this->session->destroy();
        return redirect()
            ->route('login')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache');
    }
}

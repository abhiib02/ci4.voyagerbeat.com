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

    /*
///////////// /    Email OTP   ////////////////
*/
    public function emailotpsendingProcess()
    {
        // 1. Validate input FIRST
        $rules = [
            'email' => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email',
            ]
        ];
        if (!$this->validate($rules)) {
            $this->session->setFlashdata('FlashMessage', [
                'message' => 'Invalid Email',
                'status'  => 'warning'
            ]);
            return redirect()->to('/login')->withInput();
        }
        $email = $this->request->getPost('email');
        $OTP = $this->setEmailOTP($email);
        if (!$OTP) {
            return $this->RedirectWithtoast('User Does not Exist', 'danger', '/login');
        }
        $otpSent = $this->sendOTPtoEmail($email, $OTP);
        if (!$otpSent) {
            return $this->RedirectWithtoast('Some Error Occured Try Email Login', 'danger', '/login');
        }
        return $this->RedirectWithtoast('OTP Sent to Email', 'success', '/otp-login-form');
    }
    public function sendOTPtoEmail(string $email, string $otp): bool
    {
        $EmailService = service('EmailService');
        return $EmailService->sendOTPtoEmail($email, $otp);
    }
    public function setEmailOTP(string $email)
    {
        $user = $this->UserModel->getUser($email);
        if (!$user) {
            return 0;
        }
        $OTP = $this->generateOTP();
        $this->UserModel->updateUserProfile($user->user_id, ['login_otp' => $OTP]);
        return $OTP;
    }
    /*
///////////// /     OTP   ////////////////
*/
    public function otpsendingProcess()
    {
        // 1. Validate input FIRST
        $rules = [
            'mobile' => [
                'label'  => 'Mobile Number',
                'rules'  => 'required|numeric|exact_length[10]',
                'errors' => [
                    'required'    => 'We need your mobile number to login your account.',
                    'numeric'     => 'Please provide a valid numeric format for your {field}.',
                    'exact_length' => 'Your {field} must be exactly 10 digits long.',
                ]
            ]
        ];
        if (!$this->validate($rules)) {
            $this->session->setFlashdata('FlashMessage', [
                'message' => 'Invalid Mobile',
                'status'  => 'warning'
            ]);
            return redirect()->to('/login')->withInput();
        }
        $mobile = $this->request->getPost('mobile');
        $OTP = $this->setOTP($mobile);
        if (!$OTP) {
            return $this->RedirectWithtoast('User Does not Exist', 'danger', '/login');
        }
        $otpSent = $this->sendOTPtoWhatsapp($mobile, $OTP);
        if (!$otpSent) {
            return $this->RedirectWithtoast('Some Error Occured Try Email Login', 'danger', '/login');
        }
        return $this->RedirectWithtoast('OTP Sent to Whatsapp', 'success', '/otp-login-form');
    }
    public function generateOTP(int $length = 6): string
    {
        $max = (10 ** $length) - 1;
        $otp = random_int(0, $max);
        // Pads with leading zeros if the generated number is shorter than $length
        return str_pad((string) $otp, $length, '0', STR_PAD_LEFT);
    }
    public function setOTP(string $mobile)
    {
        $user = $this->UserModel->getUserByMobile($mobile);
        if (!$user) {
            return 0;
        }
        $OTP = $this->generateOTP();
        $this->UserModel->updateUserProfile($user->user_id, ['login_otp' => $OTP]);
        return $OTP;
    }
    public function sendOTPtoWhatsapp(string $mobile, string $otp): bool
    {
        $WhatsappService = service('WhatsappService');
        return $WhatsappService->sendOTPtoWhatsapp($mobile, $otp);
    }
    public function otpinputform()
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
        return $this->Render_Page('otp-login-form', $this->data);
    }
    public function otploginValidation()
    {
        // 1. Validate input FIRST
        $rules = [
            'otp'    => 'required|numeric|exact_length[6]',
        ];
        if (!$this->validate($rules)) {
            $this->session->setFlashdata('FlashMessage', [
                'message' => 'Invalid OTP',
                'status'  => 'Danger'
            ]);
            return redirect()->to('/otp-login-form')->withInput();
        }

        $otp = $this->request->getPost('otp');

        $user = $this->UserModel->getUserByOTP($otp);

        // check user exist
        if (!$user) {
            $this->session->setFlashdata('FlashMessage', ['message' => 'User Does not Exist', 'status' => 'danger']);
            return redirect()->to('/login');
        }
        if (!($user->status)) {
            $this->session->setFlashdata('FlashMessage', ['message' => 'User is Deactivated.', 'status' => 'Danger']);
            return redirect()->to('/login');
        }

        $this->clearOTP($user->user_id);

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
        return $this->RedirectToDashboard($LoggedInData);
    }
    public function clearOTP(int $user_id)
    {
        $this->UserModel->updateUserProfile($user_id, ['login_otp' => NULL]);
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

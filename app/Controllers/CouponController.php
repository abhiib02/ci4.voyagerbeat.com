<?php

namespace App\Controllers;

use App\Models;
use App\Models\Package;
use App\Models\Option;
use App\Models\Coupon;
use DateTime;
use Config\Services;


class CouponController extends BaseController
{

    public array $data = [];
    public Package $PackageModel;
    public Option $OptionModel;
    public Coupon $CouponModel;
    // public Category $CategoryModel;
    // public Destination $DestinationModel;
    public function __construct()
    {
        helper('json');
        $this->PackageModel = new Package();
        $this->CouponModel = new Coupon();
    }


    public function iscodeexist(string $code)
    {
        return $this->CouponModel->isCodeExist($code);
    }

    public function applyCouponAjax(string $code)
    {
        $codeDetails = $this->CouponModel->getCoupon($code);
        $validity = (int) $this->checkValidity($codeDetails->Created_at, $codeDetails->Coupon_Validity);

        if (!$codeDetails->Coupon_Validity) {
            return $this->response->setJSON([['Coupon_Count' => 0]]);
        }
        if ($validity < 0) {
            return $this->response->setJSON([['Coupon_Count' => 0]]);
        }
        if (!$this->CouponModel->claimCode($code)) {
            return $this->response->setJSON([['Coupon_Count' => 0]]);
        }
        return $this->response->setJSON($codeDetails);
    }

    public function createCoupon()
    {

        $data = [
            'Coupon_Code'     => $this->request->getPost('code'),
            'Coupon_Type'     => $this->request->getPost('type'),
            'Coupon_Worth'    => $this->request->getPost('worth'),
            'Coupon_Count'    => $this->request->getPost('count'),
            'Coupon_Validity' => $this->request->getPost('validity'),
            'Coupon_Personal' => $this->request->getPost('personal'),
        ];

        $this->CouponModel->addCoupon($data);

        return $this->RedirectWithtoast('Coupon Created', 'success', 'dashboard/coupons');
    }

    public function UpdateCoupon()
    {

        $couponID = $this->request->getPost('id');

        $data = [
            'Coupon_ID'       => $couponID,
            'Coupon_Code'     => $this->request->getPost('code'),
            'Coupon_Type'     => $this->request->getPost('type'),
            'Coupon_Worth'    => $this->request->getPost('worth'),
            'Coupon_Count'    => $this->request->getPost('count'),
            'Coupon_Validity' => $this->request->getPost('validity'),
            'Coupon_Personal' => $this->request->getPost('personal'),
        ];

        $this->CouponModel->updateCoupon($couponID, $data);

        return $this->RedirectWithtoast('Coupon Updated', 'info', 'dashboard/coupons');
    }

    public function removeCoupon()
    {
        $couponID = $this->request->getPost('id');

        $this->CouponModel->deleteCoupon($couponID);


        return $this->RedirectWithtoast('Coupon Deleted', 'danger', 'dashboard/coupons');
    }


    //////////////////////////// Private Functions 


    private function checkValidity(string $createdDate, string $ValidityDate)
    {
        $start = new DateTime($createdDate);
        $end   = new DateTime($ValidityDate);

        $interval = $start->diff($end);
        return $interval->days * ($interval->invert ? -1 : 1);
    }
}
